<?php
namespace Modules\SaasPanel\Listeners;

use Illuminate\Support\Facades\Notification;

use Modules\SaasPanel\Models\AffiliateLog;
use MicroweberPackages\Option\Facades\Option;
use MicroweberPackages\User\Models\User;
use MicroweberPackages\User\Notifications\NewRegistration;
use MicroweberPackages\User\Notifications\NewRegistrationAdminNotification;

class AffiliateListener
{
    public function handle($event)
    {
        $getAffiliateId = app()->user_manager->session_get('affiliate_id');
        if ($getAffiliateId) {
            $newAffiliateLog = new AffiliateLog();
            $newAffiliateLog->affiliate_id = $getAffiliateId;
            $newAffiliateLog->user_id = $event->user->id;
            $newAffiliateLog->save();
        }

    }
}
