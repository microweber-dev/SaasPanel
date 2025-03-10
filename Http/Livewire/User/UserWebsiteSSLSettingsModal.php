<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use LivewireUI\Modal\ModalComponent;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\User\Models\User;
use Spatie\SslCertificate\SslCertificate;

class UserWebsiteSSLSettingsModal extends ModalComponent
{
    public $websiteId;
    public $sslStatus = 'checking';

    public $listeners = [
        'checkSSL'=> 'checkSSL',
        'closeSuccessModal' => 'closeModal',
        'closeErrorModal' => 'closeModal',
    ];

    public function runSslFix()
    {

        $action = new \MicroweberPackages\Modules\Panel\Actions\FixSSLForWebsite();

        $secureStatus =  $action->runSslFix($this->websiteId);
        if($secureStatus){
            $this->sslStatus = 'ok';
            return;
        }

//        $findWebsite = Website::where('id', $this->websiteId)->first();
//        if ($findWebsite) {
//
//            $findUser = User::where('id', $findWebsite->user_id)->first();
//
//            $findCustomerAccountByEmail = $findWebsite->server->serverManager()
//                ->findCustomerAccountByEmail($findUser->email);
//
//            $serverAccount = new ServerAccount();
//            $serverAccount->setCustomerAccount($findCustomerAccountByEmail);
//            $serverAccount->setDomain($findWebsite->domain);
//
//            $secureStatus = $findWebsite->server->serverManager()
//                ->secureServerAccountDomainWithSSL($serverAccount);
//            if ($secureStatus) {
//                $this->sslStatus = 'ok';
//                return;
//            }
//        }

        $this->emit('openModal', 'user-error-modal', [
            'title' => 'Error',
            'message' => 'Something went wrong. Please try again later.'
        ]);
    }

    public function checkSSL()
    {
        $findWebsite = Website::where('id', $this->websiteId)->first();


        if ($findWebsite) {
            $isOk = $this->checkSslByDomain($findWebsite->domain);
            if ($isOk) {
                $this->sslStatus = 'ok';
            } else {
                $this->sslStatus = 'error';
            }
        }
    }

    private function checkSslByDomain($domainName)
    {
        $timeoutInSeconds = 10;

        try {
            $certificate = SslCertificate::createForHostName($domainName, $timeoutInSeconds, true);
            if($certificate->isValid()){
                return true;
            }
        } catch (\Exception $e) {
            return false;
        }

        return false;


    }

    public function render()
    {
        return view('panel::user.livewire.modals.website-ssl-settings-modal');
    }
}
