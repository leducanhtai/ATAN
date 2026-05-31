@extends('layouts.store', ['title' => $product['name'].' - Atan Shop'])

@section('content')
    <section class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 lg:grid-cols-[1fr_0.9fr] lg:px-8">
        <div class="overflow-hidden rounded border border-zinc-200 bg-white">
            <img class="h-full min-h-96 w-full object-cover" src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
        </div>

        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">{{ $product['category'] }}</p>
            <h1 class="mt-3 text-4xl font-bold tracking-normal">{{ $product['name'] }}</h1>
            <div class="mt-4 flex flex-wrap items-center gap-4 text-sm text-zinc-600">
                <span>{{ number_format($product['rating'], 1) }}/5 rating</span>
                <span>{{ $product['stock'] }} units available</span>
                <span>SKU {{ strtoupper(substr($product['slug'], 0, 3)) }}-{{ $product['id'] }}</span>
            </div>
            <p class="mt-6 text-3xl font-semibold">${{ number_format($product['price'], 2) }}</p>
            <p class="mt-5 text-base leading-7 text-zinc-600">{{ $product['description'] }}</p>

            <form class="mt-8 grid gap-4 rounded border border-zinc-200 bg-white p-4 sm:grid-cols-[120px_1fr]">
                <div>
                    <label for="quantity" class="mb-2 block text-sm font-medium text-zinc-700">Quantity</label>
                    <input id="quantity" type="number" value="1" min="1" max="{{ $product['stock'] }}" class="h-11 w-full rounded border border-zinc-300 px-3 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                </div>
                <div class="flex items-end">
                    <button type="button" class="h-11 w-full rounded bg-emerald-600 px-5 font-semibold text-white hover:bg-emerald-700">Add to cart</button>
                </div>
            </form>

            <div class="mt-8 grid gap-3 sm:grid-cols-3">
                <div class="rounded border border-zinc-200 bg-white p-4">
                    <p class="text-sm font-semibold">Warranty</p>
                    <p class="mt-1 text-sm text-zinc-600">12 months</p>
                </div>
                <div class="rounded border border-zinc-200 bg-white p-4">
                    <p class="text-sm font-semibold">Delivery</p>
                    <p class="mt-1 text-sm text-zinc-600">2-4 days</p>
                </div>
                <div class="rounded border border-zinc-200 bg-white p-4">
                    <p class="text-sm font-semibold">Payment</p>
                    <p class="mt-1 text-sm text-zinc-600">Card or COD</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-10 sm:px-6 lg:px-8">
        <h2 class="mb-4 text-2xl font-semibold tracking-normal">Customer Reviews</h2>
        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($reviews as $review)
                <article class="rounded border border-zinc-200 bg-white p-5">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="font-semibold">{{ $review['title'] }}</h3>
                        <span class="text-sm text-zinc-500">{{ $review['rating'] }}/5</span>
                    </div>
                    <p class="mt-2 text-sm leading-6 text-zinc-600">{{ $review['body'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
