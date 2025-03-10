<?php

namespace Modules\SaasPanel\Http\Livewire\Admin;

use Livewire\Component;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Models\WebsiteServer;
use Modules\SaasPanel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\User\Models\User;

class PreparedAccounts extends Websites
{

    public function render()
    {
        $websitesQuery = Website::query();
        $websitesQuery->has('serverAccountPrepared');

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

}
