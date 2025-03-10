<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use LivewireUI\Modal\ModalComponent;
use MicroweberPackages\Modules\Panel\Models\Website;

class UserWebsiteSetupWithAiAssistant extends ModalComponent
{

    public $websiteId;
    public $websiteName = '';
    public $websiteDescription = '';
    public $websiteLanguage = 'en_US';
    public $remoteData = [];
    public $remoteDataDeployed = [];
    public $startPoolingStatus = false;
    public $projectIdHash = false;
    public $jobStatus = false;
    public $findWebsiteId = false;
    public $isDeployStarted = false;
    public $contentAddMode = 'add_content';
    public $createWholeWebsiteMode = false;


    public function createWebsite()
    {
        $websiteId = $this->websiteId;
        $user = auth()->user();
        if ($user) {
            $findWebsite = Website::where('id', $websiteId)
                ->where('user_id', $user->id)
                ->first();

            if ($findWebsite) {
                $this->findWebsiteId = $findWebsite->id;
                if (!$findWebsite->website_template_id) {
                    return redirect(route('user.websites.templates') . '?websiteId=' . $findWebsite->id);
                }


                $data = [];
                $data['name'] = $this->websiteName;
                $data['description'] = $this->websiteDescription;
                $data['language'] = $this->websiteLanguage;

                if($this->createWholeWebsiteMode) {
                    $this->contentAddMode = 'replace_content';
                    $data['options']['about_us'] = 1;
                    $data['options']['services'] = 1;
                    $data['options']['contact_us'] = 1;
                    $data['options']['testimonials'] = 1;
                    $data['options']['faq'] = 1;
                }
                $data['selectedLayoutSets'] = 'default';


                $url = 'https://assistant.microweberapi.com/create-website';

                $response = null;
                $error = null;

                try {

                    $guzzle = new \GuzzleHttp\Client();
                    $response = $guzzle->post($url, [
                        'headers' => array(
                            'Content-Type' => 'application/json',
                            'Accept' => 'application/json'
                        ),
                        // "Accept":"application/json"
                        'json' => $data,
                    ]);


                    $response = @json_decode($response->getBody()->getContents(), true);


                } catch (\Exception $e) {
                    $error = $e->getMessage();
                    // $response = $e->getMessage();
                }

                if ($response
                    and isset($response['success'])
                    and $response['success'] == true
                    and isset($response['data'])
                    and isset($response['data']['projectIdHash'])
                    and isset($response['data']['jobId'])

                ) {

                    $this->remoteData = $response['data'];
                    $this->startPoolingStatus = true;
                    $this->projectIdHash = $response['data']['projectIdHash'];
                    $this->jobStatus = 'started';

                }


            }

        }


    }

    public function deployToWebsite()
    {
        if($this->isDeployStarted){
            return;
        }
        $this->isDeployStarted = true;
        $websiteId = $this->findWebsiteId;

        if (!$websiteId) {
            return;
        }

        $findWebsite = Website::where('id', $websiteId)
            ->first();

        if (!$findWebsite) {
            return;
        }


        //    $loginWithTokenUrl = $findWebsite->getLoginWithTokenUrl();
        $loginWithToken = $findWebsite->generateLoginToken();

        $url = 'https://assistant.microweberapi.com/deploy-page-to-website';
        $data = [];
        $data['projectIdHash'] = $this->projectIdHash;
        $data['jobId'] = $this->remoteData['jobId'];
        $data['username'] = 'login-with-token';
        $data['password'] = $loginWithToken;
        $data['deploy_mode'] = $this->contentAddMode;
        $data['url'] = 'https://' . $findWebsite->domain . '/';
        $error = null;

        try {
            $guzzle = new \GuzzleHttp\Client();
            $response = $guzzle->post($url, [
                'headers' => array(
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ),
                // "Accept":"application/json"
                'json' => $data,
            ]);


            $response = @json_decode($response->getBody()->getContents(), true);
            if (isset($response['success']) and $response['success'] == true) {
                $this->remoteDataDeployed = $response['data'];
            }


        } catch (\Exception $e) {
            $error = $e->getMessage();
            // $response = $e->getMessage();
        }


    }

    public function poolWorkStatusOfCreateWebsite()
    {

        $url = 'https://assistant.microweberapi.com/create-website-work-status';
        $data = [];
        $data['projectIdHash'] = $this->projectIdHash;
        $data['jobId'] = $this->remoteData['jobId'];

        $response = null;
        $error = null;


        try {

            $guzzle = new \GuzzleHttp\Client();
            $response = $guzzle->post($url, [
                'headers' => array(
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ),
                'json' => $data,
            ]);


            $response = @json_decode($response->getBody()->getContents(), true);


        } catch (\Exception $e) {
            $error = $e->getMessage();
            // $response = $e->getMessage();
        }

        if ($response) {
            if (isset($response['data']['status'])) {
                $this->jobStatus = $response['data']['status'];
                if($this->jobStatus == 'completed') {
                    $this->deployToWebsite();
                }
            }
            if (isset($response['data']['logs']) and is_array($response['data']['logs'])) {
                $this->remoteData['logs'] = array_reverse($response['data']['logs']);
            }
        }

    }

    public function render()
    {

        return view('panel::user.livewire.modals.website-setup-with-ai-assistant-modal', [
            'websiteId' => $this->websiteId,

        ]);

    }
}
