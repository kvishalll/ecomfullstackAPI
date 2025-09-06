@extends('layouts.admin')

@section('title', 'Add Product')

@section('content')
<div class="max-w-5xl mx-auto p-6 space-y-6">
    @if(session('success'))
        <div class="mt-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mt-4 p-3 bg-red-100 text-red-800 rounded">{{ $errors->first() }}</div>
    @endif
    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.add-to-product') }}" class="bg-white shadow rounded-lg p-6 space-y-6">
        @csrf
        <h2 class="text-xl font-bold text-gray-700 mb-4">Add Product</h2>
        <div class="grid sm:grid-cols-5 gap-4">
            <input name="productName" type="text" placeholder="Product Name" class="border rounded p-2" required>
            <select name="category" class="border rounded p-2" required>
                <option value="">Select Category</option>
                <option value="Electronics">Electronics</option>
                <option value="Books">Books</option>
                <option value="Clothing">Clothing</option>
                <option value="Home">Home</option>
                <option value="Other">Other</option>
            </select>
            <input name="productPrice" type="number" step="0.01" placeholder="Price" class="border rounded p-2" required>
            <input name="productDesc" type="text" placeholder="Description" class="border rounded p-2" required>
            <input type="file" name="image_url" accept="image/*" class="border rounded p-2" required>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 col-span-5">Add Product</button>
        </div>
    </form>
    <div class="mt-4">
        <a href="{{ url('/admin/view-product') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">View Products</a>
    </div>
</div>
@endsection
