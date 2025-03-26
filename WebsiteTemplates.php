<?php

namespace Modules\SaasPanel;

use MicroweberPackages\ComposerClient\Client;
use Modules\SaasPanel\Models\WebsiteServer;
use Modules\SaasPanel\Models\WebsiteTemplate;

class WebsiteTemplates
{
    public function getLatestVersionFromPackage($packages)
    {
        $latestVersion = [];
        if (!empty($packages)) {
            foreach ($packages as $packageKey => $packageVersions) {
                if (!is_array($packageVersions)) {
                    continue;
                }
                $versions = [];
                foreach ($packageVersions as $packageVersionKey => $packageVersion) {
                    if (strpos($packageVersionKey, 'dev') !== false) {
                        continue;
                    }
                    $versions[$packageVersionKey] = $packageVersion;
                }
                sort($versions);
                $latestVersion = end($versions);
            }
        }

        return $latestVersion;
    }

    public function pullUpdates()
    {
        $client = new Client();
        $client->packageServers = [
            get_option('package_manager_url', 'panel')
        ];
        $packages = $client->search();

        $templatesComposer = [];
        if (!empty($packages)) {
            $packageI=0;
            foreach ($packages as $packageName => $packageVersions) {
                $latestVersion = $this->getLatestVersionFromPackage([
                    $packageName => $packageVersions
                ]);
                if (!isset($latestVersion['type'])) {
                    continue;
                }
                if ($latestVersion['type'] == 'microweber-template') {
                    $latestVersion['sort'] = $packageI;
                    $templatesComposer[$latestVersion['description']] = $latestVersion;
                }
                $packageI++;
            }
        }

        $defaultWebsiteServerId = get_option('default_website_server_id', 'panel');
        $findWebsiteServer = WebsiteServer::where('id', $defaultWebsiteServerId)->first();

        if ($findWebsiteServer !== null && ($findWebsiteServer->type == 'plesk' || $findWebsiteServer->type == 'phyre')) {

            $getWebsiteTemplates = WebsiteTemplate::get();

            if (!empty($getWebsiteTemplates)) {
                foreach ($getWebsiteTemplates as $getWebsiteTemplate) {
                    if (!isset($templatesComposer[$getWebsiteTemplate->name])) {
                        $getWebsiteTemplate->is_disabled = 1;
                        $getWebsiteTemplate->save();
                    }
                }
            }

            foreach ($templatesComposer as $template) {

                $findWebsiteTemplate = WebsiteTemplate::where('name', $template['description'])->first();
                if ($findWebsiteTemplate == null) {
                    $findWebsiteTemplate = new WebsiteTemplate();
                    $findWebsiteTemplate->name = $template['description'];
                }

                $findWebsiteTemplate->target_dir = $template['target-dir'];

                if (isset($template['extra']['categories'])) {
                    $findWebsiteTemplate->categories = implode(',', $template['extra']['categories']);
                }

                if (!empty($template['keywords'])) {
                    $findWebsiteTemplate->keywords = implode(',', $template['keywords']);
                }

                if (isset($template['extra']['_meta']['screenshot'])) {
                    $findWebsiteTemplate->screenshot = $template['extra']['_meta']['screenshot'];
                }

                if (isset($template['extra']['_meta']['screenshot_large'])) {
                    $findWebsiteTemplate->screenshot_large = $template['extra']['_meta']['screenshot_large'];
                }

                $findWebsiteTemplate->is_disabled = 0;
                $findWebsiteTemplate->position = $template['sort'];
                $findWebsiteTemplate->demo_url = $template['extra']['preview_url'];
                $findWebsiteTemplate->save();
            }
        }

        if ($findWebsiteServer !== null && $findWebsiteServer->type == 'whmcs') {

            $endpoint = $findWebsiteServer->settings['endpoint'];

            // Get from WHMCS
            $http = $endpoint . "/index.php?m=microweber_addon&ajax=1&function=get_templates_for_cart";
            $http = app()->http->url($http)->get();
            $whmcsTemplates = json_decode($http, true);

            foreach ($whmcsTemplates as $whmcsTemplate) {

                $template = $templatesComposer[$whmcsTemplate['title']];


                $findWebsiteTemplate = WebsiteTemplate::where('name', $template['description'])->first();
                if ($findWebsiteTemplate == null) {
                    $findWebsiteTemplate = new WebsiteTemplate();
                    $findWebsiteTemplate->name = $template['description'];
                }

                $findWebsiteTemplate->screenshot = $template['extra']['_meta']['screenshot'];

                if (isset($template['extra']['_meta']['screenshot_large'])) {
                    $findWebsiteTemplate->screenshot_large = $template['extra']['_meta']['screenshot_large'];
                }

                $findWebsiteTemplate->demo_url = $template['extra']['preview_url'];
                $findWebsiteTemplate->keywords = implode(',', $whmcsTemplate['keywords']);

                $findWebsiteTemplate->whmcs_product_option_config_id = $whmcsTemplate['configid'];
                $findWebsiteTemplate->whmcs_product_option_id = $whmcsTemplate['id'];

                $findWebsiteTemplate->is_disabled = null;
                $findWebsiteTemplate->position = $template['sort'];
                $findWebsiteTemplate->save();

            }
        }
    }
}
