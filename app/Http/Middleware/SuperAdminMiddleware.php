<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('superadmin_logged_in')) {
            return redirect('/login');
        }

        return $next($request);
    }
}
