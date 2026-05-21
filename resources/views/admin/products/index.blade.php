@extends('admin.layout')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold">
        Products
    </h1>

    <a href="{{ route('products.create') }}"
       class="bg-black text-white px-4 py-2 rounded">
        Add Product
    </a>

</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded shadow overflow-hidden">

    <table class="w-full">

        <thead class="bg-gray-200">
            <tr>
                <th class="p-4 text-left">Image</th>
                <th class="p-4 text-left">Product</th>
                <th class="p-4 text-left">Category</th>
                <th class="p-4 text-left">Price</th>
                <th class="p-4 text-left">Stock</th>
                <th class="p-4 text-left">Featured</th>
                <th class="p-4 text-left">Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($products as $product)

                <tr class="border-t">

                    <td class="p-4">

                        @if($product->images->first())
                            <img src="{{ asset('storage/' . $product->images->first()->image) }}"
                                 class="w-16 h-16 object-cover rounded">
                        @endif

                    </td>

                    <td class="p-4">
                        {{ $product->name }}
                    </td>

                    <td class="p-4">
                        {{ $product->category->name }}
                    </td>

                    <td class="p-4">
                        ₦{{ number_format($product->price, 2) }}
                    </td>

                    <td class="p-4">
                        {{ $product->stock }}
                    </td>

                    <td class="p-4">
                        {{ $product->featured ? 'Yes' : 'No' }}
                    </td>

                    <td class="p-4 flex gap-2">

                        <a href="{{ route('products.edit', $product) }}"
                           class="bg-blue-500 text-white px-3 py-1 rounded">
                            Edit
                        </a>

                        <form action="{{ route('products.destroy', $product) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button class="bg-red-500 text-white px-3 py-1 rounded">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="p-4 text-center">
                        No products found
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection