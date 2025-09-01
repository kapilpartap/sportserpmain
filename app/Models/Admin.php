<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
     protected $table = 'admin';
    protected $fillable = [
        'id','name', 'username', 'email', 'mobile', 'password', 'role', 'status', 'del_status', 'profile_image','created_at','updated_at',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}
