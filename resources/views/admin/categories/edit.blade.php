@extends('admin.layout')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Edit Category
</h1>

<form action="{{ route('categories.update', $category) }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow">

    @csrf
    @method('PUT')

    <div class="mb-4">

        <label class="block mb-2 font-medium">
            Category Name
        </label>

        <input type="text"
               name="name"
               value="{{ $category->name }}"
               class="w-full border rounded px-4 py-2">

    </div>

    <div class="mb-4">

        @if($category->image)
            <img src="{{ asset('storage/' . $category->image) }}"
                 class="w-24 h-24 object-cover rounded mb-4">
        @endif

    </div>

    <div class="mb-6">

        <label class="block mb-2 font-medium">
            Category Image
        </label>

        <input type="file"
               name="image"
               class="w-full border rounded px-4 py-2">

    </div>

    <button class="bg-black text-white px-6 py-2 rounded">
        Update Category
    </button>

</form>

@endsection