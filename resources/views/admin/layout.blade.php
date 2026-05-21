<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <nav class="space-y-4">

<a href="{{ route('admin.dashboard') }}"
   class="block hover:text-pink-400">

    Dashboard

</a>

<a href="/admin/categories"
   class="block hover:text-pink-400">

    Categories

</a>

<a href="/admin/products"
   class="block hover:text-pink-400">

    Products

</a>

<a href="{{ route('orders.index') }}"
   class="block hover:text-pink-400">

    Orders

</a>

<form method="POST"
      action="{{ route('logout') }}">

    @csrf

    <button class="hover:text-red-400">
        Logout
    </button>

</form>

</nav>

    <!-- Main Content -->
    <main class="flex-1 p-8">

        @yield('content')

    </main>

</div>

</body>
</html>