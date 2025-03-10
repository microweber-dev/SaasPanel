<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use Illuminate\Support\Facades\Notification;
use LivewireUI\Modal\ModalComponent;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteServerPlan;
use MicroweberPackages\Modules\Panel\Notifications\UserWebsiteTransferSecurityCodeNotification;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerPlan;
use MicroweberPackages\Modules\Panel\Server\ServerManager;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
use MicroweberPackages\User\Models\User;

class UserWebsiteTransferModal extends ModalComponent
{
    public $website;
    public $websiteId;
    public $domain = '';
    public $codeFromEmail = '';
    public $newOwnerEmail = '';
    public $emailConfirmationSent = false;

    public function mount()
    {
        $findWebsite = Website::where('id', $this->websiteId)->first();
        if ($findWebsite) {
            $this->website = $findWebsite->toArray();
            $this->domain = $findWebsite->name;
        }

    }

    public function sendEmailConfirmation()
    {
        $this->validate([
            'newOwnerEmail' => 'required|email',
        ]);
        $findNewOwner = User::where('email', $this->newOwnerEmail)->first();
        if (!$findNewOwner) {
            $this->addError('newOwnerEmail', 'User with this email does not exist');
            return;
        }

        $findWebsite = Website::where('id', $this->websiteId)->first();
        if (!$findWebsite) {
            $this->addError('newOwnerEmail', 'Website does not exist');
            return;
        }

        $findWebsite->security_transfer_code = str_random(32);
        $findWebsite->save();

        $notification = new UserWebsiteTransferSecurityCodeNotification([
            'security_transfer_code' => $findWebsite->security_transfer_code,
            'website_name' => $findWebsite->name,
            'website_domain' => $findWebsite->domain,
            'new_owner_email' => $this->newOwnerEmail,
            'first_name' => $findNewOwner->first_name,
            'last_name' => $findNewOwner->last_name,
        ]);

        $user = auth()->user();
        Notification::sendNow($user, $notification);

        $this->emailConfirmationSent = true;
    }

    public function transfer()
    {
        $findWebsite = Website::where('id', $this->websiteId)->first();
        if ($findWebsite) {
            if ($this->codeFromEmail == $findWebsite->security_transfer_code) {

                $findNewOwner = User::where('email', $this->newOwnerEmail)->first();
                if (!$findNewOwner) {
                    $this->addError('newOwnerEmail', 'User with this email does not exist');
                    return;
                }

                $transfer = $findWebsite->transferWebsite($findNewOwner->id);

                if (!$transfer) {
                    $this->addError('newOwnerEmail', 'Website transfer failed');
                    return;
                }

                $this->emit('refreshUserWebsites');
                $this->emit('openModal', 'user-success-modal', [
                    'title' => 'Success',
                    'message' => 'Website transfered successfully',
                ]);

            } else {
                $this->addError('codeFromEmail', 'Invalid code');
                return;
            }
        }
    }

    public function render()
    {
        return view('panel::user.livewire.modals.website-transfer-modal');
    }
}
