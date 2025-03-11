<?php

namespace Modules\SaasPanel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\SaasPanel\Server\ServerManager;

class WebsiteServer extends Model
{
    public $fillable = [
        'name',
        'type',
        'settings',
    ];

    public $casts = [
        'settings'=>'json'
    ];

    /**
     * @return ServerManager
     * @throws \Exception
     */
    public function serverManager()
    {
        $server = new ServerManager();
        $server->setProvider($this->type);
        $server->setIpAddress($this->settings['ipAddress']);
        $server->setEndpoint($this->settings['endpoint']);
        $server->setUsername(decrypt($this->settings['username']));
        $server->setPassword(decrypt($this->settings['password']));

        return $server;
    }

    public function delete()
    {
        $countWebsites = Website::where('website_server_id', $this->id)->count();
        if ($countWebsites > 0) {
            throw new \Exception('You can not delete server with websites');
        }

        parent::delete();
    }

    public function getIpAddressAttribute()
    {
        if (isset($this->settings['ipAddress'])) {
            return $this->settings['ipAddress'];
        }
        return null;
    }
}
