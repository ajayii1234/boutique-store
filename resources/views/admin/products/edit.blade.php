@extends('admin.layout')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Edit Product
</h1>

<form action="{{ route('products.update', $product) }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow">

    @csrf
    @method('PUT')

    <div class="grid grid-cols-2 gap-6">

        <div>
            <label class="block mb-2 font-medium">
                Product Name
            </label>

            <input type="text"
                   name="name"
                   value="{{ $product->name }}"
                   class="w-full border rounded px-4 py-2">
        </div>

        <div>
            <label class="block mb-2 font-medium">
                Category
            </label>

            <select name="category_id"
                    class="w-full border rounded px-4 py-2">

                @foreach($categories as $category)

                    <option value="{{ $category->id }}"
                        {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>

                @endforeach

            </select>
        </div>

    </div>

    <div class="mt-6">

        <label class="block mb-2 font-medium">
            Description
        </label>

        <textarea name="description"
                  rows="5"
                  class="w-full border rounded px-4 py-2">{{ $product->description }}</textarea>

    </div>

    <div class="grid grid-cols-3 gap-6 mt-6">

        <div>
            <label class="block mb-2 font-medium">
                Price
            </label>

            <input type="number"
                   step="0.01"
                   name="price"
                   value="{{ $product->price }}"
                   class="w-full border rounded px-4 py-2">
        </div>

        <div>
            <label class="block mb-2 font-medium">
                Discount Price
            </label>

            <input type="number"
                   step="0.01"
                   name="discount_price"
                   value="{{ $product->discount_price }}"
                   class="w-full border rounded px-4 py-2">
        </div>

        <div>
            <label class="block mb-2 font-medium">
                Stock
            </label>

            <input type="number"
                   name="stock"
                   value="{{ $product->stock }}"
                   class="w-full border rounded px-4 py-2">
        </div>

    </div>

    <div class="mt-6">

        <label class="flex items-center gap-2">

            <input type="checkbox"
                   name="featured"
                   value="1"
                   {{ $product->featured ? 'checked' : '' }}>

            Featured Product

        </label>

    </div>

    <div class="mt-6">

        <div class="flex gap-4 flex-wrap mb-4">

            @foreach($product->images as $image)

                <img src="{{ asset('storage/' . $image->image) }}"
                     class="w-24 h-24 object-cover rounded">

            @endforeach

        </div>

        <label class="block mb-2 font-medium">
            Add More Images
        </label>

        <input type="file"
               name="images[]"
               multiple
               class="w-full border rounded px-4 py-2">

    </div>

    <button class="mt-6 bg-black text-white px-6 py-2 rounded">
        Update Product
    </button>

</form>

@endsection