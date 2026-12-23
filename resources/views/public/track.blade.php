@extends('layouts.guest')

@section('title', 'Track a delivery — LogiFlow')

@section('content')
  <header class="bg-white border-b border-gray-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
      <a href="{{ url('/') }}" class="flex items-center gap-2">
        <img src="{{ asset('img/LogiFlow_logo.jpg') }}" alt="LogiFlow" class="w-8 h-8 rounded-lg object-cover" />
        <span class="text-lg font-extrabold tracking-tight">LogiFlow</span>
      </a>
      <a href="{{ url('/') }}" class="text-sm font-semibold text-gray-500 hover:text-sky-600 transition">← Back to site</a>
    </div>
  </header>

  <main class="flex-1">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-10 sm:py-14 w-full">
      <div class="text-center lms-fade-up">
        <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Track your delivery</h1>
        <p class="mt-2 text-gray-500 max-w-md mx-auto">Enter the tracking reference you received by SMS or at dispatch to see its live journey.</p>
      </div>

      <!-- search -->
      <div class="mt-8 lms-fade-up anim-2">
        <form method="GET" action="{{ route('track') }}" class="bg-white rounded-2xl ring-1 ring-gray-200/70 shadow-lg shadow-gray-200/50 p-5 sm:p-6">
          <label for="ref" class="block text-xs font-black uppercase tracking-wider text-gray-400 mb-2">Tracking reference</label>
          <div class="flex flex-col sm:flex-row gap-3">
            <input id="ref" name="ref" type="text" value="{{ $ref ?? '' }}" placeholder="e.g. LFX-20260624-0063"
              class="flex-1 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 font-mono text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition" />
            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-xl px-6 py-3 text-sm transition shadow-md shadow-sky-600/25">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
              Track
            </button>
          </div>
          @if (!empty($samples) && count($samples))
            <div class="mt-4 flex flex-wrap items-center gap-2">
              <span class="text-xs font-semibold text-gray-400">Try:</span>
              @foreach ($samples as $sample)
                <a href="{{ route('track', ['ref' => $sample]) }}" class="font-mono text-xs bg-sky-50 text-sky-700 hover:bg-sky-100 ring-1 ring-inset ring-sky-200 rounded-full px-3 py-1 transition">{{ $sample }}</a>
              @endforeach
            </div>
          @endif
        </form>

        @if (!empty($error))
          <p class="mt-4 text-sm font-medium text-rose-600 bg-rose-50 ring-1 ring-rose-100 rounded-xl px-4 py-3">{{ $error }}</p>
        @endif
      </div>

      <!-- result -->
      @if ($delivery)
        @php
          $events = collect($delivery->events ?? []);
          $eventTypes = $events->pluck('type')->all();
          $failed = in_array($delivery->status, ['failed', 'cancelled'], true);

          $steps = [
            ['created', 'Delivery created'],
            ['assigned', 'Rider assigned'],
            ['in_transit', 'Out for delivery'],
            ['otp_verified', 'OTP verified'],
            ['delivered', 'Delivered'],
          ];

          $stageIdx = match ($delivery->status) {
            'pending'   => 0,
            'assigned'  => 1,
            'in_transit'=> 2,
            'delivered' => 4,
            default     => in_array('in_transit', $eventTypes, true) ? 2 : 1,
          };

          $eventLabels = [
            'created'           => 'Delivery created',
            'assigned'          => 'Assigned to rider',
            'in_transit'        => 'Out for delivery',
            'otp_requested'     => 'OTP sent to receiver',
            'otp_verified'      => 'OTP verified by receiver',
            'otp_failed'        => 'OTP attempts exhausted',
            'delivered'         => 'Delivered',
            'failed'            => 'Delivery failed',
            'cancelled'         => 'Cancelled',
            'payment_collected' => 'Payment collected',
          ];

          $eventIcons = [
            'created'           => '📦',
            'assigned'          => '👤',
            'in_transit'        => '🚚',
            'otp_requested'     => '📲',
            'otp_verified'      => '✅',
            'otp_failed'        => '⚠️',
            'delivered'         => '🏁',
            'failed'            => '❌',
            'cancelled'         => '✖️',
            'payment_collected' => '💸',
          ];

          $rawPhone = (string) ($delivery->receiver_phone ?? '');
          $digits = preg_replace('/\D/', '', $rawPhone);
          $maskedPhone = strlen($digits) >= 4
            ? '+' . substr($digits, 0, 2) . ' ' . str_repeat('•', max(0, strlen($digits) - 5)) . ' ' . substr($digits, -2)
            : ($rawPhone ?: '—');

          $rider = $delivery->rider ?? null;
          $otp = $delivery->otp ?? null;
          $activeOtp = $otp && (($otp->status ?? null) === 'active');
          $otpMinutes = ($activeOtp && !empty($otp->expires_at))
            ? max(0, (int) round((\Illuminate\Support\Carbon::parse($otp->expires_at)->timestamp - now()->timestamp) / 60))
            : 0;
        @endphp

        <div class="mt-10 lms-scale-in bg-white rounded-3xl ring-1 ring-gray-200/70 shadow-xl shadow-gray-200/60 overflow-hidden">
          <div class="p-6 sm:p-8 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center gap-4 justify-between">
            <div>
              <p class="text-xs font-black uppercase tracking-wider text-gray-400">Tracking reference</p>
              <div class="flex items-center gap-3 mt-1">
                <h2 class="text-2xl font-black font-mono tracking-tight text-sky-700">{{ $delivery->tracking_reference }}</h2>
                <x-status-badge :status="$delivery->status" />
              </div>
            </div>
            <div class="text-left sm:text-right">
              <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Receiver</p>
              <p class="text-sm font-bold text-gray-900">{{ $delivery->receiver_name }}</p>
              <p class="text-xs text-gray-500 font-mono">{{ $maskedPhone }}</p>
            </div>
          </div>

          <div class="p-6 sm:p-8">
            <div class="flex flex-wrap gap-1">
              @foreach ($steps as $i => [$key, $label])
                @php
                  $done = $i <= $stageIdx || ($failed && $i === $stageIdx);
                  $circleCls = ($failed && $i === $stageIdx)
                    ? 'bg-rose-500 text-white'
                    : ($done ? 'bg-sky-600 text-white' : 'bg-white text-gray-400 ring-1 ring-gray-200');
                @endphp
                <div class="flex items-center flex-1 min-w-[120px]">
                  <div class="flex flex-col items-center gap-2">
                    <span class="grid place-items-center w-8 h-8 rounded-full text-xs font-black {{ $circleCls }}">{{ $done ? '✓' : ($i + 1) }}</span>
                    <span class="text-[11px] font-bold {{ $done ? 'text-gray-900' : 'text-gray-400' }} text-center">{{ $label }}</span>
                  </div>
                  @if ($i < count($steps) - 1)
                    <div class="h-0.5 flex-1 {{ $i < $stageIdx ? 'bg-sky-300' : 'bg-gray-200' }}"></div>
                  @endif
                </div>
              @endforeach
            </div>

            <div class="mt-8 grid sm:grid-cols-3 gap-4">
              <div class="bg-gray-50 rounded-2xl p-4">
                <p class="text-[11px] font-black uppercase tracking-wider text-gray-400">Package</p>
                <p class="mt-1.5 text-sm font-bold text-gray-800 leading-snug">{{ $delivery->package_description ?: '—' }}</p>
              </div>
              <div class="bg-gray-50 rounded-2xl p-4">
                <p class="text-[11px] font-black uppercase tracking-wider text-gray-400">Deliver to</p>
                <p class="mt-1.5 text-sm font-bold text-gray-800 leading-snug">{{ $delivery->delivery_address }}</p>
              </div>
              <div class="bg-gray-50 rounded-2xl p-4">
                <p class="text-[11px] font-black uppercase tracking-wider text-gray-400">Value</p>
                <p class="mt-1.5 text-sm font-bold text-gray-800 leading-snug">
                  ₦{{ number_format((float) ($delivery->package_value ?? 0)) }}
                  @if (($delivery->amount_to_collect ?? 0) > 0)
                    <span class="block text-[11px] text-gray-400 mt-0.5">incl. ₦{{ number_format((float) $delivery->amount_to_collect) }} collected</span>
                  @endif
                </p>
              </div>
            </div>

            <div class="mt-8 grid lg:grid-cols-2 gap-6 items-start">
              <div>
                <h3 class="text-sm font-black text-gray-900 mb-4">Journey</h3>
                <ul class="space-y-0">
                  @foreach ($events as $ev)
                    @php $evType = is_array($ev) ? ($ev['type'] ?? '') : ($ev->type ?? ''); @endphp
                    <li class="anim-fade-in relative pl-8 pb-5 last:pb-0">
                      <span class="absolute left-0 top-0.5 w-7 h-7 grid place-items-center rounded-full bg-sky-50 text-[13px]">{{ $eventIcons[$evType] ?? '•' }}</span>
                      @if ($evType !== 'created')
                        <span class="absolute left-[27px] top-7 bottom-0 w-px bg-gray-100"></span>
                      @endif
                      <p class="text-sm font-bold text-gray-900 -mt-5 ml-2">{{ $eventLabels[$evType] ?? $evType }}</p>
                      <p class="text-xs text-gray-500 -mt-4 ml-2">
                        {{ \Illuminate\Support\Carbon::parse(is_array($ev) ? ($ev['at'] ?? $ev['created_at'] ?? now()) : ($ev->at ?? $ev->created_at ?? now()))->format('d M, H:i') }}
                        · {{ (is_array($ev) ? ($ev['by'] ?? null) : ($ev->by ?? null)) ?: 'System' }}
                      </p>
                      @php $note = is_array($ev) ? ($ev['note'] ?? null) : ($ev->note ?? null); @endphp
                      @if ($note)
                        <p class="text-xs text-gray-400 mt-0.5 ml-2 italic">{{ $note }}</p>
                      @endif
                    </li>
                  @endforeach
                </ul>
              </div>

              <div class="space-y-4">
                @if ($rider)
                  @php
                    $rInitials = collect(explode(' ', $rider->full_name ?? 'R'))->map(fn($w) => strtoupper($w[0] ?? ''))->join('');
                  @endphp
                  <div class="bg-white ring-1 ring-gray-200/70 rounded-2xl p-5 flex items-center gap-4">
                    <span class="grid place-items-center w-12 h-12 rounded-full bg-sky-100 text-sky-700 font-black text-lg">{{ $rInitials }}</span>
                    <div class="flex-1 min-w-0">
                      <p class="font-bold text-gray-900 truncate">{{ $rider->full_name }}</p>
                      <p class="text-xs text-gray-500">Rider · {{ $rider->completed_total ?? 0 }} deliveries completed</p>
                    </div>
                    <span class="text-xs font-bold text-gray-400">Rider</span>
                  </div>
                @else
                  <div class="bg-gray-50 rounded-2xl p-5 text-sm text-gray-500">No rider has been assigned yet.</div>
                @endif

                <div class="bg-gray-900 rounded-2xl p-5">
                  <p class="text-[11px] font-black uppercase tracking-wider text-gray-500 mb-3 flex items-center gap-1.5">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    SMS to receiver
                  </p>
                  @if ($activeOtp)
                    <div class="bg-gray-800 rounded-xl p-3 text-sm">
                      <p class="text-gray-200 leading-relaxed">"Your delivery <b class="font-mono">{{ $delivery->tracking_reference }}</b> is arriving. Confirm receipt with code <b class="text-emerald-400 font-mono">{{ $otp->code }}</b>."</p>
                      <p class="mt-2 text-[11px] text-gray-500">LogiFlow · expires in {{ $otpMinutes }} min</p>
                    </div>
                  @else
                    <div class="bg-gray-800 rounded-xl p-3 text-sm text-gray-400">
                      @if ($delivery->status === 'delivered')
                        "Delivery {{ $delivery->tracking_reference }} has been delivered. Thank you for choosing LogiFlow."
                      @else
                        "Your delivery {{ $delivery->tracking_reference }} is being prepared for dispatch."
                      @endif
                    </div>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
      @endif
    </div>
  </main>

  <footer class="bg-white border-t border-gray-100 py-8 text-center text-xs text-gray-400">
    LogiFlow · delivery tracking — secure and reliable. <a href="{{ url('/') }}" class="text-sky-600 font-semibold hover:underline">Home</a>
  </footer>
@endsection