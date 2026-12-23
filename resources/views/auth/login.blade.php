@extends('layouts.guest')

@section('title', 'Sign in — LogiFlow')
@section('body_class', 'font-sans bg-gray-50 antialiased min-h-screen grid lg:grid-cols-2')

@section('content')
  <!-- Left: brand panel -->
  <aside class="hidden lg:flex flex-col justify-between bg-gray-900 text-white p-10 relative overflow-hidden">
    <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-sky-600/30 blur-3xl"></div>
    <div class="absolute -bottom-32 -right-20 w-96 h-96 rounded-full bg-cyan-600/20 blur-3xl"></div>

    <a href="{{ url('/') }}" class="relative flex items-center gap-2">
      <img src="{{ asset('img/LogiFlow_logo.jpg') }}" alt="LogiFlow" class="w-9 h-9 rounded-xl shadow-lg shadow-sky-900/50 object-cover" />
      <span class="text-lg font-extrabold tracking-tight">LogiFlow</span>
    </a>

    <div class="relative">
      <h1 class="text-3xl xl:text-4xl font-black leading-tight tracking-tight">Sign in to your<br/>dispatch workspace.</h1>
      <p class="mt-4 text-gray-400 max-w-sm text-sm leading-relaxed">Deliveries, riders, OTP-verified handoffs and COD reconciliation — everything in one clean console.</p>

      <div class="mt-10 space-y-3">
        <div class="flex items-center gap-3 text-sm"><span class="grid place-items-center w-8 h-8 rounded-lg bg-white/10 ring-1 ring-white/15"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#7dd3fc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span> OTP-verified handoffs, zero fake deliveries</div>
        <div class="flex items-center gap-3 text-sm"><span class="grid place-items-center w-8 h-8 rounded-lg bg-white/10 ring-1 ring-white/15"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#7dd3fc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="m9 14 2 2 4-4"/></svg></span> Branded SMS alerts for every sender ID</div>
        <div class="flex items-center gap-3 text-sm"><span class="grid place-items-center w-8 h-8 rounded-lg bg-white/10 ring-1 ring-white/15"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#7dd3fc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span> COD reconciliation down to the naira</div>
      </div>
    </div>

    <p class="relative text-xs text-gray-500">LogiFlow · secure and reliable logistics management.</p>
  </aside>

  <!-- Right: form -->
  <main class="flex items-center justify-center p-6 sm:p-10">
    <div class="w-full max-w-md">
      <div class="lg:hidden flex items-center gap-2 mb-8">
        <img src="{{ asset('img/LogiFlow_logo.jpg') }}" alt="LogiFlow" class="w-9 h-9 rounded-xl shadow-lg shadow-sky-600/30 object-cover" />
        <span class="text-lg font-extrabold tracking-tight text-gray-900">LogiFlow</span>
      </div>

      <div class="lms-scale-in bg-white rounded-3xl ring-1 ring-gray-200/70 shadow-xl shadow-gray-200/60 p-6 sm:p-8">
        <h2 class="text-2xl font-black tracking-tight text-gray-900">Welcome back</h2>
        <p class="mt-1 text-sm text-gray-500">Sign in to your account to continue.</p>

        @auth
          <div class="mt-4 text-center text-sm bg-emerald-50 ring-1 ring-emerald-100 text-emerald-700 font-semibold rounded-xl px-4 py-3 lms-fade-in">
            Signed in as {{ auth()->user()->full_name ?? auth()->user()->name }} · <a href="{{ route('dashboard') }}" class="font-black underline underline-offset-2">Go to dashboard</a>
          </div>
        @endauth

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4" novalidate>
          @csrf
          <div>
            <label for="email" class="block text-xs font-black uppercase tracking-wider text-gray-400 mb-2">Work email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus placeholder="you@company.com"
              class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm font-medium focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition" />
            @error('email')
              <p class="mt-2 text-sm font-medium text-rose-600 bg-rose-50 ring-1 ring-rose-100 rounded-xl px-4 py-2.5">{{ $message }}</p>
            @enderror
          </div>
          <div>
            <label for="password" class="block text-xs font-black uppercase tracking-wider text-gray-400 mb-2">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="••••••••"
              class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm font-medium focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition" />
            @error('password')
              <p class="mt-2 text-sm font-medium text-rose-600 bg-rose-50 ring-1 ring-rose-100 rounded-xl px-4 py-2.5">{{ $message }}</p>
            @enderror
          </div>
          <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-xl px-5 py-3 text-sm transition shadow-md shadow-sky-600/25">
            Sign in
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </button>
        </form>
      </div>

      <p class="mt-6 text-center text-xs text-gray-400">
        New company? <a href="{{ route('request-access.create') }}" class="font-bold text-sky-600 hover:underline">Request access</a> · <a href="{{ url('/') }}" class="font-semibold text-gray-500 hover:text-sky-600">Back to site</a>
      </p>
    </div>
  </main>
@endsection