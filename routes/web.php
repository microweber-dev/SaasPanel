<?php

use Illuminate\Support\Facades\Route;
use Modules\SaasPanel\Http\Controllers\PublicCreateController;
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
     * filament.profile.auth.login / .register. Includes Filament's own
     * "please sign in" redirect, so unauthenticated visitors always land on
     * the custom pages.
     */
    Route::get('/profile/login', fn () => redirect()->route('saas.auth.login'));
    Route::get('/profile/register', fn () => redirect()->route('saas.auth.register'));

    Route::get('/create', [PublicCreateController::class, 'gallery'])->name('saas.create.gallery');
    Route::get('/start-website/{template}', [PublicCreateController::class, 'start'])->name('saas.create.start');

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
});
