<?php

// app/Http/Controllers/Auth/RiderAuthController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Rider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class RiderAuthController extends Controller
{
    // Show rider login form
    public function showLoginForm()
    {
        return view('login.rider.login');
    }

    // Handle rider login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $rider = Rider::where('email', $request->email)->first();

        if (!$rider || !Hash::check($request->password, $rider->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        Auth::guard('rider')->login($rider, $request->filled('remember'));

        return redirect()->intended('/rider/dashboard');
    }

    // Rider logout
    public function logout(Request $request)
    {
        Auth::guard('rider')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/rider/login');
    }
}
