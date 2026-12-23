@php
    $toasts = [];
    if (session('success')) {
        $toasts[] = ['msg' => session('success'), 'cls' => 'bg-emerald-600 text-white', 'icon' => 'check'];
    }
    if (session('error')) {
        $toasts[] = ['msg' => session('error'), 'cls' => 'bg-rose-600 text-white', 'icon' => 'alert'];
    }
    if (session('info')) {
        $toasts[] = ['msg' => session('info'), 'cls' => 'bg-gray-900 text-white', 'icon' => 'bell'];
    }
@endphp

@if (count($toasts))
    <div id="lms-toasts" class="fixed top-4 right-4 z-[100] flex flex-col gap-2">
        @foreach ($toasts as $toast)
            <div class="lms-toast lms-scale-in {{ $toast['cls'] }} shadow-lg rounded-lg px-4 py-3 text-sm font-medium max-w-sm flex items-center gap-2">
                @if ($toast['icon'] === 'check')
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                @elseif ($toast['icon'] === 'alert')
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                @else
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                @endif
                <span>{{ $toast['msg'] }}</span>
            </div>
        @endforeach
    </div>

    <script>
        document.querySelectorAll('.lms-toast').forEach(function (el) {
            setTimeout(function () {
                el.style.transition = 'all .4s';
                el.style.opacity = '0';
                el.style.transform = 'translateX(24px)';
                setTimeout(function () { el.remove(); }, 400);
            }, 3200);
        });
    </script>
@endif