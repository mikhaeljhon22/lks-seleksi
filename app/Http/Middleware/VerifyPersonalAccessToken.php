<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyPersonalAccessToken
{
    /**
     * Handle an incoming request using Sanctum authentication.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Use Sanctum's auth:sanctum guard
        if (!auth('sanctum')->check()) {
            // token not valid add 401 and unauthorized
            return response()->json(['message' => 'Unauthorized user'], 401);
        }


        return $next($request);
    }
}
