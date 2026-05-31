<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin - Atan Shop' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-100 text-zinc-950 antialiased">
    <div class="min-h-screen lg:flex">
        <aside class="border-b border-zinc-200 bg-zinc-950 text-white lg:min-h-screen lg:w-64 lg:border-b-0 lg:border-r lg:border-zinc-800">
            <div class="flex items-center justify-between px-4 py-4 lg:block lg:px-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="grid h-9 w-9 place-items-center rounded bg-emerald-500 font-bold text-zinc-950">A</span>
                    <span class="font-semibold">Admin Panel</span>
                </a>
                <a href="{{ route('home') }}" class="text-sm text-zinc-300 hover:text-white lg:mt-6 lg:block">Storefront</a>
            </div>

            <nav class="flex gap-2 overflow-x-auto px-4 pb-4 text-sm lg:block lg:space-y-1 lg:px-3 lg:pb-0">
                <a href="{{ route('admin.dashboard') }}" class="block rounded px-3 py-2 text-zinc-200 hover:bg-zinc-800 hover:text-white">Dashboard</a>
                <a href="{{ route('admin.users') }}" class="block rounded px-3 py-2 text-zinc-200 hover:bg-zinc-800 hover:text-white">Users</a>
                <a href="{{ route('attack.logs') }}" class="block rounded px-3 py-2 text-zinc-200 hover:bg-zinc-800 hover:text-white">Attack Logs</a>
                <a href="{{ route('products') }}" class="block rounded px-3 py-2 text-zinc-200 hover:bg-zinc-800 hover:text-white">Products</a>
                <a href="{{ route('login') }}" class="block rounded px-3 py-2 text-zinc-200 hover:bg-zinc-800 hover:text-white">Login</a>
            </nav>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="border-b border-zinc-200 bg-white">
                <div class="flex flex-col gap-1 px-4 py-5 sm:px-6 lg:px-8">
                    <p class="text-sm font-medium text-emerald-700">{{ $eyebrow ?? 'Operations' }}</p>
                    <h1 class="text-2xl font-semibold tracking-normal">{{ $heading ?? 'Dashboard' }}</h1>
                </div>
            </header>

            <main class="px-4 py-6 sm:px-6 lg:px-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
