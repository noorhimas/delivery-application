<?php

// app/Models/Rider.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Rider extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guard = 'rider';

    protected $fillable = [
        'name', 'email', 'password', 'phone',
        'vehicle_type', 'license_plate', 'is_available'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}
