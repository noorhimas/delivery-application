<?php

// app/Http/Controllers/Auth/RestaurantRegisterController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class RestaurantRegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('login.restaurant.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:restaurants',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'cuisine_type' => 'required|string|max:255',
            'opening_time' => 'required|date_format:H:i',
            'closing_time' => 'required|date_format:H:i|after:opening_time',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $restaurant = Restaurant::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'cuisine_type' => $request->cuisine_type,
            'opening_time' => $request->opening_time,
            'closing_time' => $request->closing_time,
            'password' => Hash::make($request->password),
        ]);

        Auth::guard('restaurant')->login($restaurant);

        return redirect()->route('restaurant.dashboard');
    }
}
