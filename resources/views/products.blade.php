@extends('layouts.store', ['title' => 'Products - Atan Shop'])

@section('content')
    <section class="border-b border-zinc-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">Catalog</p>
                    <h1 class="mt-2 text-3xl font-semibold tracking-normal">Products</h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-zinc-600">Browse available items, filter by keyword, and inspect product details before checkout.</p>
                </div>
                <form action="{{ route('products.search') }}" method="GET" class="flex w-full flex-col gap-2 sm:flex-row md:max-w-xl">
                    <label class="sr-only" for="product-search">Search products</label>
                    <input id="product-search" name="q" value="{{ $query }}" class="h-11 flex-1 rounded border border-zinc-300 px-4 outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="Search by product name">
                    <button class="h-11 rounded bg-zinc-900 px-5 font-semibold text-white hover:bg-zinc-700">Search</button>
                </form>
            </div>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-6 px-4 py-8 sm:px-6 lg:grid-cols-[220px_1fr] lg:px-8">
        <aside class="h-fit border-b border-zinc-200 pb-4 lg:border-b-0 lg:border-r lg:pr-6">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500">Categories</h2>
            <div class="mt-3 flex gap-2 overflow-x-auto lg:block lg:space-y-2">
                @foreach ($categories as $category)
                    <a href="{{ route('products', ['category' => $category]) }}" class="block whitespace-nowrap rounded border border-zinc-200 bg-white px-3 py-2 text-sm hover:border-emerald-600 hover:text-emerald-700">{{ $category }}</a>
                @endforeach
            </div>
        </aside>

        <div>
            @if ($errors->any())
                <div class="mb-5 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            @if ($query)
                <div class="mb-5 rounded border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                    Showing results for <span class="font-semibold">{{ $query }}</span>
                </div>
            @endif

            @isset($sqlError)
                <div class="mb-5 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    Search failed: {{ $sqlError }}
                </div>
            @endisset

            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @forelse ($products as $product)
                    <article class="overflow-hidden rounded border border-zinc-200 bg-white shadow-sm">
                        <a href="{{ route('product.detail', $product['slug']) }}">
                            <img class="h-48 w-full object-cover" src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                        </a>
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">{{ $product['category'] }}</p>
                                <p class="text-xs text-zinc-500">{{ $product['stock'] }} in stock</p>
                            </div>
                            <h2 class="mt-2 text-lg font-semibold">
                                <a class="hover:text-emerald-700" href="{{ route('product.detail', $product['slug']) }}">{{ $product['name'] }}</a>
                            </h2>
                            <p class="mt-2 line-clamp-2 text-sm leading-6 text-zinc-600">{{ $product['description'] }}</p>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-lg font-semibold">${{ number_format($product['price'], 2) }}</span>
                                <a href="{{ route('product.detail', $product['slug']) }}" class="rounded border border-zinc-300 px-3 py-2 text-sm font-semibold hover:border-emerald-600 hover:text-emerald-700">Details</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded border border-zinc-200 bg-white p-8 text-center text-zinc-600 sm:col-span-2 xl:col-span-3">No products matched your search.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
