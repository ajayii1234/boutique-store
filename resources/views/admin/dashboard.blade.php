@extends('admin.layout')

@section('content')

@php

    $totalOrders = \App\Models\Order::count();

    $totalRevenue = \App\Models\Order::where('payment_status', 'paid')
        ->sum('total_amount');

    $totalProducts = \App\Models\Product::count();

    $totalCategories = \App\Models\Category::count();

    $recentOrders = \App\Models\Order::latest()
        ->take(5)
        ->get();

@endphp

<h1 class="text-4xl font-bold mb-10">
    Admin Dashboard
</h1>

<!-- Stats -->
<div class="grid md:grid-cols-4 gap-6 mb-10">

    <div class="bg-white p-6 rounded shadow">

        <h2 class="text-gray-500 mb-2">
            Total Orders
        </h2>

        <p class="text-3xl font-bold">
            {{ $totalOrders }}
        </p>

    </div>

    <div class="bg-white p-6 rounded shadow">

        <h2 class="text-gray-500 mb-2">
            Revenue
        </h2>

        <p class="text-3xl font-bold">
            ₦{{ number_format($totalRevenue, 2) }}
        </p>

    </div>

    <div class="bg-white p-6 rounded shadow">

        <h2 class="text-gray-500 mb-2">
            Products
        </h2>

        <p class="text-3xl font-bold">
            {{ $totalProducts }}
        </p>

    </div>

    <div class="bg-white p-6 rounded shadow">

        <h2 class="text-gray-500 mb-2">
            Categories
        </h2>

        <p class="text-3xl font-bold">
            {{ $totalCategories }}
        </p>

    </div>

</div>

@php

    $mostViewedProducts = \App\Models\Product::orderBy('views', 'desc')
        ->take(5)
        ->get();

    $mostClickedCategories = \App\Models\CategoryClick::selectRaw('category_id, COUNT(*) as total')
        ->groupBy('category_id')
        ->orderByDesc('total')
        ->take(5)
        ->get();

@endphp

<div class="grid md:grid-cols-2 gap-6 mb-10">

    <!-- Most Viewed Products -->
    <div class="bg-white p-6 rounded shadow">

        <h2 class="text-2xl font-bold mb-6">
            Most Viewed Products
        </h2>

        @forelse($mostViewedProducts as $product)

            <div class="flex justify-between mb-4">

                <span>{{ $product->name }}</span>

                <span class="font-bold">
                    {{ $product->views }} views
                </span>

            </div>

        @empty

            <p>No data yet</p>

        @endforelse

    </div>

    <!-- Most Clicked Categories -->
    <div class="bg-white p-6 rounded shadow">

        <h2 class="text-2xl font-bold mb-6">
            Most Clicked Categories
        </h2>

        @forelse($mostClickedCategories as $click)

            <div class="flex justify-between mb-4">

                <span>
                    {{ \App\Models\Category::find($click->category_id)?->name }}
                </span>

                <span class="font-bold">
                    {{ $click->total }} clicks
                </span>

            </div>

        @empty

            <p>No data yet</p>

        @endforelse

    </div>

</div>

<!-- Recent Orders -->
<div class="bg-white rounded shadow overflow-hidden">

    <div class="p-6 border-b">

        <h2 class="text-2xl font-bold">
            Recent Orders
        </h2>

    </div>

    <table class="w-full">

        <thead class="bg-gray-100">

            <tr>
                <th class="p-4 text-left">Order</th>
                <th class="p-4 text-left">Customer</th>
                <th class="p-4 text-left">Amount</th>
                <th class="p-4 text-left">Payment</th>
                <th class="p-4 text-left">Status</th>
            </tr>

        </thead>

        <tbody>

            @forelse($recentOrders as $order)
                
                <tr class="border-t">

                    <td class="p-4">
                        {{ $order->order_number }}
                    </td>

                    <td class="p-4">
                        {{ $order->customer_name }}
                    </td>

                    <td class="p-4">
                        ₦{{ number_format($order->total_amount, 2) }}
                    </td>

                    <td class="p-4">

                        <span class="px-3 py-1 rounded
                            {{ $order->payment_status == 'paid'
                                ? 'bg-green-500'
                                : 'bg-yellow-500' }}">

                            {{ ucfirst($order->payment_status) }}

                        </span>

                    </td>

                    <td class="p-4">

                        <span class="px-3 py-1 rounded text-white bg-blue-500">

                            {{ ucfirst($order->order_status) }}

                        </span>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5" class="p-4 text-center">
                        No orders yet
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection