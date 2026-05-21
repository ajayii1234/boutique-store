@extends('frontend.layout')

@section('content')

<section class="py-16">

    <div class="max-w-6xl mx-auto px-4">

        <h1 class="text-4xl font-bold mb-10">
            Shopping Cart
        </h1>

        @if(session('success'))

            <div class="bg-green-100 text-green-700 p-4 rounded mb-6">
                {{ session('success') }}
            </div>

        @endif

        @php
            $total = 0;
        @endphp

        @if(count($cart) > 0)

            <div class="bg-white shadow rounded overflow-hidden">

                <table class="w-full">

                    <thead class="bg-gray-100">

                        <tr>
                            <th class="p-4 text-left">Product</th>
                            <th class="p-4 text-left">Price</th>
                            <th class="p-4 text-left">Quantity</th>
                            <th class="p-4 text-left">Total</th>
                            <th class="p-4 text-left">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($cart as $item)

                            @php
                                $itemTotal = $item['price'] * $item['quantity'];
                                $total += $itemTotal;
                            @endphp

                            <tr class="border-t">

                                <td class="p-4 flex items-center gap-4">

                                    @if($item['image'])

                                        <img src="{{ asset('storage/' . $item['image']) }}"
                                             class="w-20 h-20 object-cover rounded" loading="lazy">

                                    @endif

                                    <span>
                                        {{ $item['name'] }}
                                    </span>

                                </td>

                                <td class="p-4">
                                    ₦{{ number_format($item['price'], 2) }}
                                </td>

                                <td class="p-4">

                                    <form action="{{ route('cart.update', $item['id']) }}"
                                          method="POST"
                                          class="flex items-center gap-2">

                                        @csrf

                                        <input type="number"
                                               name="quantity"
                                               value="{{ $item['quantity'] }}"
                                               min="1"
                                               class="w-20 border rounded px-2 py-1">

                                        <button class="bg-black text-white px-3 py-1 rounded">
                                            Update
                                        </button>

                                    </form>

                                </td>

                                <td class="p-4 font-bold">
                                    ₦{{ number_format($itemTotal, 2) }}
                                </td>

                                <td class="p-4">

                                    <form action="{{ route('cart.remove', $item['id']) }}"
                                          method="POST">

                                        @csrf

                                        <button class="bg-red-500 text-white px-3 py-1 rounded">
                                            Remove
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <!-- Totals -->
            <div class="mt-8 flex justify-end">

                <div class="bg-gray-100 p-6 rounded w-full md:w-96">

                    <h2 class="text-2xl font-bold mb-4">
                        Cart Total
                    </h2>

                    <div class="flex justify-between mb-4">

                        <span>Subtotal</span>

                        <span class="font-bold">
                            ₦{{ number_format($total, 2) }}
                        </span>

                    </div>

                    <a href="{{ route('checkout.index') }}"
                       class="block bg-black text-white text-center py-3 rounded">

                        Proceed To Checkout

                    </a>

                </div>

            </div>

        @else

            <div class="text-center py-20">

                <h2 class="text-2xl font-bold mb-4">
                    Your cart is empty
                </h2>

                <a href="/"
                   class="bg-black text-white px-6 py-3 rounded">

                    Continue Shopping

                </a>

            </div>

        @endif

    </div>

</section>

@endsection