<?php


$prefix = 'public-assets/panel';

Route::prefix($prefix)->get('assets/{file}', \Modules\SaasPanel\Http\Controllers\AssetController::class)
    ->where('file', '.*')
    ->name('panel.assets');
