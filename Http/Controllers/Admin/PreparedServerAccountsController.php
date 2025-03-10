<?php
namespace MicroweberPackages\Modules\Panel\Http\Controllers\Admin;

use Illuminate\Http\Request;

class PreparedServerAccountsController extends \MicroweberPackages\Admin\Http\Controllers\AdminController {

    public function list(Request $request)
    {
        return view('panel::admin.prepared-accounts');
    }

    public function deleteAll()
    {
        set_time_limit(-1);

    }

}
