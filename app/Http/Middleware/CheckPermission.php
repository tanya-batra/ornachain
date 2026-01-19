<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $module, $action)
    {
        $admin = Auth::guard('admin')->user();

        $permission = $admin->role->permissions()
            ->where('module_name', $module)
            ->first();

        if (!$permission || $permission->$action != 1) {

            return response()->view('error.404-error-page', [], 403);
        }

        return $next($request);
    }
}
