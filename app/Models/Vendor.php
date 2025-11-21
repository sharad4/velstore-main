<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Testing\Fluent\Concerns\Has;

class Vendor extends Authenticatable
{
    use Notifiable, HasFactory;

    protected $guard = 'vendor';

    protected $fillable = ['name', 'email', 'password', 'phone', 'status', 'profile_image'];

    protected $hidden = ['password'];

    protected $casts = ['password' => 'hashed'];
}
