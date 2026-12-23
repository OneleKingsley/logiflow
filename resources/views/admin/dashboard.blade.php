<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Platform Admin — LogiFlow</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
@php
    $user = auth()->user();
    $initials = collect(preg_split('/\s+/', trim($user?->name ?? 'PA')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<div class="min-h-screen flex">
    {{-- Sidebar --}}
    <aside class="w-64 shrink-0 bg-white border-r border-slate-200 flex flex-col justify-between">
        <div>
            {{-- Brand --}}
            <div class="h-16 px-5 flex items-center gap-2.5 border-b border-slate-100">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-semibold text-slate-900">
                    <span class="w-8 h-8 rounded-full border-2 border-sky-500 flex items-center justify-center text-sky-600 text-sm font-black">∞</span>
                    <span>LogiFlow</span>
                </a>
            </div>

            {{-- Nav --}}
            <div class="px-3 py-5">
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    Admin Console
                </p>
                <nav class="space-y-1 text-sm">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <span>Overview</span>
                    </a>
                    <a href="{{ Route::has('admin.companies') ? route('admin.companies') : route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.companies*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <span>Companies</span>
                    </a>
                    <a href="{{ Route::has('admin.requests') ? route('admin.requests') : route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.requests*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <span>Requests</span>
                    </a>
                    <a href="{{ Route::has('admin.plans') ? route('admin.plans') : route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.plans*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <span>Plans &amp; Billing</span>
                    </a>
                    <a href="{{ Route::has('admin.notifications') ? route('admin.notifications') : route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.notifications*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <span>Notifications</span>
                    </a>
                    <a href="{{ Route::has('admin.audit-log') ? route('admin.audit-log') : route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.audit-log*') ? 'bg-sky-50 text-sky-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <span>Audit Log</span>
                    </a>
                </nav>
            </div>
        </div>

        {{-- Footer user info --}}
        <div class="p-4 border-t border-slate-200 space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-sky-100 text-sky-700 font-semibold text-xs flex items-center justify-center shrink-0">
                    {{ $initials ?: 'PA' }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-slate-900 truncate">{{ $user?->name ?? 'Platform Admin' }}</p>
                    <p class="text-xs text-slate-500 truncate">Platform Admin</p>
                </div>
            </div>

            <a href="{{ route('home') }}" class="block text-xs text-slate-600 hover:text-slate-900 px-1">
                ← Back to site
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left text-xs font-medium text-slate-700 hover:text-slate-900 px-1 py-1">
                    Sign out
                </button>
            </form>
        </div>
    </aside>

    {{-- Main content --}}
    <div class="flex-1 min-w-0 flex flex-col">
        <header class="h-16 bg-white border-b border-slate-200 px-8 flex items-center justify-between">
            <div>
                <h1 class="text-lg font-bold text-slate-900 leading-tight">Platform Overview</h1>
                <p class="text-xs text-slate-500">System-wide activity and tenants</p>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-sm text-slate-600 hover:text-slate-900">Public site</a>
                <span class="px-2.5 py-1 rounded-md text-[11px] font-bold tracking-wider uppercase bg-sky-50 text-sky-700 border border-sky-200">
                    Platform Admin
                </span>
            </div>
        </header>

        <main class="p-8 space-y-8">
            {{-- KPI Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Registered Companies</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($companiesCount ?? 0) }}</p>
                    <p class="mt-1 text-xs text-slate-500">Active tenants</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Deliveries</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($deliveriesCount ?? 0) }}</p>
                    <p class="mt-1 text-xs text-slate-500">Processed across platform</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pending Requests</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($pendingRequestsCount ?? 0) }}</p>
                    <p class="mt-1 text-xs text-slate-500">Awaiting review</p>
                </div>
            </div>

            {{-- Tenants Table --}}
            <section class="space-y-3">
                <h2 class="text-base font-bold text-slate-900">Platform Tenants</h2>

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                <th class="py-3.5 px-6">Business Name</th>
                                <th class="py-3.5 px-6">Email</th>
                                <th class="py-3.5 px-6">Phone</th>
                                <th class="py-3.5 px-6 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($tenants ?? [] as $tenant)
                                @php
                                    $status = strtolower((string) ($tenant->status ?? 'active'));
                                    $isActive = in_array($status, ['active', 'approved'], true);
                                @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-4 px-6 font-semibold text-slate-900">{{ $tenant->name ?? '—' }}</td>
                                    <td class="py-4 px-6 text-slate-600">{{ $tenant->email ?? '—' }}</td>
                                    <td class="py-4 px-6 text-slate-600">{{ $tenant->phone ?? '—' }}</td>
                                    <td class="py-4 px-6 text-right">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 px-6 text-center text-slate-500">
                                        No companies found yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</div>
</body>
</html>