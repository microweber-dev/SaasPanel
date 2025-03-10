<?php

namespace MicroweberPackages\Modules\Panel\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteLoginToken extends Model
{
    protected $fillable = [
        'domain',
        'token',
        'website_id',
        'user_id',
    ];

    public function website()
    {
        return $this->belongsTo(Website::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
