<?php
namespace MicroweberPackages\Modules\Panel\Models;

use Illuminate\Database\Eloquent\Model;
use MicroweberPackages\Billing\Models\Stripe\SubscriptionCustomer;
use MicroweberPackages\User\Models\User;

class AffiliateLog extends Model
{
    protected $table = 'affiliates_log';

    protected $fillable = [
        'user_id',
        'affiliate_id',
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function subscriptionCustomer()
    {
        return $this->hasOne(SubscriptionCustomer::class, 'user_id', 'user_id');
    }

    public function getUserMaskedEmailAttribute()
    {
        return $this->maskEmail($this->user->email);
    }

    function maskEmail($email)
    {
        $em   = explode("@",$email);
        $len  = strlen($em[0]);
        $substr_count = 1;
        if($len > 6)
            $substr_count = 2;

        $first = substr($em[0], 0,$substr_count);
        $last = substr($em[0], -$substr_count);
        $no_of_star = $len - ($substr_count * 2);

        return $first.str_repeat('*', $no_of_star).$last."@".end($em);
    }

}
