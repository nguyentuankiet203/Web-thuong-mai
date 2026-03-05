<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'product_id';
    public $timestamps = false;
    protected $keyType = 'int';
    protected $fillable = [
        'product_name',
        'product_price',
        'product_img',
        'product_description',
        'category_id'
    ];
}
