<?php

namespace MicroweberPackages\Modules\Panel;

use Carbon\Carbon;
use MicroweberPackages\Modules\Panel\Http\Controllers\User\User;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
use MicroweberPackages\Modules\Panel\Models\WebsiteServerAccountPrepared;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\CustomerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;

class PreparedWebsiteTransfer
{

    public $userId = 0;
    public $email = '';
    public $templateId = 0;
    public $name;

    public function setUserId($id)
    {
        $this->userId = $id;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setTemplateId($id)
    {
        $this->templateId = $id;
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function startTransfer()
    {
        $findPreparedServerAccount = WebsiteServerAccountPrepared::orderBy('id', 'asc')->where('status', 'success')->first();
        if ($findPreparedServerAccount) {

            $defaultWebsiteServerId = get_option('default_website_server_id', 'panel');
            $findWebsiteServer = WebsiteServer::where('id', $defaultWebsiteServerId)->first();
            if ($findWebsiteServer == null) {
                return [
                    'error' => 'No default website server found, please set one in the panel settings'
                ];
            }

            $serverCustomerAccount = $findWebsiteServer->serverManager()->findCustomerAccountByEmail($this->email);
            if (!$serverCustomerAccount) {

                $customer = new CustomerAccount();
                $customer->setEmail($this->email);
                $customer->setIp(user_ip());
                $customer->setFirstName('Microweber');
                $customer->setLastName('Client');
                $customer->setAddress('No address');
                $customer->setCity('No city');
                $customer->setState('No state');
                $customer->setZip('No zip');
                $customer->setPhone('0000000000');
                $customer->setCountryCode('BG');
                $customer->setPassword(encrypt(md5(time().rand(111,999))));

                $findUser = \MicroweberPackages\User\Models\User::where('id', $this->userId)->first();
                if ($findUser) {
                    $customer->setFirstName($findUser->first_name);
                    $customer->setLastName($findUser->last_name);
                    $customer->setUsername($findUser->username);
                }

                $createCustomerAccountStatus = $findWebsiteServer->serverManager()->createCustomerAccount($customer);
                if (!$createCustomerAccountStatus) {
                    return [
                        'error' => 'Cannot create customer account'
                    ];
                }

                $serverCustomerAccount = $createCustomerAccountStatus;
            }

            $serverAccount = new ServerAccount();
            $serverAccount->domain = $findPreparedServerAccount->domain;

            $changed = $findWebsiteServer->serverManager()->changeServerAccountCustomer($serverAccount, $serverCustomerAccount);
            if (empty($changed)) {
                $findWebsite = Website::where('id', $findPreparedServerAccount->website_id)->first();
                $findWebsite->delete();
                $findPreparedServerAccount->delete();
                return false;
            }

            if ($changed) {
                $findWebsite = Website::where('id', $findPreparedServerAccount->website_id)->first();
                $findWebsite->is_hidden = 0;
                $findWebsite->user_id = $this->userId;
                $findWebsite->website_template_id = $this->templateId;
                $findWebsite->website_server_id = $findWebsiteServer->id;
                $findWebsite->created_at = Carbon::now();
                $findWebsite->updated_at = Carbon::now();
                $findWebsite->name = $this->name;
                $findWebsite->save();

                $findPreparedServerAccount->delete();

                return [
                    'success' => 'Website created',
                    'domain' => $findWebsite->domain,
                    'website_link' => 'https://' . $findWebsite->domain,
                    'website_edit_link'=> route('user.websites.edit', $findWebsite->id),
                    'website_id' => $findWebsite->id
                ];
            }
        }

        return false;
    }
}
