<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            !auth()->check() ||
            !in_array(auth()->user()->type, ['super_admin', 'employee'])
        ) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
