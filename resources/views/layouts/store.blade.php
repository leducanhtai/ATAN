<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Atan Shop' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-950 antialiased">
    <header class="sticky top-0 z-40 border-b border-zinc-200 bg-white/95 backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="grid h-9 w-9 place-items-center rounded bg-emerald-600 font-bold text-white">AS</span>
                <span class="text-lg font-semibold tracking-normal">Atan Shop</span>
            </a>

            <div class="hidden items-center gap-6 text-sm font-medium text-zinc-700 md:flex">
                <a class="hover:text-emerald-700" href="{{ route('home') }}">Home</a>
                <a class="hover:text-emerald-700" href="{{ route('products') }}">Products</a>
                <a class="hover:text-emerald-700" href="{{ route('admin.dashboard') }}">Admin</a>
            </div>

            <div class="flex items-center gap-2">
                <form action="{{ route('products.search') }}" method="GET" class="hidden sm:block">
                    <label class="sr-only" for="nav-search">Search products</label>
                    <input
                        id="nav-search"
                        name="q"
                        value="{{ request('q') }}"
                        class="h-9 w-48 rounded border border-zinc-300 bg-white px-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
                        placeholder="Search products"
                    >
                </form>
                <a href="{{ route('login') }}" class="rounded bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-700">Login</a>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-zinc-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-8 text-sm text-zinc-500 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <p>&copy; {{ date('Y') }} Atan Shop. Online electronics store.</p>
            <div class="flex gap-4">
                <span>Secure checkout</span>
                <span>Fast support</span>
                <span>Campus delivery</span>
            </div>
        </div>
    </footer>
</body>
</html>
