<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

          <title>
    @yield('title', 'Boutique Store')
</title>

<meta name="description"
      content="@yield('meta_description', 'Premium boutique fashion store in Nigeria')">

<meta name="keywords"
      content="@yield('meta_keywords', 'fashion, boutique, dresses, shoes, bags')">

<meta name="author"
      content="Boutique Store">

<link rel="canonical"
      href="{{ url()->current() }}">

<!-- Open Graph -->
<meta property="og:type" content="website">

<meta property="og:title"
      content="@yield('og_title', 'Boutique Store')">

<meta property="og:description"
      content="@yield('og_description', 'Premium boutique fashion store')">

<meta property="og:url"
      content="{{ url()->current() }}">

<meta property="og:image"
      content="@yield('og_image', asset('images/logo.png'))">

<!-- Twitter -->
<meta name="twitter:card"
      content="summary_large_image">

<meta name="twitter:title"
      content="@yield('og_title', 'Boutique Store')">

<meta name="twitter:description"
      content="@yield('og_description', 'Premium boutique fashion store')">

<meta name="twitter:image"
      content="@yield('og_image', asset('images/logo.png'))">

    <!-- Fonts -->
    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        body {
            font-family: 'Poppins', sans-serif;
        }

    </style>


<!-- Structured Data -->
<script type="application/ld+json">
{
    "@context":"https://schema.org",
    "@type":"Store",
    "name":"Boutique Store",
    "url":"{{ url('/') }}"
}
</script>

</head>

</head>

<body class="bg-white text-gray-800">

    <!-- Top Bar -->
    <div class="bg-black text-white text-center py-2 text-sm">

        Free nationwide delivery on orders above ₦100,000

    </div>

    <!-- Navbar -->
    <header class="border-b bg-white sticky top-0 z-50 shadow-sm">

        <div class="max-w-7xl mx-auto px-4 py-4">

            <div class="flex items-center justify-between">

                <!-- Logo -->
                <a href="/"
                   class="text-3xl font-bold tracking-wide">

                    Boutique

                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-8">

                    <a href="/"
                       class="hover:text-pink-500 transition">
                        Home
                    </a>

                    @php
                        $navCategories = \App\Models\Category::latest()
                            ->take(5)
                            ->get();
                    @endphp

                    @foreach($navCategories as $navCategory)

                        <a href="{{ route('category.show', $navCategory->slug) }}"
                           class="hover:text-pink-500 transition">

                            {{ $navCategory->name }}

                        </a>

                    @endforeach

                </nav>

                <!-- Right Actions -->
                <div class="flex items-center gap-6">

                <!-- Cart -->
@php
    $cartCount = collect(session('cart', []))
        ->sum('quantity');
@endphp

<a href="{{ route('cart.index') }}"
   class="relative hover:text-pink-500 transition flex items-center">

    <!-- Cart Icon -->
    <svg xmlns="http://www.w3.org/2000/svg"
         class="w-7 h-7"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor">

        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 7h13M9 20a1 1 0 100 2 1 1 0 000-2zm10 0a1 1 0 100 2 1 1 0 000-2z" />
    </svg>

    <!-- Cart Counter -->
    @if($cartCount > 0)

        <span
            class="absolute -top-2 -right-3 bg-pink-600 text-white text-xs font-bold rounded-full min-w-[20px] h-5 flex items-center justify-center px-1">

            {{ $cartCount }}

        </span>

    @endif

</a>


@php
    $wishlistCount = count(session('wishlist', []));
@endphp

<a href="{{ route('wishlist.index') }}"
   class="relative">

    ❤️

    @if($wishlistCount)

        <span
            class="absolute -top-2 -right-3 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">

            {{ $wishlistCount }}

        </span>

    @endif

</a>

                    <!-- Mobile Menu -->
                    <button id="mobileMenuButton"
                            class="md:hidden text-2xl">

                        ☰

                    </button>

                </div>

            </div>

            <!-- Mobile Nav -->
            <div id="mobileMenu"
                 class="hidden md:hidden mt-4 space-y-4">

                <a href="/"
                   class="block hover:text-pink-500">
                    Home
                </a>

                @foreach($navCategories as $navCategory)

                    <a href="{{ route('category.show', $navCategory->slug) }}"
                       class="block hover:text-pink-500">

                        {{ $navCategory->name }}

                    </a>

                @endforeach

            </div>

        </div>

    </header>

    <!-- Success Toast -->
    @if(session('success'))

        <div class="fixed top-24 right-5 bg-green-500 text-white px-6 py-4 rounded shadow-lg z-50">

            {{ session('success') }}

        </div>

    @endif

    <!-- Error Toast -->
    @if(session('error'))

        <div class="fixed top-24 right-5 bg-red-500 text-white px-6 py-4 rounded shadow-lg z-50">

            {{ session('error') }}

        </div>

    @endif

    <!-- Content -->
    <main>

        @yield('content')

    </main>

    <!-- Newsletter -->
    <section class="bg-gray-100 py-16 mt-20">

        <div class="max-w-4xl mx-auto px-4 text-center">

            <h2 class="text-4xl font-bold mb-4">

                Join Our Newsletter

            </h2>

            <p class="text-gray-600 mb-8">

                Get updates on new collections and exclusive offers

            </p>

            <form class="flex flex-col md:flex-row gap-4">

                <input type="email"
                       placeholder="Enter your email"
                       class="flex-1 border rounded px-4 py-4">

                <button class="bg-black text-white px-8 py-4 rounded">

                    Subscribe

                </button>

            </form>

        </div>

    </section>

    <!-- Footer -->
    <footer class="bg-black text-white py-10">

        <div class="max-w-7xl mx-auto px-4">

            <div class="grid md:grid-cols-3 gap-10">

                <div>

                    <h2 class="text-3xl font-bold mb-4">
                        Boutique
                    </h2>

                    <p class="text-gray-400">

                        Elegant fashion for modern women.

                    </p>

                </div>

                <div>

                    <h3 class="text-xl font-semibold mb-4">
                        Quick Links
                    </h3>

                    <div class="space-y-2">

                        <a href="/"
                           class="block hover:text-pink-400">

                            Home

                        </a>

                        <a href="{{ route('cart.index') }}"
                           class="block hover:text-pink-400">

                            Cart

                        </a>

                    </div>

                </div>

                <div>

                    <h3 class="text-xl font-semibold mb-4">
                        Contact
                    </h3>

                    <p class="text-gray-400">
                        Lagos, Nigeria
                    </p>

                    <p class="text-gray-400">
                        support@boutique.com
                    </p>

                </div>

            </div>

            <div class="border-t border-gray-800 mt-10 pt-6 text-center text-gray-500">

                © {{ date('Y') }} Boutique Store. All rights reserved.

            </div>

        </div>

    </footer>

    <!-- Mobile Menu Script -->
    <script>

        const mobileMenuButton = document.getElementById('mobileMenuButton');

        const mobileMenu = document.getElementById('mobileMenu');

        mobileMenuButton.addEventListener('click', () => {

            mobileMenu.classList.toggle('hidden');

        });

    </script>

</body>
</html>