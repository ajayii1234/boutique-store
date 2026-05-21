@extends('admin.layout')

@section('content')

<h1 class="text-4xl font-bold mb-10">
    Orders
</h1>

<div class="bg-white rounded shadow overflow-hidden">

    <table class="w-full">

        <thead class="bg-gray-100">

            <tr>
                <th class="p-4 text-left">Order</th>
                <th class="p-4 text-left">Customer</th>
                <th class="p-4 text-left">Amount</th>
                <th class="p-4 text-left">Payment</th>
                <th class="p-4 text-left">Status</th>
                <th class="p-4 text-left">Action</th>
            </tr>

        </thead>

        <tbody>

            @forelse($orders as $order)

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
                        {{ ucfirst($order->payment_status) }}
                    </td>

                    <td class="p-4">
                        {{ ucfirst($order->order_status) }}
                    </td>

                    <td class="p-4">

                        <a href="{{ route('orders.show', $order->id) }}"
                           class="bg-black text-white px-4 py-2 rounded">

                            View

                        </a>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="p-4 text-center">
                        No orders found
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div class="mt-6">

    {{ $orders->links() }}

</div>

@endsection