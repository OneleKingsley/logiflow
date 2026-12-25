@extends('layouts.admin')

@section('title', 'Platform Admin')
@section('page_title', 'Platform Overview')
@section('page_subtitle', 'System-wide activity and tenants')

@section('content')
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-5">
      <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Registered Companies</p>
      <p class="mt-2 text-2xl font-black text-gray-900">{{ $companiesCount ?? 0 }}</p>
      <p class="mt-1 text-xs text-gray-500">Active tenants</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-5">
      <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Deliveries</p>
      <p class="mt-2 text-2xl font-black text-gray-900">{{ $deliveriesCount ?? 0 }}</p>
      <p class="mt-1 text-xs text-gray-500">Processed across platform</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-5">
      <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Pending Requests</p>
      <p class="mt-2 text-2xl font-black text-gray-900">{{ $pendingRequestsCount ?? 0 }}</p>
      <p class="mt-1 text-xs text-gray-500">Awaiting review</p>
    </div>
  </div>

  <div class="flex items-center justify-between mb-4">
    <h2 class="font-bold text-gray-900">Platform Tenants</h2>
    <a href="{{ route('admin.companies.index') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700">View all →</a>
  </div>

  <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="px-6 py-3 font-semibold">Business Name</th>
            <th class="px-6 py-3 font-semibold">Email</th>
            <th class="px-6 py-3 font-semibold">Phone</th>
            <th class="px-6 py-3 font-semibold">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse ($tenants ?? [] as $tenant)
            <tr>
              <td class="px-6 py-4 font-bold text-gray-900">{{ $tenant->business_name ?? $tenant->name ?? '—' }}</td>
              <td class="px-6 py-4 text-gray-600">{{ $tenant->email ?? '—' }}</td>
              <td class="px-6 py-4 text-gray-600">{{ $tenant->phone ?? '—' }}</td>
              <td class="px-6 py-4">
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-50 text-sky-700">
                  {{ $tenant->status ?? 'active' }}
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="px-6 py-8 text-center text-gray-400">No tenants registered yet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection