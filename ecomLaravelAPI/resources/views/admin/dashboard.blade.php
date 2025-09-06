@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-extrabold text-gray-800">📊 Admin Dashboard</h1>
        <a href="#" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            <i class="fas fa-download fa-sm mr-2"></i> Generate Report
        </a>
    </div>

    {{-- Hero Image --}}
<div class="mb-6">
    <img src="{{ asset('img/dashboard.jpeg') }}" 
         alt="Dashboard Banner" 
         class="rounded-lg shadow-md w-full h-60 object-cover">
</div>


    {{-- Welcome Message --}}
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-gray-800 mb-2">Welcome, {{ Auth::user()->first_name ?? 'Admin' }}! 🎉</h2>
        <p class="text-gray-700 text-lg">
            Your command center for managing everything from <span class="font-medium text-blue-600">products</span> and <span class="font-medium text-green-600">orders</span> to user activity and reports.
        </p>
        <p class="text-gray-600 mt-2">
            Navigate using the sidebar to add new products, track customer orders, or analyze performance trends.
        </p>
    </div>

    @isset($totalProducts, $totalOrders, $revenueTotal)
    {{-- Dashboard Quick Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-100 border-l-4 border-blue-500 p-4 rounded-lg shadow-sm">
            <h3 class="text-lg font-semibold text-blue-800">Total Products</h3> 
            <p class="text-xl font-bold text-blue-900">{{ $totalProducts }}</p> 
        </div>
        <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded-lg shadow-sm">
            <h3 class="text-lg font-semibold text-green-800">Total Orders</h3>
            <p class="text-xl font-bold text-green-900">{{ $totalOrders }}</p>
        </div>
        <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded-lg shadow-sm">
            <h3 class="text-lg font-semibold text-yellow-800">Total Revenue (All Time)</h3>
            <p class="text-xl font-bold text-yellow-900">₹{{ number_format($revenueTotal, 2) }}</p>
        </div>
    </div>
@endisset

@endsection
