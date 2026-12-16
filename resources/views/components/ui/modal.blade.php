@props([
    'id',
    'title',
    'subtitle' => null,
    'eyebrow' => 'LPK Konoha',
    'action' => '#',
    'method' => 'POST',
    'submit' => 'Simpan',
    'width' => 'max-w-lg',
    'formId' => null,
])

@php
    $formId = $formId ?? 'form-' . $id;
@endphp

{{-- Modal form Flowbite: header navy + footer aksi, seragam dengan modal Pembayaran & Sertifikasi --}}
<div id="{{ $id }}" tabindex="-1" aria-hidden="true"
    class="fixed inset-0 z-[60] hidden items-center justify-center overflow-y-auto bg-[#142344]/70 p-4 backdrop-blur-sm">

    <div class="relative my-auto w-full {{ $width }}">
        <div class="overflow-hidden rounded-2xl bg-white shadow-2xl">

            {{-- Header --}}
            <div class="bg-[#142344] px-6 py-5">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-widest text-[#F5A8B7]">
                            {{ $eyebrow }}
                        </span>

                        <h3 class="mt-1 text-xl font-bold text-white">
                            {{ $title }}
                        </h3>

                        @if($subtitle)
                            <p class="mt-1 text-sm text-slate-300">
                                {{ $subtitle }}
                            </p>
                        @endif
                    </div>

                    <button type="button" data-modal-hide="{{ $id }}"
                        class="rounded-lg p-2 text-white/70 transition hover:bg-white/10 hover:text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span class="sr-only">Tutup</span>
                    </button>
                </div>
            </div>

            {{-- Form --}}
            <form id="{{ $formId }}" action="{{ $action }}" method="POST" class="p-6">
                @csrf
                @if(strtoupper($method) !== 'POST')
                    @method($method)
                @endif

                {{ $hidden ?? '' }}

                <div class="max-h-[65vh] space-y-5 overflow-y-auto pr-2">
                    {{ $slot }}
                </div>

                {{-- Aksi --}}
                <div class="mt-7 flex justify-end gap-3 border-t border-slate-200 pt-5">
                    <button type="button" data-modal-hide="{{ $id }}"
                        class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                        Batal
                    </button>

                    <button type="submit"
                        class="rounded-lg bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#a7192c]">
                        {{ $submit }}
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@once
    @push('script')
        <style>
            /* Overlay modal sudah dibuat sendiri (navy + blur), jadi backdrop bawaan Flowbite
               cukup dipakai sebagai penahan klik: tampil di atas navbar (z-50) & sidebar (z-40) */
            body>div[modal-backdrop] {
                z-index: 55 !important;
                background-color: transparent !important;
            }
        </style>
    @endpush
@endonce
