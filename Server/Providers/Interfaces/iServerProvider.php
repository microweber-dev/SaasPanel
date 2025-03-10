<?php

namespace MicroweberPackages\Modules\Panel\Server\Providers\Interfaces;

use MicroweberPackages\Modules\Panel\Server\Providers\Structures\CustomerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerPlan;

interface iServerProvider
{
    public function testConnection();

    public function createCustomerAccount(CustomerAccount $customerAccount);

    public function deleteServerAccount(ServerAccount $serverAccount);

    public function createServerAccount(ServerAccount $serverAccount);

    public function suspendServerAccount(ServerAccount $serverAccount);

    public function unsuspendServerAccount(ServerAccount $serverAccount);

    public function changeServerAccountCustomer(ServerAccount $serverAccount, CustomerAccount $customerAccount);

    public function changeServerAccountPlan(ServerAccount $serverAccount, ServerPlan $serverPlan);

    public function changeServerAccountDomain(ServerAccount $serverAccount, string $domain);

    public function getServerAccounts(ServerAccount $serverAccount);

    public function getServerPlans();

    public function findCustomerAccountByEmail(string $email);

}
