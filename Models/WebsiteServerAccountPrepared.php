<?php

namespace MicroweberPackages\Modules\Panel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WebsiteServerAccountPrepared extends Model
{
    public $table = 'website_server_accounts_prepared';

    public $fillable = [
        'website_id',
        'template_id',
        'user_id',
        'domain',
    ];

}
