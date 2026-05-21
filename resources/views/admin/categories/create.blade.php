@extends('admin.layout')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Create Category
</h1>

<form action="{{ route('categories.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow">

    @csrf

    <div class="mb-4">

        <label class="block mb-2 font-medium">
            Category Name
        </label>

        <input type="text"
               name="name"
               class="w-full border rounded px-4 py-2">

        @error('name')
            <p class="text-red-500 text-sm">
                {{ $message }}
            </p>
        @enderror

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
        Save Category
    </button>

</form>

@endsection