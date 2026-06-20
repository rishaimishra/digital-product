<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    
    protected $fillable = [
        'product_name',
        'slug',
        'product_description',
        'product_price',
        'product_image',
        'attachment',
        'important_link',
        'status'
    ];
}