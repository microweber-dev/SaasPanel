<?php

use Illuminate\Support\Facades\Route;
use Modules\SaasPanel\Http\Controllers\PublicCreateController;

/*
 * Public, template-first website-creation entry (frontend site). Guest-safe:
 * the gallery and the "start" hand-off are reachable without logging in; the
 * hand-off bounces guests through the profile panel's auth screens.
 */
Route::middleware('web')->group(function () {
    Route::get('/create', [PublicCreateController::class, 'gallery'])->name('saas.create.gallery');
    Route::get('/start-website/{template}', [PublicCreateController::class, 'start'])->name('saas.create.start');

    /*
     * Back-compat with the OLD microweber.com URLs that the ported marketing
     * content still points at:
     *   - "Get started" on a template:  /projects?newSite=1&templateIdOld=<id>
     *   - "My websites" in the nav:     /projects
     * The old numeric template IDs don't map to the new provisionable catalog,
     * so a create link lands on the template gallery (pick + continue), and a
     * bare /projects lands on the customer "My websites" dashboard.
     */
    Route::get('/projects', [PublicCreateController::class, 'projectsCompat'])->name('saas.projects.compat');
});
