<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'items',
        'amount',
        'payment_id',
        'status',
    ];

    protected $casts = [
        'items' => 'array',
    ];
}
