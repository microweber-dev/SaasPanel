<?php

namespace Modules\SaasPanel\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Thin HTTP client for the Microweber Manager (Virtualmin plugin) API.
 * Authenticates with the static X-Api-Key / X-Api-Secret header pair.
 *
 * @see https://sites.microweber.page:8443/api  (routes/api.php in virtualmin-plugin)
 */
class VirtualminApiClient
{
    protected string $base;
    protected ?string $key;
    protected ?string $secret;
    protected bool $verifyTls;
    protected int $timeout;

    public function __construct(?array $config = null)
    {
        $config ??= (array) config('saaspanel.api');
        $this->base = rtrim((string) ($config['base'] ?? ''), '/');
        $this->key = $config['key'] ?? null;
        $this->secret = $config['secret'] ?? null;
        $this->verifyTls = (bool) ($config['verify_tls'] ?? false);
        $this->timeout = (int) ($config['timeout'] ?? 90);
    }

    public function isConfigured(): bool
    {
        return $this->base !== '' && ! empty($this->key) && ! empty($this->secret);
    }

    protected function http(): PendingRequest
    {
        $req = Http::withHeaders([
            'X-Api-Key' => (string) $this->key,
            'X-Api-Secret' => (string) $this->secret,
            'Accept' => 'application/json',
        ])->timeout($this->timeout);

        if (! $this->verifyTls) {
            $req = $req->withoutVerifying();
        }

        return $req;
    }

    /**
     * Create a Virtualmin domain + Microweber install.
     * Returns ['ok' => bool, 'status' => int, 'body' => array].
     */
    public function createDomain(array $payload): array
    {
        try {
            $res = $this->http()->post($this->base . '/api/domains', $payload);

            return [
                'ok' => $res->successful(), // 2xx (create returns 202)
                'status' => $res->status(),
                'body' => (array) ($res->json() ?? []),
            ];
        } catch (\Throwable $e) {
            Log::warning('SaasPanel createDomain failed: ' . $e->getMessage());

            return ['ok' => false, 'status' => 0, 'body' => ['error' => $e->getMessage()]];
        }
    }

    /**
     * Look up a single installation by its domain, or null.
     *
     * The Manager API's server-side `?domain=` filter is unreliable (it can
     * return an empty set for a domain that is present and active), so we page
     * through the full installations list and match `domain_name` ourselves.
     * We only ever return an EXACT domain match — never an arbitrary first row —
     * so a newly-created site is reported as "not found yet" (keeping the row
     * "building") rather than mis-synced to a stranger's installation.
     */
    public function getInstallationByDomain(string $domain): ?array
    {
        try {
            $perPage = 100;
            $maxPages = 20; // safety cap (≤2000 installs scanned)

            for ($page = 1; $page <= $maxPages; $page++) {
                $res = $this->http()->get($this->base . '/api/installations', [
                    'per_page' => $perPage,
                    'page' => $page,
                ]);
                if (! $res->successful()) {
                    return null;
                }

                $json = $res->json();
                $list = (array) data_get($json, 'data.installations', []);
                foreach ($list as $install) {
                    if (($install['domain_name'] ?? null) === $domain) {
                        return $install;
                    }
                }

                $lastPage = (int) data_get($json, 'data.pagination.last_page', $page);
                if ($page >= $lastPage || count($list) < $perPage) {
                    break;
                }
            }

            return null;
        } catch (\Throwable $e) {
            Log::warning('SaasPanel getInstallationByDomain failed: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * Mint a one-time dashboard login URL for a unix user (SSO into the new site's admin).
     */
    public function generateLoginToken(string $systemUsername, array $opts = []): ?string
    {
        try {
            $res = $this->http()->post(
                $this->base . '/api/users/' . rawurlencode($systemUsername) . '/generate-login-token',
                $opts
            );
            if (! $res->successful()) {
                return null;
            }

            return data_get($res->json(), 'data.login_url')
                ?? data_get($res->json(), 'data.url')
                ?? data_get($res->json(), 'login_url');
        } catch (\Throwable $e) {
            Log::warning('SaasPanel generateLoginToken failed: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * Ask the plugin to mint a one-click SSO login URL into the tenant site's
     * admin (runs the LoginWithToken CLI on the install). Returns the URL or
     * null if the plugin endpoint is unavailable / the module is disabled.
     */
    public function siteAdminLoginUrl(string $domain): ?string
    {
        try {
            $res = $this->http()->post($this->base . '/api/domains/' . rawurlencode($domain) . '/admin-login-token');
            if (! $res->successful()) {
                return null;
            }

            return data_get($res->json(), 'data.login_url')
                ?? data_get($res->json(), 'login_url');
        } catch (\Throwable $e) {
            Log::warning('SaasPanel siteAdminLoginUrl failed: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * Apply a Microweber template + its default content to an existing install
     * (prepared-pool sites are built blank, then retargeted at claim time).
     * Returns true on success. Best-effort: the caller keeps the claimed site
     * even if this fails, so an instant create is never blocked by a content
     * import hiccup.
     */
    public function applyTemplate(string $domain, string $template, string $language = 'en'): bool
    {
        try {
            $res = $this->http()->timeout(300)->post(
                $this->base . '/api/domains/' . rawurlencode($domain) . '/apply-template',
                ['template' => $template, 'language' => $language]
            );

            if (! $res->successful()) {
                Log::warning("SaasPanel applyTemplate {$domain} -> {$template} returned HTTP " . $res->status() . ': ' . $res->body());

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('SaasPanel applyTemplate failed: ' . $e->getMessage());

            return false;
        }
    }

    public function disableDomain(string $domain): bool
    {
        return $this->simplePost('/api/domains/' . rawurlencode($domain) . '/disable');
    }

    public function enableDomain(string $domain): bool
    {
        return $this->simplePost('/api/domains/' . rawurlencode($domain) . '/enable');
    }

    public function deleteDomain(string $domain): bool
    {
        try {
            // Virtualmin domain destroy can take a few seconds; don't let the
            // default client timeout clip it and report a false failure.
            $res = $this->http()->timeout(60)->delete($this->base . '/api/domains/' . rawurlencode($domain));

            // A 404 means the domain is already gone (deleted out-of-band, or a
            // build that never created it) — which is exactly the end state the
            // caller wants, so treat "not found" as a successful removal rather
            // than stranding an un-deletable local row forever.
            if ($res->status() === 404) {
                return true;
            }

            return $res->successful();
        } catch (\Throwable $e) {
            Log::warning('SaasPanel deleteDomain failed: ' . $e->getMessage());

            return false;
        }
    }

    /**
     * Connect a customer custom domain to an existing site as a Virtualmin
     * alias. `$parentDomain` is the provisioned *.sites.microweber.page site;
     * `$aliasDomain` is the customer's domain.
     *
     * Returns ['ok' => bool, 'status' => int, 'body' => array]; the remote
     * create is queued, so `ok` means "accepted" (HTTP 202), not "serving".
     */
    public function addDomainAlias(string $parentDomain, string $aliasDomain): array
    {
        try {
            $res = $this->http()->post(
                $this->base . '/api/domains/' . rawurlencode($parentDomain) . '/aliases',
                ['alias_domain' => $aliasDomain]
            );

            return [
                'ok' => $res->successful(),
                'status' => $res->status(),
                'body' => (array) ($res->json() ?? []),
            ];
        } catch (\Throwable $e) {
            Log::warning('SaasPanel addDomainAlias failed: ' . $e->getMessage());

            return ['ok' => false, 'status' => 0, 'body' => ['error' => $e->getMessage()]];
        }
    }

    protected function simplePost(string $path): bool
    {
        try {
            return $this->http()->post($this->base . $path)->successful();
        } catch (\Throwable $e) {
            Log::warning('SaasPanel POST ' . $path . ' failed: ' . $e->getMessage());

            return false;
        }
    }
}
