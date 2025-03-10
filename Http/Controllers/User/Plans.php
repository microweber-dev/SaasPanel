<?php
namespace MicroweberPackages\Modules\Panel\Http\Controllers\User;

use Illuminate\Routing\Controller;
use MicroweberPackages\Modules\Panel\Models\Website;

class Plans extends Controller
{
    public function listAll()
    {
        return view('panel::user.render-livewire', [
            'component' => 'panel::user-plans'
        ]);
    }

}