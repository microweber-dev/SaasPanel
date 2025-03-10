<?php
namespace MicroweberPackages\Modules\Panel\Http\Controllers\User;

use Illuminate\Routing\Controller;

class Licenses extends Controller
{
    public function listAll()
    {
        return view('panel::user.render-livewire', [
            'component' => 'panel::user-licenses'
        ]);
    }

}
