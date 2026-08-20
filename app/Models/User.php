<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'user';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'user_name',
        'Role',
        'Address',
        'Telephone',
        'professional',
        'Frist name', 
        'Last Name',
        'Password',
    ];

    // Keep this bypass ONLY here inside the authenticating user model!
    public function getAuthPassword()
    {
        return ''; 
    }
}

