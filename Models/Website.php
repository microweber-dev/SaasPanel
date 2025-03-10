<?php

namespace MicroweberPackages\Modules\Panel\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Notification;
use MicroweberPackages\Modules\Panel\Notifications\UserWebsiteSuspendedNotification;
use MicroweberPackages\Modules\Panel\Notifications\UserWebsiteTerminatedNotification;
use MicroweberPackages\Modules\Panel\Notifications\UserWebsiteUnsuspendedNotification;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\CustomerAccount;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\Notification\Models\NotificationMailLog;
use MicroweberPackages\User\Models\User;

class Website extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_BUILDING = 'building';
    public const STATUS_SUSPENDED = 'suspended';
    public const STATUS_TERMINATED = 'terminated';
    public const STATUS_DELETED = 'deleted';
    public const STATUS_PENDING = 'pending';
    public const STATUS_ERROR = 'error';

    public const DOMAIN_TYPE_FREE = 'free_domain';
    public const DOMAIN_TYPE_CUSTOM = 'custom';

    public $fillable = [
        'name',
        'screenshot',
        'domain',
        'domain_type',
        'free_domain',
        'free_domain_name',
        'website_template_id',
        'is_template_installed',
        'user_id',
        'type',
        'is_hidden',
        'status',
    ];

    public function serverAccountPrepared()
    {
        return $this->hasOne(WebsiteServerAccountPrepared::class);
    }

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function getUsernameAttribute()
    {
        return user_name($this->user_id);
    }

    public function server()
    {
        return $this->hasOne(WebsiteServer::class, 'id', 'website_server_id');
    }

    public function template()
    {
        return $this->hasOne(WebsiteTemplate::class, 'id', 'website_template_id');
    }

    public function templateName()
    {
        $name = '';

        if ($this->website_template_id) {
            $exists = $this->template()->first();
            if($exists) {
                $name = $exists->name;
            }
        }

        return $name;
    }

    public function checkAuthorization()
    {
        $allowToTerminate = false;
        $user = auth()->user();

        if ($user && $user->id == $this->user_id) {
            $allowToTerminate = true;
        }

        if ($user && $user->is_admin) {
            $allowToTerminate = true;
        }

        return $allowToTerminate;
    }

    public function generateLoginToken()
    {
        $auth = $this->checkAuthorization();
        if (!$auth) {
            return false;
        }
        $user = auth()->user();
        $token = uniqid(rand(1111,9999)).md5(rand(1111,9999). time().rand(1111,9999));
        $generateToken = new \MicroweberPackages\Modules\Panel\Models\WebsiteLoginToken();
        $generateToken->website_id = $this->id;
        $generateToken->user_id = $user->id;
        $generateToken->domain = $this->domain;
        $generateToken->token = $token;
        $generateToken->save();

        return $token;
    }

    public function getLoginWithTokenUrl($redirectUrl = false)
    {
        $auth = $this->checkAuthorization();
        if (!$auth) {
            return false;
        }

        $user = auth()->user();

        $generateToken = new \MicroweberPackages\Modules\Panel\Models\WebsiteLoginToken();
        $generateToken->website_id = $this->id;
        $generateToken->user_id = $user->id;
        $generateToken->domain = $this->domain;
        $generateToken->token = uniqid(rand(1111,9999)).md5(rand(1111,9999). time().rand(1111,9999));
        $generateToken->first_name = $user->first_name;
        $generateToken->last_name = $user->last_name;
        $generateToken->email = $user->email;
        $generateToken->save();

        $liveEditUrl = 'https://'.$this->domain.'/admin/live-edit';

        if (!$this->is_template_installed) {
            $findTemplate = \MicroweberPackages\Modules\Panel\Models\WebsiteTemplate::where('id', $this->website_template_id)->first();
            if ($findTemplate) {
                $liveEditUrl = 'https://'.$this->domain.'/setup-wizard?install_template='.$findTemplate->target_dir;
            }
            $this->is_template_installed = 1;
            $this->save();
        }

        if ($redirectUrl) {
            $liveEditUrl = $redirectUrl;
        }

        $redirectUrl = 'https://'.$this->domain.'/login-with-token?sync_admin_details=1&domain='.$this->domain.'&token='.$generateToken->token.'&redirect='.$liveEditUrl;

        return $redirectUrl;
    }

    public function terminate()
    {
        $auth = $this->checkAuthorization();
        if (!$auth) {
            return false;
        }

        $findUser = User::where('id', $this->user_id)->first();
        if (!$findUser) {
            return false;
        }
        if (!$findUser->email) {
            return false;
        }

        if ($this->server) {
            try {
                $findCustomerAccountByEmail = $this->server->serverManager()
                    ->findCustomerAccountByEmail($findUser->email);

                $serverAccount = new ServerAccount();

                if ($findCustomerAccountByEmail) {
                    $serverAccount->setCustomerAccount($findCustomerAccountByEmail);
                }
                $serverAccount->setDomain($this->domain);

                $deleted = $this->server->serverManager()
                    ->deleteServerAccount($serverAccount);
            } catch (\Exception $e) {
//            return false;
            }
        }


        $this->delete();

        //   $this->status = self::STATUS_TERMINATED;
        //   $this->save();

        $mailLogNotification = new UserWebsiteTerminatedNotification([
            'website_name' => $this->domain.' ('.$this->name.')',
            'first_name' => $findUser->first_name,
            'last_name' => $findUser->last_name,
        ]);
        Notification::sendNow($findUser, $mailLogNotification);

        $mailLog = new NotificationMailLog();
        $mailLog->type = 'UserWebsiteTerminatedNotification';
        $mailLog->notifiable_type = 'user';
        $mailLog->notifiable_id = $findUser->id;
        $mailLog->html = $mailLogNotification->toMail($findUser)
            ->render();
        $mailLog->save();

        return true;
    }

    public function unsuspend()
    {
        $auth = $this->checkAuthorization();
        if (!$auth) {
            return false;
        }

        $findUser = User::where('id', $this->user_id)->first();
        if (!$findUser) {
            return false;
        }
        if (!$findUser->email) {
            return false;
        }
        $findCustomerAccountByEmail = $this->server->serverManager()->findCustomerAccountByEmail($findUser->email);

        $serverAccount = new ServerAccount();
        $serverAccount->setCustomerAccount($findCustomerAccountByEmail);
        $serverAccount->setDomain($this->domain);

        $unsuspended = $this->server->serverManager()->unsuspendServerAccount($serverAccount);

        if ($unsuspended) {
            $this->status = self::STATUS_ACTIVE;
            $this->save();

            Notification::sendNow($findUser, new UserWebsiteUnsuspendedNotification([
                'website_name' => $this->domain . ' (' . $this->name . ')',
                'first_name' => $findUser->first_name,
                'last_name' => $findUser->last_name,
            ]));

            return true;
        }

        return false;
    }

    public function suspend()
    {
        if ($this->status == self::STATUS_SUSPENDED) {
            return false;
        }

        $auth = $this->checkAuthorization();
        if (!$auth) {
            return false;
        }

        $findUser = User::where('id', $this->user_id)->first();
        if (!$findUser) {
            return false;
        }
        if (!$findUser->email) {
            return false;
        }
        $findCustomerAccountByEmail = $this->server->serverManager()->findCustomerAccountByEmail($findUser->email);

        $serverAccount = new ServerAccount();
        $serverAccount->setCustomerAccount($findCustomerAccountByEmail);
        $serverAccount->setDomain($this->domain);

        $suspended = $this->server->serverManager()->suspendServerAccount($serverAccount);

        if ($suspended) {
            $this->status = self::STATUS_SUSPENDED;
            $this->save();

            $mailLogNotification = new UserWebsiteSuspendedNotification([
                'website_name' => $this->domain . ' (' . $this->name . ')',
                'first_name' => $findUser->first_name,
                'last_name' => $findUser->last_name,
            ]);

            Notification::sendNow($findUser, $mailLogNotification);

            $mailLog = new NotificationMailLog();
            $mailLog->type = 'UserWebsiteSuspendedNotification';
            $mailLog->notifiable_type = 'user';
            $mailLog->notifiable_id = $findUser->id;
            $mailLog->html = $mailLogNotification->toMail($findUser)->render();
            $mailLog->save();

            return true;
        }

        return false;
    }

    /**
     * @param $newDomain
     * @param $domainType
     * @param $freeDomain
     * @param $freeDomainName
     * @return bool
     */
    public function changeDomain($newDomain, $domainType = '', $freeDomain = '', $freeDomainName = '')
    {
        $auth = $this->checkAuthorization();
        if (!$auth) {
            return [
                'error' => 'You are not authorized to change domain',
                'error_code' => 'not_authorized',
            ];
        }

        if ($domainType == self::DOMAIN_TYPE_FREE) {
            $freeDomains = get_website_free_subdomains();
            if (!in_array($freeDomain, $freeDomains)) {
                return [
                    'error' => 'Invalid free domain',
                    'error_code' => 'invalid_free_domain',
                ];
            }
        }

        $findUser = User::where('id', $this->user_id)->first();

        $checkDomainAvailability = Website::where('domain', $newDomain)->first();
        if (!empty($checkDomainAvailability)) {
            return [
                'error' => 'Domain is not available',
                'error_code' => 'domain_not_available',
            ];
        }

        // clear cache before change domain
        $this->clearDomainCache();

        $findCustomerAccountByEmail = $this->server->serverManager()->findCustomerAccountByEmail($findUser->email);

        $serverAccount = new ServerAccount();
        $serverAccount->setCustomerAccount($findCustomerAccountByEmail);
        $serverAccount->setDomain($this->domain);

        $changeDomain = $this->server->serverManager()->changeServerAccountDomain($serverAccount, $newDomain);
        if (isset($changeDomain['success'])) {

            if ($domainType == self::DOMAIN_TYPE_CUSTOM) {
                $this->server->serverManager()->secureServerAccountDomainWithSSL($serverAccount);
            }

            $this->domain = $newDomain;
            $this->domain_type = $domainType;

            if (!empty($freeDomain)) {
                $this->free_domain = $freeDomain;
            }
            if (!empty($freeDomainName)) {
                $this->free_domain_name = $freeDomainName;
            }

            $this->save();

            return [
                'success' => 'Domain changed successfully',
                'success_code' => 'domain_changed',
            ];

        } else {
            return [
                'error' => $changeDomain['error'],
                'error_code' => $changeDomain['error_code'],
            ];
        }
    }


    public function screenshot()
    {
        $selectedId = $this->id;
        $userfolder = userfiles_path() . 'website-screenshots' . DS;
        $fileOutput = $userfolder . $selectedId . '.png';
        if(is_file($fileOutput)){
            return dir2url($fileOutput);
        }

        return false;


    }
    public function clearDomainCache()
    {

        $domain = Website::where('domain', $this->domain)->first();
        $generateToken = ($domain->generateLoginToken());
        $clearCacheUrl = 'https://' . $this->domain . '/saas-clearcache?&token=' . $generateToken;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $clearCacheUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 1000);
        curl_setopt($ch, CURLOPT_TIMEOUT_MS, 2000);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $data = curl_exec($ch);
        $curl_errno = curl_errno($ch);
        curl_close($ch);

        if ($curl_errno > 0) {
            //echo "cURL Error ($curl_errno): $curl_error\n";
        } else {
            //echo "Data received: $data\n";
        }

        return;
    }

    public function transferWebsite($newUserId)
    {
        $findNewUserOwner = \MicroweberPackages\User\Models\User::where('id', $newUserId)->first();
        if (!$findNewUserOwner) {
            return [
                'error' => 'No user found',
                'error_code' => 'no_user_found',
            ];
        }

        $findWebsiteServer = WebsiteServer::where('id', $this->website_server_id)->first();
        if ($findWebsiteServer == null) {
            return [
                'error' => 'No default website server found, please set one in the panel settings'
            ];
        }

        $serverCustomerAccount = $findWebsiteServer->serverManager()->findCustomerAccountByEmail($findNewUserOwner->email);
        if (!$serverCustomerAccount) {

            $customer = new CustomerAccount();
            $customer->setEmail($findNewUserOwner->email);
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
            $customer->setFirstName($findNewUserOwner->first_name);
            $customer->setLastName($findNewUserOwner->last_name);
            $customer->setUsername($findNewUserOwner->username);

            $createCustomerAccountStatus = $findWebsiteServer->serverManager()->createCustomerAccount($customer);
            if (!$createCustomerAccountStatus) {
                return [
                    'error' => 'Cannot create customer account'
                ];
            }

            $serverCustomerAccount = $createCustomerAccountStatus;
        }

        $serverAccount = new ServerAccount();
        $serverAccount->domain = $this->domain;
        $changed = $findWebsiteServer->serverManager()->changeServerAccountCustomer($serverAccount, $serverCustomerAccount);

        if ($changed) {
            $this->security_transfer_code = null;
            $this->user_id = $findNewUserOwner->id;
            $this->updated_at = Carbon::now();
            $this->save();

            return [
                'success' => 'Website transferred successfully'
            ];
        }
    }
}
