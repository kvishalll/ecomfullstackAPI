<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->product_name }} - Product View</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- Navbar --}}
    @include('partials.navbar')

    <!-- Product Details -->
    <div class="flex justify-center mt-8">
        <div class="bg-white rounded-lg shadow-lg p-8 max-w-lg w-full">
            <img src="{{ asset($product->image_url) }}" alt="Product" class="w-48 h-48 object-cover rounded mx-auto mb-4 border">
            <h1 class="text-2xl font-bold mb-2">{{ $product->product_name }}</h1>
            <div class="mb-2 text-gray-600">Category: {{ $product->category }}</div>
            <div class="mb-2 text-blue-700 font-semibold">Price: ₹{{ number_format($product->product_price, 2) }}</div>
            <div class="mb-4">{{ $product->product_description }}</div>
            <div class="mb-4">
                <span class="font-semibold">Stock:</span>
                @if($product->stock > 0)
                    <span class="text-green-700">{{ $product->stock }}</span>
                @else
                    <span class="text-red-600">Out of Stock</span>
                @endif
            </div>
            @if($product->stock > 0)
                <a href="{{ url('/add-to-cart?id=' . $product->id . '&qty=1') }}"
                   class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700 transition">Add to Cart</a>
            @else
                <span class="bg-gray-300 text-gray-700 px-6 py-2 rounded shadow cursor-not-allowed">Out of Stock</span>
            @endif
            <a href="{{ route('user.products') }}" class="ml-4 text-blue-600 hover:underline">Back to Products</a>
        </div>
    </div>

    <script>
        document.getElementById('nav-toggle').addEventListener('click', function () {
            const menu = document.getElementById('nav-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
