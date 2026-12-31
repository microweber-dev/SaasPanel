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
        'is_prepared' => 'boolean',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_BUILDING = 'building';
    // Transient state for an instantly-claimed prepared site whose chosen
    // template + content is still being applied in the background (after the
    // create response). Treated as "not yet ready" by the build-progress poll;
    // flips to ACTIVE once the apply completes.
    public const STATUS_TEMPLATING = 'templating';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_ERROR = 'error';
    public const STATUS_SUSPENDED = 'suspended';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Unclaimed, ready-to-hand-out prepared pool sites (active + hidden).
     */
    public function scopePreparedAvailable($query)
    {
        return $query->where('is_prepared', true)
            ->where('status', self::STATUS_ACTIVE);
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
