@extends('layouts.admin', [
    'title' => 'Security Logs - Atan Shop',
    'heading' => 'Security Logs',
    'eyebrow' => 'Monitoring',
])

@section('content')
    <section class="rounded border border-zinc-200 bg-white">
        <div class="flex flex-col gap-4 border-b border-zinc-200 px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="font-semibold">Request Events</h2>
                <p class="mt-1 text-sm text-zinc-600">Recent requests flagged for review.</p>
            </div>
            <form class="flex gap-2">
                <label class="sr-only" for="severity">Severity</label>
                <select id="severity" class="h-10 rounded border border-zinc-300 bg-white px-3 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    <option>All severities</option>
                    <option>Critical</option>
                    <option>High</option>
                    <option>Medium</option>
                    <option>Low</option>
                </select>
                <button type="button" class="h-10 rounded bg-zinc-900 px-4 text-sm font-semibold text-white hover:bg-zinc-700">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-sm">
                <thead class="bg-zinc-50 text-left text-xs font-semibold uppercase tracking-wide text-zinc-500">
                    <tr>
                        <th class="px-5 py-3">Time</th>
                        <th class="px-5 py-3">Route</th>
                        <th class="px-5 py-3">Payload</th>
                        <th class="px-5 py-3">Patterns</th>
                        <th class="px-5 py-3">Severity</th>
                        <th class="px-5 py-3">Result</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 align-top">
                    @foreach ($logs as $log)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-4 text-zinc-600">{{ $log['time'] }}</td>
                            <td class="whitespace-nowrap px-5 py-4 font-medium">{{ $log['route'] }}</td>
                            <td class="min-w-80 px-5 py-4">
                                <code class="block rounded bg-zinc-100 px-3 py-2 text-xs text-zinc-800">{{ $log['payload'] }}</code>
                                @if (! empty($log['detection_reason']))
                                    <p class="mt-2 text-xs text-zinc-600">{{ $log['detection_reason'] }}</p>
                                @endif
                                @if ($log['sql_error'])
                                    <p class="mt-2 text-xs text-red-700">{{ $log['sql_error'] }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($log['patterns'] as $pattern)
                                        <span class="rounded bg-zinc-100 px-2 py-1 text-xs text-zinc-700">{{ $pattern }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded px-2 py-1 text-xs font-semibold {{ $log['severity'] === 'critical' ? 'bg-red-100 text-red-700' : ($log['severity'] === 'high' ? 'bg-amber-100 text-amber-800' : 'bg-zinc-100 text-zinc-700') }}">
                                    {{ ucfirst($log['severity']) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="font-medium {{ $log['successful'] ? 'text-red-700' : 'text-zinc-600' }}">{{ $log['successful'] ? 'Successful' : 'Blocked' }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
