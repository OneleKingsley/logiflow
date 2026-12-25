@extends('layouts.admin')

@section('title', 'Audit Logs')
@section('page_title', 'Audit Log')
@section('page_subtitle', 'System-wide activity tracking')

@section('content')
  <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="px-6 py-3 font-semibold">Action</th>
            <th class="px-6 py-3 font-semibold">Resource</th>
            <th class="px-6 py-3 font-semibold">Actor</th>
            <th class="px-6 py-3 font-semibold">Timestamp</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse ($logs ?? [] as $log)
            <tr>
              <td class="px-6 py-4 font-medium text-sky-700">{{ $log->action ?? '—' }}</td>
              <td class="px-6 py-4 text-gray-600">{{ $log->resource ?? '—' }}</td>
              <td class="px-6 py-4">
                {{ $log->actor ?? 'System' }}
                @if (!empty($log->actor_role))
                  <span class="text-xs text-gray-400">({{ $log->actor_role }})</span>
                @endif
              </td>
              <td class="px-6 py-4 text-gray-500 text-xs font-mono">{{ $log->at ?? $log->created_at ?? '—' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="px-6 py-8 text-center text-gray-400">No activity logged.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection