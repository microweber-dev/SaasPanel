<?php

namespace Modules\SaasPanel\Http\Controllers;

use Illuminate\Http\Request;
use Modules\SaasPanel\Support\TemplateCatalog;

/**
 * Public, template-first entry into website creation (the "old site" flow):
 * a visitor browses a template gallery, picks one, and is carried — through
 * login/registration if needed — into the authenticated create-website page
 * with that template preselected.
 */
class PublicCreateController extends \Illuminate\Routing\Controller
{
    /** Public template gallery. */
    public function gallery()
    {
        return view('saaspanel::public.create', [
            'templates' => TemplateCatalog::all(),
            'baseDomain' => (string) config('saaspanel.base_domain'),
        ]);
    }

    /**
     * "Use this template": remember the choice (so it survives the login /
     * register round-trip) and send the visitor into the create flow. Guests
     * are bounced to the profile panel's auth screens and land back here.
     */
    public function start(Request $request, string $template)
    {
        if (TemplateCatalog::has($template)) {
            session(['saas_start_template' => $template]);
        }

        // Profile-panel path for the create page. Resolved as a plain path
        // (not CreateWebsite::getUrl(), which needs the panel to be the current
        // one — it isn't on a public web route).
        $createUrl = '/profile/create-website';

        if (! auth()->check()) {
            // Creating a site needs an account — go straight to sign-up, keeping
            // the create page as the post-auth destination.
            session(['url.intended' => $createUrl]);

            // Custom-branded sign-up (reuses the Microweber auth backend).
            return redirect('/sign-up');
        }

        return redirect($createUrl);
    }

    /**
     * Back-compat for the old-site "/projects" entry point. The ported
     * microweber.com markup still links to `/projects?newSite=1&templateIdOld=N`
     * ("Get started" on the templates page) and to a bare `/projects`
     * ("My websites"). Neither route exists in v4, so both 404. Map them:
     *   - a create intent (newSite / templateId* present) → the template gallery
     *   - otherwise → the authenticated "my websites" listing
     */
    public function projectsCompat(Request $request)
    {
        if ($request->boolean('newSite')
            || $request->has('templateIdOld')
            || $request->has('templateId')) {
            return redirect()->route('saas.create.gallery');
        }

        return redirect('/profile/websites');
    }
}
