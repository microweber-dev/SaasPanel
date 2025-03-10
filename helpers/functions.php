<?php

require_once __DIR__ . '/vendor/autoload.php';

use MicroweberPackages\Modules\Panel\UserDemo;

function panel_brand_name()
{
    return 'Microweber';

}
function create_website_templates()
{
    $websiteTemplateQuery = \MicroweberPackages\Modules\Panel\Models\WebsiteTemplate::query();
    $websiteTemplateQuery->where('is_disabled', 0);
    $websiteTemplateQuery->orderBy('position', 'asc');
    $templates = $websiteTemplateQuery->get()->toArray();

    return $templates;
}

function get_user_website_edit_url($websiteId)
{
    return route('user.websites.edit', $websiteId);
}

function get_user_website_settings_url($websiteId)
{
    return route('user.websites.settings', $websiteId);
}

function user_can_use_custom_domain()
{
    $activeSubscription = getUserActiveSubscriptionPlanBySKU(user_id(), 'hosting');
    if ($activeSubscription) {
        return true;
    }
}

function user_can_use_ai_assistant()
{
   return false;
}
function user_can_create_new_website()
{
    $userId = auth()->user()->id;
    $demoStatus = UserDemo::get($userId);
    $activeSubscription = getUserActiveSubscriptionPlanBySKU(user_id(), 'hosting');

    // User has active subscription
    if ($activeSubscription) {
        return [
            'allowed'=>true,
            'activeSubscription' => $activeSubscription,
        ];
    }

    // Demo is expired and user has no active subscription
    if ($demoStatus['active'] == false && $demoStatus['expired'] == true && $activeSubscription == false) {

        $allowed = true;
        $userFreeDemoWebsites = 1;
        $userWebsites = \MicroweberPackages\Modules\Panel\Models\Website::where('user_id', $userId)->count();
        if ($userWebsites >= $userFreeDemoWebsites) {
            $allowed = false;
        }

        return [
            'allowed'=>$allowed,
            'trialExpired'=>true,
            'activeSubscription'=>false
        ];

    }


    // User has active demo
    if ($demoStatus['active'] == true && $demoStatus['expired'] == false) {

        $allowed = true;
        $userFreeDemoWebsites = 1;
        $userWebsites = \MicroweberPackages\Modules\Panel\Models\Website::where('user_id', $userId)->count();
        if ($userWebsites >= $userFreeDemoWebsites) {
            $allowed = false;
        }

        return [
            'allowed'=>$allowed,
            'allowedWebsitesCount' => $userFreeDemoWebsites,
            'userWebsitesCount' => $userWebsites,
            'demoStatus' => $demoStatus,
            'activeSubscription' => $activeSubscription,
        ];
    }

    return [
        'allowed'=> true,
        'demoStatus' => $demoStatus,
        'activeSubscription' => $activeSubscription,
    ];

}

function get_user_websites()
{
    $websites = [];
    $userfolder = userfiles_path() . 'website-screenshots' . DS;

    $user = auth()->user();
    if ($user) {
        $getWebsites = \MicroweberPackages\Modules\Panel\Models\Website::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();
        if ($getWebsites) {
            $sites = $getWebsites->toArray();

           foreach ($sites as $site) {
               $site['screenshot'] = false;
               $selectedId = $site['id'];
               $fileOutput = $userfolder . $selectedId . '.png';

               // check if file is older than 24 hours
               if(is_file($fileOutput)) {
                   $site['screenshot'] = dir2url($fileOutput);
               }
               $websites[] = $site;
           }
        }
    }

    return $websites;

}

function get_website_free_subdomains()
{
    $freeDomains = get_option('website_free_sub_domains', 'panel');
    if (!empty($freeDomains)) {

        $freeDomains = explode(',', $freeDomains);
        $freeDomains = array_map('trim', $freeDomains);

        return $freeDomains;
    }

    return [];
}

event_bind('mw.front', function() {

    $requestAffiliate = request()->get('affiliate');
    if (!empty($requestAffiliate)) {
        app()->user_manager->session_set('affiliate_id', $requestAffiliate);
    }

});
