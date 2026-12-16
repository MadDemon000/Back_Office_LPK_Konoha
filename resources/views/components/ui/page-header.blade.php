@props(['title', 'subtitle' => null])

{{-- Header halaman: penanda merah + judul, seragam dengan Pembayaran & Sertifikasi --}}
<div class="mb-8 flex flex-col justify-between gap-5 md:flex-row md:items-center">
    <div>
        <div class="mb-2 flex items-center gap-2">
            <span class="h-7 w-1 rounded-full bg-[#C82036]"></span>
            <h1 class="text-2xl font-bold tracking-tight text-[#142344]">
                {{ $title }}
            </h1>
        </div>

        @if($subtitle)
            <p class="ml-3 text-sm text-gray-500">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if(! $slot->isEmpty())
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            {{ $slot }}
        </div>
    @endif
</div>
