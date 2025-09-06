@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow p-6 rounded-xl mt-6">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">Update Product</h2>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.update-product') }}" class="space-y-6">
        @csrf
        <input type="hidden" name="id" value="{{ $product->id }}">

        <div>
            <label class="block mb-1 font-medium text-sm text-gray-700">Product Name</label>
            <input type="text" name="name" value="{{ old('name', $product->product_name) }}" class="w-full border p-3 rounded" required>
        </div>

        <div>
            <label class="block mb-1 font-medium text-sm text-gray-700">Category</label>
            <select name="category" class="w-full border p-3 rounded" required>
                <option value="">Select Category</option>
                @foreach(['Electronics','Books','Clothing','Home','Other'] as $cat)
                    <option value="{{ $cat }}" {{ $product->category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1 font-medium text-sm text-gray-700">Price</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->product_price) }}" class="w-full border p-3 rounded" required>
        </div>

        <div>
            <label class="block mb-1 font-medium text-sm text-gray-700">Description</label>
            <input type="text" name="description" value="{{ old('description', $product->product_description) }}" class="w-full border p-3 rounded" required>
        </div>

        <div>
            <label class="block mb-1 font-medium text-sm text-gray-700">Product Image</label>
            @if($product->image_url)
                <img src="{{ asset($product->image_url) }}" class="w-28 h-28 rounded border mb-2">
            @endif
            <input type="file" name="image_url" accept="image/*" class="block text-sm">
            <p class="text-xs text-gray-500 mt-1">Leave blank to keep current image.</p>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Update</button>
            <a href="{{ url('/admin/view-product') }}" class="w-full text-center bg-gray-500 text-white py-2 rounded hover:bg-gray-600">Cancel</a>
        </div>
    </form>
</div>
@endsection
