<?php
namespace MicroweberPackages\Modules\Panel\Server\Providers\Structures;

class ServerAccount {

    use Traits\HasGetAndSet;

    public $name;
    public $domain;
    public $externalId;
    public $options = [];

    /**
     * @var CustomerAccount
     */
    public $customerAccount;

    /**
     * @var ServerPlan
     */
    public $serverPlan;

    public function setCustomerAccount(CustomerAccount $customerAccount)
    {
        $this->customerAccount = $customerAccount;
    }

    public function setServerPlan(ServerPlan $serverPlan)
    {
        $this->serverPlan = $serverPlan;
    }
}
