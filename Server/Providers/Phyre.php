<?php

namespace MicroweberPackages\Modules\Panel\Server\Providers;

use MicroweberPackages\Modules\Panel\Server\Providers\Structures\CustomerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerPlan;

class Phyre extends BasicServerProvider
{
    public function changeServerAccountCustomer(ServerAccount $serverAccount, CustomerAccount $customerAccount) {

        try {
            $client = new PhyreApi($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $hostingSubscriptionId = 0;
            $getHostingSubscriptions = $client->request('hosting-subscriptions');
            if (isset($getHostingSubscriptions['data']['hostingSubscriptions'])) {
                foreach ($getHostingSubscriptions['data']['hostingSubscriptions'] as $hostingSubscription) {
                    if ($hostingSubscription['domain'] == $serverAccount->domain) {
                        $hostingSubscriptionId = $hostingSubscription['id'];
                    }
                }
            }

            if ($hostingSubscriptionId == 0) {
                return false;
            }

            $changeHostingSubscriptionCustomer = $client->request('hosting-subscriptions/' . $hostingSubscriptionId, [
                'customer_id' => $customerAccount->externalId,
            ], 'PUT');

            if (isset($changeHostingSubscriptionCustomer['status'])
                && $changeHostingSubscriptionCustomer['status'] == 'ok') {
                return true;
            }
        } catch (\Exception $e) {
            // Can't connect to Phyre
        }

        return false;
    }

    public function createCustomerAccount(CustomerAccount $customerAccount) {

        try {
            $client = new PhyreApi($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $createCustomer = $client->request('customers', [
                'name' => $customerAccount->getFirstName() . ' ' . $customerAccount->getLastName(),
                'email' => $customerAccount->email,
            ], 'POST');

            if (isset($createCustomer['data']['customer'])) {
                return $this->findCustomerAccountByEmail($customerAccount->email);
            }
        } catch (\Exception $e) {
            // dd($e);
        }

        return false;
    }
    public function findCustomerAccountByEmail(string $email)
    {
        try {
            $client = new PhyreApi($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $phyreCustomers = $client->request('customers');

            if (isset($phyreCustomers['data']['customers'])) {
                foreach ($phyreCustomers['data']['customers'] as $phyreCustomer) {
                    if ($phyreCustomer['email'] == $email) {

                        $customer = new CustomerAccount();
                        $customer->username = $phyreCustomer['username'];
                        $customer->email = $phyreCustomer['email'];
                        $customer->name = $phyreCustomer['name'];
                        $customer->externalId = $phyreCustomer['id'];
                        $customer->phone = $phyreCustomer['phone'];

                        return $customer;
                    }
                }
            }

        } catch (\Exception $e) {
            // Can't connect to Plesk
            return false;
        }

        return false;
    }

    public function createServerAccount(ServerAccount $serverAccount) {

        $client = new PhyreApi($this->endpoint);
        $client->setCredentials($this->username, $this->password);

        $request = [
            'customer_id' => $serverAccount->customerAccount->externalId,
            'hosting_plan_id' => $serverAccount->serverPlan->externalId,
            'domain' => $serverAccount->domain,
        ];

        $createHostingSubscription = $client->request('hosting-subscriptions', $request, 'POST');
        if (isset($createHostingSubscription['status']) && $createHostingSubscription['status'] == 'ok') {
            return true;
        }

        return false;

    }

    public function deleteServerAccount(ServerAccount $serverAccount) {

        try {
            $client = new PhyreApi($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $hostingSubscriptionId = 0;
            $getHostingSubscriptions = $client->request('customers/'.$serverAccount->customerAccount->externalId.'/hosting-subscriptions',[]);
            if (isset($getHostingSubscriptions['data']['hostingSubscriptions'])) {
                foreach ($getHostingSubscriptions['data']['hostingSubscriptions'] as $hostingSubscription) {
                    if ($hostingSubscription['domain'] == $serverAccount->domain) {
                        $hostingSubscriptionId = $hostingSubscription['id'];
                    }
                }
            }

            if ($hostingSubscriptionId == 0) {
                return false;
            }

            $deleteHostingSubscriptions = $client->request('hosting-subscriptions/'.$hostingSubscriptionId,[], 'DELETE');
            if ($deleteHostingSubscriptions) {
                return true;
            }

        } catch (\Exception $e) {
            return false;
        }

        return false;
    }

    public function getServerPlans()
    {
        $serverPlans = [];

        try {
            $phyreApi = new PhyreApi($this->endpoint);
            $phyreApi->setCredentials($this->username, $this->password);
            $getHostingPlans = $phyreApi->request('hosting-plans');

            if (isset($getHostingPlans['data']['hostingPlans'])) {
                foreach ($getHostingPlans['data']['hostingPlans'] as $hostingPlan) {
                    $serverPlan = new ServerPlan();
                    $serverPlan->setName($hostingPlan['name']);
                    $serverPlan->setExternalId($hostingPlan['id']);

                    $serverPlans[] = $serverPlan;
                }
            }

        } catch (\Exception $e) {
            // Can't connect to Plesk
        }

        return $serverPlans;
    }

    public function changeServerAccountDomain(ServerAccount $serverAccount, string $newDomain) {

        try {

            $client = new PhyreApi($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $domainId = 0;
            $getDomains = $client->request('domains?domain='.$serverAccount->domain);
            if (isset($getDomains['data']['domains'])) {
                foreach ($getDomains['data']['domains'] as $domainData) {
                    if ($domainData['domain'] == $serverAccount->domain) {
                        $domainId = $domainData['id'];
                    }
                }
            }

            if ($domainId == 0) {
                return [
                    'error' => 'Domain not found',
                ];
            }

            $changeDomain = $client->request('domains/' . $domainId, [
                'domain' => $newDomain,
            ], 'PUT');

            if (isset($changeDomain['status']) && $changeDomain['status'] == 'ok') {
                return [
                    'success' => true
                ];
            }

        } catch (\Exception $e) {
            return [
                'error' => $e->getMessage(),
                'error_code'=> $e->getCode(),
            ];
        }

        return [
            'error' => 'Unknown error',
        ];
    }

    public function secureServerAccountDomainWithSSL(ServerAccount $serverAccount)
    {
        try {
            $client = new PhyreApi($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $post = $client->request('letsencrypt/secure', [
                'domain' => $serverAccount->domain,
                'email' => 'admin@microweber.com'
            ], 'POST');

            if (isset($post['success'])) {
                return true;
            }

        } catch (\Exception $e) {
            // dd($e);
        }

        return false;
    }

    public function suspendServerAccount(ServerAccount $serverAccount) {

        try {
            $client = new PhyreApi($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $hostingSubscriptionId = 0;
            $getHostingSubscriptions = $client->request('customers/'.$serverAccount->customerAccount->externalId.'/hosting-subscriptions',[]);
            if (isset($getHostingSubscriptions['data']['hostingSubscriptions'])) {
                foreach ($getHostingSubscriptions['data']['hostingSubscriptions'] as $hostingSubscription) {
                    if ($hostingSubscription['domain'] == $serverAccount->domain) {
                        $hostingSubscriptionId = $hostingSubscription['id'];
                    }
                }
            }

            if ($hostingSubscriptionId == 0) {
                return false;
            }

            $suspendHostingSubscriptions = $client->request('hosting-subscriptions/'.$hostingSubscriptionId.'/suspend',[], 'POST');
            if ($suspendHostingSubscriptions) {
                return true;
            }

        } catch (\Exception $e) {
            return false;
        }

        return false;
    }

    public function testConnection()
    {
        try {
            $phyreApi = new PhyreApi($this->endpoint);
            $phyreApi->setCredentials($this->username, $this->password);
            $getHostingPlans = $phyreApi->request('hosting-plans');

            if (isset($getHostingPlans['data']['hostingPlans'])) {
                return true;
            }

        } catch (\Exception $e) {
            return false;
        }

        return false;
    }
}



class PhyreApi {

    public $endpoint;
    public $username;
    public $password;

    public function __construct($endpoint)
    {
//        if (strpos($endpoint, 'http') === false) {
//            $endpoint = 'https://' . $endpoint;
//        }

        $this->endpoint = $endpoint;
    }

    public function setCredentials($username, $password)
    {
        $this->username = $username;
        $this->password = $password;
    }

    public function request($resource = 'health', $params =[], $type = 'GET')
    {
        $ch = curl_init();

        if (!str_contains($this->endpoint, 'https://')) {
            $this->endpoint = 'https://' . $this->endpoint;
        }

        curl_setopt($ch, CURLOPT_URL, $this->endpoint . ':8443/api/' .$resource);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        if ($type == 'POST') {
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        } elseif ($type == 'DELETE') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        } elseif ($type == 'PUT') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        }

        $headers = array();
        $headers[] = 'Accept: application/json';
        $headers[] = 'Content-Type: application/json';

        $headers[] = 'X-Api-Key: ' . $this->username;
        $headers[] = 'X-Api-Secret: ' . $this->password;

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }

        curl_close($ch);

        return json_decode($result, true);
    }

}
