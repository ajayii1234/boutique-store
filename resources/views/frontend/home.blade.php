@extends('frontend.layout')

@section('content')

<!-- Hero Section -->
<section class="bg-gray-100">

    <div class="max-w-7xl mx-auto px-4 py-24 text-center">

        <h1 class="text-5xl md:text-6xl font-bold mb-6">
            Elegant Fashion For Every Woman
        </h1>

        <p class="text-gray-600 text-lg mb-8">
            Discover trendy boutique collections
        </p>

        <a href="#featured-products"
           class="bg-black text-white px-8 py-4 rounded">
            Shop Now
        </a>

    </div>

</section>

<!-- Categories -->
<section class="py-16">

    <div class="max-w-7xl mx-auto px-4">

        <h2 class="text-3xl font-bold mb-10">
            Shop By Category
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

            @foreach($categories as $category)

            <a href="{{ route('category.show', $category->slug) }}"
            class="border rounded overflow-hidden hover:shadow-lg transition block">

                    @if($category->image)

                        <img src="{{ asset('storage/' . $category->image) }}"
                             class="w-full h-64 object-cover" loading="lazy">

                    @endif

                    <div class="p-4 text-center">

                        <h3 class="font-semibold text-lg">
                            {{ $category->name }}
                        </h3>

                    </div>

                    </a>

            @endforeach

        </div>

    </div>

</section>

<!-- Featured Products -->
<section id="featured-products" class="py-16 bg-gray-50">

    <div class="max-w-7xl mx-auto px-4">

        <div class="flex justify-between items-center mb-10">

            <h2 class="text-3xl font-bold">
                Featured Products
            </h2>

        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

            @foreach($featuredProducts as $product)

                <a href="{{ route('products.show', $product->slug) }}"
                   class="bg-white rounded overflow-hidden shadow hover:shadow-xl transition">

                    @if($product->images->first())

                        <img src="{{ asset('storage/' . $product->images->first()->image) }}"
                             class="w-full h-80 object-cover" loading="lazy">

                    @endif

                    <div class="p-4">

                        <h3 class="font-semibold mb-2">
                            {{ $product->name }}
                        </h3>

                        <div class="flex items-center gap-2">

                            <span class="font-bold text-lg">
                                ₦{{ number_format($product->discount_price ?? $product->price, 2) }}
                            </span>

                            @if($product->discount_price)

                                <span class="text-gray-400 line-through">
                                    ₦{{ number_format($product->price, 2) }}
                                </span>

                            @endif

                        </div>

                    </div>

                </a>

            @endforeach

        </div>

    </div>

</section>

<!-- Latest Products -->
<section class="py-16">

    <div class="max-w-7xl mx-auto px-4">

        <h2 class="text-3xl font-bold mb-10">
            Latest Arrivals
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

            @foreach($latestProducts as $product)

                <a href="{{ route('products.show', $product->slug) }}"
                   class="border rounded overflow-hidden hover:shadow-xl transition">

                    @if($product->images->first())

                        <img src="{{ asset('storage/' . $product->images->first()->image) }}"
                             class="w-full h-80 object-cover" loading="lazy">

                    @endif

                    <div class="p-4">

                        <h3 class="font-semibold mb-2">
                            {{ $product->name }}
                        </h3>

                        <p class="font-bold text-lg">
                            ₦{{ number_format($product->discount_price ?? $product->price, 2) }}
                        </p>

                    </div>

                </a>

            @endforeach

        </div>

    </div>

</section>

@endsection