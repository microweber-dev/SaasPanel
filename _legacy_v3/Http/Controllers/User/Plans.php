<?php
namespace Modules\SaasPanel\Http\Controllers\User;

use Illuminate\Routing\Controller;
use Modules\SaasPanel\Models\Website;

class Plans extends Controller
{
    public function listAll()
    {
        return view('panel::user.render-livewire', [
            'component' => 'panel::user-plans'
        ]);
    }

}
