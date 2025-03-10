<?php

namespace MicroweberPackages\Modules\Panel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WebsiteTemplate extends Model
{
    public $fillable = [
        'name',
        'target_dir',
        'screenshot',
        'demo_url',
        'keywords',
        'whmcs_product_option_config_id',
        'whmcs_product_option_id',
        'whmcs_product_option_name',
        'position',
        'is_disabled'
    ];

    public function getThumbnailAttribute()
    {
        $path = media_uploads_path() . 'templates-screenshots';
        if (!is_dir($path)) {
            mkdir_recursive($path);
        }
        $file = $path . '/screenshot-'.$this->id.'.png';
        if (is_file($file)) {
            return thumbnail(dir2url($file), 600, 600, 't');
        }

        $content = app()->http->url($this->screenshot)->download($file);

        return $this->screenshot;
    }

    public function keywords()
    {
       $keywords = implode(',', $this['keywords']);
        if (!empty($keywords)) {
            return $keywords;
        }

        return [];
    }


    public static function nextTemplate($currentId)
    {
        $findTemplate = WebsiteTemplate::where(function ($query) {
            $query->where('is_disabled', null)
                ->orWhere('is_disabled', 0);
        })
            ->where('id', '>', $currentId)->orderBy('id','asc')->first();
        if ($findTemplate) {
            return $findTemplate;
        }

        $findTemplate = WebsiteTemplate::where('is_disabled', null)->orWhere('is_disabled', 0)->orderBy('id', 'asc')->first();
        if ($findTemplate) {
            return $findTemplate;
        }
    }

    public static function previousTemplate($currentId)
    {

        $findTemplate = WebsiteTemplate::where('is_disabled', null)->where('id', '<', $currentId)->orderBy('id','desc')->first();
        if (isset($findTemplate->id)) {
            return $findTemplate;
        }

        $findTemplate = WebsiteTemplate::where('is_disabled', null)->orWhere('is_disabled', 0)->orderBy('id','desc')->first();
        if (isset($findTemplate->id)) {
            return $findTemplate;
        }



    }

}
