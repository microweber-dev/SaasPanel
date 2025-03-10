<?php

namespace MicroweberPackages\Modules\Panel\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class UserAuth extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if ($request->expectsJson()) {
            return 'auth/login';
        }

        if (! $request->expectsJson()) {
            return 'auth/login';
        }
    }
}
