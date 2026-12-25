@extends('layouts.admin')

@section('title', 'Notifications Admin')
@section('page_title', 'Notifications')
@section('page_subtitle', 'Manage platform SMS alerts')

@section('content')
  @php
    $collection = collect($notifications ?? []);
    $sentCount = $collection->where('status', 'sent')->count();
    $failedCount = $collection->where('status', 'failed')->count();
  @endphp

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-5">
      <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Notifications</p>
      <p class="mt-2 text-2xl font-black text-gray-900">{{ $collection->count() }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-5">
      <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Sent</p>
      <p class="mt-2 text-2xl font-black text-emerald-700">{{ $sentCount }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-5">
      <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Failed</p>
      <p class="mt-2 text-2xl font-black text-rose-600">{{ $failedCount }}</p>
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="px-6 py-3 font-semibold">Channel</th>
            <th class="px-6 py-3 font-semibold">Type</th>
            <th class="px-6 py-3 font-semibold">Recipient</th>
            <th class="px-6 py-3 font-semibold">Status</th>
            <th class="px-6 py-3 font-semibold">Timestamp</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse ($collection as $item)
            <tr>
              <td class="px-6 py-4 uppercase text-xs font-bold text-gray-500">{{ $item->channel ?? 'sms' }}</td>
              <td class="px-6 py-4 font-medium text-gray-900">{{ str_replace('_', ' ', $item->type ?? 'alert') }}</td>
              <td class="px-6 py-4 font-mono text-gray-600">{{ $item->recipient ?? '—' }}</td>
              <td class="px-6 py-4">
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold
                  @switch($item->status)
                    @case('sent') bg-emerald-50 text-emerald-700
                    @case('failed') bg-rose-50 text-rose-700
                    @default bg-gray-100 text-gray-700
                  @endswitch">
                  {{ ucfirst($item->status ?? 'sent') }}
                </span>
              </td>
              <td class="px-6 py-4 text-gray-500 text-xs font-mono">{{ $item->created_at ?? '—' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-6 py-8 text-center text-gray-400">No SMS notifications.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <p class="mt-4 text-xs text-gray-500">Note: Notifications are logged in the Audit Logs and cannot be deleted from this view.</p>
@endsection
