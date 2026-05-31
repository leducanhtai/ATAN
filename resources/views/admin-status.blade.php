@extends('layouts.admin', [
    'title' => 'System Status - Atan Shop',
    'heading' => 'System Status',
    'eyebrow' => 'Internal operations',
])

@section('content')
    <section class="grid gap-6 xl:grid-cols-[1fr_360px]">
        <div class="rounded border border-zinc-200 bg-white">
            <div class="border-b border-zinc-200 px-5 py-4">
                <h2 class="font-semibold">Environment</h2>
                <p class="mt-1 text-sm text-zinc-600">Internal deployment metadata and service checks.</p>
            </div>
            <div class="divide-y divide-zinc-100">
                @foreach ($items as $item)
                    <div class="grid gap-2 px-5 py-4 sm:grid-cols-[220px_1fr]">
                        <p class="text-sm font-medium text-zinc-500">{{ $item['label'] }}</p>
                        <p class="text-sm text-zinc-900">{{ $item['value'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <aside class="h-fit rounded border border-zinc-200 bg-white p-5">
            <h3 class="font-semibold">Health Checks</h3>
            <div class="mt-4 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-zinc-600">Database</span>
                    <span class="rounded bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700">Online</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-zinc-600">Queue</span>
                    <span class="rounded bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700">Online</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-zinc-600">Cache</span>
                    <span class="rounded bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700">Online</span>
                </div>
            </div>
        </aside>
    </section>
@endsection
