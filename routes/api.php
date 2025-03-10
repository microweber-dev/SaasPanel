<?php

Route::name('api.websites.')
    ->prefix('api/websites')
    // ->middleware(['web'])
    ->namespace('MicroweberPackages\Modules\Panel\Http\Controllers\Api')
    ->group(function () {
        Route::get('package-manager/urls', function() {
            return [
                get_option('package_manager_url', 'panel')
            ];
        });
        Route::get('website-info', 'Websites@websiteInfo')->name('website-info');
        Route::get('verify-login-token', 'Websites@verifyLoginToken')->name('verify-login-token');
        Route::post('validate-password-preview', 'Websites@validatePasswordPreview')->name('validate-password-preview');

    });
