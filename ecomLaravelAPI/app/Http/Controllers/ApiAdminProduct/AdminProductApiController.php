<?php

namespace App\Http\Controllers\ApiAdminProduct;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CartItem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class AdminProductApiController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');

        $query = CartItem::query();

        if ($category) {
            $query->where('category', $category);
        }

        $products = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'products' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'productName' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'productDesc' => 'required|string',
            'productPrice' => 'required|numeric|min:0.01',
            'image_url' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        if ($request->hasFile('image_url')) {
            $image = $request->file('image_url');
            $imagePath = $image->store('uploads', 'public');
            $imageUrl = 'storage/' . $imagePath;
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Image upload failed.',
            ], 400);
        }

        $product = CartItem::create([
            'product_name' => $request->productName,
            'category' => $request->category,
            'product_description' => $request->productDesc,
            'product_price' => $request->productPrice,
            'image_url' => $imageUrl,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product added successfully!',
            'product' => $product,
        ], 201);
    }


    public function viewProducts(Request $request)
{
    $category = $request->query('category');

    $query = \App\Models\CartItem::query();

    if ($category) {
        $query->where('category', $category);
    }

    $products = $query->orderBy('created_at', 'desc')->get();

    return response()->json([
        'success' => true,
        'products' => $products,
        'selectedCategory' => $category,
    ]);
}

public function updateProduct(Request $request, $id)
{
    $product = \App\Models\CartItem::findOrFail($id);

    $validated = $request->validate([
        'name'        => 'required|string|max:255',
        'category'    => 'required|string|max:255',
        'price'       => 'required|numeric|min:0.01',
        'description' => 'required|string|max:1000',
        'image_url'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('image_url')) {
        $image = $request->file('image_url');
        $imagePath = $image->store('uploads', 'public');
        $product->image_url = 'storage/' . $imagePath;
    }

    $product->product_name = $validated['name'];
    $product->category = $validated['category'];
    $product->product_price = $validated['price'];
    $product->product_description = $validated['description'];
    $product->save();

    return response()->json([
        'success' => true,
        'message' => 'Product updated successfully.',
        'product' => $product
    ]);
}


public function updateStockApi(Request $request)
{
    try {
        $validated = $request->validate([
            'id'    => 'required|integer|exists:cart_items,id',
            'stock' => 'required|integer|min:0',
        ]);

        $product = CartItem::findOrFail($validated['id']);
        $product->stock = $validated['stock'];
        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Stock updated successfully.',
            'product' => $product
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'errors'  => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to update stock.',
            'error'   => $e->getMessage()
        ], 500);
    }
}


public function deleteProductApi(Request $request)
{
    $id = $request->query('id');

    if (!$id || !is_numeric($id)) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid product ID.'
        ], 400);
    }

    $product = CartItem::find($id);

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found.'
        ], 404);
    }

    $product->delete();

    return response()->json([
        'success' => true,
        'message' => 'Product deleted successfully.'
    ], 200);
  }
}