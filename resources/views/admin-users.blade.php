@extends('layouts.admin', [
    'title' => 'Users - Atan Shop',
    'heading' => 'Users',
    'eyebrow' => 'Account management',
])

@section('content')
    <section class="rounded border border-zinc-200 bg-white">
        <div class="border-b border-zinc-200 px-5 py-4">
            <h2 class="font-semibold">User Directory</h2>
            <p class="mt-1 text-sm text-zinc-600">Review customer and staff accounts.</p>
        </div>

        <form action="{{ route('admin.users') }}" method="GET" class="grid gap-4 border-b border-zinc-200 p-5 md:grid-cols-[1fr_180px_auto]">
            <div>
                <label for="sort" class="mb-2 block text-sm font-medium text-zinc-700">Sort by</label>
                <input id="sort" name="sort" value="{{ $sort }}" class="h-11 w-full rounded border border-zinc-300 px-3 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="id">
            </div>
            <div>
                <label for="direction" class="mb-2 block text-sm font-medium text-zinc-700">Direction</label>
                <input id="direction" name="direction" value="{{ $direction }}" class="h-11 w-full rounded border border-zinc-300 px-3 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" placeholder="asc">
            </div>
            <div class="flex items-end">
                <button class="h-11 rounded bg-zinc-900 px-5 font-semibold text-white hover:bg-zinc-700">Apply</button>
            </div>
        </form>

        @if ($errors->any())
            <div class="border-b border-red-200 bg-red-50 p-5">
                <p class="font-semibold text-red-800">Unable to apply filter</p>
                <p class="mt-2 text-sm leading-6 text-red-700">Please choose a valid sort field and direction.</p>
            </div>
        @endif

        @if ($sqlError)
            <div class="border-b border-red-200 bg-red-50 p-5">
                <p class="font-semibold text-red-800">Database query failed</p>
                <p class="mt-2 text-sm leading-6 text-red-700">
                    {{ ($leakSqlError ?? false) ? $sqlError : 'The request could not be processed.' }}
                </p>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-sm">
                <thead class="bg-zinc-50 text-left text-xs font-semibold uppercase tracking-wide text-zinc-500">
                    <tr>
                        <th class="px-5 py-3">ID</th>
                        <th class="px-5 py-3">Username</th>
                        <th class="px-5 py-3">Email</th>
                        <th class="px-5 py-3">Role</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-5 py-4 font-medium">{{ $user->id }}</td>
                            <td class="px-5 py-4">{{ $user->username }}</td>
                            <td class="px-5 py-4 text-zinc-600">{{ $user->email }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded bg-zinc-100 px-2 py-1 text-xs font-semibold text-zinc-700">{{ $user->role }}</span>
                            </td>
                            <td class="px-5 py-4 text-zinc-600">Active</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-zinc-500">No rows returned.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
