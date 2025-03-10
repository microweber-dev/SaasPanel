<?php

namespace Modules\SaasPanel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WebsiteServerPlan extends Model
{
    public $fillable = [
        'name',
    ];

}
