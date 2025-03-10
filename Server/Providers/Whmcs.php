<?php

namespace MicroweberPackages\Modules\Panel\Server\Providers;

use MicroweberPackages\Modules\Panel\Server\Providers\Structures\CustomerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerPlan;

class Whmcs extends BasicServerProvider
{

    public function testConnection()
    {
        $request = $this->__makeRequest('GetProducts');
        if (isset($request['result']) && $request['result'] == 'success') {
            return true;
        }

        return false;
    }

    public function createCustomerAccount(CustomerAccount $customerAccount){

        $addClient = $this->__makeRequest('AddClient', [
            'firstname' => $customerAccount->getFirstName(),
            'lastname' => $customerAccount->getLastName(),
            'email' => $customerAccount->getEmail(),
            'address1' => $customerAccount->getAddress(),
            'city' => $customerAccount->getCity(),
            'state' => $customerAccount->getState(),
            'postcode' => $customerAccount->getZip(),
            'country' => $customerAccount->getCountryCode(),
            'phonenumber' => $customerAccount->getPhone(),
            'password2' => $customerAccount->getPassword(),
            'clientip' => $customerAccount->getIp()
        ]);

        if (isset($addClient['status']) && $addClient['status'] == 'success') {
            $customerAccount->setExternalId($addClient['clientid']);
            return $customerAccount;
        }

        return false;
    }

    public function findCustomerAccountByEmail(string $email)
    {
        $search = $this->__makeRequest('GetClients', [
            'search' => $email
        ]);

        if (isset($search['clients']['client'][0])) {
            $clientDetails = $search['clients']['client'][0];
            if ($clientDetails['email'] == $email) {

                $customerAccount = new CustomerAccount();
                $customerAccount->setExternalId($clientDetails['id']);
                $customerAccount->setFirstName($clientDetails['firstname']);
                $customerAccount->setLastName($clientDetails['lastname']);
                $customerAccount->setCompanyName($clientDetails['companyname']);
                $customerAccount->setEmail($clientDetails['email']);
                $customerAccount->setStatus($clientDetails['status']);

                return $customerAccount;
            }
        }

        return false;
    }

    public function getServerPlans()
    {
        $response = $this->__makeRequest('GetProducts');
        $serverPlans = [];
        if (isset($response['products']['product'])) {
            foreach ($response['products']['product'] as $product) {

                if ($product['type'] !== 'hostingaccount') {
                    continue;
                }

                $serverPlan = new ServerPlan();
                $serverPlan->name = $product['name'];
                $serverPlan->description = $product['description'];
                $serverPlan->externalId = $product['pid'];

                $serverPlans[] = $serverPlan;
            }
        }

        return $serverPlans;
    }

    public function createServerAccount(ServerAccount $serverAccount)
    {
        $order = [
            'clientid' => $serverAccount->getCustomerAccount()->getExternalId(),
            'paymentmethod' => 'mailin',
            'pid'=> $serverAccount->getServerPlan()->getExternalId(),
            'domain' => $serverAccount->getDomain(),
            'configoptions' => base64_encode(serialize($serverAccount->getOptions()))

        ];

        $response = $this->__makeRequest('AddOrder', $order);
        if (isset($response['result']) && $response['result'] == 'success') {
            $this->__makeRequest('AcceptOrder', [
                'orderid' => $response['orderid'],
                'registrar' => 'enom',
                'autosetup' => true,
                'sendemail' => true,
                'ipaddress' => user_ip()
            ]);
            return true;
        }

        return false;
    }

    private function __makeRequest($action, $params = [])
    {
        $query = array(
            'action' => $action,
            'username' => $this->username,
            'password' => $this->password,
            'responsetype' => 'json',
        );
        if (!empty($params)) {
            $query = array_merge($query, $params);
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->endpoint . '/includes/api.php');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,
            http_build_query(
                $query
            )
        );

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);

    }
}
