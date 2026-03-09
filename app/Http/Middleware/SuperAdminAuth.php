<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SuperAdminAuth
{
   public function handle($request, Closure $next)
{
    if (!session('superadmin_logged_in')) {
        return redirect()->route('login');
    }

    return $next($request);
}
}
