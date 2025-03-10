<?php

use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;

Route::name('admin.panel.')
    ->prefix(ADMIN_PREFIX . '/panel')
    ->middleware(['admin',\MicroweberPackages\Modules\Panel\Http\Middleware\InstallationMiddleware::class])
    ->namespace('MicroweberPackages\Modules\Panel\Http\Controllers\Admin')
    ->group(function () {

        Route::get('/install', 'InstallController@index')->name('install');

        Route::get('/', 'AdminController@index')->name('index');

        Route::get('/templates', 'AdminController@templates')->name('templates');
        Route::get('/servers', 'AdminController@servers')->name('servers');
        Route::get('/settings', 'AdminController@settings')->name('settings');
        Route::get('/system-emails', 'AdminController@systemEmails')->name('system-emails');

        Route::get('/system-emails/preview/{className}', 'AdminController@systemEmailPreview')->name('system-email-preview');

        Route::get('/user/{id}', 'AdminController@userPreview')->name('user-preview');
        Route::get('/user/email-preview/{id}', 'AdminController@userEmailPreview')->name('user-email-preview');

        Route::get('/prepared-server-accounts', 'PreparedServerAccountsController@list')->name('prepared-server-accounts');
        Route::get('/delete-prepared-server-accounts', 'PreparedServerAccountsController@deleteAll')->name('prepared-server-accounts.delete-all');
        Route::get('/create-prepared-server-accounts', 'PreparedServerAccountsController@buildNew')->name('prepared-server-accounts.create');

        Route::get('/sync-templates', 'TemplatesController@syncTemplates')->name('sync-templates');


    });
