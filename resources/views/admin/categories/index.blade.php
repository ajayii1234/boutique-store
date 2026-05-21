@extends('admin.layout')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold">
        Categories
    </h1>

    <a href="{{ route('categories.create') }}"
       class="bg-black text-white px-4 py-2 rounded">
        Add Category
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
                <th class="p-4 text-left">Name</th>
                <th class="p-4 text-left">Slug</th>
                <th class="p-4 text-left">Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($categories as $category)

                <tr class="border-t">

                    <td class="p-4">

                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}"
                                 class="w-16 h-16 object-cover rounded">
                        @endif

                    </td>

                    <td class="p-4">
                        {{ $category->name }}
                    </td>

                    <td class="p-4">
                        {{ $category->slug }}
                    </td>

                    <td class="p-4 flex gap-2">

                        <a href="{{ route('categories.edit', $category) }}"
                           class="bg-blue-500 text-white px-3 py-1 rounded">
                            Edit
                        </a>

                        <form action="{{ route('categories.destroy', $category) }}"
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
                    <td colspan="4" class="p-4 text-center">
                        No categories found
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection