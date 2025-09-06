<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ProductController extends Controller
{
    public function view($id)
    {
        $product = DB::table('cart_items')->where('id', $id)->first();

        if (!$product) {
            return abort(404, 'Product not found');
        }

        return view('user.product_view', compact('product'));
    }
}
