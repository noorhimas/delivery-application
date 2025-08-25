<?php

// app/Http/Middleware/AuthenticateRestaurant.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticateRestaurant
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('restaurant')->check()) {
            return redirect()->route('restaurant.login');
        }

        return $next($request);
    }
}
