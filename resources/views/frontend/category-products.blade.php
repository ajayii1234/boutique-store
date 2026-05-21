@extends('frontend.layout')

@section('title',
$category->name . ' | Boutique Store')

@section('meta_description',
'Shop ' . $category->name . ' collection online.')

@section('meta_keywords',
$category->name . ', boutique fashion')

@section('og_title',
$category->name . ' Collection')

@section('og_description',
'Browse our latest ' . $category->name . ' collection.')

@section('content')

<section class="py-16">

    <div class="max-w-7xl mx-auto px-4">

        <!-- Header -->
        <div class="mb-10">

            <h1 class="text-4xl font-bold mb-3">
                {{ $category->name }}
            </h1>

            <p class="text-gray-600">
                Browse our latest collections
            </p>

        </div>

        <!-- Search + Sorting -->
        <form method="GET"
              class="grid md:grid-cols-3 gap-4 mb-10">

            <!-- Search -->
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search products..."
                   class="border rounded px-4 py-3">

            <!-- Sorting -->
            <select name="sort"
                    class="border rounded px-4 py-3">

                <option value="">
                    Latest Products
                </option>

                <option value="popular"
                    {{ request('sort') == 'popular' ? 'selected' : '' }}>
                    Most Popular
                </option>

                <option value="price_low"
                    {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                    Price Low to High
                </option>

                <option value="price_high"
                    {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                    Price High to Low
                </option>

            </select>

            <!-- Button -->
            <button class="bg-black text-white rounded px-6 py-3">
                Apply
            </button>

        </form>

        <!-- Products -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

            @forelse($products as $product)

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

            @empty

                <div class="col-span-4 text-center py-10">

                    <p class="text-gray-500">
                        No products found
                    </p>

                </div>

            @endforelse

        </div>

        <!-- Pagination -->
        <div class="mt-10">

            {{ $products->withQueryString()->links() }}

        </div>

    </div>

</section>

@endsection