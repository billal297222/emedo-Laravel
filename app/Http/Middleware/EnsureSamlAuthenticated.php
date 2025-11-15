<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class EnsureSamlAuthenticated
{
    public function handle($request, Closure $next)
    {
        // If SAML user is NOT authenticated → redirect
        if (!Auth::guard('saml')->check()) {
            return redirect()->route('signin');
        }

        return $next($request);
    }
}
