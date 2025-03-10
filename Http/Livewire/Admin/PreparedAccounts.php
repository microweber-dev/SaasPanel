<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Admin;

use Livewire\Component;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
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
