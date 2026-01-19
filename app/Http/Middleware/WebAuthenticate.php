<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class WebAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        // agar web user login nahi hai
        if (!Auth::guard('web')->check()) {
            return redirect()->route('website.login');
        }

        return $next($request);
    }
}
