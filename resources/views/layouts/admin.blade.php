<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Admin') — LogiFlow</title>
  <link rel="icon" type="image/jpeg" href="{{ asset('img/LogiFlow_logo.jpg') }}" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: {
      colors: { brand: { 50: '#f0f9ff', 100: '#e0f2fe', 500: '#0ea5e9', 600: '#0284c7', 700: '#0369a1' } },
      fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] }
    } } };
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
  @stack('styles')
</head>
<body class="font-sans bg-gray-50 antialiased">
@php
  $user = auth()->user();
  $initials = collect(explode(' ', $user->full_name ?? 'A'))->map(fn($w) => strtoupper($w[0] ?? ''))->join('');
  $navItems = [
    ['route' => 'admin.dashboard', 'label' => 'Overview', 'match' => 'admin.dashboard'],
    ['route' => 'admin.companies.index', 'label' => 'Companies', 'match' => 'admin.companies.*'],
    ['route' => 'admin.requests.index', 'label' => 'Requests', 'match' => 'admin.requests.*'],
    ['route' => 'admin.plans.index', 'label' => 'Plans & Billing', 'match' => 'admin.plans.*'],
    ['route' => 'admin.notifications.index', 'label' => 'Notifications', 'match' => 'admin.notifications.*'],
    ['route' => 'admin.audit.index', 'label' => 'Audit Log', 'match' => 'admin.audit.*'],
            ['route' => 'admin.payment-settings.index', 'label' => 'Payment Settings', 'match' => 'admin.payment-settings.*'],
  ];
@endphp

<div class="min-h-screen bg-gray-50 flex">
  <aside class="hidden md:flex w-64 shrink-0 flex-col border-r border-gray-200 bg-white sticky top-0 h-screen">
    <div class="h-16 flex items-center gap-3 px-5 border-b border-gray-100">
      <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
        <img src="{{ asset('img/LogiFlow_ico.jpg') }}" alt="LogiFlow" class="w-9 h-9 rounded-xl shadow-md shadow-sky-600/30 object-cover" />
        <span class="text-[15px] font-bold tracking-tight text-gray-900">LogiFlow</span>
      </a>
    </div>
    <div class="px-4 pt-4 pb-2 text-xs font-semibold uppercase tracking-wider text-gray-400">Admin Console</div>
    <nav class="flex-1 px-3 space-y-1 overflow-y-auto">
      @foreach ($navItems as $item)
        @php $active = request()->routeIs($item['match']); @endphp
        <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
           class="nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ $active ? 'active bg-sky-50 text-sky-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
          <span>{{ $item['label'] }}</span>
        </a>
      @endforeach
    </nav>
    <div class="px-4 py-4 border-t border-gray-100">
      <div class="flex items-center gap-3 mb-3">
        <span class="grid place-items-center w-9 h-9 rounded-full bg-sky-100 text-sky-700 text-sm font-bold">{{ $initials }}</span>
        <div class="min-w-0">
          <p class="text-sm font-semibold text-gray-900 truncate">{{ $user->full_name ?? 'Admin' }}</p>
          <p class="text-xs text-gray-500">Platform Admin</p>
        </div>
      </div>
      <a href="{{ url('/') }}" class="flex items-center gap-2 text-xs text-gray-500 hover:text-gray-800 mb-2">← Back to site</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full flex items-center justify-center gap-2 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-lg px-3 py-2 transition">
          Sign out
        </button>
      </form>
    </div>
  </aside>

  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-white/80 backdrop-blur border-b border-gray-200 sticky top-0 z-30 flex items-center justify-between px-4 sm:px-6 gap-4">
      <div class="min-w-0">
        <h1 class="text-lg font-bold text-gray-900 truncate">@yield('page_title', 'Platform Overview')</h1>
        @hasSection('page_subtitle')
          <p class="text-xs text-gray-500 truncate hidden sm:block">@yield('page_subtitle')</p>
        @endif
      </div>
      <span class="hidden sm:inline text-[11px] font-bold px-2 py-1 rounded-md bg-sky-50 text-sky-700 uppercase tracking-wide">Platform Admin</span>
    </header>
    <main class="flex-1 p-4 sm:p-6 max-w-[1400px] w-full">
      @if (session('success'))
        <div class="mb-4 rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200 px-4 py-3 text-sm font-medium">{{ session('success') }}</div>
      @endif
      @if (session('error'))
        <div class="mb-4 rounded-xl bg-rose-50 text-rose-700 ring-1 ring-rose-200 px-4 py-3 text-sm font-medium">{{ session('error') }}</div>
      @endif

      @yield('content')
    </main>
  </div>
</div>

@stack('scripts')
</body>
</html>