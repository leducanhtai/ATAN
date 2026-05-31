@extends('layouts.admin', [
    'title' => 'Admin Dashboard - Atan Shop',
    'heading' => 'Admin Dashboard',
    'eyebrow' => 'Store operations',
])

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <section class="rounded border border-zinc-200 bg-white p-5">
                <p class="text-sm font-medium text-zinc-500">{{ $stat['label'] }}</p>
                <p class="mt-2 text-3xl font-semibold">{{ $stat['value'] }}</p>
                <p class="mt-2 text-sm text-emerald-700">{{ $stat['change'] }}</p>
            </section>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_360px]">
        <section class="rounded border border-zinc-200 bg-white">
            <div class="border-b border-zinc-200 px-5 py-4">
                <h2 class="font-semibold">Recent Orders</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 text-sm">
                    <thead class="bg-zinc-50 text-left text-xs font-semibold uppercase tracking-wide text-zinc-500">
                        <tr>
                            <th class="px-5 py-3">Order</th>
                            <th class="px-5 py-3">Customer</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @foreach ($orders as $order)
                            <tr>
                                <td class="px-5 py-4 font-medium">{{ $order['number'] }}</td>
                                <td class="px-5 py-4 text-zinc-600">{{ $order['customer'] }}</td>
                                <td class="px-5 py-4">
                                    <span class="rounded bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700">{{ $order['status'] }}</span>
                                </td>
                                <td class="px-5 py-4 text-right font-semibold">${{ number_format($order['total'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded border border-zinc-200 bg-white">
            <div class="border-b border-zinc-200 px-5 py-4">
                <h2 class="font-semibold">Security Signals</h2>
            </div>
            <div class="divide-y divide-zinc-100">
                @foreach ($signals as $signal)
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-3">
                            <p class="font-medium">{{ $signal['label'] }}</p>
                            <span class="rounded bg-zinc-100 px-2 py-1 text-xs font-semibold text-zinc-700">{{ $signal['count'] }}</span>
                        </div>
                        <p class="mt-1 text-sm text-zinc-600">{{ $signal['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
