<?php

namespace App\Http\Controllers\ApiAdminProduct;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CartItem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;


class AdminOrderApiController extends Controller
{
public function viewOrders()
{
    $orders = Order::orderBy('created_at', 'desc')->get();

    return response()->json([
        'success' => true,
        'orders' => $orders,
    ]);
}

}
