@props(['status'])

@php
    $map = [
        'pending'      => ['label' => 'Pending',    'cls' => 'bg-amber-50 text-amber-700 ring-amber-600/20'],
        'assigned'     => ['label' => 'Assigned',   'cls' => 'bg-sky-50 text-sky-700 ring-sky-600/20'],
        'in_transit'   => ['label' => 'In Transit', 'cls' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20'],
        'delivered'    => ['label' => 'Delivered',  'cls' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
        'failed'       => ['label' => 'Failed',     'cls' => 'bg-rose-50 text-rose-700 ring-rose-600/20'],
        'cancelled'    => ['label' => 'Cancelled',  'cls' => 'bg-gray-100 text-gray-600 ring-gray-500/20'],
        'paid'         => ['label' => 'Paid',       'cls' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
        'unpaid'       => ['label' => 'Unpaid',     'cls' => 'bg-amber-50 text-amber-700 ring-amber-600/20'],
        'active'       => ['label' => 'Active',     'cls' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
        'suspended'    => ['label' => 'Suspended',  'cls' => 'bg-rose-50 text-rose-700 ring-rose-600/20'],
        'not_required' => ['label' => 'No amount',  'cls' => 'bg-gray-100 text-gray-600 ring-gray-500/20'],
        'remitted'     => ['label' => 'Remitted',   'cls' => 'bg-sky-50 text-sky-700 ring-sky-600/20'],
        'reconciled'   => ['label' => 'Reconciled', 'cls' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
    ];
    $s = $map[$status] ?? ['label' => ucfirst(str_replace('_', ' ', $status)), 'cls' => 'bg-gray-100 text-gray-600 ring-gray-500/20'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset ' . $s['cls']]) }}>
    {{ $s['label'] }}
</span>