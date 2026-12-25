@extends('layouts.admin')

@section('title', 'Companies')
@section('page_title', 'Companies')
@section('page_subtitle', 'Manage tenant accounts')

@section('content')
  <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="px-6 py-3 font-semibold">Business Name</th>
            <th class="px-6 py-3 font-semibold">Legal Name</th>
            <th class="px-6 py-3 font-semibold">Sender ID</th>
            <th class="px-6 py-3 font-semibold">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse ($companies ?? [] as $company)
            <tr>
              <td class="px-6 py-4 font-bold text-gray-900">{{ $company->business_name ?? $company->name ?? '—' }}</td>
              <td class="px-6 py-4 text-gray-600">{{ $company->legal_name ?? '—' }}</td>
              <td class="px-6 py-4 font-mono text-gray-600">{{ $company->sender_id ?? 'None' }}</td>
              <td class="px-6 py-4">
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                  {{ $company->status ?? 'active' }}
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="px-6 py-8 text-center text-gray-400">No companies found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection