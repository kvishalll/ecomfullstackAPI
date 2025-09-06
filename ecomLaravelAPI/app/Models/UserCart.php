<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserCart extends Model
{
    protected $table = 'user_carts';

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];

    public $timestamps = true;

    public function product()
    {
        return $this->belongsTo(CartItem::class, 'product_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
