<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function dashboard()
    {
        // Logic to display restaurant dashboard or profile
        return view('login.restaurant.dashboard');
    }
}
