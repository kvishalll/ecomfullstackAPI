<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = ['product_name', 'product_price', 'image_url', 'stock', 'category', 'product_description'];

    public function carts()
    {
        return $this->hasMany(UserCart::class);
    }
}