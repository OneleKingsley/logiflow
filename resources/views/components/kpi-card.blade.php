@props([
    'label',
    'value',
    'sub' => null,
    'delta' => null,
    'deltaGood' => true,
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-gray-200/70 shadow-sm p-5 lms-fade-up']) }}>
    <div class="flex items-start justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">{{ $label }}</p>
            <p class="mt-1.5 text-3xl font-bold text-gray-900 tracking-tight">{{ $value }}</p>
        </div>

        @if (!is_null($delta))
            <div class="bg-emerald-50 rounded-lg p-1.5">
                <span class="text-xs font-semibold {{ $deltaGood ? 'text-emerald-600' : 'text-rose-500' }}">
                    {{ $deltaGood ? '▲' : '▼' }} {{ $delta }}
                </span>
            </div>
        @endif
    </div>

    @if ($sub)
        <p class="mt-2 text-xs text-gray-500">{{ $sub }}</p>
    @endif
</div>