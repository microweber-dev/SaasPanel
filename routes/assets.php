<?php


$prefix = 'public-assets/panel';

Route::prefix($prefix)->get('assets/{file}', \MicroweberPackages\Modules\Panel\Http\Controllers\AssetController::class)
    ->where('file', '.*')
    ->name('panel.assets');
