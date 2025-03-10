<?php
namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use Carbon\Carbon;
use MicroweberPackages\Modules\Panel\Http\Controllers\User\User;
use MicroweberPackages\Modules\Panel\UserDemo;

class UserPlans extends \Livewire\Component
{
    public $listeners = [
        'refreshUserPlans' => '$refresh',
    ];

    public $search = '';
    public $showMore = true;

    public function showMore()
    {
        $this->showMore = true;
    }

    public function render()
    {
        $user = auth()->user();
        $demoStatus = UserDemo::get($user->id);

        $plans = getSubscriptionPlans();
        $activeSubscription = getUserActiveSubscriptionPlanBySKU(user_id(), 'hosting');

        $toHide = [];
        $toHideCheck = [];
        foreach ($plans as $plan){
            if(checkUserIsSubscribedToPlanBySKU(user_id(), $plan['sku'])){
                $toHide = $toHideCheck;
                break;
            }
            $toHideCheck[] = $plan['sku'];
        }

        $plansFiltered = [];

        $i = 0;
        foreach ($plans as $plan) {

            $i++;

            $plan['stripped'] = ($i % 2) == 0 ? true : false;

            $plan['freeze'] = false;
            $plan['active'] = false;

            if (in_array($plan['sku'], $toHide)) {
                $plan['freeze'] = true;
            }

            if (checkUserIsSubscribedToPlanBySKU(user_id(), $plan['sku'])) {
                $plan['active'] = true;
            }

            $plan['display_yearly_price'] = 0;
            $plan['display_save_price'] = 0;

            $plansFiltered[] = $plan;

        }

        if ($this->showMore == false) {
            $plansFiltered = array_slice($plansFiltered, 0, 6);
        }

        if (request()->get('plansv2')) {


            return view('panel::user.livewire.plansv2', [
                'plans' => $plansFiltered,
                'demoStatus'=> $demoStatus,
                'activeSubscription' => $activeSubscription,
            ]);
        }

        return view('panel::user.livewire.plans', [
            'plans' => $plansFiltered,
            'demoStatus'=> $demoStatus,
            'activeSubscription' => $activeSubscription,
        ]);

    }
}
