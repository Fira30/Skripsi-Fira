<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate as Middleware;

class AuthenticateGuru extends Middleware
{
    /**
     * Handle an unauthenticated user.
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return route('login.guru');
        }
    }
}
