{{-- resources/views/user/payment_success.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>Payment Success</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-green-50 flex flex-col items-center justify-center min-h-screen">
    <div class="bg-white rounded-xl shadow-lg p-8 mt-8 max-w-md w-full text-center">
        <h2 class="text-2xl font-bold text-green-700 mb-4">Payment Successful!</h2>
        <p class="mb-2">Your payment ID: <span class="font-mono text-blue-700">{{ $payment_id }}</span></p>
        <p class="mb-4">Your order has been placed. Thank you for shopping with us!</p>
        <a href="{{ route('user.products') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700 transition">Continue Shopping</a>
        <a href="{{ route('user.orders') }}" class="ml-2 bg-green-600 text-white px-6 py-2 rounded-lg shadow hover:bg-green-700 transition">View My Orders</a>
    </div>
</body>
</html>
