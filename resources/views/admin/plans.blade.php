@extends('layouts.admin')

@section('title', 'Plans & Pricing')
@section('page_title', 'Plans & Pricing')
@section('page_subtitle', 'Configure platform plans & billing')

@section('content')
  <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-6 mb-6">
    <h2 class="text-lg font-bold text-gray-900 mb-4">Create New Plan</h2>
    <form method="POST" action="{{ route('admin.plans.store') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      @csrf
      <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Plan Name</label>
        <input type="text" name="name" required placeholder="e.g. Growth"
               class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none" />
      </div>
      <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Price (NGN / month)</label>
        <input type="number" name="price" min="0" step="1" required placeholder="25000"
               class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none" />
      </div>
      <div class="flex items-end">
        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-sky-600 text-white text-sm font-semibold hover:bg-sky-700 transition">
          + New Plan
        </button>
      </div>
    </form>
  </div>

  <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="px-6 py-3 font-semibold">Plan</th>
            <th class="px-6 py-3 font-semibold">Price (NGN)</th>
            <th class="px-6 py-3 font-semibold">Status</th>
            <th class="px-6 py-3 font-semibold text-right">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse ($plans ?? [] as $plan)
            @php $isActive = (bool) ($plan->active ?? false); @endphp
            <tr>
              <td class="px-6 py-4 font-bold text-gray-900">{{ $plan->name }}</td>
              <td class="px-6 py-4 font-semibold text-gray-800">₦{{ number_format((float) ($plan->price ?? 0)) }} / month</td>
              <td class="px-6 py-4">
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                  {{ $isActive ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td class="px-6 py-4 text-right">
                <form method="POST" action="{{ route('admin.plans.toggle', $plan->id) }}">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold text-sky-700 bg-sky-50 hover:bg-sky-100 transition">
                    {{ $isActive ? 'Disable' : 'Enable' }}
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="px-6 py-8 text-center text-gray-400">No plans configured.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection