@extends('layouts.guest')

@section('title', 'LogiFlow — Logistics Management System for Delivery Companies')
@section('body_class', 'font-sans bg-white text-gray-900 antialiased')

@push('styles')
<style>
  .hero-grid { background-image: radial-gradient(rgba(14,165,233,.1) 1px, transparent 1px); background-size: 28px 28px; }
</style>
@endpush

@section('content')
  <!-- ============ HEADER ============ -->
  <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-lg border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
      <a href="{{ url('/') }}" class="flex items-center gap-2">
        <img src="{{ asset('img/LogiFlow_logo.jpg') }}" alt="LogiFlow" class="w-9 h-9 rounded-xl shadow-lg shadow-sky-600/20 object-cover" />
        <span class="text-xl font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-slate-900 to-slate-700">LogiFlow</span>
      </a>
      <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-gray-600">
        <a href="#features" class="hover:text-sky-600 transition">Features</a>
        <a href="#how" class="hover:text-sky-600 transition">How it works</a>
        <a href="#pricing" class="hover:text-sky-600 transition">Pricing</a>
        <a href="{{ route('track') }}" class="hover:text-sky-600 transition">Track a delivery</a>
      </nav>
      <div class="flex items-center gap-3">
        @auth
          <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-gray-700 hover:text-sky-600 px-3 py-2 transition">Dashboard</a>
        @else
          <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-700 hover:text-sky-600 px-3 py-2 transition">Sign in</a>
        @endauth
        <a href="{{ route('request-access.create') }}" class="hidden sm:inline-flex text-sm font-semibold bg-sky-600 hover:bg-sky-700 text-white rounded-xl px-4 py-2.5 shadow-md shadow-sky-600/25 transition">Request access</a>
      </div>
    </div>
  </header>

  <!-- ============ HERO ============ -->
  <section class="relative overflow-hidden hero-grid">
    <div class="absolute -top-32 -right-32 w-[480px] h-[480px] bg-sky-100/40 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-40 -left-40 w-[360px] h-[360px] bg-cyan-50/50 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-16 sm:pt-24 pb-16 sm:pb-24 relative">
      <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
        <div class="lms-fade-up">
          <span class="inline-flex items-center gap-2 rounded-full bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-200 px-3 py-1 text-xs font-bold">
            <span class="pulse-dot"></span> Trusted by delivery companies across Nigeria
          </span>
          <h1 class="mt-5 text-4xl sm:text-5xl lg:text-[3.4rem] font-black tracking-tight leading-[1.08]">
            Every parcel, accounted for —
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-600 via-blue-600 to-cyan-500">from dispatch to doorstep</span>.
          </h1>
          <p class="mt-5 text-lg text-gray-600 leading-relaxed max-w-xl">
            LogiFlow gives dispatch and delivery companies end-to-end shipment control: assign riders,
            verify handoffs with OTP codes, notify recipients with branded SMS, and reconcile
            every naira collected in the field.
          </p>
          <div class="mt-8 flex flex-wrap items-center gap-3">
            <a href="{{ route('request-access.create') }}" class="inline-flex items-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold rounded-xl px-6 py-3.5 shadow-lg shadow-sky-600/30 transition">
              Request access
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
            <a href="{{ route('track') }}" class="inline-flex items-center gap-2 bg-white ring-1 ring-gray-200 hover:ring-gray-300 text-gray-800 font-semibold rounded-xl px-6 py-3.5 shadow-sm transition">
              Track a delivery
            </a>
          </div>
          <dl class="mt-10 grid grid-cols-3 gap-6 max-w-md">
            <div><dt class="text-2xl font-extrabold tracking-tight">Dispatch</dt><dd class="text-xs text-gray-500 mt-0.5 font-medium">multi-tenant SaaS</dd></div>
            <div><dt class="text-2xl font-extrabold tracking-tight">OTP</dt><dd class="text-xs text-gray-500 mt-0.5 font-medium">secure handoffs</dd></div>
            <div><dt class="text-2xl font-extrabold tracking-tight">Ledger</dt><dd class="text-xs text-gray-500 mt-0.5 font-medium">cash reconciliation</dd></div>
          </dl>
        </div>

        <!-- hero route card -->
        <div class="lms-fade-up stagger relative hidden lg:block">
          <div class="relative bg-white rounded-3xl shadow-2xl shadow-sky-600/10 ring-1 ring-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
              <p class="text-sm font-bold text-gray-900">Live delivery — <span class="font-mono text-sky-600">LFX-20260624-0063</span></p>
              <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20 px-2.5 py-0.5 text-xs font-semibold"><span class="pulse-dot"></span> In transit</span>
            </div>
            <svg viewBox="0 0 320 190" class="w-full">
              <defs>
                <linearGradient id="routeGrad" x1="0" y1="0" x2="1" y2="0">
                  <stop offset="0%" stop-color="#0ea5e9"/><stop offset="100%" stop-color="#10b981"/>
                </linearGradient>
              </defs>
              <path d="M30 150 C 100 150, 90 50, 160 60 S 260 60, 290 40" fill="none" stroke="url(#routeGrad)" stroke-width="3" stroke-linecap="round" stroke-dasharray="7 7" class="route-dash"/>
              <circle cx="30" cy="150" r="14" fill="#f0f9ff"/><text x="30" y="155" text-anchor="middle" font-size="13">📦</text>
              <circle cx="290" cy="40" r="14" fill="#ecfdf5"/><text x="290" y="45" text-anchor="middle" font-size="13">🏠</text>
              <g>
                <circle cx="160" cy="60" r="9" fill="#0284c7"/>
                <circle cx="160" cy="60" r="9" fill="none" stroke="#0284c7" stroke-opacity=".4" class="lms-pulse-ring"/>
                <text x="160" y="64" text-anchor="middle" font-size="9">🛵</text>
              </g>
              <text x="30" y="178" text-anchor="middle" font-size="11" fill="#9ca3af" font-weight="600">Warehouse</text>
              <text x="290" y="70" text-anchor="middle" font-size="11" fill="#9ca3af" font-weight="600">Oke-Ila, Lagos</text>
            </svg>
            <div class="mt-4 grid grid-cols-3 gap-3 text-center">
              <div class="bg-gray-50 rounded-xl py-2.5"><p class="text-xs font-semibold text-gray-500">ETA</p><p class="text-sm font-extrabold text-gray-900">12:40 PM</p></div>
              <div class="bg-gray-50 rounded-xl py-2.5"><p class="text-xs font-semibold text-gray-500">Rider</p><p class="text-sm font-extrabold text-gray-900">Bola A.</p></div>
              <div class="bg-gray-50 rounded-xl py-2.5"><p class="text-xs font-semibold text-gray-500">OTP</p><p class="text-sm font-extrabold text-emerald-600">● active</p></div>
            </div>
          </div>
          <div class="absolute -bottom-6 -left-6 bg-white rounded-2xl shadow-xl ring-1 ring-gray-100 p-4 lms-fade-up anim-2">
            <div class="flex items-center gap-3">
              <span class="grid place-items-center w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
              </span>
              <div><p class="text-xs font-bold text-gray-900">Delivery confirmed</p>
                <p class="text-[11px] text-gray-500">OTP verified · ₦42,000 collected</p></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ FEATURES ============ -->
  <section id="features" class="py-20 sm:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="text-center max-w-2xl mx-auto">
        <p class="text-xs font-black uppercase tracking-[0.2em] text-sky-600">Everything you need</p>
        <h2 class="mt-3 text-3xl sm:text-4xl font-black tracking-tight">Built for dispatchers, trusted by owners</h2>
        <p class="mt-4 text-gray-600">Six pillars that turn “where is my package?” chaos into a clean, auditable pipeline.</p>
      </div>
      <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <div class="lms-fade-up stagger bg-white rounded-2xl ring-1 ring-gray-200/70 shadow-sm p-6 hover:shadow-lg hover:-translate-y-0.5 transition">
          <span class="grid place-items-center w-11 h-11 rounded-xl bg-sky-50 text-sky-600 mb-4"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg></span>
          <h3 class="font-bold text-gray-900">Dispatch &amp; tracking</h3>
          <p class="mt-2 text-sm text-gray-600 leading-relaxed">Create deliveries with unique tracking references, assign riders, and watch every shipment move through its lifecycle — pending, assigned, in transit, delivered.</p>
        </div>
        <div class="lms-fade-up stagger bg-white rounded-2xl ring-1 ring-gray-200/70 shadow-sm p-6 hover:shadow-lg hover:-translate-y-0.5 transition">
          <span class="grid place-items-center w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 mb-4"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></span>
          <h3 class="font-bold text-gray-900">OTP-verified handoffs</h3>
          <p class="mt-2 text-sm text-gray-600 leading-relaxed">A one-time code is sent to the receiver. The delivery only counts as complete when the code is verified — no more “someone else signed for it” disputes.</p>
        </div>
        <div class="lms-fade-up stagger bg-white rounded-2xl ring-1 ring-gray-200/70 shadow-sm p-6 hover:shadow-lg hover:-translate-y-0.5 transition">
          <span class="grid place-items-center w-11 h-11 rounded-xl bg-cyan-50 text-cyan-600 mb-4"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
          <h3 class="font-bold text-gray-900">Branded SMS notifications</h3>
          <p class="mt-2 text-sm text-gray-600 leading-relaxed">Recipients get delivery notices and OTPs from <em>your</em> sender ID — “LOGIFLOW”, not “somebody”. Full delivery logs, retry tracking, and per-number status.</p>
        </div>
        <div class="lms-fade-up stagger bg-white rounded-2xl ring-1 ring-gray-200/70 shadow-sm p-6 hover:shadow-lg hover:-translate-y-0.5 transition">
          <span class="grid place-items-center w-11 h-11 rounded-xl bg-amber-50 text-amber-600 mb-4"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 7V5a2 2 0 0 0-2-2H5a2 2 0 0 0 0 4h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5"/><circle cx="16" cy="14" r="1"/></svg></span>
          <h3 class="font-bold text-gray-900">Payments &amp; reconciliation</h3>
          <p class="mt-2 text-sm text-gray-600 leading-relaxed">Riders collect cash on delivery. LogiFlow tracks every amount expected, collected, and remitted — with reminders and a clean reconciled/pending ledger per rider.</p>
        </div>
        <div class="lms-fade-up stagger bg-white rounded-2xl ring-1 ring-gray-200/70 shadow-sm p-6 hover:shadow-lg hover:-translate-y-0.5 transition">
          <span class="grid place-items-center w-11 h-11 rounded-xl bg-blue-50 text-blue-600 mb-4"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
          <h3 class="font-bold text-gray-900">Roles &amp; staff accounts</h3>
          <p class="mt-2 text-sm text-gray-600 leading-relaxed">Owners, dispatchers, and riders each get a dashboard scoped to their job. Riders can’t see company financials; dispatchers can’t touch settings. Least privilege, no friction.</p>
        </div>
        <div class="lms-fade-up stagger bg-white rounded-2xl ring-1 ring-gray-200/70 shadow-sm p-6 hover:shadow-lg hover:-translate-y-0.5 transition">
          <span class="grid place-items-center w-11 h-11 rounded-xl bg-rose-50 text-rose-600 mb-4"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2v6h6"/><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg></span>
          <h3 class="font-bold text-gray-900">Audit trail &amp; reports</h3>
          <p class="mt-2 text-sm text-gray-600 leading-relaxed">Every action is logged: who created, assigned, verified, and collected. Volume, success rate, and collection trends export in one click.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ HOW IT WORKS ============ -->
  <section id="how" class="py-20 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="text-center max-w-2xl mx-auto">
        <p class="text-xs font-black uppercase tracking-[0.2em] text-sky-600">The workflow</p>
        <h2 class="mt-3 text-3xl sm:text-4xl font-black tracking-tight">Four steps, zero guesswork</h2>
      </div>
      <ol class="mt-12 grid md:grid-cols-4 gap-6">
        <li class="lms-fade-up stagger relative bg-white rounded-2xl ring-1 ring-gray-200/70 p-6">
          <span class="text-xs font-black text-white bg-sky-600 rounded-full w-8 h-8 grid place-items-center">1</span>
          <h3 class="mt-4 font-bold">Create the delivery</h3>
          <p class="mt-1.5 text-sm text-gray-600">Dispatcher or owner logs sender, receiver, address, value, and collection amount. A tracking reference is generated automatically.</p>
        </li>
        <li class="lms-fade-up stagger relative bg-white rounded-2xl ring-1 ring-gray-200/70 p-6">
          <span class="text-xs font-black text-white bg-sky-600 rounded-full w-8 h-8 grid place-items-center">2</span>
          <h3 class="mt-4 font-bold">Assign a rider</h3>
          <p class="mt-1.5 text-sm text-gray-600">Pick a rider from your fleet. They see it instantly in their dashboard and mark it picked up when en route.</p>
        </li>
        <li class="lms-fade-up stagger relative bg-white rounded-2xl ring-1 ring-gray-200/70 p-6">
          <span class="text-xs font-black text-white bg-sky-600 rounded-full w-8 h-8 grid place-items-center">3</span>
          <h3 class="mt-4 font-bold">Notify &amp; verify</h3>
          <p class="mt-1.5 text-sm text-gray-600">A branded SMS goes to the receiver. The rider delivers, the receiver enters the OTP code — handoff verified.</p>
        </li>
        <li class="lms-fade-up stagger relative bg-white rounded-2xl ring-1 ring-gray-200/70 p-6">
          <span class="text-xs font-black text-white bg-sky-600 rounded-full w-8 h-8 grid place-items-center">4</span>
          <h3 class="mt-4 font-bold">Collect &amp; reconcile</h3>
          <p class="mt-1.5 text-sm text-gray-600">Any COD amount is captured. The owner reconciles rider remittances against expected collections in the ledger.</p>
        </li>
      </ol>
    </div>
  </section>

  <!-- ============ TRACKING TEASER ============ -->
  <section class="py-16 bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col lg:flex-row items-center gap-10">
      <div class="flex-1">
        <p class="text-xs font-black uppercase tracking-[0.2em] text-sky-400">Public tracking</p>
        <h2 class="mt-3 text-3xl font-black tracking-tight">Give every customer a link they can trust</h2>
        <p class="mt-3 text-slate-300 max-w-lg">Every delivery gets a unique reference. Recipients can follow the journey — created, assigned, in transit, delivered — without a single phone call.</p>
        <div class="mt-6 flex flex-wrap gap-2">
          <a href="{{ route('track') }}" class="inline-flex items-center gap-2 bg-sky-500 hover:bg-sky-400 rounded-xl px-5 py-3 text-sm font-bold transition">Try the tracker →</a>
          <a href="{{ route('track', ['ref' => 'LFX-20260618-0052']) }}" class="inline-flex items-center gap-2 rounded-xl px-5 py-3 text-sm font-mono bg-slate-800 ring-1 ring-slate-700 hover:ring-sky-500 transition">LFX-20260618-0052</a>
        </div>
      </div>
      <div class="flex-1 w-full bg-slate-800/60 rounded-2xl ring-1 ring-slate-700 p-5 lms-fade-up">
        <div class="flex items-center justify-between mb-4">
          <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Timeline</p>
          <span class="text-xs font-semibold text-emerald-400">● Delivered</span>
        </div>
        <ul class="space-y-3">
          <li class="flex gap-3 items-start"><span>📦</span><div class="flex-1"><p class="text-sm font-semibold">Created</p><p class="text-xs text-slate-400">Jun 18, 09:12 · by Grace Mensah</p></div></li>
          <li class="flex gap-3 items-start"><span>👤</span><div class="flex-1"><p class="text-sm font-semibold">Assigned to Chinedu Eze</p><p class="text-xs text-slate-400">Jun 18, 10:40</p></div></li>
          <li class="flex gap-3 items-start"><span>🚚</span><div class="flex-1"><p class="text-sm font-semibold">In transit</p><p class="text-xs text-slate-400">Jun 19, 08:15 · picked up at warehouse</p></div></li>
          <li class="flex gap-3 items-start"><span>✅</span><div class="flex-1"><p class="text-sm font-semibold text-emerald-300">OTP verified &amp; delivered</p><p class="text-xs text-slate-400">Jun 19, 11:03 · ₦18,500 collected</p></div></li>
        </ul>
      </div>
    </div>
  </section>

  <!-- ============ PRICING ============ -->
  <section id="pricing" class="py-20 sm:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="text-center max-w-2xl mx-auto">
        <p class="text-xs font-black uppercase tracking-[0.2em] text-sky-600">Pricing</p>
        <h2 class="mt-3 text-3xl sm:text-4xl font-black tracking-tight">Simple, volume-friendly plans</h2>
        <p class="mt-4 text-gray-600">Pay monthly, in naira. Switch or cancel anytime.</p>
      </div>
      <div class="mt-12 grid lg:grid-cols-3 gap-6 items-start">
        @foreach ($plans as $plan)
          @php
            $popular = (bool) ($plan->is_popular ?? false);
            $features = is_array($plan->features)
                ? $plan->features
                : (json_decode($plan->features ?? '[]', true) ?: []);
          @endphp
          @if ($popular)
            <div class="lms-fade-up stagger relative bg-slate-900 text-white rounded-3xl p-7 shadow-2xl shadow-slate-900/30 lg:-my-4">
              <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-sky-500 text-[11px] font-black uppercase tracking-wider rounded-full px-3 py-1">Most popular</span>
              <h3 class="font-bold">{{ $plan->name }}</h3>
              @if ($plan->tagline ?? null)
                <p class="mt-1 text-sm text-slate-400">{{ $plan->tagline }}</p>
              @endif
              <p class="mt-5 text-4xl font-black tracking-tight">₦{{ number_format((float) $plan->price) }}<span class="text-base font-semibold text-slate-400">{{ $plan->period ?? '/month' }}</span></p>
              <ul class="mt-6 space-y-2.5 text-sm text-slate-300">
                @foreach ($features as $feature)
                  <li class="flex gap-2.5"><span class="text-emerald-400 font-bold">✓</span> {{ $feature }}</li>
                @endforeach
              </ul>
              <a href="{{ route('request-access.create', ['plan' => $plan->id]) }}" class="mt-7 block text-center bg-sky-500 hover:bg-sky-400 rounded-xl py-3 font-bold text-sm transition shadow-lg shadow-sky-500/30">Choose {{ $plan->name }}</a>
            </div>
          @else
            <div class="lms-fade-up stagger bg-white rounded-3xl ring-1 ring-gray-200/70 shadow-sm p-7">
              <h3 class="font-bold text-gray-900">{{ $plan->name }}</h3>
              @if ($plan->tagline ?? null)
                <p class="mt-1 text-sm text-gray-500">{{ $plan->tagline }}</p>
              @endif
              <p class="mt-5 text-4xl font-black tracking-tight">₦{{ number_format((float) $plan->price) }}<span class="text-base font-semibold text-gray-400">{{ $plan->period ?? '/month' }}</span></p>
              <ul class="mt-6 space-y-2.5 text-sm text-gray-600">
                @foreach ($features as $feature)
                  <li class="flex gap-2.5"><span class="text-emerald-500 font-bold">✓</span> {{ $feature }}</li>
                @endforeach
              </ul>
              <a href="{{ route('request-access.create', ['plan' => $plan->id]) }}" class="mt-7 block text-center ring-1 ring-gray-300 hover:ring-gray-400 rounded-xl py-3 font-semibold text-sm transition">Choose {{ $plan->name }}</a>
            </div>
          @endif
        @endforeach
      </div>
    </div>
  </section>

  <!-- ============ CTA ============ -->
  <section class="py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
      <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-sky-900 to-slate-900 p-10 sm:p-14 text-center text-white shadow-2xl shadow-sky-900/30">
        <div class="absolute inset-0 hero-grid opacity-20 pointer-events-none"></div>
        <h2 class="relative text-3xl sm:text-4xl font-black tracking-tight">Ready to lose track of nothing?</h2>
        <p class="relative mt-3 text-sky-100 max-w-xl mx-auto">Request access and our team will provision your company within 48 hours — with a branded sender ID and a fully scoped dashboard for your whole team.</p>
        <div class="relative mt-8 flex flex-wrap justify-center gap-3">
          <a href="{{ route('request-access.create') }}" class="bg-white text-sky-900 hover:bg-sky-50 rounded-xl px-6 py-3.5 font-bold text-sm transition">Request access</a>
          <a href="{{ route('login') }}" class="bg-white/10 hover:bg-white/20 ring-1 ring-white/30 rounded-xl px-6 py-3.5 font-bold text-sm transition">Sign in to demo</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ FOOTER ============ -->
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
          <li><a href="{{ route('track') }}" class="hover:text-sky-600">Track a delivery</a></li>
          <li><a href="{{ route('request-access.create') }}" class="hover:text-sky-600">Request access</a></li>
        </ul>
      </div>
      <div>
        <p class="text-xs font-black uppercase tracking-wider text-gray-400">Company</p>
        <ul class="mt-3 space-y-2 text-sm text-gray-600">
          <li><a href="#" class="hover:text-sky-600">About</a></li>
          <li><a href="#" class="hover:text-sky-600">Privacy</a></li>
          <li><a href="#" class="hover:text-sky-600">Terms</a></li>
          <li><a href="{{ route('login') }}" class="hover:text-sky-600">Sign in</a></li>
        </ul>
      </div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 mt-10 pt-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-400">
      <p>© 2026 LogiFlow. All rights reserved.</p>
      <p class="font-mono">LogiFlow · secure logistics management system</p>
    </div>
  </footer>
@endsection