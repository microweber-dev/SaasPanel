<?php

namespace Modules\SaasPanel\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\Order\Events\OrderWasPaid;
use Modules\SaasPanel\Listeners\ProvisionWebsiteOnOrderPaid;

class SaasPanelEventServiceProvider extends ServiceProvider
{
    protected $listen = [
        OrderWasPaid::class => [
            ProvisionWebsiteOnOrderPaid::class,
        ],
    ];
}
