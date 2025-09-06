<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'order_id',
        'user_id',
        'first_name',
        'email',
        'phone',
        'address',
        'product_id',
        'product_name',
        'product_price',
        'product_image',
        'product_category',
        'product_description',
        'quantity',
        'payment_mode'
    ];

    public $timestamps = true;
}