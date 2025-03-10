<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use LivewireUI\Modal\ModalComponent;
use MicroweberPackages\Billing\Models\SubscriptionPlan;
use MicroweberPackages\Billing\SubscriptionManager;

class UserSwapPlanModal extends ModalComponent
{

    public $planId;
    public $currentPlan = [];
    public $newPlan = [];
    public $alternativePlan = [];
    public $selectedPlanId = 0;

    public function selectPlanId($id)
    {
        $this->selectedPlanId = $id;
    }


    public function confirm()
    {
        $plan = SubscriptionPlan::where('id', $this->selectedPlanId)->first();

        if (!empty($plan)) {

            $subscriptionManager = new SubscriptionManager();
            $subscribe = $subscriptionManager->subscribeToPlan($plan->sku);

            if (strlen($subscribe->url) > 0) {
                return $this->redirect($subscribe->url);
            }

            if ($subscribe) {

                sleep(rand(3,6)); // wait for stripe to update the subscription

                $this->emit('refreshUserPlans');
                $this->emit('openModal', 'user-success-modal', [
                    'title' => 'Success',
                    'message' => 'Plan is switched successfully'
                ]);
                return;
            } else {
                $this->emit('openModal', 'user-error-modal', [
                    'title' => 'Error',
                    'message' => 'Something went wrong'
                ]);
                return;
            }
        }
    }

    public function mount()
    {
        $plan = SubscriptionPlan::where('id', $this->planId)->first();

        if (!empty($plan)) {

            $alternativePlan = SubscriptionPlan::where('id', $plan->alternative_annual_plan_id)->first();
            if (!empty($alternativePlan)) {
                $this->alternativePlan = $alternativePlan->toArray();
            }

            $this->newPlan = $plan->toArray();
            $this->selectedPlanId = $plan->id;
        }

        $activeSubscription = getUserActiveSubscriptionPlanBySKU(user_id(), 'hosting');
        if (!empty($activeSubscription)) {
            $this->currentPlan = $activeSubscription;
        }

    }

    public function render()
    {
        return view('panel::user.livewire.modals.swap-plan-modal');
    }
}
