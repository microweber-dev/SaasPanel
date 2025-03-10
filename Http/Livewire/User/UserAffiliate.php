<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;


use MicroweberPackages\Modules\Panel\Models\AffiliateLog;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\User\Models\User;

class UserAffiliate extends \Livewire\Component
{
    public function render()
    {
        $userId = user_id();
        $user = User::find($userId);

        
        $getAffiliateLog = AffiliateLog::where('affiliate_id', $userId)->paginate(10);


        $countAffiliatedPaidUsers = 0;
        $countAffiliatedUsersWebsites = 0;
        $getAffiliateFullLog = AffiliateLog::where('affiliate_id', $userId)->get();
        foreach ($getAffiliateFullLog as $affiliateLog) {
            $countAffiliatedUsersWebsites += Website::where('user_id', $affiliateLog->user_id)->count();
            $getAffiliatedUserSubscription = getUserActiveSubscriptionPlanBySKU($affiliateLog->user_id, 'hosting');
            if ($getAffiliatedUserSubscription) {
                $countAffiliatedPaidUsers++;
            }
        }

        $affiliateLink = '';
        if ($user) {
            $affiliateLink = site_url() .'?affiliate='. $userId;
        }

        return view('panel::user.livewire.user-affiliate', [
            'user' => $user,
            'affiliateLink' => $affiliateLink,
            'affiliateLog' => $getAffiliateLog,
            'affiliatedUsersWebsitesCount' => $countAffiliatedUsersWebsites,
            'affiliatedPaidUsersCount' => $countAffiliatedPaidUsers,
            'affiliateLogCount' => $getAffiliateLog->count(),
            'affiliateLogTodayCount' => AffiliateLog::where('affiliate_id', $userId)->whereDate('created_at', today())->count(),
            'paginate' => $getAffiliateLog->links()
        ]);

    }

}
