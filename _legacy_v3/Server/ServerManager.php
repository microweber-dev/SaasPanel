<?php

namespace Modules\SaasPanel\Server;

use Modules\SaasPanel\Server\Providers\Cpanel;
use Modules\SaasPanel\Server\Providers\Phyre;
use Modules\SaasPanel\Server\Providers\Plesk;
use Modules\SaasPanel\Server\Providers\Whmcs;

/**
 * Class HostingManager
 * @property Plesk|Whmcs|Cpanel $provider
 */
class ServerManager
{
    /**
     * @var
     */
    public $provider;

    /**
     * @param $provider
     * @return $this
     * @throws \Exception
     */
    public function setProvider($provider)
    {
        if ($provider == 'phyre') {
            $this->provider = new Phyre();
            return $this;
        }

        if ($provider == 'plesk') {
            $this->provider = new Plesk();
            return $this;
        }

        if ($provider == 'whmcs') {
            $this->provider = new Whmcs();
            return $this;
        }

        if ($provider == 'cpanel') {
            $this->provider = new Cpanel();
            return $this;
        }

        throw new \Exception('Provider not supported');
    }

    /**
     * @param $method
     * @param $args
     * @return mixed
     */
    public function __call($method, $args)
    {
        return $this->provider->{$method}(...$args);
    }
}
