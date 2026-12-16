@props([
    'id',
    'formId' => null,
    'title' => 'Hapus data ini?',
    'titleId' => null,
    'messageId' => null,
    'confirm' => 'Ya, hapus',
])

@php
    $formId = $formId ?? 'form-' . $id;
@endphp

{{-- Dialog konfirmasi hapus: gaya modal seragam, aksi berbahaya berwarna merah --}}
<div id="{{ $id }}" tabindex="-1" aria-hidden="true"
    class="fixed inset-0 z-[60] hidden items-center justify-center overflow-y-auto bg-[#142344]/70 p-4 backdrop-blur-sm">

    <div class="relative my-auto w-full max-w-md">
        <div class="overflow-hidden rounded-2xl bg-white shadow-2xl">

            <div class="h-1.5 bg-[#C82036]"></div>

            <div class="p-6 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-[#FCEDEF] text-[#C82036]">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </div>

                <h3 @if($titleId) id="{{ $titleId }}" @endif class="text-lg font-bold text-[#142344]">
                    {{ $title }}
                </h3>

                <p @if($messageId) id="{{ $messageId }}" @endif class="mt-2 text-sm leading-relaxed text-gray-500">
                    {{ $slot }}
                </p>

                <form id="{{ $formId }}" action="#" method="POST" class="mt-6 flex justify-center gap-3">
                    @csrf
                    @method('DELETE')

                    <button type="button" data-modal-hide="{{ $id }}"
                        class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                        Batal
                    </button>

                    <button type="submit"
                        class="rounded-lg bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#a7192c]">
                        {{ $confirm }}
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

@once
    @push('script')
        <style>
            body>div[modal-backdrop] {
                z-index: 55 !important;
                background-color: transparent !important;
            }
        </style>
    @endpush
@endonce
