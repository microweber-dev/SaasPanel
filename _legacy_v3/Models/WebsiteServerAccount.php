<?php

namespace Modules\SaasPanel\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WebsiteServerAccount extends Model
{

    public $fillable = [
        'website_server_id',
        'website_id',
        'website_template_id',
        'user_id',
        'domain',
        'status',
    ];

    public function website()
    {
        return $this->belongsTo(Website::class, 'website_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function server()
    {
        return $this->belongsTo(WebsiteServer::class, 'website_server_id');
    }

    public function serverPlan()
    {
        return $this->belongsTo(WebsiteServerPlan::class, 'website_server_plan_id');
    }

    public function template()
    {
        return $this->belongsTo(WebsiteTemplate::class, 'website_template_id');
    }

    public function getWebsiteNameAttribute()
    {
        if ($this->website) {
            return $this->website->name;
        }
        return '';
    }

    public function getUserNameAttribute()
    {
        if ($this->user) {
            return $this->user->username;
        }
        return '';
    }

    public function getStatusColorAttribute()
    {
        return $this->status == 'active' ? 'success' : 'danger';
    }

}
