<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RiderController extends Controller
{
    public function dashboard()
    {
        // Logic to display rider dashboard or profile
        return view('login.rider.dashboard');
    }
}
