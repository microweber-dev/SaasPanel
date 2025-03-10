<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Admin;

use LivewireUI\Modal\ModalComponent;
use MicroweberPackages\Modules\Panel\Server\ServerManager;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;

class NewServerModal extends ModalComponent
{
    public $type;
    public $name;
    public $provider = [];
    public $connectionMessage = false;

    public function save()
    {
        $settings = [];
        foreach ($this->provider as $settingKey=>$settingValue) {
            if ($settingKey == 'username' || $settingKey == 'password') {
                $settings[$settingKey] = encrypt($settingValue);
            } else {
                $settings[$settingKey] = $settingValue;
            }
        }

        $ws = new WebsiteServer();
        $ws->type = $this->type;
        $ws->name = $this->name;
        $ws->settings = $settings;
        $ws->save();

        session()->flash('success', 'This server is created.');

       return redirect(route('admin.panel.servers'));
    }

    public function updatedType($type)
    {
        $this->name = ucfirst($type) . ' Server';
    }

    public function testConnection()
    {
        if (!isset($this->provider['endpoint'])) {
            $this->addError('provider.endpoint', 'Endpoint missing');
            return;
        }

        if (!isset($this->provider['username'])) {
            $this->addError('provider.username', 'Username missing');
            return;
        }

        if (!isset($this->provider['password'])) {
            $this->addError('provider.password', 'Password missing');
            return;
        }

        $hm = new ServerManager();
        $hm->setProvider($this->type);
        $hm->setEndpoint($this->provider['endpoint']);
        $hm->setUsername($this->provider['username']);
        $hm->setPassword($this->provider['password']);

        $test = $hm->testConnection();

        $this->connectionMessage = [];

        if ($test) {
            $this->connectionMessage['success'] = 'Connected!';
        } else {
            $this->connectionMessage['error'] = 'Can\'t connect!';
        }

    }

    public function render()
    {
        return view('panel::admin.livewire.new-server-modal');
    }
}
