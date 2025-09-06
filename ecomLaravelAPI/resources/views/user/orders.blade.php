<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>My Orders</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navToggle = document.getElementById('nav-toggle');
            const navMenu = document.getElementById('nav-menu');
            navToggle?.addEventListener('click', () => navMenu?.classList.toggle('hidden'));
        });
    </script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen">

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Orders Table --}}
    <div class="w-full max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-8 mt-8">
        <h1 class="text-3xl font-extrabold text-blue-700 mb-8 text-center tracking-tight">My Orders</h1>

        @if($orders->count())
            <div class="overflow-x-auto">
                <table class="min-w-full border mb-8">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-2 border">Order ID</th>
                            <th class="p-2 border">Product</th>
                            <th class="p-2 border">Category</th>
                            <th class="p-2 border">Price</th>
                            <th class="p-2 border">Qty</th>
                            <th class="p-2 border">Total</th>
                            <th class="p-2 border">Payment</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="p-2 border">{{ $order->order_id }}</td>
                                <td class="p-2 border">{{ $order->product_name }}</td>
                                <td class="p-2 border">{{ $order->product_category ?? '' }}</td>
                                <td class="p-2 border">₹{{ number_format($order->product_price, 2) }}</td>
                                <td class="p-2 border">{{ $order->quantity }}</td>
                                <td class="p-2 border">₹{{ number_format($order->product_price * $order->quantity, 2) }}</td>
                                <td class="p-2 border">{{ $order->payment_mode ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="flex justify-center">
                <a href="{{ route('user.products') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700 transition">Shop More</a>
            </div>
        @else
            <div class="text-center text-gray-500 py-12">You have no orders yet.</div>
            <div class="flex justify-center mt-4">
                <a href="{{ route('user.products') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700 transition">Shop Now</a>
            </div>
        @endif
    </div>

</body>
</html>
