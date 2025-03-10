<?php

namespace Modules\SaasPanel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WebsiteServerCustomer extends Model
{
    public $fillable = [
        'name',
        'username',
        'email',
    ];

}
