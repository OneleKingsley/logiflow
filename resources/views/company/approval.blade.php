@extends('layouts.guest')

@section('title', 'Company Approval — LogiFlow')

@section('content')
  <header class="bg-white border-b border-gray-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
      <a href="{{ url('/') }}" class="flex items-center gap-2">
        <span class="text-lg font-extrabold tracking-tight text-gray-900">LogiFlow</span>
      </a>
      <a href="{{ route('track') }}" class="text-sm font-semibold text-sky-600 hover:text-sky-700 transition">Track a delivery</a>
    </div>
  </header>

  <main class="flex-1">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 py-14 w-full">
      @php
        $approved = (bool) ($approved ?? false);
      @endphp

      <div class="text-center lms-fade-up">
        <span class="inline-flex items-center gap-2 rounded-full {{ $approved ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200' : 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200' }} px-3 py-1 text-xs font-bold">
          {{ $approved ? 'Approved' : 'Pending approval' }}
        </span>
        <h1 class="mt-4 text-3xl sm:text-4xl font-black tracking-tight">
          {{ $approved ? 'Welcome back' : 'Your company is awaiting review' }}
        </h1>
        <p class="mt-3 text-gray-500 max-w-lg mx-auto">
          @if ($approved)
            Your account is approved and ready to go. You'll be redirected shortly.
          @else
            We've received your access request. A platform admin will review it and grant access within one business day.
          @endif
        </p>
      </div>

      <div class="mt-8 bg-white rounded-2xl ring-1 ring-gray-200/70 shadow-sm p-6">
        <dl class="grid sm:grid-cols-2 gap-4">
          <div>
            <dt class="text-xs font-black uppercase tracking-wider text-gray-400">Account</dt>
            <dd class="mt-1 text-sm font-bold text-gray-900">{{ $user?->name ?? '—' }}</dd>
          </div>
          <div>
            <dt class="text-xs font-black uppercase tracking-wider text-gray-400">Email</dt>
            <dd class="mt-1 text-sm font-bold text-gray-900 font-mono">{{ $user?->email ?? '—' }}</dd>
          </div>
          <div>
            <dt class="text-xs font-black uppercase tracking-wider text-gray-400">Role</dt>
            <dd class="mt-1 text-sm font-bold text-gray-900">{{ $user?->role ?? '—' }}</dd>
          </div>
          <div>
            <dt class="text-xs font-black uppercase tracking-wider text-gray-400">Status</dt>
            <dd class="mt-1 text-sm font-bold {{ $approved ? 'text-emerald-600' : 'text-amber-600' }}">
              {{ $approved ? 'Approved' : ($user?->company?->status ?? 'pending') }}
            </dd>
          </div>
        </dl>
      </div>

      <div class="mt-8 flex flex-wrap gap-3 justify-center">
        <a href="{{ route('track') }}" class="inline-flex items-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold rounded-xl px-6 py-3 text-sm transition shadow-md shadow-sky-600/25">
          Track a delivery
        </a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold rounded-xl px-6 py-3 text-sm transition">
            Sign out
          </button>
        </form>
      </div>
    </div>
  </main>
@endsection
