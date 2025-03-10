<?php
namespace MicroweberPackages\Modules\Panel\Http\Controllers\Admin;

use MicroweberPackages\ComposerClient\Client;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
use MicroweberPackages\Modules\Panel\Models\WebsiteTemplate;

class TemplatesController extends \MicroweberPackages\Admin\Http\Controllers\AdminController
{
    public function syncTemplates()
    {

        $websiteTemplates = new \MicroweberPackages\Modules\Panel\WebsiteTemplates();
        $websiteTemplates->pullUpdates();

        return redirect(route('admin.panel.templates'));
    }

}
