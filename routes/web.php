<?php

use Illuminate\Support\Facades\Route;
use Modules\SaasPanel\Http\Controllers\Api\WebsitesApiController;
use Modules\SaasPanel\Http\Controllers\BuildStreamController;
use Modules\SaasPanel\Http\Controllers\PublicCreateController;
use Modules\SaasPanel\Http\Controllers\SiteSsoController;
use Modules\SaasPanel\Livewire\BuildingSite;
use Modules\SaasPanel\Livewire\CreateSite;
use Modules\SaasPanel\Livewire\Projects;
use Modules\SaasPanel\Livewire\SignIn;
use Modules\SaasPanel\Livewire\SignUp;

/*
 * Public, template-first website-creation entry (frontend site). Guest-safe:
 * the gallery and the "start" hand-off are reachable without logging in; the
 * hand-off bounces guests through the profile panel's auth screens.
 */
Route::middleware('web')->group(function () {
    /*
     * Custom-branded auth pages for the SaaS site. The core routes `/login`
     * (MicroweberPackages\User legacy admin login) and `/register` (a core
     * RedirectController) already exist, so we use clear, non-colliding SaaS
     * paths. The generic /profile/login and /profile/register still work.
     * These delegate to the existing Microweber auth backend (see the Livewire
     * components) — no new authentication logic.
     */
    Route::get('/sign-in', SignIn::class)->name('saas.auth.login');
    Route::get('/sign-up', SignUp::class)->name('saas.auth.register');

    /*
     * Send the generic Filament profile-panel auth screens to the custom
     * branded pages. SaasPanel's routes load AFTER the profile panel's, and
     * Laravel's RouteCollection is last-wins per method+URI, so these override
     * filament.profile.auth.login / .register. We MUST re-apply the Filament
     * route NAMES here: a URI override alone leaves these routes unnamed, so
     * route('filament.profile.auth.login') — used by Filament's own
     * "please sign in" redirect AND by the password-reset page's "back to
     * sign in" link — would throw "Route not defined" and 500. Naming the
     * redirects repoints those names at the branded pages (the intended
     * behaviour) instead of dropping them.
     */
    Route::get('/profile/login', fn () => redirect()->route('saas.auth.login'))
        ->name('filament.profile.auth.login');
    Route::get('/profile/register', fn () => redirect()->route('saas.auth.register'))
        ->name('filament.profile.auth.register');

    Route::get('/create', [PublicCreateController::class, 'gallery'])->name('saas.create.gallery');

    /*
     * Branded "create your website" step (full-page Livewire, SaaS brand chrome
     * — NOT the Filament admin shell). This is the frontend funnel's create
     * page: the gallery's "Use this template" lands here with the template
     * preselected. Guests are bounced to the branded sign-up by the component
     * and return here after auth. The Filament profile-panel Create-a-website
     * page is kept as a user-panel page for signed-in account management.
     */
    Route::get('/start-website/{template}', CreateSite::class)->name('saas.create.start');

    /*
     * Custom-branded "Projects" dashboard — the signed-in customer's home,
     * mirroring the original microweber.com projects screen (purple/pink brand
     * chrome, not the Filament admin shell). Guests are bounced to the branded
     * sign-in by the component.
     *
     * Back-compat: the ported marketing content still links the OLD
     * microweber.com create URLs (/projects?newSite=1&templateIdOld=<id>). The
     * old numeric template IDs don't map to the new provisionable catalog, so a
     * create-style link is sent to the template gallery (pick + continue); a
     * bare /projects renders the dashboard.
     */
    Route::get('/projects', Projects::class)->name('saas.projects');

    /*
     * Legacy "Plans" link from the original microweber.com customer panel
     * (/projects/plans). The full plan tiers + pricing live on the canonical,
     * already-populated marketing pricing page ("Prices", /pricing), so resolve
     * the old path there instead of 404ing. Kept outside any component so it
     * always resolves for signed-in and guest visitors alike.
     */
    Route::get('/projects/plans', fn () => redirect('/pricing'))->name('saas.projects.plans');

    /*
     * Just-in-time one-click SSO into a tenant site. The dashboard buttons link
     * here (NOT to a pre-minted login_with_secret_key URL): the token is minted
     * on the click, so it can't expire while the Projects page sits open. Owner-
     * guarded in the controller (a site that isn't yours 404s).
     */
    Route::get('/projects/{website}/live-edit', [SiteSsoController::class, 'liveEdit'])->name('saas.site.liveedit');
    Route::get('/projects/{website}/admin', [SiteSsoController::class, 'admin'])->name('saas.site.admin');

    /*
     * Manager-mediated SSO (alternative to the plugin-minted login_with_secret_key
     * path): mints a one-time token recorded on the manager, then 302s the owner
     * to the tenant's /login-with-token, which calls back verify-login-token.
     */
    Route::get('/projects/{website}/manager-login', [SiteSsoController::class, 'managerLogin'])->name('saas.site.manager-login');
});

/*
 * Manager API consumed server-to-server by the SaasConnector module on each
 * tenant site. No `web` group (no session/CSRF) — these are cross-site JSON
 * callbacks authenticated by the one-time token / domain itself.
 */
Route::name('saas.api.websites.')
    ->prefix('api/websites')
    ->group(function () {
        Route::get('website-info', [WebsitesApiController::class, 'websiteInfo'])->name('website-info');
        Route::match(['get', 'post'], 'verify-login-token', [WebsitesApiController::class, 'verifyLoginToken'])->name('verify-login-token');
        Route::post('validate-password-preview', [WebsitesApiController::class, 'validatePasswordPreview'])->name('validate-password-preview');
    });

/*
 * Branded "creating your website" progress screen (full-page Livewire, SaaS
 * brand chrome). Shown right after a free/instant create: it polls the build to
 * active and, the moment the site is ready, auto-logs the owner into the new
 * site's Live Edit. Owner-guarded by the component (a website that isn't yours
 * bounces to /projects).
 */
Route::middleware('web')->group(function () {
    Route::get('/building/{website}', BuildingSite::class)->name('saas.building');

    /*
     * Real-time Server-Sent-Events feed for the build-progress screen. The page
     * opens an EventSource here and updates the bar/steps live, then redirects
     * into Live Edit the moment the site is active. Pure observer (the detached
     * finalize process / host async build does the work). Owner-guarded in the
     * controller; releases the session lock so it never blocks other requests.
     */
    Route::get('/building/{website}/stream', [BuildStreamController::class, 'stream'])->name('saas.building.stream');
});
