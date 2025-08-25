<?php

// app/Http/Controllers/Auth/RestaurantAuthController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class RestaurantAuthController extends Controller
{
    // Show restaurant login form
    public function showLoginForm()
    {
        return view('login.restaurant.login');
    }

    // Handle restaurant login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $restaurant = Restaurant::where('email', $request->email)->first();

        if (!$restaurant || !Hash::check($request->password, $restaurant->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        Auth::guard('restaurant')->login($restaurant, $request->filled('remember'));

        return redirect()->intended('/restaurant/dashboard');
    }

    // Restaurant logout
    public function logout(Request $request)
    {
        Auth::guard('restaurant')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/restaurant/login');
    }
}
