@props(['title'])

<div class="mt-6 flex items-start gap-3 rounded-xl border border-[#142344]/10 bg-white p-4 shadow-sm">
    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#EAF0FA]">
        <svg class="h-5 w-5 text-[#C82036]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
            <circle cx="12" cy="12" r="9" />
            <path stroke-linecap="round" d="M12 11v5m0-8h.01" />
        </svg>
    </div>

    <div>
        <h3 class="text-sm font-bold text-[#142344]">{{ $title }}</h3>
        <p class="mt-1 text-sm leading-relaxed text-gray-500">
            {{ $slot }}
        </p>
    </div>
</div>
