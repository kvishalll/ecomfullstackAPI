<?php

namespace App\Http\Controllers\ApiUserProduct;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ProductApiController extends Controller
{
    public function view($id)
    {
        $product = DB::table('cart_items')->where('id', $id)->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'product' => $product,
        ]);
    }

    public function index()
{
    $products = DB::table('cart_items')->orderBy('created_at', 'desc')->get();

    return response()->json([
        'success' => true,
        'products' => $products,
    ]);
}

}
