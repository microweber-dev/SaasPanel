<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Admin;

use LivewireUI\Modal\ModalComponent;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteServerPlan;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerPlan;
use MicroweberPackages\Modules\Panel\Server\ServerManager;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
use MicroweberPackages\User\Models\User;

class WebsiteChangeDomainModal extends ModalComponent
{
    public $websiteId;
    public $domainType = 'sub_domain';

    public $subDomain = '';
    public $subDomainName = '';
    public $customDomain = '';

    public $listeners = [
        'closeSuccessModal' => 'closeModal',
        'closeErrorModal' => 'closeModal',
        'websiteChangeDomain' => 'websiteChangeDomainExecute'
    ];

    public function confirm()
    {
        if ($this->domainType == 'sub_domain') {
            if (empty(trim($this->subDomainName))) {
                $this->emit('openModal', 'admin-error-modal', [
                    'emitAfterClose' => 'closeErrorModal',
                    'title' => 'Error',
                    'message' => 'Please enter a sub domain name'
                ]);
                return;
            }
            $this->subDomainName = strtolower(trim($this->subDomainName));
            $this->subDomainName = str_replace(' ', '', $this->subDomainName);


            $this->subDomain = strtolower(trim($this->subDomain));
            $findWebsite = Website::where('id', $this->websiteId)->first();
            if ($findWebsite) {
                $newDomain = $this->subDomainName . $this->subDomain;
                $changeDomain = $findWebsite->changeDomain($newDomain);
                if (isset($changeDomain['success'])) {
                    $this->emit('openModal', 'admin-success-modal', [
                        'emitAfterClose' => 'closeSuccessModal',
                        'title' => 'Success',
                        'message' => 'Sub domain changed successfully'
                    ]);
                    $this->emit('refreshWebsites');
                    return;
                }
            }
        }

        if ($this->domainType == 'custom') {
            if (empty(trim($this->customDomain))) {
                $this->emit('openModal', 'admin-error-modal', [
                    'emitAfterClose' => 'closeErrorModal',
                    'title' => 'Error',
                    'message' => 'Please enter a domain name'
                ]);
                return;
            }

            if (!mw()->format->is_fqdn($this->customDomain)) {
                $this->emit('openModal', 'admin-error-modal', [
                    'emitAfterClose' => 'closeErrorModal',
                    'title' => 'Error',
                    'message' => 'Please enter a valid domain name'
                ]);
                return;
            }

            $findWebsite = Website::where('id', $this->websiteId)->first();
            if ($findWebsite) {

                $this->customDomain = strtolower(trim($this->customDomain));
                $this->customDomain = str_replace(' ', '', $this->customDomain);

                $changeDomain = $findWebsite->changeDomain($this->customDomain);
                if (isset($changeDomain['success'])) {
                    $this->emit('openModal', 'admin-success-modal', [
                        'emitAfterClose' => 'closeSuccessModal',
                        'title' => 'Success',
                        'message' => 'Domain is changed successfully'
                    ]);
                    $this->emit('refreshWebsites');
                    return;
                } else {
                    $this->emit('openModal', 'user-error-modal', [
                        'title' => 'Error',
                        'message' => $changeDomain['error']
                    ]);
                    return;
                }
            }

        }
    }

    public function mount()
    {

        $findWebsite = Website::where('id', $this->websiteId)->first();
        if ($findWebsite) {
            $this->subDomain = $findWebsite->free_domain;
            $this->subDomainName = $findWebsite->free_domain_name;
            $this->domainType = $findWebsite->domain_type;
            $this->customDomain = $findWebsite->domain;
        }

        $this->freeDomains = get_website_free_subdomains();

        if (isset($this->freeDomains[0])) {
            $this->subDomain = $this->freeDomains[0];
        }
    }

    public function render()
    {
        return view('panel::admin.livewire.website-change-domain-modal');
    }
}
