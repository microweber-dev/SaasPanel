<?php
namespace MicroweberPackages\Modules\Panel;

use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;
use Modules\SaasPanel\Listeners\AffiliateListener;

class PanelEventServiceProvider extends EventServiceProvider
{
    protected $listen = [
        Registered::class => [
            AffiliateListener::class
        ]
    ];
}
