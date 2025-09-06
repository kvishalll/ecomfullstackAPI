<?php

namespace App\Http\Controllers\ApiUserProduct;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserCart;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

class UserCheckoutApiController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $cartItems = UserCart::with('product')->where('user_id', $userId)->get();

        $grandTotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->product_price;
        });

        return response()->json([
            'status' => true,
            'cartItems' => $cartItems,
            'grandTotal' => $grandTotal
        ], 200);
    }

    public function updateCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'action' => 'required|in:inc,dec,del',
        ]);

        $userId = Auth::id();
        $cart = UserCart::where('user_id', $userId)
                        ->where('product_id', $request->product_id)
                        ->first();

        if (!$cart) {
            return response()->json(['status' => false, 'message' => 'Item not found in cart'], 404);
        }

        if ($request->action === 'inc') {
            $cart->increment('quantity');
        } elseif ($request->action === 'dec' && $cart->quantity > 1) {
            $cart->decrement('quantity');
        } elseif ($request->action === 'del') {
            $cart->delete();
        }

        return response()->json(['status' => true, 'message' => 'Cart updated successfully']);
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'address' => 'required',
            'payment_mode' => 'required|in:Cash on Delivery,Online Payment',
        ]);

        $user = Auth::user();
        $cartItems = UserCart::with('product')->where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['status' => false, 'message' => 'Cart is empty'], 400);
        }

        $order_id = uniqid('ORD-');

        foreach ($cartItems as $item) {
            $product = $item->product;

            Order::create([
                'order_id' => $order_id,
                'user_id' => $user->id,
                'first_name' => $user->first_name,
                'email' => $user->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'product_id' => $product->id,
                'product_name' => $product->product_name,
                'product_price' => $product->product_price,
                'product_image' => $product->image_url,
                'product_category' => $product->category,
                'product_description' => $product->product_description,
                'quantity' => $item->quantity,
                'payment_mode' => $request->payment_mode,
            ]);

            $product->decrement('stock', $item->quantity);
        }

        $this->sendOrderConfirmationEmail(
            $user,
            $order_id,
            $request->phone,
            $request->address,
            $cartItems,
            $request->payment_mode
        );

        UserCart::where('user_id', $user->id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Order placed successfully!',
            'order_id' => $order_id
        ]);
    }

    private function sendOrderConfirmationEmail($user, $order_id, $phone, $address, $cartItems, $payment_mode)
    {
        $orderSummary = "";
        $totalAmount = 0;

        foreach ($cartItems as $item) {
            $lineTotal = $item->product->product_price * $item->quantity;
            $totalAmount += $lineTotal;
            $orderSummary .= "{$item->quantity} x {$item->product->product_name} (₹" .
                number_format($item->product->product_price, 2) . ") — ₹" . number_format($lineTotal, 2) . "\n";
        }

        $orderSummary .= "-----------------------\nTotal: ₹" . number_format($totalAmount, 2);
        $first_name = $user->first_name;

        Mail::raw("Hi {$first_name},

🎉 Thank you for your order with MyShop! Your order is being processed.

🛒 Order Details
Order ID: $order_id
Payment Mode: $payment_mode

$orderSummary

📦 Delivery Address
$address
Phone: $phone

💌 We’ll notify you when your order ships!

Regards,  
The MyShop Team", function ($message) use ($user, $order_id) {
            $message->to($user->email)
                    ->subject("Your Order #$order_id Confirmation");
        });
    }
}
