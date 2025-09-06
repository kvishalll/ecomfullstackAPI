<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserCart;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

class UserCheckoutController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $cartItems = UserCart::with('product')->where('user_id', $userId)->get();

        $grandTotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->product_price;
        });

        return view('user.checkout', compact('cartItems', 'grandTotal'));
    }

    public function updateCart(Request $request, $action, $productId)
    {
        $userId = Auth::id();
        $cart = UserCart::where('user_id', $userId)->where('product_id', $productId)->first();

        if ($cart) {
            if ($action === 'inc') {
                $cart->increment('quantity');
            } elseif ($action === 'dec' && $cart->quantity > 1) {
                $cart->decrement('quantity');
            } elseif ($action === 'del') {
                $cart->delete();
            }
        }

        return redirect()->route('user.checkout');
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'address' => 'required',
            'payment_mode' => 'required',
        ]);

        session([
            'address' => $request->address,
            'phone' => $request->phone,
        ]);

        if ($request->payment_mode === 'COD') {
            $user = Auth::user();
            $cartItems = UserCart::with('product')->where('user_id', $user->id)->get();

            if ($cartItems->isEmpty()) {
                return redirect()->route('user.checkout')->with('error', 'Cart is empty.');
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
                    'payment_mode' => 'Cash on Delivery',
                ]);

                $product->decrement('stock', $item->quantity);
            }

            // Send Email
            $this->sendOrderConfirmationEmail(
                $user,
                $order_id,
                $request->phone,
                $request->address,
                $cartItems,
                'Cash on Delivery'
            );

            UserCart::where('user_id', $user->id)->delete();

            return redirect()->route('user.orders')->with('success', 'Order placed successfully!');
        }

        return redirect()->route('razorpay.payment');
    }

    public function storeSessionData(Request $request)
    {
        session([
            'phone' => $request->phone,
            'address' => $request->address,
            'payment_mode' => $request->payment_mode ?? 'Online Payment',
        ]);

        return response()->json(['status' => 'success']);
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
