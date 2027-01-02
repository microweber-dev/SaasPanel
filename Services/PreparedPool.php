<?php

namespace Modules\SaasPanel\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use MicroweberPackages\User\Models\User;
use Modules\SaasPanel\Models\Website;

/**
 * Prepared-accounts pool: pre-provisioned, unclaimed sites owned by a dedicated
 * system user, handed out instantly on customer create instead of a full
 * (slow) provision. Mirrors the old SaaS "prepared server accounts" feature,
 * adapted to the v5 Virtualmin plugin (which has no rename/change-owner, so a
 * claimed site keeps its ready domain — "connect a custom domain later").
 */
class PreparedPool
{
    public function __construct(protected WebsiteProvisioner $provisioner) {}

    public function enabled(): bool
    {
        return (bool) config('saaspanel.prepared.enabled', true);
    }

    /**
     * The fleet default template a pool site is built with when none is given.
     */
    public function defaultTemplate(): string
    {
        return (string) (config('saaspanel.defaults.template') ?: 'Default');
    }

    /**
     * Templates we keep a ready pool for: the default template plus any
     * explicitly configured ones.
     */
    public function trackedTemplates(): array
    {
        $templates = (array) config('saaspanel.prepared.templates', []);
        $templates[] = $this->defaultTemplate();

        return array_values(array_unique(array_filter(array_map('trim', $templates))));
    }

    public function targetFor(string $template): int
    {
        $sizes = (array) config('saaspanel.prepared.pool_size', []);

        return (int) ($sizes[$template] ?? $sizes['*'] ?? 0);
    }

    public function availableCount(?string $template = null): int
    {
        return Website::query()
            ->preparedAvailable()
            ->when($template !== null, fn ($q) => $q->where('template_name', $template))
            ->count();
    }

    /**
     * Ensure the dedicated owner user exists (never a login anyone uses).
     */
    public function owner(): User
    {
        $username = (string) config('saaspanel.prepared.owner_username', '__prepared_accounts_owner__');
        $email = (string) config('saaspanel.prepared.owner_email', '__prepared_accounts_owner__@microweber.bg');

        $owner = User::where('username', $username)->first();
        if (! $owner) {
            $owner = new User();
            $owner->username = $username;
            $owner->email = $email;
            $owner->password = bcrypt(Str::random(40));
            $owner->is_active = 0;
            $owner->is_admin = 0;
            $owner->save();
        }

        return $owner;
    }

    /**
     * Top every tracked template's pool up to its target, bounded by the
     * per-run batch. Returns a per-template summary of what was built.
     *
     * @return array<string,array{built:int,available:int,target:int,errors:int}>
     */
    /** Cache key: unix time of the last successful prepared-site claim. */
    private const CLAIM_TS_KEY = 'saas:prepared:last_claim_at';

    /** Cooldown (seconds) after a claim during which the pool refill won't create. */
    public function claimCooldownSeconds(): int
    {
        return max(0, (int) config('saaspanel.prepared.claim_cooldown_seconds', 600));
    }

    /** Stamp "a claim just happened" so the next refill holds off for the cooldown. */
    public function recordClaim(): void
    {
        try {
            \Illuminate\Support\Facades\Cache::put(self::CLAIM_TS_KEY, time(), now()->addDay());
        } catch (\Throwable $e) {
            // Non-fatal: worst case the cooldown simply doesn't apply this once.
        }
    }

    /** Seconds left in the post-claim refill cooldown (0 = free to build). */
    public function claimCooldownRemaining(): int
    {
        $cd = $this->claimCooldownSeconds();
        if ($cd <= 0) {
            return 0;
        }
        try {
            $last = (int) \Illuminate\Support\Facades\Cache::get(self::CLAIM_TS_KEY, 0);
        } catch (\Throwable $e) {
            $last = 0;
        }
        if ($last <= 0) {
            return 0;
        }

        return max(0, $cd - (time() - $last));
    }

    public function fill(?string $onlyTemplate = null, ?int $batchOverride = null, bool $force = false): array
    {
        $summary = [];
        $remaining = $batchOverride ?? (int) config('saaspanel.prepared.fill_batch', 5);
        if ($remaining <= 0) {
            $remaining = 5;
        }

        // Catch up any sites built on an earlier run that have since gone live
        // (host provisioning is async, so a build often returns "building").
        // This only PROBES existing sites — no create-domain — so it is always
        // safe to run, even inside the post-claim cooldown.
        $this->promoteReady();

        // Post-claim cooldown: a customer who JUST claimed a prepared site is now
        // editing it live. Building a replacement here runs `create-domain`, which
        // graceful-reloads Apache and drops that customer's in-flight AI SSE / save.
        // So while we're within the cooldown of the last claim, DON'T create new
        // sites this run — the next scheduled run after the window refills the pool.
        // task-2027-01-02 (user: "after I claim a prepared site the bg job starts and
        // drops the connection — cooldown 10 min before creating the replacement").
        $inCooldown = ! $force && $this->claimCooldownRemaining() > 0;

        // Serialize builds fleet-wide. The refill runs from a scheduler AND there
        // are multiple manager queue workers — two overlapping runs each firing
        // create-domain would DOUBLE the Apache graceful-reloads and stall the
        // server. Hold a short lock around the create loop; a second concurrent
        // run just promotes/reports and exits without creating. If the cache
        // store has no atomic locks, proceed unserialized (spacing still applies).
        $canBuild = ! $inCooldown;
        $lock = null;
        if ($canBuild) {
            try {
                $lock = \Illuminate\Support\Facades\Cache::lock('saas:prepared:fill:build', 900);
                if (! $lock->get()) {
                    $canBuild = false;
                    $lock = null;
                }
            } catch (\Throwable $e) {
                $lock = null; // store doesn't support locks — run without serialization
            }
        }

        // Space consecutive create-domain calls so their Apache graceful-reloads
        // never storm the server in a bulk refill (each reload recycles fcgid
        // workers). Sleep BETWEEN builds, never before the first. task-2027-01-02
        // (user: "when prepared sites are claimed and we make them in bulk, don't
        // stall the server").
        $spacing = max(0, (int) config('saaspanel.prepared.build_spacing_seconds', 20));
        $buildsThisRun = 0;

        try {
            $templates = $onlyTemplate !== null ? [$onlyTemplate] : $this->trackedTemplates();

            foreach ($templates as $template) {
                $target = $this->targetFor($template);
                $built = 0;
                $errors = 0;

                while ($remaining > 0 && $canBuild && $this->availableCount($template) < $target) {
                    // Gentle spacing between creates so reloads don't pile up.
                    if ($buildsThisRun > 0 && $spacing > 0) {
                        sleep($spacing);
                    }
                    $site = $this->buildOne($template);
                    $buildsThisRun++;
                    $remaining--;
                    if ($site && $site->isActive()) {
                        $built++;
                    } else {
                        $errors++;
                        // Don't hammer the host on repeated failures within one run.
                        if ($errors >= 2) {
                            break;
                        }
                    }
                }

                $summary[$template] = [
                    'built' => $built,
                    'available' => $this->availableCount($template),
                    'target' => $target,
                    'errors' => $errors,
                ];

                if ($remaining <= 0) {
                    break;
                }
            }
        } finally {
            if ($lock) {
                try {
                    $lock->release();
                } catch (\Throwable $e) {
                    // best-effort
                }
            }
        }

        return $summary;
    }

    /**
     * Reconcile owner-owned sites that were built on a previous run but were
     * still "building" then: refresh their status from the host and, once
     * active, enrol them into the ready pool (prepared + hidden). Returns the
     * number newly enrolled.
     */
    public function promoteReady(): int
    {
        $owner = $this->owner();
        $pending = Website::query()
            ->where('user_id', $owner->id)
            ->where('is_prepared', false)
            // Include ACTIVE here too: a blank build can go active between
            // buildOne's isActive() check and now (or via the reconciler),
            // leaving it active-but-unflagged — which the old building/pending
            // filter skipped, so it never became claimable. refreshStatus on an
            // already-active site is a cheap no-op confirm.
            ->whereIn('status', [Website::STATUS_ACTIVE, Website::STATUS_BUILDING, Website::STATUS_PENDING])
            ->orderBy('id')
            ->limit(50)
            ->get();

        $promoted = 0;
        foreach ($pending as $site) {
            $this->provisioner->refreshStatus($site);
            $site->refresh();
            if ($site->isActive()) {
                $site->forceFill(['is_prepared' => true, 'is_hidden' => 1])->save();
                $promoted++;
            }
        }

        return $promoted;
    }

    /**
     * Provision a single ready pool site at a random subdomain. Marked prepared
     * + hidden only once it goes active; a failed build is left as a plain
     * (non-pool) error row so it never gets handed to a customer.
     */
    public function buildOne(string $template): ?Website
    {
        $prefix = (string) config('saaspanel.prepared.subdomain_prefix', 'rdy');
        $subdomain = $prefix . '-' . Str::lower(Str::random(6));

        $website = $this->provisioner->provision([
            'subdomain' => $subdomain,
            'name' => $subdomain,
            'template' => $template,
            'user_id' => $this->owner()->id,
            // Build BLANK (no default content): a pool site is template-agnostic
            // and gets its real template + content applied at claim time.
            'default_content' => false,
        ]);

        if ($website->isActive()) {
            $website->forceFill([
                'is_prepared' => true,
                'is_hidden' => 1,
            ])->save();

            return $website;
        }

        return $website;
    }

    /**
     * Atomically claim the oldest ready pool site and reassign it to the
     * customer. The pool is template-AGNOSTIC: sites are built blank, so ANY
     * ready site can serve ANY template — the requested template is recorded
     * here and its content is applied by the caller (WebsiteProvisioner::
     * claimPrepared → VirtualminApiClient::applyTemplate). Returns null when
     * the pool is empty (caller falls back to live provisioning).
     *
     * @param array{user_id:int,name?:string,subdomain?:string,subscription_plan_id?:int|null,template?:string} $data
     */
    public function claim(array $data): ?Website
    {
        if (! $this->enabled()) {
            return null;
        }

        $template = $data['template'] ?? $this->defaultTemplate();

        $claimed = DB::transaction(function () use ($data, $template) {
            $site = Website::query()
                ->preparedAvailable()
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if (! $site) {
                return null;
            }

            $label = $data['name'] ?? $data['subdomain'] ?? $site->free_domain_name;

            $site->forceFill([
                'is_prepared' => false,
                'is_hidden' => 0,
                'user_id' => $data['user_id'],
                'subscription_plan_id' => $data['subscription_plan_id'] ?? null,
                'name' => $label,
                // Record the customer's chosen template; the actual template +
                // content is installed on the (blank) site by the caller.
                'template_name' => $template,
                'admin_email' => 'admin@' . $site->domain,
            ])->save();

            return $site;
        });

        // Stamp the claim so the pool refill holds off for the cooldown — the
        // customer is about to edit this site live and a replacement build's
        // Apache reload would drop their AI SSE / save.
        if ($claimed) {
            $this->recordClaim();
        }

        return $claimed;
    }
}
