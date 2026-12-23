<?php
namespace Modules\SaasPanel\Server\Providers\Structures;

class ServerPlan {

    use Traits\HasGetAndSet;

    public $name;
    public $description;
    public $externalId;

}
