@extends('layouts.admin')

@section('title', 'Request Approvals')
@section('page_title', 'Request Approvals')
@section('page_subtitle', 'Review provisioning and payments')

@section('content')
  @php
    $collection = collect($requests ?? []);
    $approvedCount = $collection->where('status', 'approved')->count();
    $pendingCount = $collection->where('status', 'pending')->count();
  @endphp

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-5">
      <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Requests</p>
      <p class="mt-2 text-2xl font-black text-gray-900">{{ $collection->count() }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-5">
      <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Approved</p>
      <p class="mt-2 text-2xl font-black text-emerald-700">{{ $approvedCount }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-5">
      <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Pending</p>
      <p class="mt-2 text-2xl font-black text-amber-600">{{ $pendingCount }}</p>
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="px-6 py-3 font-semibold">Request</th>
            <th class="px-6 py-3 font-semibold">Company / Contact</th>
            <th class="px-6 py-3 font-semibold">Status</th>
            <th class="px-6 py-3 font-semibold">Reviewed By</th>
            <th class="px-6 py-3 font-semibold text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse ($collection as $req)
            <tr>
              <td class="px-6 py-4 font-mono font-bold text-gray-900">#{{ $req->id }}</td>
              <td class="px-6 py-4">
                <p class="font-semibold text-gray-900">{{ $req->business_name ?? $req->type ?? 'Request' }}</p>
                <p class="text-xs text-gray-500">{{ $req->email ?? '' }}</p>
              </td>
              <td class="px-6 py-4">
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                  {{ $req->status ?? 'pending' }}
                </span>
              </td>
              <td class="px-6 py-4 text-gray-500">{{ $req->reviewed_by ?? 'Not yet reviewed' }}</td>
              <td class="px-6 py-4 text-right">
                @if (($req->status ?? 'pending') === 'pending')
                  <div class="inline-flex items-center gap-2">
                    <form method="POST" action="{{ route('admin.requests.approve', $req->id) }}">
                      @csrf
                      <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-emerald-600 text-white hover:bg-emerald-700 transition">
                        Approve &amp; Setup
                      </button>
                    </form>
                    <form method="POST" action="{{ route('admin.requests.reject', $req->id) }}">
                      @csrf
                      <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-rose-50 text-rose-700 hover:bg-rose-100 transition">
                        Reject
                      </button>
                    </form>
                  </div>
                @else
                  <span class="text-xs text-gray-400">Processed</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-6 py-8 text-center text-gray-400">No requests.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection