<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use LivewireUI\Modal\ModalComponent;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteServerPlan;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerPlan;
use MicroweberPackages\Modules\Panel\Server\ServerManager;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
use MicroweberPackages\User\Models\User;

class UserWebsiteChangeDomainModal extends ModalComponent
{
    public $websiteId;
    public $domainType = 'free';

    public $freeDomain = '';
    public $freeDomainName = '';
    public $customDomain = '';

    public $confirm = false;

    public function confirm()
    {
        $this->confirm = true;
    }

    public function confirmChangeDomain()
    {
        if ($this->domainType == Website::DOMAIN_TYPE_FREE) {
            if (empty(trim($this->freeDomainName))) {
                $this->emit('openModal', 'user-error-modal', [
                    'title' => 'Error',
                    'message' => 'Please enter a sub domain name'
                ]);
                return;
            }

            $findWebsite = Website::where('id', $this->websiteId)->first();
            if ($findWebsite) {
                $this->freeDomainName = strtolower(trim($this->freeDomainName));
                $this->freeDomainName = str_replace(' ', '', $this->freeDomainName);



                $newDomain = $this->freeDomainName . $this->freeDomain;
                $changeDomain = $findWebsite->changeDomain($newDomain, Website::DOMAIN_TYPE_FREE, $this->freeDomain, $this->freeDomainName);
                if (isset($changeDomain['success'])) {
                    $this->emit('openModal', 'user-success-modal', [
                        'title' => 'Success',
                        'message' => 'Sub domain changed successfully'
                    ]);
                    $findWebsite->domain = $newDomain;
                    $findWebsite->save();
                    $this->emit('refreshUserWebsites');
                    return;
                }
            }
        }

        if ($this->domainType == Website::DOMAIN_TYPE_CUSTOM) {
            if (empty(trim($this->customDomain))) {
                $this->emit('openModal', 'user-error-modal', [
                    'title' => 'Error',
                    'message' => 'Please enter a domain name'
                ]);
                return;
            }

            if (!mw()->format->is_fqdn($this->customDomain)) {
                $this->emit('openModal', 'user-error-modal', [
                    'title' => 'Error',
                    'message' => 'Please enter a valid domain name'
                ]);
                return;
            }

            $findWebsite = Website::where('id', $this->websiteId)->first();
            if ($findWebsite) {
                $this->customDomain = strtolower(trim($this->customDomain));
                $this->customDomain = str_replace(' ', '', $this->customDomain);
                $this->customDomain = str_replace('..', '', $this->customDomain);

                $changeDomain = $findWebsite->changeDomain($this->customDomain, Website::DOMAIN_TYPE_CUSTOM, '', '');

                if (isset($changeDomain['success'])) {
                    $this->emit('openModal', 'user-success-modal', [
                        'title' => 'Success',
                        'message' => 'Domain is changed successfully'
                    ]);
                    $findWebsite->domain = $this->customDomain;
                    $findWebsite->domain_type = Website::DOMAIN_TYPE_CUSTOM;
                    $findWebsite->save();

                    $this->emit('refreshUserWebsites');
                    return;
                } else {
                    $this->emit('openModal', 'user-error-modal', [
                        'title' => 'Error',
                        'message' => $changeDomain['error']
                    ]);
                    $this->emit('refreshUserWebsites');
                    return;
                }
            }

        }
    }

    public function mount()
    {

        $this->freeDomains = get_website_free_subdomains();

        $findWebsite = Website::where('id', $this->websiteId)->first();
        if ($findWebsite) {
            $this->domainType = $findWebsite->domain_type;
            $this->customDomain = $findWebsite->domain;
            $this->freeDomain = $findWebsite->free_domain;
            $this->freeDomainName = $findWebsite->free_domain_name;
        }

        if (isset($this->freeDomains[0])) {
            if (empty($this->freeDomain)) {
                $this->freeDomain = $this->freeDomains[0];
            }
        }
    }

    public function render()
    {
        return view('panel::user.livewire.modals.website-change-domain-modal');
    }
}
