<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coffee Shop Dashboard</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen bg-gradient-to-br from-[#f6f1eb] via-[#fdfaf6] to-[#efe6dc] text-gray-800">

<!-- NAVBAR -->
<nav class="sticky top-0 z-50 backdrop-blur bg-white/70 border-b border-brown-200">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <!-- LOGO & MENU -->
        <div class="flex items-center gap-8">

            <!-- LOGO -->
            <div class="flex items-center gap-2 font-bold text-xl text-brown-700">
                <span class="text-2xl">☕</span>
                <span>Coffee Shop</span>
            </div>

            @auth
            <!-- MENU -->
            <div class="hidden md:flex items-center gap-6 text-sm font-medium">

                <a href="/"
                   class="relative hover:text-brown-700 transition
                   {{ request()->is('/') ? 'text-brown-700 font-semibold after:absolute after:-bottom-1 after:left-0 after:w-full after:h-[2px] after:bg-brown-600' : '' }}">
                    Dashboard
                </a>

                <a href="/categories"
                   class="relative hover:text-brown-700 transition
                   {{ request()->is('categories*') ? 'text-brown-700 font-semibold after:absolute after:-bottom-1 after:left-0 after:w-full after:h-[2px] after:bg-brown-600' : '' }}">
                    Category
                </a>

                <a href="/products"
                   class="relative hover:text-brown-700 transition
                   {{ request()->is('products*') ? 'text-brown-700 font-semibold after:absolute after:-bottom-1 after:left-0 after:w-full after:h-[2px] after:bg-brown-600' : '' }}">
                    Product
                </a>

                <a href="/coffee"
                   class="relative hover:text-brown-700 transition
                   {{ request()->is('coffee*') ? 'text-brown-700 font-semibold after:absolute after:-bottom-1 after:left-0 after:w-full after:h-[2px] after:bg-brown-600' : '' }}">
                    Coffee
                </a>

            </div>
            @endauth
        </div>

        <!-- LOGOUT -->
        @auth
        <form method="POST" action="/logout">
            @csrf
            <button
                class="flex items-center gap-2 bg-red-500 text-white text-sm px-5 py-2 rounded-full
                       hover:bg-red-600 transition shadow">
                Logout
            </button>
        </form>
        @endauth

    </div>
</nav>

<!-- CONTENT -->
<main class="max-w-7xl mx-auto px-6 py-8">
    @yield('content')
</main>

</body>
</html>
