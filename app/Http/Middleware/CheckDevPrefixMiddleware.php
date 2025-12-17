<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDevPrefixMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $uri = $request->getPathInfo();
        $prefix = '/dev';
        if (strpos($uri, $prefix) !== 0) {
            $request->merge(['is_dev' => 0]);
            return $next($request);
        }else{
            $request->merge(['is_dev' => 1]);
            return $next($request);
        }
    }
}
