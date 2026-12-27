@extends('layouts.public')

@section('title', 'Request Confirmation — Tech Solution Hub')

@section('content')
<div class="max-w-2xl mx-auto py-12">
  <div class="bg-white rounded-2xl shadow-lg p-8 md:p-10">
    <div class="text-center mb-8">
      <svg class="w-12 h-12 mx-auto text-emerald-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path class="opacity-100" d="M20 6L9 17l-5-5"/>
        <svg class="w-6 h-6 text-emerald-400 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path class="opacity-100" d="M20 6L9 17l-5-5"/>
        </svg>
      </svg>
      <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment Received</h2>
      <p class="text-lg text-gray-600">Your payment has been received and is pending verification.</p>
    </div>

    <div class="mt-8 p-6 rounded-xl bg-emerald-50">
      <h3 class="text-xl font-bold text-emerald-600 mb-2">Payment Details</h3>
      <p class="text-emerald-800 font-bold">{{ $ref }}</p>
      <p class="text-gray-600">Status: Pending verification</p>
    </div>

    <div class="mt-8 p-6 rounded-xl bg-gray-50">
      <h3 class="text-xl font-bold text-gray-900 mb-2">Tech Solution Hub Bank Details</h3>
      <p class="text-gray-600"><strong>Bank Name:</strong> {{ $bank_name ?? 'PALMPAY' }}</p>
      <p class="text-gray-600"><strong>Account Name:</strong> {{ $account_name ?? 'Tech Solution Hub' }}</p>
      <p class="text-gray-600"><strong>Account Number:</strong> {{ $account_number ?? '9077343469' }}</p>
      <p class="text-gray-600"><strong>Bank Code:</strong> {{ $bank_code_or_sort_code ?? '' }}</p>
      <p class="text-gray-600"><strong>Support Email:</strong> <a href="mailto:{{ $support_email ?? 'support@techsolutionhub.com.ng' }}">{{ $support_email ?? 'support@techsolutionhub.com.ng' }}</a></p>
      <p class="text-gray-600"><strong>WhatsApp:</strong> {{ $whatsapp_number ?? '09077434369' }}</p>
      @if ($payment_instructions)
        <p class="text-gray-600"><strong>Instructions:</strong> {{ $payment_instructions }}</p>
      @endif
    </div>

    <div class="mt-8 text-center">
      <p class="text-gray-500">Once your payment is verified, your account will be created/activated and login credentials delivered within <strong>24 hours</strong>.</p>
      <p class="text-gray-500 mt-2">Contact: <a href="mailto:{{ $support_email ?? 'support@techsolutionhub.com.ng' }}" class="text-emerald-600 underline">{{ $support_email ?? 'support@techsolutionhub.com.ng' }}</a> or via WhatsApp at <a href="https://wa.me/{{ preg_replace('/\D+/', '', $whatsapp_number ?? '09077434369') }}" target="_blank" rel="noopener noreferrer" class="text-emerald-600 underline">{{ $whatsapp_number ?? '09077434369' }}</a></p>
    </div>
  </div>
</div>
@endsection