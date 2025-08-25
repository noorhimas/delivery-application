<?php

// app/Models/Restaurant.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Restaurant extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guard = 'restaurant';

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'address',
        'cuisine_type', 'opening_time', 'closing_time'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}
