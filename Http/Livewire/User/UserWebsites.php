<?php
namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use Carbon\Carbon;
use MicroweberPackages\Modules\Panel\Http\Controllers\User\User;
use MicroweberPackages\Modules\Panel\UserDemo;
use function Laravel\Prompts\error;

class UserWebsites extends \Livewire\Component
{
    public $listeners = [
        'refreshUserWebsites' => '$refresh',
    ];

    public $templateId = 0;
    public $search = '';

    public function mount()
    {
        $this->templateId = request()->get('templateId', false);
    }

    public function unpublishWebsite($websiteId)
    {
        $user = auth()->user();
        $findWebsite = \MicroweberPackages\Modules\Panel\Models\Website::where('user_id', $user->id)
            ->where('id', $websiteId)
            ->first();
        if ($findWebsite) {
            $findWebsite->is_published = 0;
            $findWebsite->save();
        }
    }

    public function publishWebsite($websiteId)
    {
        $user = auth()->user();
        $findWebsite = \MicroweberPackages\Modules\Panel\Models\Website::where('user_id', $user->id)
            ->where('id', $websiteId)
            ->first();
        if ($findWebsite) {
            $findWebsite->is_published = 1;
            $findWebsite->save();
        }
    }

    public function render()
    {
        if (function_exists('getUserActiveSubscriptionPlanBySKU') == false) {
            echo 'Please install the billing module to use this feature.';
            exit;
        }

        $user = auth()->user();
        $demoStatus = UserDemo::get($user->id);
        $activeSubscription = getUserActiveSubscriptionPlanBySKU(user_id(), 'hosting');

        $getWebsites = \MicroweberPackages\Modules\Panel\Models\Website::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        return view('panel::user.livewire.websites', [
            'websites' => $getWebsites,
            'demoStatus' => $demoStatus,
            'activeSubscription' => $activeSubscription,
        ]);

    }
}
