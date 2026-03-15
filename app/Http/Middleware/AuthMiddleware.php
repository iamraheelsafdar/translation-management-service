<?php

namespace App\Http\Middleware;

use App\Helper;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        // Keep y2y style: Auth::user() check, but enforce JWT api guard.
        $user = Auth::user();
        // If the user is not authenticated
        if (! $user) {
            return Helper::finalResponse(
                ResponseAlias::HTTP_UNAUTHORIZED,
                'You are logged out. Please login to continue.'
            );
        }

        // Add a user to request for further use
        $request->merge(['user' => $user]);

        return $next($request);
    }
}
