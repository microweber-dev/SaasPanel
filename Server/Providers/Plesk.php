<?php
namespace MicroweberPackages\Modules\Panel\Server\Providers;

use MicroweberPackages\Modules\Panel\Server\Providers\Structures\CustomerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerPlan;
use PleskXTest\Utility\PasswordProvider;

include_once realpath(__DIR__ . '/../../../') . '/vendor/autoload.php';

class Plesk extends BasicServerProvider
{
    public function createCustomerAccount(CustomerAccount $customerAccount) {

        try {
            $client = new \PleskX\Api\Client($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $username = md5($customerAccount->getEmail());
            if (!empty($customerAccount->username)) {
                $username = $customerAccount->username;
            }

            $createCustomer = $client->customer()->create([
                'cname' => 'Microweber',
                'pname' => $customerAccount->getFirstName() . ' ' . $customerAccount->getLastName(),
                'login' => $username,
                'passwd' => uniqid(time()),
                'email' => $customerAccount->email,
            ]);

            if ($createCustomer) {
                return $this->findCustomerAccountByEmail($customerAccount->email);
            }
        } catch (\Exception $e) {
            // dd($e);
        }

        return false;
    }

    public function changeServerAccountCustomer(ServerAccount $serverAccount, CustomerAccount $customerAccount) {

        try {
            $client = new \PleskX\Api\Client($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $changeWebspace = $client->webspace()->setProperties('name', $serverAccount->domain, [
                'owner-id' => $customerAccount->externalId,
            ]);

            if ($changeWebspace) {
                return true;
            }
        } catch (\Exception $e) {
            // dd($e);
        }

        return false;
    }

    public function changeServerAccountPlan(ServerAccount $serverAccount, ServerPlan $serverPlan) {

        try {
            $client = new \PleskX\Api\Client($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $changeWebspace = $client->webspace()->request( [
                'switch-subscription'=> [
                    'filter' => [
                        'name' => $serverAccount->getDomain(),
                    ],
                    'plan-guid' => $serverPlan->getExternalId(),
                ],
            ]);

           if ($changeWebspace) {
               return true;
           }

            return false;
        } catch (\Exception $e) {
             // error_log($e->getMessage());
        }
    }

    public function changeServerAccountDomain(ServerAccount $serverAccount, string $newDomain) {

        try {
            $client = new \PleskX\Api\Client($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $changeDomain = $client->webspace()->setProperties('name', $serverAccount->domain, [
                'name' => $newDomain,
            ]);

            if ($changeDomain) {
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

        return false;
    }

    public function secureServerAccountDomainWithSSL(ServerAccount $serverAccount)
    {
        try {
            $client = new PleskApiV2($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $params = [
                'params' => [
                    '--exec',
                    'letsencrypt',
                    'cli.php',
                    '-d',
                    $serverAccount->domain,
                    '-m',
                    'admin@microweber.com'
                ],
            ];

            $post = $client->request($params, 'POST');
            if (isset($post['code']) && $post['code'] == 1) {
                return true;
            }

        } catch (\Exception $e) {
            // dd($e);
        }

        return false;
    }

    public function suspendServerAccount(ServerAccount $serverAccount) {

        try {
            $client = new \PleskX\Api\Client($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $disable = $client->webspace()->disable('name', $serverAccount->domain);
            if ($disable) {
                return true;
            }

        } catch (\Exception $e) {
          // dd($e);
        }

        return false;
    }

    public function unsuspendServerAccount(ServerAccount $serverAccount) {

        try {
            $client = new \PleskX\Api\Client($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $enable = $client->webspace()->enable('name', $serverAccount->domain);
            if ($enable) {
                return true;
            }

        } catch (\Exception $e) {
            // dd($e);
        }

        return false;
    }

    public function deleteServerAccount(ServerAccount $serverAccount) {

        try {
            $client = new \PleskX\Api\Client($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $deleteWebspace = $client->webspace()->delete('name', $serverAccount->domain);
            if ($deleteWebspace) {
                return true;
            }
        } catch (\Exception $e) {
            if ($e->getMessage() == 'domain does not exist') {
                return true;
            }
        }

        return false;
    }

    public function createServerAccount(ServerAccount $serverAccount) {

        $client = new \PleskX\Api\Client($this->endpoint);
        $client->setCredentials($this->username, $this->password);

        $request = [
            'add' => [
                'gen_setup' => [
                    'name' => $serverAccount->domain,
                    'owner-id'=>$serverAccount->customerAccount->externalId,
                    'htype' => 'vrt_hst',
                    'status' => '0',
                    'ip_address' => [$this->ipAddress],
                ],
                'hosting' => [
                    'vrt_hst' => [
                        'property' => [
                            [
                                'name' => 'ftp_login',
                                'value' => mb_strtolower('ftpmw'.uniqid()),
                            ],
                            [
                                'name' => 'ftp_password',
                                'value' => md5(uniqid(rand(1111,9999)))
                            ],
                        ],
                        'ip_address' => $this->ipAddress,
                    ],
                ],

                'plan-name' => $serverAccount->serverPlan->name,
            ],
        ];

        $createWebspace = $client->webspace()->request($request);
        if ($createWebspace->status->__toString() == 'ok') {
            return true;
        }

        return false;

    }

    public function findCustomerAccountByEmail(string $email)
    {
        try {
            $client = new \PleskX\Api\Client($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $pleskCustomers = $client->customer()->getAll();
            foreach ($pleskCustomers as $pleskCustomer) {
                if ($pleskCustomer->email == $email) {

                    $customer = new CustomerAccount();
                    $customer->username = $pleskCustomer->login;
                    $customer->email = $pleskCustomer->email;
                    $customer->name = $pleskCustomer->personalName;
                    $customer->externalId = $pleskCustomer->id;
                    $customer->company = $pleskCustomer->company;
                    $customer->city = $pleskCustomer->city;
                    $customer->state = $pleskCustomer->state;
                    $customer->countryCode = $pleskCustomer->country;
                    $customer->phone = $pleskCustomer->phone;

                    return $customer;
                }
            }

        } catch (\Exception $e) {
            // Can't connect to Plesk
            return false;
        }

        return false;
    }

    public function getServerPlans()
    {
        $serverPlans = [];

        try {
            $client = new \PleskX\Api\Client($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $serverPlansPlesk = $client->servicePlan()->getAll();
            if (!empty($serverPlansPlesk)) {
                foreach ($serverPlansPlesk as $serverPlanPlesk) {

                    $serverPlan = new ServerPlan();
                    $serverPlan->setName($serverPlanPlesk->name);
                    $serverPlan->setExternalId($serverPlanPlesk->guid);

                    $serverPlans[] = $serverPlan;
                }
            }

        } catch (\Exception $e) {
           // Can't connect to Plesk
        }

        return $serverPlans;
    }

    public function testConnection()
    {
        try {
            $client = new \PleskX\Api\Client($this->endpoint);
            $client->setCredentials($this->username, $this->password);

            $locales = $client->locale()->get();
            if (!empty($locales)) {
                return true;
            }

        } catch (\Exception $e) {
            return false;
        }

        return false;
    }

}

class PleskApiV2 {

    public $endpoint;
    public $username;
    public $password;

    public function __construct($endpoint)
    {
        if (strpos($endpoint, 'http') === false) {
            $endpoint = 'https://' . $endpoint;
        }

        $this->endpoint = $endpoint;
    }

    public function setCredentials($username, $password)
    {
        $this->username = $username;
        $this->password = $password;
    }

    public function request($params, $type = 'GET')
    {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $this->endpoint . ':8443/api/v2/cli/extension/call');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        if ($type == 'POST') {
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        }

        curl_setopt($ch, CURLOPT_USERPWD, $this->username . ":" . $this->password);

        $headers = array();
        $headers[] = 'Accept: application/json';
        $headers[] = 'Content-Type: application/json';
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }

        curl_close($ch);

        return json_decode($result, true);
    }

}
