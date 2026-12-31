<?php

namespace Modules\SaasPanel\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One-time SSO token for manager-mediated login into a tenant site.
 * Consumed (deleted) on first successful verify.
 */
class WebsiteLoginToken extends Model
{
    protected $table = 'saas_website_login_tokens';

    protected $guarded = [];

    protected $casts = [
        'user_id' => 'integer',
    ];
}
