<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Admin;

use Livewire\Component;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\User\Models\User;
use Livewire\WithPagination;

class Websites extends Component
{
    use WithPagination;

    public $selectAll = false;
    public $selectedIds = [];

    public $listeners = [
        'refreshWebsites' => '$refresh',
        'loginAsAdminExecute' => 'loginAsAdminExecute',
        'bulkClearCacheExecute' => 'bulkClearCacheExecute',
        'bulkSuspendExecute' => 'bulkSuspendExecute',
        'bulkUnsuspendExecute' => 'bulkUnsuspendExecute',
        'bulkTerminateExecute' => 'bulkTerminateExecute',
    ];

    public $search = '';
    public $queryString = ['search'];

    public function searchAttribute($value)
    {
        $this->search = $value;
        $this->gotoPage(1);
    }

    public function selectAll()
    {
        if ($this->selectAll) {
            $this->selectAll = false;
            $this->selectedIds = [];
        } else {
            $this->selectAll = true;
        }

        if ($this->selectAll) {
            $websitesQuery =Website::doesntHave('serverAccountPrepared')->orderBy('id', 'desc');


            if (!empty($this->search)) {
                $websitesQuery->where('domain', 'like', '%' . $this->search . '%');
                $websitesQuery->orWhere('name', 'like', '%' . $this->search . '%');
            }
            $this->selectedIds = $websitesQuery->pluck('id')->toArray();



        }

    }

    public function render()
    {
        $websitesQuery = Website::query();
        $websitesQuery->doesntHave('serverAccountPrepared');

        if (!empty($this->search)) {
            $websitesQuery->where('domain', 'like', '%' . $this->search . '%');
            $websitesQuery->orWhere('name', 'like', '%' . $this->search . '%');
        }

        $websitesQuery->orderBy('id', 'desc');

        $websites = $websitesQuery->paginate(1000);

        return view('panel::admin.livewire.websites', [
            'websites' => $websites
        ]);
    }

    public function websiteLoginAsAdmin($websiteId)
    {
        $this->emit('openModal', 'admin-ask-for-password', [
            'action' => 'loginAsAdminExecute',
            'data'=>['websiteId' => $websiteId]
        ]);
    }
    public function websiteUnMarkForTermination($websiteId)
    {

        $websitesQuery = Website::query();
        $websitesQuery->where('id', $websiteId);
        $websitesQuery->update(['is_for_termination' => 0]);
    }

    public function websiteMarkForTermination($websiteId)
    {
        $websitesQuery = Website::query();
        $websitesQuery->where('id', $websiteId);
        $websitesQuery->update(['is_for_termination' => 1]);

    }

    public function websiteUnsuspend($websiteId)
    {
        $this->emit('openModal', 'panel::admin-website-unsuspend', [
            'websiteId'=> $websiteId
        ]);
    }

    public function websiteSuspend($websiteId)
    {
        $this->emit('openModal', 'panel::admin-website-suspend', [
            'websiteId'=> $websiteId
        ]);
    }

    public function websiteChangeDomain($websiteId)
    {
        $this->emit('openModal', 'panel::admin-website-change-domain', [
            'websiteId'=> $websiteId
        ]);
    }

    public function bulkClearCache()
    {
        $this->emit('openModal', 'admin-ask-for-password', [
            'action' => 'bulkClearCacheExecute'
        ]);
    }

    public function bulkClearCacheExecute()
    {
        if (!empty($this->selectedIds)) {
            foreach ($this->selectedIds as $selectedId) {
                $findWebsite = Website::where('id', $selectedId)->with('server')->first();
                if ($findWebsite) {
                    $findWebsite->clearDomainCache();
                }
            }
        }
    }

    public function bulkSuspend()
    {
        $this->emit('openModal', 'admin-ask-for-password', [
            'action' => 'bulkSuspendExecute'
        ]);
    }

    public function bulkSuspendExecute()
    {
        if (!empty($this->selectedIds)) {

            foreach ($this->selectedIds as $selectedId) {

                $findWebsite = Website::where('id', $selectedId)->with('server')->first();
                if ($findWebsite) {
                    $findUser = User::where('id', $findWebsite->user_id)->first();

                    $findCustomerAccountByEmail = $findWebsite->server->serverManager()->findCustomerAccountByEmail($findUser->email);

                    $serverAccount = new ServerAccount();
                    $serverAccount->setCustomerAccount($findCustomerAccountByEmail);
                    $serverAccount->setDomain($findWebsite->domain);

                    $findWebsite->server->serverManager()->suspendServerAccount($serverAccount);
                }
            }
        }
    }

    public function bulkUnsuspend()
    {
        $this->emit('openModal', 'admin-ask-for-password', [
            'action' => 'bulkUnsuspendExecute'
        ]);
    }

    public function bulkUnsuspendExecute()
    {
        if (!empty($this->selectedIds)) {

            foreach ($this->selectedIds as $selectedId) {

                $findWebsite = Website::where('id', $selectedId)->with('server')->first();
                if ($findWebsite) {
                    $findUser = User::where('id', $findWebsite->user_id)->first();

                    $findCustomerAccountByEmail = $findWebsite->server->serverManager()->findCustomerAccountByEmail($findUser->email);

                    $serverAccount = new ServerAccount();
                    $serverAccount->setCustomerAccount($findCustomerAccountByEmail);
                    $serverAccount->setDomain($findWebsite->domain);

                    $findWebsite->server->serverManager()->unsuspendServerAccount($serverAccount);
                }
            }
        }
    }

    public function bulkChangePackage()
    {
        $this->emit('openModal', 'panel::admin-website-change-package', [
           'websiteIds'=>$this->selectedIds
        ]);
    }

    public function bulkTerminate()
    {
        $this->emit('openModal', 'admin-ask-for-password', [
            'action' => 'bulkTerminateExecute'
        ]);
    }

    public function bulkTerminateExecute()
    {
        if (!empty($this->selectedIds)) {

            $terminated = 0;

            foreach ($this->selectedIds as $selectedId) {

                $findWebsite = Website::where('id', $selectedId)->first();
                if ($findWebsite) {
                    if ($findWebsite->terminate()) {
                        $terminated++;
                    }
                }
            }

            $this->emit('openModal', 'admin-success-modal', [
                'emitAfterClose'=> 'closeSuccessModal',
                'title' => 'Success',
                'message' => $terminated . ' websites have been terminated!'
            ]);
        }
    }

    public function loginAsAdminExecute($eventData)
    {
        $websiteId = (int) $eventData['websiteId'];

        $user = auth()->user();
        if ($user->is_admin == false) {
            return;
        }

        $findWebsite = Website::where('id', $websiteId)->first();
        if ($findWebsite) {
            $loginWithTokenUrl = $findWebsite->getLoginWithTokenUrl();
            if (empty($loginWithTokenUrl)) {
                session()->flash('error', 'Can\'t get login token.');
                return redirect(route('admin.panel.websites'));
            }

            $this->dispatchBrowserEvent('redirectOnNewTab', $loginWithTokenUrl);
        }
    }
}
