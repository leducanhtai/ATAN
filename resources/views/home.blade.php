@extends('layouts.store', ['title' => 'Atan Shop - Home'])

@section('content')
    <section class="bg-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-[1.1fr_0.9fr] md:items-center lg:px-8">
            <div class="max-w-2xl">
                <p class="mb-3 text-sm font-semibold uppercase tracking-wide text-emerald-700">Campus electronics store</p>
                <h1 class="text-4xl font-bold tracking-normal text-zinc-950 sm:text-5xl">Everyday tech for labs, classes, and late-night builds.</h1>
                <p class="mt-5 text-base leading-7 text-zinc-600">Browse practical laptops, accessories, monitors, audio gear, and office essentials with a simple e-commerce workflow.</p>
                <form action="{{ route('products.search') }}" method="GET" class="mt-7 flex max-w-xl flex-col gap-3 sm:flex-row">
                    <label class="sr-only" for="hero-search">Search products</label>
                    <input id="hero-search" name="q" class="h-12 flex-1 rounded border border-zinc-300 px-4 outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="Try laptop, keyboard, headphones">
                    <button class="h-12 rounded bg-emerald-600 px-6 font-semibold text-white hover:bg-emerald-700">Search</button>
                </form>
            </div>
            <div class="overflow-hidden rounded border border-zinc-200 bg-zinc-100">
                <img class="h-full min-h-80 w-full object-cover" src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1000&q=80" alt="Desk with laptop and accessories">
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-semibold tracking-normal">Featured Products</h2>
                <p class="mt-1 text-sm text-zinc-600">Popular items from the current catalog.</p>
            </div>
            <a class="text-sm font-semibold text-emerald-700 hover:text-emerald-800" href="{{ route('products') }}">View all</a>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($featuredProducts as $product)
                <article class="overflow-hidden rounded border border-zinc-200 bg-white shadow-sm">
                    <a href="{{ route('product.detail', $product['slug']) }}">
                        <img class="h-44 w-full object-cover" src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                    </a>
                    <div class="p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">{{ $product['category'] }}</p>
                        <h3 class="mt-2 font-semibold">
                            <a class="hover:text-emerald-700" href="{{ route('product.detail', $product['slug']) }}">{{ $product['name'] }}</a>
                        </h3>
                        <div class="mt-3 flex items-center justify-between">
                            <span class="font-semibold">${{ number_format($product['price'], 2) }}</span>
                            <span class="text-sm text-zinc-500">{{ number_format($product['rating'], 1) }}/5</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
