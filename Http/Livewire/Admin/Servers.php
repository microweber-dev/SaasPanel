<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Admin;

use Livewire\Component;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;

class Servers extends Component
{
    public $servers = [];

    public $listeners = [
        'deleteServerExecute' => 'deleteServerExecute',
    ];

    public function render()
    {
        $this->servers = WebsiteServer::all();

        return view('panel::admin.livewire.servers');
    }

    public function deleteServer($serverId)
    {
        $this->emit('openModal', 'admin-ask-for-password', [
            'action' => 'deleteServerExecute',
            'data'=>['serverId' => $serverId]
        ]);
    }

    public function deleteServerExecute($dataEvent)
    {
        if (isset($dataEvent['serverId'])) {
            $id = (int)$dataEvent['serverId'];
            $findWebsiteServer = WebsiteServer::where('id', $id)->first();

            if ($findWebsiteServer) {
                $countWebsites = Website::where('website_server_id', $findWebsiteServer->id)->count();
                if ($countWebsites > 0) {
                    session()->flash('error', 'This server can\'t be deleted cause is related with ' . $countWebsites . ' websites.');
                    return redirect()->to(route('admin.panel.servers'));
                }
                session()->flash('success', 'This server is deleted.');
                $findWebsiteServer->delete();
                return redirect()->to(route('admin.panel.servers'));
            }
        }
    }
}
