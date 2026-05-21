@php
use Illuminate\Support\Str;
@endphp

@extends('frontend.layout')

@section('title', $product->name . ' | Boutique Store')

@section('meta_description',
Str::limit(strip_tags($product->description), 160))

@section('meta_keywords',
$product->name . ', boutique fashion, online shopping')

@section('og_title',
$product->name)

@section('og_description',
Str::limit(strip_tags($product->description), 160))

@section('og_image',
$product->images->first()
? asset('storage/' . $product->images->first()->image)
: asset('images/logo.png'))

@section('content')

<section class="py-16">

    <div class="max-w-7xl mx-auto px-4">

        <div class="grid md:grid-cols-2 gap-10">

            <!-- Images -->
            <div>

                @if($product->images->first())

                    <img src="{{ asset('storage/' . $product->images->first()->image) }}"
                         class="w-full rounded-lg mb-4" loading="lazy">

                @endif

                <div class="grid grid-cols-4 gap-4">

                    @foreach($product->images as $image)

                        <img src="{{ asset('storage/' . $image->image) }}"
                             class="w-full h-24 object-cover rounded" loading="lazy">

                    @endforeach

                </div>

            </div>

            <!-- Product Info -->
            <div>

                <p class="text-pink-500 mb-2">
                    {{ $product->category->name }}
                </p>

                <h1 class="text-4xl font-bold mb-4">
                    {{ $product->name }}
                </h1>

                <div class="flex items-center gap-4 mb-6">

                    <span class="text-3xl font-bold">
                        ₦{{ number_format($product->discount_price ?? $product->price, 2) }}
                    </span>

                    @if($product->discount_price)

                        <span class="text-gray-400 line-through text-xl">
                            ₦{{ number_format($product->price, 2) }}
                        </span>

                    @endif

                </div>

                <p class="text-gray-600 leading-8 mb-8">
                    {{ $product->description }}
                </p>

                <form action="{{ route('cart.add', $product->id) }}"
                method="POST">

                @csrf

                <button class="bg-black text-white px-8 py-4 rounded w-full">
                    Add To Cart
                </button>

            </form>


            <form action="{{ route('wishlist.add', $product->id) }}"
            method="POST"
            class="mt-4">

            @csrf

            <button
                class="w-full border border-black py-4 rounded">

                Add To Wishlist

            </button>

        </form>

            </div>

        </div>

    </div>

</section>

<!-- Related Products -->
<section class="pb-16">

    <div class="max-w-7xl mx-auto px-4">

        <h2 class="text-3xl font-bold mb-10">
            Related Products
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

            @foreach($relatedProducts as $related)

                <a href="{{ route('products.show', $related->slug) }}"
                   class="border rounded overflow-hidden hover:shadow-xl transition">

                    @if($related->images->first())

                        <img src="{{ asset('storage/' . $related->images->first()->image) }}"
                             class="w-full h-72 object-cover" loading="lazy">

                    @endif

                    <div class="p-4">

                        <h3 class="font-semibold mb-2">
                            {{ $related->name }}
                        </h3>

                        <p class="font-bold">
                            ₦{{ number_format($related->discount_price ?? $related->price, 2) }}
                        </p>

                    </div>

                </a>

            @endforeach

        </div>

    </div>

</section>

@endsection