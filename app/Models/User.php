<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'user';

    protected $primaryKey = 'user_id';

    public $timestamps = false;

    protected $fillable = [
        'user_usename',
        'user_password',
        'user_fullname',
        'user_address',
        'role'
    ];

    protected $hidden = [
        'user_password'
    ];

    public function getAuthPassword()
    {
        return $this->user_password;
    }
}
