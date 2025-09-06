<?php

namespace App\Http\Controllers\ApiUserProduct;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartApiController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $cart = DB::table('user_carts as uc')
            ->join('cart_items as ci', 'uc.product_id', '=', 'ci.id')
            ->where('uc.user_id', $userId)
            ->select('uc.id as cart_id', 'uc.quantity', 'ci.product_name as name', 'ci.product_price as price', 'ci.image_url as image', 'ci.stock')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Cart retrieved successfully.',
            'data' => $cart
        ], 200);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'action' => 'required|in:inc,dec,del'
        ]);

        $userId = Auth::id();
        $productId = $request->id;
        $action = $request->action;

        if ($action === 'inc') {
            DB::table('user_carts')
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->increment('quantity');
        } elseif ($action === 'dec') {
            DB::table('user_carts')
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->where('quantity', '>', 1)
                ->decrement('quantity');
        } elseif ($action === 'del') {
            DB::table('user_carts')
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->delete();
        }

        return response()->json([
            'status' => true,
            'message' => 'Cart updated successfully.'
        ], 200);
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'qty' => 'nullable|integer|min:1'
        ]);

        $userId = Auth::id();
        $productId = $request->id;
        $qty = $request->qty ?? 1;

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

            return response()->json([
                'status' => true,
                'message' => 'Product added to cart.'
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Authentication required or invalid data.'
        ], 401);
    }
}
