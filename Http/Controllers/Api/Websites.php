<?php
namespace MicroweberPackages\Modules\Panel\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use MicroweberPackages\Modules\Panel\Http\Controllers\User\User;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteLoginToken;
use Illuminate\Support\Facades\RateLimiter;
use MicroweberPackages\Modules\Panel\UserDemo;


class Websites extends Controller
{
    public function websiteInfo()
    {
        $domain = request()->get('domain', false);
        if (empty(trim($domain))) {
            return ['error'=>true, 'message'=>'Domain is not valid.'];
        }

        $findWebsite = Website::where('domain', $domain)->first();
        if ($findWebsite) {
            $showAdsBar = true;
            $activeSubscription = getUserActiveSubscriptionPlanBySKU($findWebsite->user_id, 'hosting');
            if ($activeSubscription) {
                $showAdsBar = false;
            } else {
                $userDemo = UserDemo::get($findWebsite->user_id);
                if ($userDemo['active'] && !$userDemo['expired']) {
                    $showAdsBar = false;
                }
            }

            $appendScriptsAdminPanel = get_option('inject_script_user_website_admin_panel', 'panel');
            $appendScriptsLiveEdit = get_option('inject_script_user_website_live_edit', 'panel');
            $appendScriptsFrontend = get_option('inject_script_user_website_frontend', 'panel');
            $appendScriptsFrontendLogged = get_option('inject_script_user_website_frontend_logged', 'panel');
            $appendScriptsExternalAdsFrontend = get_option('inject_script_external_ads_user_website_frontend', 'panel');

            return [
                'success'=>true,
                'activeSubscription'=>$activeSubscription,
                'showAdsBar'=>$showAdsBar,
                'domain'=>$findWebsite->domain,
                'appendScriptsAdminPanel'=>$appendScriptsAdminPanel,
                'appendScriptsLiveEdit'=>$appendScriptsLiveEdit,
                'appendScriptsFrontend'=>$appendScriptsFrontend,
                'appendScriptsFrontendLogged'=>$appendScriptsFrontendLogged,
                'appendScriptsExternalAdsFrontend'=>$appendScriptsExternalAdsFrontend,
            ];
        }
    }

    public function verifyLoginToken()
    {
        $token = request()->get('token', false);
        $domain = request()->get('domain', false);

        if (empty($token)) {
            return ['error'=>true, 'message'=>'Token is not valid.'];
        }
        if (empty($domain)) {
            return ['error'=>true, 'message'=>'Domain is not valid.'];
        }

        $executed = RateLimiter::attempt(
            'login-with-token:'.$token.'-'.$domain,
            3, // Max attempts
            function() use($token, $domain) {

                $check = WebsiteLoginToken::where('token', $token)->where('domain', $domain)->first();

                if (empty($check)) {
                    return ['error'=>true, 'message'=>'Domain and token is not valid.'];
                }

                // Delete all tokens
                WebsiteLoginToken::where('domain', $domain)->delete();

                return[
                    'success'=>true,
                    'token'=>$token,
                    'domain'=>$domain,
                    'user'=>[
                        'first_name'=>$check->first_name,
                        'last_name'=>$check->last_name,
                        'email'=>$check->email
                    ]
                ];
            }
        );

        if ($executed) {
            return $executed;
        }

        return redirect(site_url());
    }

    public function validatePasswordPreview()
    {
        $password = request()->post('password', false);
        $domain = request()->post('domain', false);


        if (!empty($password) && !empty($domain)) {
            $findWebsite = Website::where('domain', $domain)->first();
            if ($findWebsite) {
                if ($findWebsite->password_preview == $password) {
                    return ['success'=>true];
                }
            }
        }

        return [
            'error'=>true,
            'message'=>'Password is not valid.',
            'domain'=>$domain
        ];
    }
}
