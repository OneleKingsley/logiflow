@extends('layouts.guest')

@section('title', 'Request access — LogiFlow')

@section('content')
  <header class="bg-white border-b border-gray-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
      <a href="{{ url('/') }}" class="flex items-center gap-2">
        <img src="{{ asset('img/LogiFlow_logo.jpg') }}" alt="LogiFlow" class="w-8 h-8 rounded-lg object-cover" />
        <span class="text-lg font-extrabold tracking-tight">LogiFlow</span>
      </a>
      <a href="{{ route('login') }}" class="text-sm font-bold text-gray-500 hover:text-sky-600 transition">Sign in →</a>
    </div>
  </header>

  <main class="flex-1">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-10 sm:py-12 w-full">
      @php
        $submitted = session('submitted_request');
        $defaultPlanId = old('plan_id', request('plan', $selectedPlan->id ?? ($plans->first()->id ?? '')));
        $defaultMethod = old('payment_method', 'card');
      @endphp

      @if ($submitted)
        <div class="lms-scale-in bg-white rounded-3xl ring-1 ring-gray-200/70 shadow-xl shadow-gray-200/60 p-8 sm:p-10 text-center">
          <div class="mx-auto w-16 h-16 grid place-items-center rounded-full bg-emerald-100 text-emerald-600 lms-scale-in">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          </div>
          <h2 class="mt-5 text-2xl font-black tracking-tight">You're on the list!</h2>
          <p class="mt-2 text-sm text-gray-500 max-w-sm mx-auto leading-relaxed">
            Your request has been submitted and the platform team will provision your company account, usually within one business day. You'll get an email at <b class="text-gray-700">{{ $submitted['email'] }}</b> with your sign-in details.
          </p>
          <div class="mt-6 inline-flex items-center gap-3 bg-gray-50 ring-1 ring-gray-200/70 rounded-2xl px-5 py-3">
            <span class="text-xs font-bold text-gray-400">Reference</span>
            <span class="font-mono text-sm font-black text-sky-700">{{ $submitted['ref'] }}</span>
            <a href="{{ route('request-access.create') }}" class="text-xs font-black text-gray-400 hover:text-sky-600 transition">Start another →</a>
          </div>
        </div>
      @else
        <form id="companyForm" method="POST" action="{{ route('request-access.store') }}" class="space-y-6" novalidate>
          @csrf
          <input type="hidden" name="plan_id" id="planIdInput" value="{{ $defaultPlanId }}" />
          <input type="hidden" name="payment_method" id="paymentMethodInput" value="{{ $defaultMethod }}" />

          <!-- STEP 1: details + plan -->
          <div id="step1">
            <div class="text-center lms-fade-up">
              <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Bring your dispatch<br/>business online.</h1>
              <p class="mt-2 text-gray-500 max-w-md mx-auto text-sm leading-relaxed">Set up your workspace in minutes. Choose a plan, pay securely, and our team provisions your company account — usually within a day.</p>
            </div>

            <div class="mt-10 space-y-6">
              <section class="lms-fade-up anim-2 bg-white rounded-3xl ring-1 ring-gray-200/70 shadow-lg shadow-gray-200/50 p-6 sm:p-7">
                <h2 class="text-sm font-black uppercase tracking-wider text-gray-400">Your details</h2>
                <div class="mt-4 grid sm:grid-cols-2 gap-4">
                  <div>
                    <label for="fCompany" class="block text-xs font-bold text-gray-500 mb-1.5">Company name *</label>
                    <input id="fCompany" name="company_name" type="text" value="{{ old('company_name') }}" placeholder="e.g. Horizon Couriers" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition" />
                  </div>
                  <div>
                    <label for="fLegal" class="block text-xs font-bold text-gray-500 mb-1.5">Legal / registered name</label>
                    <input id="fLegal" name="legal_name" type="text" value="{{ old('legal_name') }}" placeholder="Optional" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition" />
                  </div>
                  <div>
                    <label for="fName" class="block text-xs font-bold text-gray-500 mb-1.5">Contact person *</label>
                    <input id="fName" name="full_name" type="text" value="{{ old('full_name') }}" placeholder="Full name" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition" />
                  </div>
                  <div>
                    <label for="fEmail" class="block text-xs font-bold text-gray-500 mb-1.5">Work email *</label>
                    <input id="fEmail" name="email" type="email" value="{{ old('email') }}" placeholder="you@company.com" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition" />
                  </div>
                  <div class="sm:col-span-2">
                    <label for="fPhone" class="block text-xs font-bold text-gray-500 mb-1.5">Phone (for OTP SMS) *</label>
                    <input id="fPhone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="+234 800 000 0000" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm font-mono focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition" />
                  </div>
                </div>
              </section>

              <section class="lms-fade-up anim-3">
                <h2 class="text-sm font-black uppercase tracking-wider text-gray-400">Choose a plan</h2>
                <div id="planPicker" class="mt-4 grid sm:grid-cols-3 gap-4">
                  @foreach ($plans as $plan)
                    <button type="button"
                      data-plan="{{ $plan->id }}"
                      data-name="{{ $plan->name }}"
                      data-price="{{ (float) $plan->price }}"
                      data-period="{{ $plan->period ?? '/month' }}"
                      class="plan-card text-left rounded-2xl p-5 transition relative ring-1 ring-gray-200 bg-white hover:ring-sky-300">
                      @if ($plan->id === 'plan_growth' || ($plan->popular ?? false))
                        <span class="absolute top-4 right-4 text-[10px] font-black uppercase tracking-wider bg-cyan-100 text-cyan-700 rounded-full px-2.5 py-1">Most popular</span>
                      @endif
                      <span class="block text-sm font-black text-gray-900">{{ $plan->name }}</span>
                      <span class="block mt-1 text-2xl font-black text-gray-900">₦{{ number_format((float) $plan->price) }}<span class="text-xs font-bold text-gray-400"> {{ $plan->period ?? '/month' }}</span></span>
                      <span class="block mt-3 text-xs text-gray-500 leading-relaxed">{{ implode(' · ', array_slice($plan->features ?? [], 0, 3)) }}</span>
                    </button>
                  @endforeach
                </div>
                <div class="mt-4 flex items-center justify-between rounded-2xl bg-sky-50/70 ring-1 ring-sky-100 px-5 py-3.5">
                  <div class="text-sm"><span id="planName" class="font-black text-sky-800"></span> <span class="text-sky-500 text-xs font-semibold">/ month</span></div>
                  <div class="text-sm font-black text-sky-900" id="planPrice"></div>
                </div>
              </section>

              @if ($errors->any())
                <div class="text-sm font-bold text-rose-600 bg-rose-50 ring-1 ring-rose-100 rounded-xl px-4 py-3">
                  {{ $errors->first() }}
                </div>
              @endif
              <p id="step1Error" class="hidden text-sm font-bold text-rose-600 bg-rose-50 ring-1 ring-rose-100 rounded-xl px-4 py-3"></p>

              <button type="button" id="toPayment" class="lms-fade-up w-full inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-black rounded-2xl px-6 py-4 text-sm transition shadow-lg shadow-sky-600/25">
                Continue to payment
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </button>
            </div>
          </div>

          <!-- STEP 2: payment -->
          <div id="step2" class="hidden">
            <div class="lms-fade-up bg-white rounded-3xl ring-1 ring-gray-200/70 shadow-xl shadow-gray-200/60 overflow-hidden">
              <div class="p-6 sm:p-7 border-b border-gray-100 flex items-center justify-between">
                <div>
                  <h2 class="text-lg font-black tracking-tight">Payment details</h2>
                  <p class="text-xs text-gray-400 mt-0.5">You're subscribing <b id="payCompany" class="text-gray-600"></b> to <b id="payPlan" class="text-sky-600"></b>.</p>
                </div>
                <button type="button" id="backStep1" class="text-xs font-black text-gray-400 hover:text-sky-600 transition">← Back</button>
              </div>

              <div class="p-6 sm:p-7">
                <div class="max-w-md mx-auto mb-6 grid grid-cols-2 gap-3">
                  <button type="button" id="tabCard" class="py-2.5 rounded-xl text-xs font-bold transition ring-2 ring-sky-600 bg-sky-50 text-sky-800">Debit / Credit Card</button>
                  <button type="button" id="tabTransfer" class="py-2.5 rounded-xl text-xs font-bold transition ring-1 ring-gray-200 bg-white text-gray-600 hover:bg-gray-50">Paystack Transfer / USSD</button>
                </div>

                <div id="cardSection">
                  <div class="bg-gray-900 rounded-2xl p-5 text-white max-w-md mx-auto lms-scale-in">
                    <div class="flex items-center justify-between">
                      <span class="text-[11px] font-black uppercase tracking-widest text-gray-400">Card</span>
                      <span class="text-xs font-mono text-gray-500">VISA / MASTERCARD</span>
                    </div>
                    <div id="cardPreview" class="mt-4 font-mono text-xl tracking-wider text-gray-200">•••• •••• •••• ••••</div>
                    <div class="mt-4 flex items-center justify-between text-xs">
                      <div><p class="text-gray-500 text-[10px] font-bold uppercase">Card holder</p><p id="prevName" class="font-mono mt-0.5">YOUR NAME</p></div>
                      <div><p class="text-gray-500 text-[10px] font-bold uppercase">Expiry</p><p id="prevExp" class="font-mono mt-0.5">MM/YY</p></div>
                    </div>
                  </div>

                  <div class="mt-5 max-w-md mx-auto space-y-4">
                    <div>
                      <label for="cardNum" class="block text-xs font-bold text-gray-500 mb-1.5">Card number</label>
                      <input id="cardNum" type="text" inputmode="numeric" placeholder="4000 1234 5678 9010" maxlength="19"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 font-mono text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                      <div>
                        <label for="cardExp" class="block text-xs font-bold text-gray-500 mb-1.5">Expiry</label>
                        <input id="cardExp" type="text" inputmode="numeric" placeholder="MM/YY" maxlength="5"
                          class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 font-mono text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition" />
                      </div>
                      <div>
                        <label for="cardCvv" class="block text-xs font-bold text-gray-500 mb-1.5">CVV</label>
                        <input id="cardCvv" type="text" inputmode="numeric" placeholder="123" maxlength="4"
                          class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 font-mono text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition" />
                      </div>
                    </div>
                  </div>
                </div>

                <div id="transferSection" class="hidden max-w-md mx-auto space-y-4">
                  <div class="bg-sky-50 ring-1 ring-sky-200 rounded-2xl p-5 text-center space-y-3">
                    <div class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-sky-600 text-white font-black text-sm">₦</div>
                    <div>
                      <p class="text-xs font-bold text-sky-900 uppercase tracking-wide">Paystack Virtual Account Transfer</p>
                      <p class="text-2xl font-black text-sky-950 mt-1" id="transferAmount">₦35,000</p>
                    </div>
                    <div class="bg-white rounded-xl p-4 text-left space-y-2 ring-1 ring-sky-100">
                      <div class="flex justify-between text-xs"><span class="text-gray-400 font-bold">Bank</span><span class="font-mono font-bold text-gray-900">Wema Bank / Paystack</span></div>
                      <div class="flex justify-between text-xs"><span class="text-gray-400 font-bold">Account Number</span><span class="font-mono font-bold text-sky-700 text-sm select-all">0982341102</span></div>
                      <div class="flex justify-between text-xs"><span class="text-gray-400 font-bold">Account Name</span><span class="font-semibold text-gray-900">LogiFlow Technologies / Paystack</span></div>
                      <div class="flex justify-between text-xs"><span class="text-gray-400 font-bold">Reference</span><span id="transferRef" class="font-mono font-bold text-gray-900">LFX-PAY-8821</span></div>
                    </div>
                    <p class="text-[11px] text-sky-700">Transfer the exact amount using your mobile banking app. Account is verified and credited instantly via Paystack.</p>
                  </div>
                </div>

                <div class="mt-5 max-w-md mx-auto space-y-4">
                  <p id="payError" class="hidden text-sm font-bold text-rose-600 bg-rose-50 ring-1 ring-rose-100 rounded-xl px-4 py-2.5"></p>
                  <button type="submit" id="payBtn" class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-black rounded-xl px-5 py-3.5 text-sm transition shadow-lg shadow-emerald-600/25">
                    Pay <span id="payAmount"></span>
                  </button>
                  <p class="text-[11px] text-gray-400 text-center">Powered by Paystack · Secure &amp; Encrypted</p>
                </div>
              </div>
            </div>
          </div>
        </form>
      @endif
    </div>
  </main>

  <footer class="bg-white border-t border-gray-100 py-8 text-center text-xs text-gray-400">
    LogiFlow · secure and reliable logistics management. <a href="{{ url('/') }}" class="text-sky-600 font-semibold hover:underline">Home</a>
  </footer>
@endsection

@if (!$submitted)
@push('scripts')
<script>
  (function () {
    var planInput = document.getElementById('planIdInput');
    var methodInput = document.getElementById('paymentMethodInput');
    var cards = Array.prototype.slice.call(document.querySelectorAll('.plan-card'));

    function fmtNaira(n) {
      return '₦' + Number(n || 0).toLocaleString('en-NG');
    }

    function selectedCard() {
      return cards.find(function (c) { return c.dataset.plan === planInput.value; }) || cards[0] || null;
    }

    function syncPlans() {
      var active = selectedCard();
      if (active) planInput.value = active.dataset.plan;
      cards.forEach(function (c) {
        var sel = active && c.dataset.plan === active.dataset.plan;
        c.className = 'plan-card text-left rounded-2xl p-5 transition relative ' +
          (sel ? 'ring-2 ring-sky-600 bg-sky-50/60 shadow-lg shadow-sky-200/60' : 'ring-1 ring-gray-200 bg-white hover:ring-sky-300');
      });
      if (active) {
        document.getElementById('planName').textContent = active.dataset.name;
        document.getElementById('planPrice').textContent = fmtNaira(active.dataset.price);
        document.getElementById('payAmount').textContent = fmtNaira(active.dataset.price);
        document.getElementById('transferAmount').textContent = fmtNaira(active.dataset.price);
      }
    }

    cards.forEach(function (c) {
      c.addEventListener('click', function () {
        planInput.value = c.dataset.plan;
        syncPlans();
      });
    });

    document.getElementById('toPayment').addEventListener('click', function () {
      var company = document.getElementById('fCompany').value.trim();
      var name = document.getElementById('fName').value.trim();
      var email = document.getElementById('fEmail').value.trim();
      var phone = document.getElementById('fPhone').value.trim();
      var err = document.getElementById('step1Error');
      var missing = [];
      if (!company) missing.push('company name');
      if (!name) missing.push('contact person');
      if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) missing.push('a valid work email');
      if (phone.replace(/\D/g, '').length < 7) missing.push('a valid phone number');
      if (!planInput.value) missing.push('a plan');
      if (missing.length) {
        err.textContent = 'Please provide ' + missing.join(', ') + '.';
        err.classList.remove('hidden');
        return;
      }
      err.classList.add('hidden');
      var active = selectedCard();
      document.getElementById('payCompany').textContent = company;
      document.getElementById('payPlan').textContent = (active ? active.dataset.name + ' · ' + fmtNaira(active.dataset.price) + active.dataset.period : '');
      document.getElementById('step1').classList.add('hidden');
      document.getElementById('step2').classList.remove('hidden');
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    document.getElementById('backStep1').addEventListener('click', function () {
      document.getElementById('step2').classList.add('hidden');
      document.getElementById('step1').classList.remove('hidden');
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    var num = document.getElementById('cardNum');
    var exp = document.getElementById('cardExp');
    var cvv = document.getElementById('cardCvv');
    num.addEventListener('input', function () {
      var d = num.value.replace(/\D/g, '').slice(0, 16);
      num.value = d.replace(/(.{4})/g, '$1 ').trim();
      document.getElementById('cardPreview').textContent = (d.replace(/(.{4})/g, '$1•').trim() || '•••• •••• •••• ••••').slice(0, 24);
    });
    exp.addEventListener('input', function () {
      var d = exp.value.replace(/\D/g, '').slice(0, 4);
      exp.value = d.length > 2 ? d.slice(0, 2) + '/' + d.slice(2) : d;
      document.getElementById('prevExp').textContent = exp.value || 'MM/YY';
    });
    cvv.addEventListener('input', function () { cvv.value = cvv.value.replace(/\D/g, ''); });
    document.getElementById('fName').addEventListener('input', function () {
      document.getElementById('prevName').textContent = (this.value || 'YOUR NAME').toUpperCase();
    });

    var tabCard = document.getElementById('tabCard');
    var tabTransfer = document.getElementById('tabTransfer');
    var cardSection = document.getElementById('cardSection');
    var transferSection = document.getElementById('transferSection');

    function setMethod(method) {
      methodInput.value = method;
      var isCard = method === 'card';
      tabCard.className = 'py-2.5 rounded-xl text-xs font-bold transition ' + (isCard ? 'ring-2 ring-sky-600 bg-sky-50 text-sky-800' : 'ring-1 ring-gray-200 bg-white text-gray-600 hover:bg-gray-50');
      tabTransfer.className = 'py-2.5 rounded-xl text-xs font-bold transition ' + (!isCard ? 'ring-2 ring-sky-600 bg-sky-50 text-sky-800' : 'ring-1 ring-gray-200 bg-white text-gray-600 hover:bg-gray-50');
      cardSection.classList.toggle('hidden', !isCard);
      transferSection.classList.toggle('hidden', isCard);
      if (!isCard) {
        document.getElementById('transferRef').textContent = 'LFX-PAY-' + Math.floor(1000 + Math.random() * 9000);
      }
    }

    tabCard.addEventListener('click', function () { setMethod('card'); });
    tabTransfer.addEventListener('click', function () { setMethod('transfer'); });

    document.getElementById('companyForm').addEventListener('submit', function (e) {
      var pErr = document.getElementById('payError');
      if (methodInput.value === 'card') {
        var digits = num.value.replace(/\D/g, '');
        if (digits.length < 12 || !/^\d{2}\/\d{2}$/.test(exp.value) || cvv.value.length < 3) {
          e.preventDefault();
          pErr.textContent = 'Enter a valid card number, expiry (MM/YY) and CVV to continue.';
          pErr.classList.remove('hidden');
          return;
        }
      }
      pErr.classList.add('hidden');
      var btn = document.getElementById('payBtn');
      btn.disabled = true;
      btn.innerHTML = '<span class="inline-block w-4 h-4 rounded-full border-2 border-white/40 border-t-white animate-spin"></span> Processing…';
    });

    setMethod(methodInput.value || 'card');
    syncPlans();
  })();
</script>
@endpush
@endif