<?php

namespace MicroweberPackages\Modules\Panel\Actions;

use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\User\Models\User;
class FixSSLForWebsite
{

    public function runSslFix($websiteId)
    {



        $findWebsite = Website::where('id', $websiteId)->first();

        if ($findWebsite) {

            $findUser = User::where('id', $findWebsite->user_id)->first();

            $findCustomerAccountByEmail = $findWebsite->server->serverManager()
                ->findCustomerAccountByEmail($findUser->email);

            $serverAccount = new ServerAccount();
            $serverAccount->setCustomerAccount($findCustomerAccountByEmail);
            $serverAccount->setDomain($findWebsite->domain);

            $secureStatus = $findWebsite->server->serverManager()
                ->secureServerAccountDomainWithSSL($serverAccount);

            if ($secureStatus) {
                return true;
            }

        }
    }
}