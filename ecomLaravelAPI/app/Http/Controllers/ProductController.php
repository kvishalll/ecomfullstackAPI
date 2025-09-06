<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class ProductController extends Controller
{
    public function index(Request $request)
{
    $category = $request->query('category');

    $query = \App\Models\CartItem::query();

    if ($category) {
        $query->where('category', $category);
    }

    $products = $query->orderBy('created_at', 'desc')->get();

    $products = CartItem::when($category, function ($query, $category) {
        return $query->where('category', $category);
    })->paginate(6); 

    return view('user.products', compact('products', 'category'));
}


    public function showAddForm()
{
    return view('admin.add_to_product');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'productName' => 'required|string|max:255',
        'category' => 'required|string|max:255',
        'productDesc' => 'required|string',
        'productPrice' => 'required|numeric|min:0.01',
        'image_url' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('image_url')) {
        $image = $request->file('image_url');
        $imagePath = $image->store('uploads', 'public');
    } else {
        return back()->with('error', 'Image upload failed.');
    }

    \App\Models\CartItem::create([
        'product_name' => $validated['productName'],
        'category' => $validated['category'],
        'product_price' => $validated['productPrice'],
        'product_description' => $validated['productDesc'],
        'image_url' => 'storage/' . $imagePath,
    ]);

    return redirect()->route('admin.add-to-product')->with('success', 'Product added successfully!');
}

public function adminViewProduct(Request $request)
{
    $category = $request->query('category');
    $query = \App\Models\CartItem::query();

    if ($category) {
        $query->where('category', $category);
    }
    $products = $query->orderBy('created_at', 'desc')->paginate(7)->withQueryString();

    $totalProducts = \App\Models\CartItem::count();
    $totalOrders = \App\Models\Order::count();
    $revenueTotal = \App\Models\Order::select(DB::raw('SUM(product_price * quantity) as total'))->value('total') ?? 0;


    return view('admin.view_product', [
        'products' => $products,
        'selectedCategory' => $category,
        'totalProducts' => $totalProducts,
        'totalOrders' => $totalOrders,
        'revenueTotal' => $revenueTotal,
    ]);
}


public function adminViewOrders()
{
    $orders = Order::orderBy('created_at', 'desc')->get();
    $orders = Order::orderBy('created_at', 'desc')->paginate(7);
    return view('admin.view_orders', compact('orders'));
}


public function edit(Request $request)
{
    $id = $request->query('id');
    $product = \App\Models\CartItem::findOrFail($id);

    return view('admin.update_product', ['product' => $product]);
}

public function update(Request $request)
{
    $id = $request->input('id');
    $product = \App\Models\CartItem::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'category' => 'required|string|max:255',
        'price' => 'required|numeric|min:0.01',
        'description' => 'required|string|max:1000',
        'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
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

    return redirect('/admin/view-product')->with('success', 'Product updated successfully!');
}


public function updateStock(Request $request)
{
    $validated = $request->validate([
        'id' => 'required|integer|exists:cart_items,id',
        'stock' => 'required|integer|min:0',
    ]);

    $product = \App\Models\CartItem::find($validated['id']);
    $product->stock = $validated['stock'];
    $product->save();

    return redirect()->back()->with('success', 'Stock updated successfully.');
}


public function deleteProduct(Request $request)
{
    $id = $request->query('id');

    if (!$id || !is_numeric($id)) {
        abort(400, 'Invalid request');
    }

    $product = \App\Models\CartItem::find($id);

    if (!$product) {
        abort(404, 'Product not found');
    }

    $product->delete();

    return redirect()->route('admin.view-products')->with('success', 'Product deleted successfully.');
  }
}