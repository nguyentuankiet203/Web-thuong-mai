<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    protected $table = 'user';
    public $timestamps = false;

}
class Products extends Model
{
    protected $table = 'products';
    public $timestamps = false;

}
