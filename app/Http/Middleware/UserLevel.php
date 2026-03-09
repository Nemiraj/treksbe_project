<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UserLevel
{
    public function handle(Request $request, Closure $next, ...$levels)
    {
        if (!in_array(session('user_level'), $levels)) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
