@props(['label', 'value', 'hint' => null, 'tone' => 'navy', 'icon'])

@php
    // Kelas ditulis utuh supaya terbaca oleh Tailwind
    $tones = [
        'navy' => [
            'card' => 'hover:border-[#142344]/30 hover:shadow-[#142344]/10',
            'value' => 'text-[#142344]',
            'tile' => 'bg-[#EAF0FA] text-[#142344] group-hover:bg-[#142344] group-hover:text-white',
        ],
        'green' => [
            'card' => 'hover:border-green-600/40 hover:shadow-green-700/10',
            'value' => 'text-green-700',
            'tile' => 'bg-green-50 text-green-700 group-hover:bg-green-700 group-hover:text-white',
        ],
        'blue' => [
            'card' => 'hover:border-blue-600/40 hover:shadow-blue-700/10',
            'value' => 'text-blue-700',
            'tile' => 'bg-blue-50 text-blue-700 group-hover:bg-blue-700 group-hover:text-white',
        ],
        'amber' => [
            'card' => 'hover:border-amber-500/40 hover:shadow-amber-600/10',
            'value' => 'text-amber-600',
            'tile' => 'bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white',
        ],
        'red' => [
            'card' => 'hover:border-[#C82036]/40 hover:shadow-[#C82036]/10',
            'value' => 'text-[#C82036]',
            'tile' => 'bg-[#FCEDEF] text-[#C82036] group-hover:bg-[#C82036] group-hover:text-white',
        ],
    ];

    $t = $tones[$tone] ?? $tones['navy'];
@endphp

<div
    class="group rounded-2xl border border-[#142344]/10 bg-white p-6 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-xl {{ $t['card'] }}">
    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
            <h2 class="mt-2 text-3xl font-bold {{ $t['value'] }}">{{ $value }}</h2>
            @if($hint)
                <p class="mt-1 text-xs text-gray-400">{{ $hint }}</p>
            @endif
        </div>

        <div
            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl transition-all duration-300 group-hover:rotate-6 group-hover:scale-110 {{ $t['tile'] }}">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
            </svg>
        </div>
    </div>
</div>
