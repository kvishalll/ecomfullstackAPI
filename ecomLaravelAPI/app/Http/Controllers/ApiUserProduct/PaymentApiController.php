<?php

namespace App\Http\Controllers\ApiUserProduct;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\UserCart;
use Illuminate\Support\Facades\Mail;

class PaymentApiController extends Controller
{
    public function paymentSuccess(Request $request)
    {
        $user = Auth::user();
        $user_id = $user->id;

        $payment_id = $request->payment_id ?? null;
        $address = $request->address ?? $user->address ?? 'N/A';
        $phone = $request->phone ?? $user->phone ?? '';
        $first_name = $user->first_name ?? 'Customer';
        $payment_mode = 'Razorpay';
        $order_id = 'ORD-' . uniqid();

        $cartItems = UserCart::with('product')->where('user_id', $user_id)->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Cart is empty.'
            ], 400);
        }

        foreach ($cartItems as $item) {
            $product = $item->product;

            Order::create([
                'order_id' => $order_id,
                'user_id' => $user_id,
                'first_name' => $first_name,
                'email' => $user->email,
                'phone' => $phone,
                'address' => $address,
                'product_id' => $product->id,
                'product_name' => $product->product_name,
                'product_price' => $product->product_price,
                'product_image' => $product->image_url,
                'product_category' => $product->category,
                'product_description' => $product->product_description,
                'quantity' => $item->quantity,
                'payment_mode' => $payment_mode
            ]);

            $product->decrement('stock', $item->quantity);
        }

        $orderSummary = '';
        $totalAmount = 0;

        foreach ($cartItems as $item) {
            $lineTotal = $item->product->product_price * $item->quantity;
            $totalAmount += $lineTotal;
            $orderSummary .= "{$item->quantity} x {$item->product->product_name} (₹" .
                number_format($item->product->product_price, 2) . ") — ₹" . number_format($lineTotal, 2) . "\n";
        }

        $orderSummary .= "-----------------------\nTotal: ₹" . number_format($totalAmount, 2);

        Mail::raw("Hi {$first_name},

🎉 Thank you for your order with MyShop! Your order is being processed.

🛒 Order Details
Order ID: $order_id
Payment Mode: Razorpay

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

        UserCart::where('user_id', $user_id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Payment successful and order placed!',
            'payment_id' => $payment_id,
            'order_id' => $order_id,
            'total_amount' => $totalAmount
        ], 200);
    }
}
