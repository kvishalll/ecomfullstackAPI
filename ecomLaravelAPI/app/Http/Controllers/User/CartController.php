<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;



class CartController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $cart = DB::table('user_carts as uc')
            ->join('cart_items as ci', 'uc.product_id', '=', 'ci.id')
            ->where('uc.user_id', $userId)
            ->select('uc.*', 'ci.product_name as name', 'ci.product_price as price', 'ci.image_url as image', 'ci.stock')
            ->get();

        return view('user.cart', compact('cart'));
    }

    public function update(Request $request)
    {
        $userId = Auth::id();
        $productId = $request->id;
        $action = $request->action;

        if ($action == 'inc') {
            DB::table('user_carts')
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->increment('quantity');
        } elseif ($action == 'dec') {
            DB::table('user_carts')
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->where('quantity', '>', 1)
                ->decrement('quantity');
        } elseif ($action == 'del') {
            DB::table('user_carts')
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->delete();
        }

        return redirect()->route('user.cart');
    }

    public function addToCart(Request $request)
    {
        $userId = Auth::id();

        $productId = intval($request->query('id', 0));
        $qty = intval($request->query('qty', 1));

        if ($userId && $productId > 0 && $qty > 0) {
            $existing = DB::table('user_carts')
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->first();

            if ($existing) {
                $newQty = $existing->quantity + $qty;
                DB::table('user_carts')
                    ->where('id', $existing->id)
                    ->update([
                        'quantity' => $newQty,
                        'updated_at' => now()
                    ]);
            } else {
                DB::table('user_carts')->insert([
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'quantity' => $qty,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            return redirect()->route('user.cart')->with('success', 'Product added to cart.');
        }

        return redirect()->route('user.login')->with('error', 'Please log in first.');
    }

}

