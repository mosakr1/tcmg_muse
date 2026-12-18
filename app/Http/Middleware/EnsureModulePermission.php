<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModulePermission
{
    public function handle(Request $request, Closure $next, string $module): Response
    {
        abort_unless($request->user() && $request->user()->canAccessModule($module), 403, 'ليس لديك صلاحية للوصول إلى هذه الصفحة.');
        return $next($request);
    }
}
