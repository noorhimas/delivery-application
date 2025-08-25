<?php

// app/Http/Controllers/Auth/RiderRegisterController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Rider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class RiderRegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('login.rider.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:riders',
            'phone' => 'required|string|max:20',
            'vehicle_type' => 'required|string|in:bike,car,scooter',
            'license_plate' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $rider = Rider::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'vehicle_type' => $request->vehicle_type,
            'license_plate' => $request->license_plate,
            'password' => Hash::make($request->password),
        ]);

        Auth::guard('rider')->login($rider);

        return redirect()->route('rider.dashboard');
    }
}
