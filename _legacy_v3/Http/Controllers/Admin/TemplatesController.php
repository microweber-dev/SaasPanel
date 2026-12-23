<?php
namespace Modules\SaasPanel\Http\Controllers\Admin;

use MicroweberPackages\ComposerClient\Client;
use Modules\SaasPanel\Models\WebsiteServer;
use Modules\SaasPanel\Models\WebsiteTemplate;

class TemplatesController extends \MicroweberPackages\Admin\Http\Controllers\AdminController
{
    public function syncTemplates()
    {

        $websiteTemplates = new \Modules\SaasPanel\WebsiteTemplates();
        $websiteTemplates->pullUpdates();

        return redirect(route('admin.panel.templates'));
    }

}
