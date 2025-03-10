<?php

namespace MicroweberPackages\Modules\Panel\Http\Controllers\User;

use Illuminate\Routing\Controller;
use MicroweberPackages\Modules\Panel\Models\Website;

class Websites extends Controller
{
    public function listAll()
    {
        return view('panel::user.render-livewire', [
            'component' => 'panel::user-websites'
        ]);
    }

    public function templates()
    {
        return view('panel::user.render-livewire', [
            'component' => 'panel::user-website-templates'
        ]);
    }

    public function templatesv2()
    {
        return view('panel::user.render-livewire', [
            'component' => 'panel::user-website-templates-v2'
        ]);
    }

    public function setup($websiteId)
    {
        $user = auth()->user();
        if ($user) {
            $findWebsite = Website::where('id', $websiteId)
                ->where('user_id', $user->id)
                ->first();
            if ($findWebsite) {
                return view('panel::user.website-setup', compact('findWebsite'));
            }
        }
    }

    public function edit($websiteId)
    {
        $user = auth()->user();
        if ($user) {
            $findWebsite = Website::where('id', $websiteId)
                ->where('user_id', $user->id)
                ->first();

            if ($findWebsite) {

                if (!$findWebsite->website_template_id) {
                    return redirect(route('user.websites.templates') . '?websiteId=' . $findWebsite->id);
                }

                $loginWithTokenUrl = $findWebsite->getLoginWithTokenUrl();
                return redirect($loginWithTokenUrl);
            }

            return redirect(site_url('projects'));
        }
    }

    public function settings($websiteId, $url = '')
    {
        $user = auth()->user();
        if ($user) {
            $findWebsite = Website::where('id', $websiteId)
                ->where('user_id', $user->id)
                ->first();
            if ($findWebsite) {

                if (!$findWebsite->website_template_id) {
                    return redirect(route('user.websites.templates') . '?websiteId=' . $findWebsite->id);
                }

                $redirectUrl = 'https://' . $findWebsite->domain . '/admin' . $url;

                $loginWithTokenUrl = $findWebsite->getLoginWithTokenUrl($redirectUrl);
                return redirect($loginWithTokenUrl);
            }
        }
    }

}
