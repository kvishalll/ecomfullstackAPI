<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Your Cart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen">

{{-- Navbar --}}
    @include('partials.navbar')

<div class="max-w-3xl mx-auto bg-white rounded-lg shadow-lg p-4 mt-6 mb-10">
    <h1 class="text-2xl font-bold text-blue-700 mb-6 text-center">Your Cart</h1>

    @if(count($cart) > 0)
        @php $grand = 0; @endphp
        <div class="space-y-4">
            @foreach ($cart as $item)
                @php
                    $qty = $item->quantity;
                    $price = $item->price;
                    $total = $qty * $price;
                    $grand += $total;
                @endphp
                <div class="flex flex-col sm:flex-row items-center border rounded-lg p-3 gap-4 shadow-sm hover:shadow-md transition">
                    <img src="{{ asset($item->image) }}" class="w-20 h-20 object-cover rounded border" alt="{{ $item->name }}">
                    <div class="flex-1 w-full">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold">{{ $item->name }}</span>
                            <span class="text-blue-600 font-bold">₹{{ number_format($price, 2) }}</span>
                        </div>
                        <div class="flex items-center gap-2 mt-2 flex-wrap">
                            <a href="{{ route('user.cart.update', ['action' => 'dec', 'id' => $item->product_id]) }}" class="bg-gray-200 px-2 rounded hover:bg-gray-300 {{ $qty <= 1 ? 'opacity-50 pointer-events-none' : '' }}">-</a>
                            <span>{{ $qty }}</span>
                            <a href="{{ route('user.cart.update', ['action' => 'inc', 'id' => $item->product_id]) }}" class="bg-gray-200 px-2 rounded hover:bg-gray-300 {{ $qty >= $item->stock ? 'opacity-50 pointer-events-none' : '' }}">+</a>
                            <a href="{{ route('user.cart.update', ['action' => 'del', 'id' => $item->product_id]) }}" class="ml-auto text-red-500 hover:underline text-sm">Remove</a>
                        </div>
                        <div class="mt-1 text-right text-gray-500">Subtotal: ₹{{ number_format($total, 2) }}</div>
                    </div>
                </div>
            @endforeach

            <div class="text-right font-bold text-lg text-blue-700 mt-4">
                Grand Total: ₹{{ number_format($grand, 2) }}
            </div>

            <div class="flex justify-between mt-4">
                <a href="{{ route('user.products') }}" class="inline-block bg-gray-400 text-white px-6 py-2 rounded-lg shadow hover:bg-gray-500 transition">Continue Shopping</a>
                <a href="{{ route('user.checkout') }}" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700 transition">Proceed to Checkout</a>
            </div>
        </div>
    @else
        <div class="text-center text-gray-500 py-12">
            Your cart is empty.
            <div class="mt-4">
                <a href="{{ route('user.products') }}" class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700">Shop Now</a>
            </div>
        </div>
    @endif
</div>

<script>
    document.getElementById('nav-toggle').addEventListener('click', function () {
        document.getElementById('nav-menu').classList.toggle('hidden');
    });
</script>

</body>
</html>
