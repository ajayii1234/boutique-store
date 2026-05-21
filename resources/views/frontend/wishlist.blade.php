@extends('frontend.layout')

@section('content')

<section class="py-16">

    <div class="max-w-7xl mx-auto px-4">

        <h1 class="text-4xl font-bold mb-10">
            My Wishlist
        </h1>

        @if(count($wishlist))

            <div class="grid md:grid-cols-4 gap-6">

                @foreach($wishlist as $item)

                    <div class="border rounded overflow-hidden">

                        @if($item['image'])

                            <img
                                src="{{ asset('storage/'.$item['image']) }}"
                                class="w-full h-72 object-cover" loading="lazy">

                        @endif

                        <div class="p-4">

                            <h3 class="font-semibold mb-2">
                                {{ $item['name'] }}
                            </h3>

                            <p class="font-bold mb-4">
                                ₦{{ number_format($item['price'], 2) }}
                            </p>

                            <form method="POST"
                                  action="{{ route('wishlist.remove', $item['id']) }}">

                                @csrf

                                <button
                                    class="w-full bg-red-500 text-white py-2 rounded">

                                    Remove

                                </button>

                            </form>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="text-center py-20">

                <h2 class="text-2xl font-bold">
                    Your wishlist is empty
                </h2>

            </div>

        @endif

    </div>

</section>

@endsection