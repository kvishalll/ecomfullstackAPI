@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold text-gray-700 mb-4">📦 All Orders</h2>

    @if($orders->count())
    <div class="overflow-x-auto bg-white border rounded-lg shadow">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="p-3 border">Order ID</th>
                    <th class="p-3 border">User</th>
                    <th class="p-3 border">Email</th>
                    <th class="p-3 border">Product</th>
                    <th class="p-3 border">Category</th>
                    <th class="p-3 border">Price</th>
                    <th class="p-3 border">Qty</th>
                    <th class="p-3 border">Total</th>
                    <th class="p-3 border">Payment</th>
                    <th class="p-3 border">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($orders as $order)
                <tr class="hover:bg-gray-50 transition duration-150">
                    <td class="p-3 border text-gray-800 font-medium">{{ $order->order_id }}</td>
                    <td class="p-3 border">{{ $order->first_name }}</td>
                    <td class="p-3 border text-blue-600">{{ $order->email }}</td>
                    <td class="p-3 border">{{ $order->product_name }}</td>
                    <td class="p-3 border">{{ $order->product_category ?? '' }}</td>
                    <td class="p-3 border">₹{{ number_format($order->product_price, 2) }}</td>
                    <td class="p-3 border">{{ $order->quantity }}</td>
                    <td class="p-3 border text-green-700 font-semibold">₹{{ number_format($order->product_price * $order->quantity, 2) }}</td>
                    <td class="p-3 border text-purple-600">{{ $order->payment_mode ?? '' }}</td>
                    <td class="p-3 border text-gray-600">{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="mt-6 flex justify-center">
            {{ $orders->links() }}
        </div>
    </div>
    @else
    <div class="bg-yellow-50 border-l-4 border-yellow-400 text-yellow-700 p-4 mt-4 rounded">
        No orders found.
    </div>
    @endif
</div>
@endsection
