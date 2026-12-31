<?php

namespace Modules\SaasPanel\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\RateLimiter;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Models\WebsiteLoginToken;

/**
 * Manager-side callbacks consumed by the SaasConnector module running on each
 * tenant site (server-to-server; no session/CSRF). Reinstates the v3 contract:
 *
 *   GET  /api/websites/website-info?domain=<domain>
 *   ANY  /api/websites/verify-login-token   (token, domain)
 *   POST /api/websites/validate-password-preview (password, domain)
 */
class WebsitesApiController extends Controller
{
    /**
     * Subscription + ads-bar + injected-scripts info for a tenant domain.
     * The tenant uses `activeSubscription` to decide whether to show the
     * "upgrade / not published" chrome, and the appendScripts* to inject
     * platform-wide snippets.
     */
    public function websiteInfo()
    {
        $domain = trim((string) request()->get('domain', ''));
        if ($domain === '') {
            return response()->json(['error' => true, 'message' => 'Domain is not valid.']);
        }

        $website = Website::where('domain', $domain)->first();
        if (! $website) {
            // Unknown domain: a benign "no subscription" answer so the tenant
            // degrades gracefully (shows the upgrade chrome) rather than erroring.
            return response()->json([
                'success' => false,
                'activeSubscription' => false,
                'showAdsBar' => true,
                'domain' => $domain,
            ]);
        }

        $activeSubscription = false;
        if ($website->user_id && function_exists('getUserActiveSubscriptionPlanBySKU')) {
            $activeSubscription = getUserActiveSubscriptionPlanBySKU($website->user_id, 'hosting') ?: false;
        }

        return response()->json([
            'success' => true,
            'activeSubscription' => $activeSubscription,
            'showAdsBar' => empty($activeSubscription),
            'domain' => $website->domain,
            'appendScriptsAdminPanel' => (string) get_option('inject_script_user_website_admin_panel', 'panel'),
            'appendScriptsLiveEdit' => (string) get_option('inject_script_user_website_live_edit', 'panel'),
            'appendScriptsFrontend' => (string) get_option('inject_script_user_website_frontend', 'panel'),
            'appendScriptsFrontendLogged' => (string) get_option('inject_script_user_website_frontend_logged', 'panel'),
            'appendScriptsExternalAdsFrontend' => (string) get_option('inject_script_external_ads_user_website_frontend', 'panel'),
        ]);
    }

    /**
     * Validate + consume a one-time manager-mediated SSO token for a domain.
     * Rate-limited per token+domain. Returns the owner identity so the tenant
     * can sync the admin account.
     */
    public function verifyLoginToken()
    {
        $token = (string) request()->input('token', '');
        $domain = (string) request()->input('domain', '');

        if ($token === '') {
            return response()->json(['error' => true, 'message' => 'Token is not valid.']);
        }
        if ($domain === '') {
            return response()->json(['error' => true, 'message' => 'Domain is not valid.']);
        }

        $domain = $this->normalizeDomain($domain);

        $executed = RateLimiter::attempt(
            'saas-login-with-token:' . sha1($token . '|' . $domain),
            5,
            function () use ($token, $domain) {
                $row = WebsiteLoginToken::where('token', $token)
                    ->where('domain', $domain)
                    ->where('created_at', '>=', now()->subMinutes(30))
                    ->first();

                if (! $row) {
                    return ['error' => true, 'message' => 'Domain and token are not valid.'];
                }

                // One-time: drop every token for this domain on success.
                WebsiteLoginToken::where('domain', $domain)->delete();

                return [
                    'success' => true,
                    'token' => $token,
                    'domain' => $domain,
                    'user' => [
                        'first_name' => $row->first_name,
                        'last_name' => $row->last_name,
                        'email' => $row->email,
                    ],
                ];
            }
        );

        if ($executed === false) {
            return response()->json(['error' => true, 'message' => 'Too many attempts.'], 429);
        }

        return response()->json($executed);
    }

    /**
     * Validate a hidden-preview password for a domain (password-protected
     * unpublished sites). v5 stores it on the website row when present.
     */
    public function validatePasswordPreview()
    {
        $password = (string) request()->input('password', '');
        $domain = $this->normalizeDomain((string) request()->input('domain', ''));

        if ($password !== '' && $domain !== '') {
            $website = Website::where('domain', $domain)->first();
            if ($website && isset($website->password_preview) && $website->password_preview === $password) {
                return response()->json(['success' => true]);
            }
        }

        return response()->json([
            'error' => true,
            'message' => 'Password is not valid.',
            'domain' => $domain,
        ]);
    }

    protected function normalizeDomain(string $raw): string
    {
        $d = strtolower(trim($raw));
        $d = preg_replace('#^https?://#', '', $d);
        $d = preg_replace('#/.*$#', '', $d);

        return trim($d, '.');
    }
}
