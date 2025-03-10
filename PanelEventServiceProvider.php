<?php
namespace MicroweberPackages\Modules\Panel;

use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;
use MicroweberPackages\Modules\Panel\Listeners\AffiliateListener;

class PanelEventServiceProvider extends EventServiceProvider
{
    protected $listen = [
        Registered::class => [
            AffiliateListener::class
        ]
    ];
}
