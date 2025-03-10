<?php
namespace MicroweberPackages\Modules\Panel\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Schema;

class InstallationMiddleware
{
    public function handle($request, Closure $next)
    {

        if ($request->route()->getName() !== 'admin.panel.install') {
            if (!Schema::hasTable('website_templates') || !Schema::hasTable('website_templates')) {
                return redirect(route('admin.panel.install'));
            }
        }

        $response = $next($request);

        return $response;
    }
}
