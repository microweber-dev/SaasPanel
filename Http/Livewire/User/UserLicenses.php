<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use Carbon\Carbon;
use MicroweberPackages\Billing\Models\SubscriptionPlanGroup;
use MicroweberPackages\Modules\LicenseServer\Models\License;
use MicroweberPackages\Modules\Panel\Http\Controllers\User\User;
use MicroweberPackages\Modules\Panel\UserDemo;

class UserLicenses extends \Livewire\Component
{
    public $listeners = [
        'refreshUserLicenses' => '$refresh',
    ];

    public $search = '';

    public function render()
    {
        $user = auth()->user();

        $planGroup = SubscriptionPlanGroup::where('sku', 'license')->first();


        if ($planGroup && $planGroup->id) {
            $subscriptionPlanQuery = \MicroweberPackages\Billing\Models\SubscriptionPlan::query();
            $subscriptionPlanQuery->where('group_id', $planGroup->id);

            $subscriptionPlan = $subscriptionPlanQuery->get();

            $plans = $subscriptionPlan->toArray();
        } else {
            $plans = [];
        }


        $plansFiltered = [];

        $i = 0;
        foreach ($plans as $plan) {

            $i++;

            $plan['active'] = false;
            $plan['freeze'] = false;
            $plan['stripped'] = ($i % 2) == 0 ? true : false;

            $plan['display_yearly_price'] = 0;
            $plan['display_save_price'] = 0;

            $plansFiltered[] = $plan;

        }
        $myLicenses = [];
        if (class_exists(License::class)) {
            $myLicenses = License::where('user_id', $user->id)->get();
        }
        return view('panel::user.livewire.licenses', [
            'plans' => $plansFiltered,
            'myLicenses' => $myLicenses,
        ]);

    }
}
