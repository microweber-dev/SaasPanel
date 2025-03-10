<?php

namespace MicroweberPackages\Modules\Panel;

use Carbon\Carbon;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteServerAccount;
use MicroweberPackages\Modules\Panel\Models\WebsiteServerPlan;
use MicroweberPackages\Modules\Panel\Models\WebsiteTemplate;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\CustomerAccount;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerPlan;
use MicroweberPackages\User\Models\User;
use PhpOffice\PhpSpreadsheet\Calculation\Web;

class WebsiteBuilder
{
    public $userId = 0;
    public $templateId = 0;
    public $name;

    public function setUserId($id)
    {
        $this->userId = $id;
    }

    public function setTemplateId($id)
    {
        $this->templateId = $id;
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function build() {

        $defaultWebsiteServerId = get_option('default_website_server_id', 'panel');
        $findWebsiteServer = WebsiteServer::where('id', $defaultWebsiteServerId)->first();
        if ($findWebsiteServer == null) {
            return [
                'error' => 'No default website server found, please set one in the panel settings'
            ];
        }

        $findUser = User::where('id', $this->userId)->first();
        if (!$findUser) {
            return [
                'error' => 'No user found'
            ];
        }


        $freeDomain = '.microweber.net';

        $freeDomains = get_website_free_subdomains();
        if($freeDomains and is_array($freeDomains) and isset($freeDomains[0])){
            $freeDomain = $freeDomains[0];
        }



        if (empty(trim($findUser->email))) {
            $findUser->email = "members+" . $findUser->id . "@".$freeDomain;
        }

        $findCustomerAccountByEmail = $findWebsiteServer->serverManager()->findCustomerAccountByEmail($findUser->email);
        if (!$findCustomerAccountByEmail) {

            $customer = new CustomerAccount();
            $customer->setEmail($findUser->email);
            $customer->setIp($findUser->last_login_ip);
            $customer->setFirstName('Microweber');
            $customer->setLastName('Client');
            $customer->setAddress('No address');
            $customer->setCity('No city');
            $customer->setState('No state');
            $customer->setZip('No zip');
            $customer->setPhone('0000000000');
            $customer->setCountryCode('BG');
            $customer->setPassword(encrypt(md5(time().rand(111,999))));

            $createCustomerAccountStatus = $findWebsiteServer->serverManager()->createCustomerAccount($customer);
            if (!$createCustomerAccountStatus) {
                return [
                    'error' => 'Cannot create customer account'
                ];
            }

            $findCustomerAccountByEmail = $createCustomerAccountStatus;
        }

        $defaultWebsiteServerPlanId = get_option('default_website_server_plan_id', 'panel');
        $findWebsiteServerPlan = WebsiteServerPlan::where('id', $defaultWebsiteServerPlanId)->where('website_server_id', $findWebsiteServer->id)->first();
        if ($findWebsiteServerPlan == null) {
            return [
                'error' => 'No default website server plan found, please set one in the panel settings'
            ];
        }

        $serverPlan = new ServerPlan();
        $serverPlan->setExternalId($findWebsiteServerPlan->external_id);
        $serverPlan->setName($findWebsiteServerPlan->name);
        $serverPlan->setDescription($findWebsiteServerPlan->description);

        $domain = $this->name . $freeDomain;
        $checkDomainIfExists = Website::where('domain', $domain)->first();
        if ($checkDomainIfExists) {
            $domain = $this->name . '-' . time() . $freeDomain;
        }

        if ($this->templateId > 0) {
            $findWebsiteTemplate = WebsiteTemplate::where('id', $this->templateId)->first();
            if (!$findWebsiteTemplate) {
                return [
                    'error' => 'No website template found'
                ];
            }
        }

        $serverAccount = new ServerAccount();
        $serverAccount->setCustomerAccount($findCustomerAccountByEmail);
        $serverAccount->setServerPlan($serverPlan);
        $serverAccount->setDomain($domain);

        if (isset($findWebsiteTemplate)) {
            $serverAccount->setOptions([
                $findWebsiteTemplate->whmcs_product_option_config_id => $findWebsiteTemplate->whmcs_product_option_id
            ]);
        }

        $createCustomerAccountStatus = $findWebsiteServer->serverManager()->createServerAccount($serverAccount);
        if (!$createCustomerAccountStatus) {
            return [
                'error' => 'Cannot create server account'
            ];
        }

        $website = new Website();
        $website->user_id = $this->userId;
        $website->website_server_id = $findWebsiteServer->id;
        $website->domain = $domain;
        $website->domain_type = Website::DOMAIN_TYPE_FREE;
        $website->free_domain_name = $this->name;
        $website->free_domain = $freeDomain;
        $website->name = $this->name;
        $website->save();

        $serverAccount = new WebsiteServerAccount();
        $serverAccount->website_id = $website->id;
        $serverAccount->website_template_id = $this->templateId;
        $serverAccount->website_server_id = $findWebsiteServer->id;
        $serverAccount->user_id = $this->userId;
        $serverAccount->domain = $domain;
        $serverAccount->save();

        return [
            'success' => 'Website created',
            'domain'=> $domain,
            'website_link'=> 'https://' . $domain,
            'website_edit_link'=> route('user.websites.edit', $website->id),
            'website_id'=> $website->id,
            'website_server_id'=> $website->website_server_id,
        ];

    }
}
