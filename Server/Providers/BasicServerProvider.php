<?php

namespace MicroweberPackages\Modules\Panel\Server\Providers;

use MicroweberPackages\Modules\Panel\Server\Providers\Interfaces\iServerProvider;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\CustomerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerPlan;

class BasicServerProvider implements iServerProvider
{
    /**
     * @var
     */
    public $endpoint;

    /**
     * @var
     */
    public $ipAddress;

    /**
     * @var
     */
    public $username;

    /**
     * @var
     */
    public $password;

    /**
     * @param $username
     * @return $this
     */
    public function setUsername($username)
    {
        $this->username = $username;
        return $this;
    }

    /**
     * @param $password
     * @return $this
     */
    public function setPassword($password)
    {
        $this->password = $password;
        return $this;
    }

    public function setEndpoint($endpoint)
    {
        $this->endpoint = $endpoint;
        return $this;
    }

    public function setIpAddress($ipAddress)
    {
        $this->ipAddress = $ipAddress;
        return $this;
    }

    public function getServerPlans()
    {

    }

    public function createCustomerAccount(CustomerAccount $customerAccount){

    }

    public function createServerAccount(ServerAccount $serverAccount)
    {

    }

    public function deleteServerAccount(ServerAccount $serverAccount) {

    }

    public function suspendServerAccount(ServerAccount $serverAccount) {

    }

    public function unsuspendServerAccount(ServerAccount $serverAccount) {

    }

    public function changeServerAccountCustomer(ServerAccount $serverAccount, CustomerAccount $customerAccount) {

    }

    public function changeServerAccountPlan(ServerAccount $serverAccount, ServerPlan $serverPlan) {

    }

    public function changeServerAccountDomain(ServerAccount $serverAccount, string $domain) {

    }

    public function getServerAccounts(ServerAccount $serverAccount) {

    }

    /**
     * @param string $email
     * @return void
     */
    public function findCustomerAccountByEmail(string $email)
    {

    }

    /**
     * @return void
     */
    public function testConnection()
    {

    }
}
