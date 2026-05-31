@extends('layouts.store', ['title' => 'Login - Atan Shop'])

@section('content')
    <section class="mx-auto grid min-h-[calc(100vh-145px)] max-w-7xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-[0.9fr_1.1fr] md:items-center lg:px-8">
        <div class="order-2 overflow-hidden rounded border border-zinc-200 bg-zinc-100 md:order-1">
            <img class="h-full min-h-96 w-full object-cover" src="https://images.unsplash.com/photo-1556742502-ec7c0e9f34b1?auto=format&fit=crop&w=1000&q=80" alt="Online shopping checkout">
        </div>

        <div class="order-1 md:order-2">
            <div class="mx-auto max-w-md rounded border border-zinc-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Account access</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-normal">Sign in</h1>
                <p class="mt-2 text-sm leading-6 text-zinc-600">Access orders, cart, and admin operations from one account.</p>

                @if ($errors->any())
                    <div class="mt-5 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="username" class="mb-2 block text-sm font-medium text-zinc-700">Username</label>
                        <input id="username" name="username" value="{{ old('username') }}" autocomplete="username" class="h-11 w-full rounded border border-zinc-300 px-3 outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="admin">
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-zinc-700">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" class="h-11 w-full rounded border border-zinc-300 px-3 outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="Password">
                    </div>
                    <div class="flex items-center justify-between gap-4 text-sm">
                        <label class="flex items-center gap-2 text-zinc-600">
                            <input type="checkbox" class="rounded border-zinc-300 text-emerald-600 focus:ring-emerald-600">
                            Remember me
                        </label>
                        <a class="font-medium text-emerald-700 hover:text-emerald-800" href="#">Forgot password?</a>
                    </div>
                    <button class="h-11 w-full rounded bg-zinc-900 font-semibold text-white hover:bg-zinc-700">Login</button>
                </form>
            </div>
        </div>
    </section>
@endsection
