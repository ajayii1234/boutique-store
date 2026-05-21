@extends('admin.layout')

@section('content')

<h1 class="text-4xl font-bold mb-10">
    Order Details
</h1>

@if(session('success'))

    <div class="bg-green-100 text-green-700 p-4 rounded mb-6">
        {{ session('success') }}
    </div>

@endif

<!-- Order Info -->
<div class="grid md:grid-cols-2 gap-6 mb-10">

    <div class="bg-white p-6 rounded shadow">

        <h2 class="text-2xl font-bold mb-4">
            Customer Information
        </h2>

        <p class="mb-2">
            <strong>Name:</strong>
            {{ $order->customer_name }}
        </p>

        <p class="mb-2">
            <strong>Email:</strong>
            {{ $order->customer_email }}
        </p>

        <p class="mb-2">
            <strong>Phone:</strong>
            {{ $order->customer_phone }}
        </p>

        <p>
            <strong>Address:</strong>
            {{ $order->customer_address }}
        </p>

    </div>

    <div class="bg-white p-6 rounded shadow">

        <h2 class="text-2xl font-bold mb-4">
            Order Summary
        </h2>

        <p class="mb-2">
            <strong>Order Number:</strong>
            {{ $order->order_number }}
        </p>

        <p class="mb-2">
            <strong>Payment Status:</strong>
            {{ ucfirst($order->payment_status) }}
        </p>

        <p class="mb-4">
            <strong>Total Amount:</strong>
            ₦{{ number_format($order->total_amount, 2) }}
        </p>

        <!-- Update Status -->
        <form action="{{ route('orders.update', $order->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">

                <label class="block mb-2">
                    Order Status
                </label>

                <select name="order_status"
                        class="w-full border rounded px-4 py-3">

                    <option value="pending"
                        {{ $order->order_status == 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="processing"
                        {{ $order->order_status == 'processing' ? 'selected' : '' }}>
                        Processing
                    </option>

                    <option value="shipped"
                        {{ $order->order_status == 'shipped' ? 'selected' : '' }}>
                        Shipped
                    </option>

                    <option value="delivered"
                        {{ $order->order_status == 'delivered' ? 'selected' : '' }}>
                        Delivered
                    </option>

                </select>

            </div>

            <button class="bg-black text-white px-6 py-3 rounded">

                Update Order

            </button>

        </form>

    </div>

</div>

<!-- Ordered Products -->
<div class="bg-white rounded shadow overflow-hidden">

    <div class="p-6 border-b">

        <h2 class="text-2xl font-bold">
            Ordered Products
        </h2>

    </div>

    <table class="w-full">

        <thead class="bg-gray-100">

            <tr>
                <th class="p-4 text-left">Product</th>
                <th class="p-4 text-left">Price</th>
                <th class="p-4 text-left">Quantity</th>
                <th class="p-4 text-left">Total</th>
            </tr>

        </thead>

        <tbody>

            @foreach($order->items as $item)

                <tr class="border-t">

                    <td class="p-4">
                        {{ $item->product->name ?? 'Deleted Product' }}
                    </td>

                    <td class="p-4">
                        ₦{{ number_format($item->price, 2) }}
                    </td>

                    <td class="p-4">
                        {{ $item->quantity }}
                    </td>

                    <td class="p-4 font-bold">
                        ₦{{ number_format($item->total, 2) }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection