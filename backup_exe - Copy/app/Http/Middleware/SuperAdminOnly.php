<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SuperAdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user || $user->type !== 'super admin') {
            abort(403, 'Permission denied.');
        }

        return $next($request);
    }
}
