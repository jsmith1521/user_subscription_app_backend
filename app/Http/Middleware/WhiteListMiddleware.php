<?php

namespace App\Http\Middleware;

use Closure;
use app;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WhiteListMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $okIps = ['127.0.0.1'];
        if (!in_array($request->ip(), $okIps)) {
            App::abort(403, 'Request forbidden');
        }
        return $next($request);
    }
}
