<?php

namespace Modules\SaasPanel\Models;

use Illuminate\Database\Eloquent\Model;
use MicroweberPackages\User\Models\User;

/**
 * A provisioned SaaS website (one Microweber install on the Virtualmin host).
 */
class Website extends Model
{
    protected $table = 'websites';

    protected $guarded = [];

    protected $casts = [
        'remote_installation_id' => 'integer',
        'user_id' => 'integer',
        'subscription_plan_id' => 'integer',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_BUILDING = 'building';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_ERROR = 'error';
    public const STATUS_SUSPENDED = 'suspended';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getPublicUrlAttribute(): string
    {
        return 'https://' . $this->domain;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }
}
