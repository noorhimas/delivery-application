<?php

// app/Http/Middleware/AuthenticateRider.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticateRider
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('rider')->check()) {
            return redirect()->route('rider.login');
        }

        return $next($request);
    }
}
