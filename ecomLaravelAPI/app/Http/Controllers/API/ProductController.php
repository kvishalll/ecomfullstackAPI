<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;


class ProductController extends Controller
{
    public function index(Request $request)
    {
        
        $name = $request->input('name');

        if($name){
            $products = Product::where('name', 'like', '%' . $name . '%')->get();
        }
         else {
            $products = Product::all();
        }

        return response()->json([
            'status' => true,
            'message' => 'Product list fetched successfully',
            'data' => $products
        ]);
    }
}

