@extends('layouts.admin')

@section('title', 'Payment Settings — Tech Solution Hub')
@section('page_title', 'Payment Settings')
@section('page_subtitle', 'Super Admin: Tech Solution Hub bank details, support, and notifications')

@section('content')
<div class="max-w-4xl mx-auto py-8">
  <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">
      <svg class="inline-block align-middle w-6 h-6 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path class="opacity-100" d="M12 1v2a10 10 0 1 0 10-10a10 10 0 0 0-10 10Zm0 2a8 8 0 1 0 8-8a8 8 0 0 0-8 8Zm.658-4.333a.5.5 0 0 1-.283.827l-.162.543-.586.141a.5.5 0 1 1-.377-.923l.543-.162-.141-.586a.5.5 0 0 1-.095-.377l-.586.141-.543-.162a.5.5 0 0 1-.827-.283l-.141-.586-.162-.543a.5.5 0 0 1-.377-.095l-.586.141-.543-.162a.5.5 0 0 1-.923-.377l.141-.586.543-.162a.5.5 0 0 1 .377-.095l-.162.543-.586.141a.5.5 0 1 1-.827.283l-.543.162.141.586a.5.5 0 0 1 .095.377l.586-.141.586.141a.5.5 0 0 1 .923.377l-.162.543.586-.141a.5.5 0 0 1 .095.377l-.543.162.162.543a.5.5 0 0 1 .377.095l.162-.543-.586-.141a.5.5 0 0 1-.377-.095l-.543-.162-.162-.543a.5.5 0 0 1-.827-.283l-.141-.586-.543-.162a.5.5 0 0 1-.095-.377l.586-.141.543.162a.5.5 0 0 1 .923.377l-.162.543.586.141a.5.5 0 0 1 .827-.283l-.586.141-.162.543a.5.5 0 0 1-.095.377l.586.141.543.162a.5.5 0 0 1 .923.377l.162-.543-.586.141a.5.5 0 0 1-.095.377l-.543.162.162.543a.5.5 0 0 1 .377.095z"/>
      </svg>
      Payment Settings
    </h2>
    <p class="text-gray-500 mb-4">Configure Tech Solution Hub payment details and contact information.</p>

    @if (session('success'))
      <div class="bg-emerald-100 text-emerald-800 rounded-xl p-4 mb-6 animate-fade-in">
        {{ session('success') }}
      </div>
    @endif

    @if (session('error'))
      <div class="bg-rose-100 text-rose-800 rounded-xl p-4 mb-6 animate-fade-in">
        {{ session('error') }}
      </div>
    @endif

    <form method="POST" action="{{ route('admin.payment-settings.update') }}" class="space-y-6">
      @csrf

      <div class="grid md:grid-cols-2 gap-6">
        <!-- Bank Details -->
        <div>
          <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Bank Details</h3>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Bank Name</label>
            <input type="text" name="bank_name" value="{{ old('bank_name', $settings->bank_name) }}"
                   class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition"
                   placeholder="e.g. First Bank of Nigeria">
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Account Name</label>
            <input type="text" name="account_name" value="{{ old('account_name', $settings->account_name ?? 'Tech Solution Hub') }}"
                   class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition"
                   placeholder="Tech Solution Hub">
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Account Number</label>
            <input type="text" name="account_number" value="{{ old('account_number', $settings->account_number) }}"
                   class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition"
                   placeholder="0123456789">
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Bank Code / Sort Code</label>
            <input type="text" name="bank_code_or_sort_code" value="{{ old('bank_code_or_sort_code', $settings->bank_code_or_sort_code) }}"
                   class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition"
                   placeholder=" e.g. 012/015">
          </div>
        </div>

        <!-- Support Contact -->
        <div>
          <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Support Contact</h3>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Support Email</label>
            <input type="email" name="support_email" value="{{ old('support_email', $settings->support_email) }}"
                   class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-100 outline-none transition"
                   placeholder="support@techsolutionhub.ng">
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">WhatsApp Number</label>
            <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}"
                   class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-100 outline-none transition"
                   placeholder="+234 803 111 2222">
          </div>
        </div>
      </div>

      <!-- Payment Instructions -->
      <div>
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Payment Instructions</h3>
        <textarea name="payment_instructions" rows="4"
                  class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-100 outline-none resize-none transition"
                  placeholder="Enter payment instructions (e.g. Transfer to Tech Solution Hub account, reference: LFX-XXXX)">{{ old('payment_instructions', $settings->payment_instructions) }}</textarea>
      </div>

      <!-- Updated By -->
      <div class="col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Updated By</label>
        <select name="updated_by" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-sky-100 focus:border-sky-300 outline-none transition">
          <option value="">-- Select Super Admin --</option>
          @foreach (App\Models\User::where('role', 'super_admin')->get() as $user)
            <option value="{{ $user->id }}" {{ old('updated_by') == $user->id ? 'selected' : '' }}>
              {{ $user->full_name ?? $user->name }} ({{ $user->email }})
            </option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="flex items-end gap-3">
      <button type="submit"
              class="w-full py-3 px-6 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-semibold transition shadow-lg shadow-sky-600/30">
        Save Payment Settings
      </button>
      <a href="{{ route('admin.dashboard.index') }}"
         class="w-full py-3 px-6 rounded-xl bg-white hover:bg-gray-100 text-gray-800 font-semibold transition">
        Cancel
      </a>
    </div>
  </div>
</div>
@endsection