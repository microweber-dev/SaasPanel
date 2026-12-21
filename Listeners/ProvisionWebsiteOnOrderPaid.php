<?php

namespace Modules\SaasPanel\Listeners;

use Illuminate\Support\Facades\Log;
use Modules\Order\Events\OrderWasPaid;
use Modules\SaasPanel\Services\WebsiteProvisioner;

/**
 * When a hosting-plan order is paid, provision (or finish provisioning) the
 * customer's SaaS website. Non-hosting orders are ignored. Safe to run more
 * than once — provisionForOrder() is idempotent for an already-active site.
 */
class ProvisionWebsiteOnOrderPaid
{
    public function __construct(protected WebsiteProvisioner $provisioner) {}

    public function handle(OrderWasPaid $event): void
    {
        $order = $event->order ?? null;
        if (! $order) {
            return;
        }

        try {
            $this->provisioner->provisionForOrder($order);
        } catch (\Throwable $e) {
            Log::error('SaasPanel: failed to provision website on order paid', [
                'order_id' => $order->id ?? null,
                'exception' => $e->getMessage(),
            ]);
        }
    }
}
