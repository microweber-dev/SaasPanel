<?php

namespace Modules\SaasPanel\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Models\WebsiteLoginToken;
use Modules\SaasPanel\Services\WebsiteProvisioner;

/**
 * Just-in-time SSO redirects into a tenant site.
 *
 * The one-click SSO tokens (LoginWithToken, minted through the Virtualmin
 * plugin) are short-lived (30 min) AND may be single-use. Baking the final
 * `login_with_secret_key?key=…` URL into the Projects dashboard buttons at
 * render time meant the token could expire while the page sat open, so the
 * click failed. These actions mint a FRESH token on each click and 302 the
 * owner straight into the tenant — the token is always seconds old.
 *
 * Owner-guarded: a website that is not the signed-in user's 404s (we 404 not
 * 403 so we don't confirm the row exists to a stranger).
 */
class SiteSsoController extends \Illuminate\Routing\Controller
{
    public function __construct(private WebsiteProvisioner $provisioner)
    {
    }

    /** One-click into the tenant's Live Edit (AI chat auto-opens on landing). */
    public function liveEdit(Request $request, Website $website)
    {
        $this->authorizeActive($website);

        $url = $this->provisioner->siteLiveEditLoginUrl($website)
            ?: ($website->public_url ?: ('https://' . $website->domain));

        return redirect()->away($url);
    }

    /** One-click into the tenant's /admin. */
    public function admin(Request $request, Website $website)
    {
        $this->authorizeActive($website);

        $url = $this->provisioner->siteLoginUrl($website)
            ?: (($website->public_url ?: ('https://' . $website->domain)) . '/admin');

        return redirect()->away($url);
    }

    /**
     * Manager-mediated SSO: mint a one-time token recorded on the manager,
     * carrying the owner's identity, then 302 the owner to the tenant's
     * /login-with-token. The tenant calls back verify-login-token to validate
     * and consume it, then logs the owner in (and syncs the admin account).
     */
    public function managerLogin(Request $request, Website $website)
    {
        $this->authorizeActive($website);

        $user = Auth::user();
        $token = Str::random(64);

        WebsiteLoginToken::create([
            'token' => $token,
            'domain' => strtolower((string) $website->domain),
            'user_id' => $user->id,
            'email' => $user->email,
            'first_name' => $user->first_name ?? null,
            'last_name' => $user->last_name ?? null,
        ]);

        $redirect = $request->get('redirect', '/admin');
        $url = 'https://' . $website->domain . '/login-with-token'
            . '?token=' . rawurlencode($token)
            . '&sync_admin_details=1'
            . '&redirect=' . rawurlencode($redirect);

        return redirect()->away($url);
    }

    /**
     * The website must belong to the signed-in user and be active. We abort 404
     * (not 403) for a foreign/missing site so the endpoint never confirms that
     * another user's website exists.
     */
    private function authorizeActive(Website $website): void
    {
        abort_unless(
            Auth::check() && (int) $website->user_id === (int) Auth::id(),
            404
        );

        abort_unless($website->isActive(), 404);
    }
}
