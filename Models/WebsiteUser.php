<?php

namespace MicroweberPackages\Modules\Panel\Models;

use MicroweberPackages\Billing\Models\Stripe\Subscription;
use MicroweberPackages\Billing\Models\SubscriptionManual;
use MicroweberPackages\Modules\Panel\Models\ModelFilters\WebsiteUserFilter;
use MicroweberPackages\Order\Models\Order;
use MicroweberPackages\User\Models\User;

class WebsiteUser extends User
{
    public $table = 'users';

    public function modelFilter()
    {
        return $this->provideFilter(WebsiteUserFilter::class);
    }

    public function websites()
    {
        return $this->hasMany(Website::class, 'user_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'created_by');
    }

    public function subscriptionManual()
    {
        return $this->hasMany(SubscriptionManual::class, 'user_id');
    }

    public function subscriptionStripe()
    {
        return $this->hasMany(Subscription::class, 'subscription_customer_id');
    }

}
