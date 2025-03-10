<?php

use MicroweberPackages\Billing\Models\Stripe\SubscriptionCustomer;
use MicroweberPackages\Modules\Panel\Models\WebsiteTemplate;

Route::name('user.websites.')
    ->prefix('projects')
    ->middleware([
        \MicroweberPackages\App\Http\Middleware\PageViewMiddleware::class,
        \MicroweberPackages\Modules\Panel\Http\Middleware\UserAuth::class
    ])
    ->namespace('MicroweberPackages\Modules\Panel\Http\Controllers\User')
    ->group(function () {

        Route::get('edit/{websiteId}', 'Websites@edit')->name('edit');
        Route::get('setup/{websiteId}', 'Websites@setup')->name('setup');
        Route::get('settings/{websiteId}', 'Websites@settings')->name('settings');

        Route::get('/', 'Websites@listAll')->name('index');
        Route::get('/templates', 'Websites@templates')->name('templates');
        Route::get('/templates-v2', 'Websites@templatesv2')->name('templates-v2');
        Route::get('/plans', 'Plans@listAll')->name('plans');
        Route::get('/licenses', 'Licenses@listAll')->name('licenses');
        Route::get('/profile', 'User@profile')->name('profile');
        Route::get('/affiliate', 'User@affiliate')->name('affiliate');
        Route::get('/change-password', 'User@changePassword')->name('change-password');


        Route::get('/buy-license/{id}', function ($id) {

            $plan = \MicroweberPackages\Billing\Models\SubscriptionPlan::where('id', $id)->first();
            if (!$plan) {
                return redirect()->back();
            }

            try {
                $subscriptionManager = new \MicroweberPackages\Billing\SubscriptionManager();
                $subscriptionCustomer = $subscriptionManager->getSubscriptionCustomer();

                if ($plan->billing_interval == 'lifetime') {
                    $newPurchase = $subscriptionManager->newPurchase($subscriptionCustomer, $plan);
                    return redirect()->to($newPurchase->url);
                } else {
                    $newSubscription = $subscriptionManager->newSubscription($subscriptionCustomer, $plan);
                    return redirect()->to($newSubscription->url);
                }

            } catch (\Exception $e) {
                return redirect()->back();
            }

        })->name('buy-license');

    });

Route::get('/projects/templates/preview/{templateId}', function ($templateId) {

    $findTemplate = \MicroweberPackages\Modules\Panel\Models\WebsiteTemplate::where('id', $templateId)->first();
    if ($findTemplate) {


        $nextLink = false;
        $previousLink = false;

        $previous = WebsiteTemplate::previousTemplate($findTemplate->id);
        $next = WebsiteTemplate::nextTemplate($findTemplate->id);

        if ($previous) {
            $previousLink = route('public.templates.iframe-preview', ['templateId' => $previous->id]);
        }
        if ($next) {
            $nextLink = route('public.templates.iframe-preview', ['templateId' => $next->id]);
        }

        return view('panel::public.template-iframe-preview', [
            'template' => $findTemplate,
            'nextLink' => $nextLink,
            'previousLink' => $previousLink,
        ]);
    }

    return redirect('/');

})->name('public.templates.iframe-preview');



Route::name('panel.public.')
    ->namespace('MicroweberPackages\Modules\Panel\Http\Controllers\User')
    ->middleware(['web'])
    ->group(function () {

        Route::get('auth/login', 'AuthController@login')->name('login');
        Route::get('auth/register', 'AuthController@register')->name('register');
        Route::get('auth/forgot-password', 'AuthController@forgotPassword')->name('forgotPassword');

    });

