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
        return $this->belongsTo(Website::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function server()
    {
        return $this->belongsTo(WebsiteServer::class);
    }

    public function serverPlan()
    {
        return $this->belongsTo(WebsiteServerPlan::class);
    }

    public function template()
    {
        return $this->belongsTo(WebsiteTemplate::class);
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


    public function getDomainAttribute()
    {
        if ($this->domain) {
            return $this->domain;
        }
    }

    public function getServerAttribute()
    {
        if ($this->server) {
            return $this->server->name;
        }
    }

    public function getServerPlanAttribute()
    {
        if ($this->serverPlan) {
            return $this->serverPlan->name;
        }
    }

    public function getStatusAttribute()
    {
        return $this->status;
    }


    public function getStatusColorAttribute()
    {
        return $this->status == 'active' ? 'success' : 'danger';
    }

    public function getCreatedAtAttribute()
    {
        return $this->created_at->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute()
    {
        return $this->updated_at->format('Y-m-d H:i:s');
    }
}
