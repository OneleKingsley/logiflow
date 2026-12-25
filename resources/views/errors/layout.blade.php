<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/jpeg" href="{{ asset('img/LogiFlow_logo.jpg') }}" />
  <title>{{ $title ?? 'Error' }} · {{ config('app.name', 'LogiFlow') }}</title>

  <!-- Favicon: safe fallback so missing asset never triggers a secondary 404/500. -->
  @php
    $faviconUrl = asset('img/LogiFlow_logo.jpg');
    $faviconExists = null;
    try {
      $faviconExists = Storage::exists('public/img/LogiFlow_logo.jpg');
    } catch (\Throwable $e) {
      $faviconExists = null;
    }
  @endphp
  <link rel="icon" type="image/jpeg" href="{{ $faviconExists ? $faviconUrl : (route('home') ?? '/') }}" />

  <!-- Tailwind via CDN so error pages render reliably without a built asset pipeline. -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: { 50: '#f0f9ff', 500: '#0ea5e9', 600: '#0284c7', 700: '#0369a1' },
          },
          fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
        },
      },
    };
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <style>
    body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
  </style>
  @stack('styles')
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col">

  <!-- Header / nav -->
  <header class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      <a href="{{ route('home') ?? '/' }}" class="flex items-center gap-2">
        <img src="{{ asset('img/LogiFlow_logo.jpg') }}" alt="LogiFlow" class="w-9 h-9 rounded-xl shadow-lg shadow-sky-600/20 object-cover" />
        <span class="text-xl font-extrabold tracking-tight text-gray-900">LogiFlow</span>
      </a>
      <a href="{{ route('track') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700 transition">Track a delivery</a>
    </div>
  </header>

  <main class="flex-1 max-w-xl mx-auto px-6 py-12 md:py-16">
    <div class="bg-white rounded-2xl ring-1 ring-gray-200 shadow-sm p-8 md:p-12 text-center">
      <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 text-gray-500 font-black text-xl mb-4 mx-auto">{{ $code ?? '?' }}</span>
      <h1 class="text-3xl font-black text-gray-900 mb-2">{{ $title ?? 'Error' }}</h1>
      <p class="text-gray-500 mb-6 max-w-md mx-auto">{{ $message ?? 'An unexpected error occurred.' }}</p>

      @if (!empty($requestId))
        <p class="text-xs text-gray-400 mb-6 font-mono">{{ $requestId }}</p>
      @endif

      <a href="{{ $linkHref ?? route('home') ?? '/' }}"
         class="inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 text-white font-semibold rounded-xl px-6 py-3 text-sm transition shadow-md shadow-brand-600/25">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        {{ $linkLabel ?? 'Back to Home' }}
      </a>

      @if (!empty($details))
        <details class="mt-8 text-left mx-auto max-w-md">
          <summary class="text-xs font-semibold text-gray-400 uppercase tracking-wider cursor-pointer hover:text-gray-600">Show details</summary>
          <pre class="mt-3 text-xs text-gray-500 bg-gray-50 rounded-lg p-4 overflow-x-auto break-all whitespace-pre-wrap">{{ $details }}</pre>
        </details>
      @endif
    </div>
  </main>
  <footer class="border-t border-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid sm:grid-cols-4 gap-10">
      <div class="sm:col-span-2">
        <div class="flex items-center gap-2">
          <img src="{{ asset('img/LogiFlow_logo.jpg') }}" alt="LogiFlow" class="w-8 h-8 rounded-lg object-cover" />
          <span class="font-extrabold tracking-tight">LogiFlow</span>
        </div>
        <p class="mt-4 text-sm text-gray-500 max-w-sm">The logistics management system built for dispatch and delivery companies. Dispatch, verify, notify, reconcile — in one place.</p>
      </div>
      <div>
        <p class="text-xs font-black uppercase tracking-wider text-gray-400">Product</p>
        <ul class="mt-3 space-y-2 text-sm text-gray-600">
          <li><a href="#features" class="hover:text-sky-600">Features</a></li>
          <li><a href="#pricing" class="hover:text-sky-600">Pricing</a></li>
          {{-- Guarded route with fallback --}}
          {{-- guard: {{ Route::has('track') ? route('track') : '#' }} --}}
          <li><a href="{{ Route::has('track') ? route('track') : '#' }}" class="hover:text-sky-600">Track a delivery</a></li>
          {{-- guard: {{ Route::has('request-access.create') ? route('request-access.create') : '#' }} --}}
          {{-- guard: {{ Route::has('request-access.create') ? route('request-access.create') : '#' }} --}}
          {{-- guard: {{ Route::has('request-access.create') ? route('request-access.create') : '#' }} --}}
          <li><a href="{{ Route::has('request-access.create') ? route('request-access.create') : '#' }}" class="hover:text-sky-600">Request access</a></li>
        </ul>
      </div>
      <div>
        <p class="text-xs font-black uppercase tracking-wider text-gray-400">Company</p>
        <ul class="mt-3 space-y-2 text-sm text-gray-600">
          <li><a href="#" class="hover:text-sky-600">About</a></li>
          <li><a href="#" class="hover:text-sky-600">Privacy</a></li>
          <li><a href="#" class="hover:text-sky-600">Terms</a></li>
          {{-- Guarded route with fallback --}}
          {{-- guard: {{ Route::has('login') ? route('login') : '#' }} --}}
          {{-- guard: {{ Route::has('login') ? route('login') : '#' }} --}}
          {{-- guard: {{ Route::has('login') ? route('login') : '#' }} --}}
          <li><a href="{{ Route::has('login') ? route('login') : '#' }}" class="hover:text-sky-600">Sign in</a></li>
        </ul>
      </div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 mt-10 pt-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-400">
      <p>© 2026 LogiFlow. All rights reserved.</p>
      <p class="font-mono">LogiFlow · secure logistics management system</p>
    </div>
  </footer>
</body>
</html>
