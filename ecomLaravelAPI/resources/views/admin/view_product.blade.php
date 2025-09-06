<!-- filepath: a:\Vishal\Laravel Project\ecomLaravel\resources\views\admin\view_product.blade.php -->
@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold text-gray-700 mb-4">Product List</h2>
    @if(session('success'))
    <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif


    <form method="GET" class="mb-4">
        <label class="font-semibold mr-2">Filter by Category:</label>
        <select name="category" class="border rounded p-2">
            <option value="">All</option>
            <option value="Electronics" {{ $selectedCategory == 'Electronics' ? 'selected' : '' }}>Electronics</option>
            <option value="Books" {{ $selectedCategory == 'Books' ? 'selected' : '' }}>Books</option>
            <option value="Clothing" {{ $selectedCategory == 'Clothing' ? 'selected' : '' }}>Clothing</option>
            <option value="Home" {{ $selectedCategory == 'Home' ? 'selected' : '' }}>Home</option>
            <option value="Other" {{ $selectedCategory == 'Other' ? 'selected' : '' }}>Other</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded ml-2">Filter</button>
    </form>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border rounded-lg shadow">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="p-2 border">Name</th>
                    <th class="p-2 border">Category</th>
                    <th class="p-2 border">Price</th>
                    <th class="p-2 border">Description</th>
                    <th class="p-2 border">Stock</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="p-2 border">{{ $product->product_name }}</td>
                        <td class="p-2 border">{{ $product->category }}</td>
                        <td class="p-2 border">₹{{ number_format($product->product_price, 2) }}</td>
                        <td class="p-2 border">{{ $product->product_description }}</td>
                        <td class="p-2 border">
                            <form method="POST" action="{{ url('/admin/update-stock') }}" class="flex items-center space-x-2">
                                @csrf
                                <input type="hidden" name="id" value="{{ $product->id }}">
                                <input type="number" name="stock" value="{{ $product->stock ?? 0 }}" min="0" class="border rounded p-1 w-16">
                                <button type="submit" class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600 text-xs">Update</button>
                            </form>
                        </td>
                        <td class="p-2 border">
                            @if(isset($product->stock) && $product->stock == 0)
                                <span class="text-red-600 font-semibold">Out of Stock</span>
                            @else
                                <span class="text-green-600 font-semibold">In Stock</span>
                            @endif
                        </td>
                        <td class="p-2 border space-x-2">
                            <a href="{{ url('/admin/update-product?id=' . $product->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">Update</a>
                            <a href="{{ route('admin.delete-product', ['id' => $product->id]) }}"
                                onclick="return confirm('Are you sure you want to delete this product?');"
                                class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
                                Delete
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-2 text-center text-gray-500">No products available</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{-- Pagination --}}
        <div class="mt-4 flex justify-center">
            {{ $products->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection