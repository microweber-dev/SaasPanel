<?php
namespace MicroweberPackages\Modules\Panel\Server\Providers\Structures;

class CustomerAccount {

    use Traits\HasGetAndSet;

    public $username;
    public $firstName;
    public $lastName;

    public $email;
    public $password;
    public $phone;
    public $ip;

    public $company;
    public $city;
    public $address;
    public $state;
    public $zip;
    public $country;
    public $countryCode;

    public $status;

    public $externalId;


}
