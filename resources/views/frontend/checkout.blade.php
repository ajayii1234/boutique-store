@extends('frontend.layout')

@section('content')

<section class="py-16">

    <div class="max-w-6xl mx-auto px-4">

        <h1 class="text-4xl font-bold mb-10">
            Checkout
        </h1>

        @if(session('error'))

            <div class="bg-red-100 text-red-700 p-4 rounded mb-6">
                {{ session('error') }}
            </div>

        @endif

        <div class="grid md:grid-cols-2 gap-10">

            <!-- Checkout Form -->
            <div>

                <form action="{{ route('checkout.store') }}"
                      method="POST"
                      class="bg-white shadow rounded p-6">

                    @csrf

                    <!-- Full Name -->
                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Full Name
                        </label>

                        <input type="text"
                               name="customer_name"
                               value="{{ old('customer_name') }}"
                               class="w-full border rounded px-4 py-3">

                        @error('customer_name')

                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>

                    <!-- Email -->
                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Email Address
                        </label>

                        <input type="email"
                               name="customer_email"
                               value="{{ old('customer_email') }}"
                               class="w-full border rounded px-4 py-3">

                        @error('customer_email')

                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>

                    <!-- Phone -->
                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Phone Number
                        </label>

                        <input type="text"
                               name="customer_phone"
                               value="{{ old('customer_phone') }}"
                               class="w-full border rounded px-4 py-3">

                        @error('customer_phone')

                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>

                    <!-- Address -->
                    <div class="mb-6">

                        <label class="block mb-2 font-medium">
                            Delivery Address
                        </label>

                        <textarea name="customer_address"
                                  rows="5"
                                  class="w-full border rounded px-4 py-3">{{ old('customer_address') }}</textarea>

                        @error('customer_address')

                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>

                    <!-- Submit -->
                    <button class="w-full bg-black text-white py-4 rounded hover:bg-gray-800 transition">

                        Pay With Paystack

                    </button>

                </form>

            </div>

            <!-- Order Summary -->
            <div>

                <div class="bg-gray-100 rounded p-6">

                    <h2 class="text-2xl font-bold mb-6">
                        Order Summary
                    </h2>

                    @php
                        $total = 0;
                    @endphp

                    @foreach($cart as $item)

                        @php
                            $itemTotal = $item['price'] * $item['quantity'];
                            $total += $itemTotal;
                        @endphp

                        <div class="flex justify-between mb-4">

                            <div>

                                <p class="font-medium">
                                    {{ $item['name'] }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    Quantity: {{ $item['quantity'] }}
                                </p>

                            </div>

                            <div class="font-semibold">

                                ₦{{ number_format($itemTotal, 2) }}

                            </div>

                        </div>

                    @endforeach

                    <hr class="my-6">

                    <div class="flex justify-between text-xl font-bold">

                        <span>Total</span>

                        <span>
                            ₦{{ number_format($total, 2) }}
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection