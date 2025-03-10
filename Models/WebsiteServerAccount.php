<?php

namespace MicroweberPackages\Modules\Panel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WebsiteServerAccount extends Model
{
    public $fillable = [
        'website_id',
        'website_template_id',
        'user_id',
        'domain',
    ];
}