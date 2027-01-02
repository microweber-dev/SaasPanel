<?php

namespace Modules\SaasPanel\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Services\BuildProgress;
use Modules\SaasPanel\Services\WebsiteProvisioner;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Real-time Server-Sent-Events stream for the "creating your website" screen.
 *
 *   GET /building/{website}/stream  (name: saas.building.stream)
 *
 * A pure OBSERVER: it reports the website's REAL status as it transitions
 * (pending → building → templating → active / error), recomputed via
 * BuildProgress so the displayed steps reflect what the backend is genuinely
 * doing rather than a fiction on a timer. The actual work is done elsewhere —
 * the detached `saas:finalize-claim` process (instant prepared claim) or the
 * host's async provision (live build) — so this endpoint never blocks on it.
 *
 * Events:
 *   progress  {status,percent,step,phaseLabel,slow,stages[]}
 *   ready     {progress, liveEditUrl, adminUrl, publicUrl, siteName}
 *   error     {message, progress}
 *   timeout   {reconnect:true}   — our window closed; EventSource reconnects
 *
 * Owner-guarded (404 for a foreign/missing site, never 403 — don't confirm the
 * row exists to a stranger). Releases the session lock immediately so the
 * long-lived stream never blocks the customer's other requests.
 */
class BuildStreamController extends \Illuminate\Routing\Controller
{
    /** Hard cap on one stream, comfortably below fcgid's busy timeout (300s). */
    private const MAX_SECONDS = 170;

    /** Poll cadence — snappy enough to feel real-time, light on the DB. */
    private const TICK_MICROSECONDS = 1_500_000;

    public function __construct(private WebsiteProvisioner $provisioner)
    {
    }

    public function stream(Request $request, Website $website): StreamedResponse
    {
        abort_unless(Auth::check() && (int) $website->user_id === (int) Auth::id(), 404);

        $websiteId = (int) $website->id;
        $userId = (int) Auth::id();
        $aiPrompt = trim((string) $request->query('ai_build', ''));

        // Elapsed baseline. A CLAIMED prepared site carries an OLD created_at
        // (its pool-build date, often days ago) — its real build (the detached
        // finalize-claim) started at claim ≈ this page load, so using created_at
        // would instantly read as "taking longer than usual". When created_at is
        // stale (>5 min), start the clock now instead. Overridable by ?t=<unix>
        // for a retry (so the bar restarts instead of jumping to "slow").
        $createdAt = $website->created_at ? $website->created_at->getTimestamp() : time();
        $prepared = (time() - $createdAt) > 300;
        $baseline = $prepared ? time() : $createdAt;
        $resetAt = (int) $request->query('t', 0);
        $startedAt = $resetAt > $baseline ? $resetAt : $baseline;

        // Release the session lock so this long-lived stream doesn't block the
        // customer's other requests (PHP file sessions lock exclusively).
        if ($request->hasSession()) {
            $request->session()->save();
        }

        $provisioner = $this->provisioner;

        $response = new StreamedResponse(function () use ($websiteId, $userId, $aiPrompt, $startedAt, $provisioner, $prepared): void {
            @set_time_limit(0);
            @ignore_user_abort(false);
            while (ob_get_level() > 0) {
                @ob_end_flush();
            }

            $emit = function (string $event, array $data): void {
                echo 'event: ' . $event . "\n";
                echo 'data: ' . json_encode($data) . "\n\n";
                @ob_flush();
                @flush();
            };

            // Advise the client's reconnect backoff.
            echo "retry: 2500\n\n";
            @flush();

            $deadline = time() + self::MAX_SECONDS;

            while (time() < $deadline) {
                if (connection_aborted()) {
                    return;
                }

                $site = Website::query()
                    ->where('id', $websiteId)
                    ->where('user_id', $userId)
                    ->first();

                if (! $site) {
                    $emit('error', ['message' => __('We could not find that website.')]);

                    return;
                }

                $status = (string) $site->status;

                // Re-probe the remote ONLY for the live-provision phases. A
                // TEMPLATING site is finishing via the detached finalize process
                // (which flips it ACTIVE) — probing it would read the remote
                // "active" and mark it done before the content import completes.
                if (in_array($status, [Website::STATUS_PENDING, Website::STATUS_BUILDING], true)) {
                    try {
                        $provisioner->refreshStatus($site);
                        $site->refresh();
                        $status = (string) $site->status;
                    } catch (\Throwable $e) {
                        // Transient probe failure — keep streaming reassuring progress.
                    }
                }

                $elapsed = max(0, time() - $startedAt);
                $progress = BuildProgress::compute($status, $elapsed, $prepared);

                if ($status === Website::STATUS_ERROR) {
                    $emit('error', [
                        'message' => (string) ($site->error_message ?: __('Provisioning failed. Please try again.')),
                        'progress' => $progress,
                    ]);

                    return;
                }

                if ($site->isActive()) {
                    $emit('ready', [
                        'progress' => $progress,
                        'liveEditUrl' => $provisioner->siteLiveEditLoginUrl($site, true, $aiPrompt),
                        'adminUrl' => $provisioner->siteLoginUrl($site),
                        'publicUrl' => $site->public_url,
                        'siteName' => (string) ($site->name ?: $site->domain),
                    ]);

                    return;
                }

                $emit('progress', $progress);

                usleep(self::TICK_MICROSECONDS);
            }

            // Still building when our window closed — the client reconnects.
            $emit('timeout', ['reconnect' => true]);
        });

        $response->headers->set('Content-Type', 'text/event-stream');
        $response->headers->set('Cache-Control', 'no-cache, no-transform');
        $response->headers->set('Connection', 'keep-alive');
        // Defeat reverse-proxy buffering (nginx) so events arrive in real time.
        $response->headers->set('X-Accel-Buffering', 'no');

        return $response;
    }
}
