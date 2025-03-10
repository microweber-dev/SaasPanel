<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use LivewireUI\Modal\ModalComponent;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteServerPlan;
use MicroweberPackages\Modules\Panel\Notifications\UserDemoExpiredNotification;
use MicroweberPackages\Modules\Panel\Notifications\UserWebsiteCreatedNotification;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerPlan;
use MicroweberPackages\Modules\Panel\Server\ServerManager;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
use MicroweberPackages\Modules\Panel\UserDemo;
use MicroweberPackages\Notification\Models\NotificationMailLog;
use MicroweberPackages\User\Models\User;
use MicroweberPackages\Utils\Mail\MailSender;

class UserWebsiteCreateModal extends ModalComponent
{
    public $name = '';
    public $templateId = 0;
    public $websiteId = 0;
    public $view = 'panel::user.livewire.modals.website-create-modal';
    public $editLink = '';
    public $success = false;

    public function build()
    {
        $userId = auth()->id();
        $user = auth()->user();
        $email = $user->email;

        $this->name = trim($this->name);
        //remove dots and special chars

        if (function_exists('transliterator_transliterate')) {
            $this->name = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $this->name);
        }
        $this->name = preg_replace("/[^a-zA-Z0-9]+/", "-", $this->name);

        $this->validate([
            'name' => 'required|min:3|max:255',
        ]);

        $checkName = Website::where('name', $this->name)->where('user_id', $userId)->count();
        if ($checkName > 0) {
            $this->addError('name', 'Website with this name already exists');
            return;
        }


        $canCreate = user_can_create_new_website();
        if ($canCreate['allowed'] == false) {
            return [
                'error' => $canCreate['message']
            ];
        }

        $preparedWebsiteTransfer = new \MicroweberPackages\Modules\Panel\PreparedWebsiteTransfer();
        $preparedWebsiteTransfer->setUserId($userId);
        $preparedWebsiteTransfer->setTemplateId($this->templateId);
        $preparedWebsiteTransfer->setName($this->name);
        $preparedWebsiteTransfer->setEmail($email);
        $transferStatus = $preparedWebsiteTransfer->startTransfer();

        if (isset($transferStatus['success']) && $transferStatus['success']) {
            $buildStatus = $transferStatus;
        } else {
            // Make new fresh account if there is no prepared
            $createWebsite = new \MicroweberPackages\Modules\Panel\WebsiteBuilder();
            $createWebsite->setTemplateId($this->templateId);
            $createWebsite->setName($this->name);
            $createWebsite->setUserId($userId);
            $buildStatus = $createWebsite->build();
        }

        if (isset($buildStatus['error'])) {
            $this->emit('openModal', 'user-error-modal', [
                'title' => 'Error',
                'message' => $buildStatus['error']
            ]);
            return;
        }


        if (isset($buildStatus['website_edit_link'])) {

            $notification = new UserWebsiteCreatedNotification([
                'website_edit_link' => $buildStatus['website_edit_link'],
                'website_name' => $this->name,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
            ]);

            Notification::sendNow($user, $notification);

            $mailLog = new NotificationMailLog();
            $mailLog->type = 'UserWebsiteCreatedNotification';
            $mailLog->notifiable_type = 'user';
            $mailLog->notifiable_id = $userId;
            $mailLog->html = $notification->toMail($user)->render();
            $mailLog->save();

            // Activate demo
            UserDemo::activate(user_id());

            $this->editLink = $buildStatus['website_edit_link'];
            $this->templateId = $this->templateId;
            $this->success = true;

            sleep(10);
        }

        $this->emit('refreshUserWebsites');

    }

    public function mount()
    {
        $canCreate = user_can_create_new_website();
        if ($canCreate['allowed'] == false) {
            if (isset($canCreate['trialExpired']) && $canCreate['trialExpired']) {
                $this->view = 'panel::user.livewire.modals.website-trial-expired-modal';
            } else {
                $this->view = 'panel::user.livewire.modals.website-plan-limit-modal';
            }
        }

    }

    public function render()
    {
        return view($this->view);
    }
}
