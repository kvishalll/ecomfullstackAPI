<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Products</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen">

    {{-- Navbar --}}
    @include('partials.navbar')

    <!-- Product Section -->
    <div class="w-full max-w-5xl mx-auto bg-white rounded-xl shadow-lg p-8 mt-6">
        <h1 class="text-3xl font-extrabold text-blue-700 mb-8 text-center tracking-tight">Products</h1>

        <form method="GET" class="mb-8 flex flex-col sm:flex-row items-center justify-center gap-4">
            @csrf
            <label for="category" class="font-semibold text-gray-700">Filter by Category:</label>
            <select name="category" id="category" class="border rounded p-2">
                <option value="">All</option>
                <option value="Electronics" {{ request('category') == 'Electronics' ? 'selected' : '' }}>Electronics</option>
                <option value="Books" {{ request('category') == 'Books' ? 'selected' : '' }}>Books</option>
                <option value="Clothing" {{ request('category') == 'Clothing' ? 'selected' : '' }}>Clothing</option>
                <option value="Home" {{ request('category') == 'Home' ? 'selected' : '' }}>Home</option>
                <option value="Other" {{ request('category') == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Filter</button>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($products as $product)
                <div class="bg-blue-50 rounded-lg shadow p-4 flex flex-col items-center">
                    <a href="{{ route('user.product.view', $product->id) }}">
                        <img src="{{ asset($product->image_url) }}" 
                        alt="{{ $product->product_name }}" 
                        class="w-32 h-32 object-cover rounded mb-4 border border-blue-200 bg-white cursor-pointer hover:scale-105 transition-transform duration-300" />
                    </a>


                    <div class="w-full text-center">
                        <div class="font-bold text-lg text-blue-800 mb-1">{{ $product->product_name }}</div>
                        <div class="text-sm text-gray-500 mb-1">{{ $product->category }}</div>
                        <div class="text-blue-700 font-semibold mb-2">₹{{ number_format($product->product_price, 2) }}</div>
                        <div class="text-gray-700 mb-2">{{ $product->product_description }}</div>
                        <div class="mb-2">
                            <span class="font-semibold">Stock:</span>
                            @if($product->stock > 0)
                                <span class="text-green-700">{{ $product->stock }}</span>
                            @else
                                <span class="text-red-600">Out of Stock</span>
                            @endif
                        </div>
                    </div>
                    <button type="button"
                        class="add-to-cart-btn bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition w-full {{ $product->stock == 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                        data-id="{{ $product->id }}"
                        {{ $product->stock == 0 ? 'disabled' : '' }}
                    >Add to Cart</button>
                </div>
            @empty
                <div class="col-span-3 text-center text-gray-400 py-12">No products available</div>
            @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $products->appends(request()->query())->links('pagination::tailwind') }}
            </div>

        </div>
    </div>

    <script>
    document.getElementById('nav-toggle').addEventListener('click', function () {
        const menu = document.getElementById('nav-menu');
        menu.classList.toggle('hidden');
    });

    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        window.location.href = '/add-to-cart?id=' + encodeURIComponent(id) + '&qty=1';
    });
});
    </script>

</body>
</html>
