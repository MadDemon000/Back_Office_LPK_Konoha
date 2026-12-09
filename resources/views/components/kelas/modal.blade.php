{{-- Kerangka modal berisi form. Pemakaian: <x-kelas.modal id="..." title="..." :action="..."> isi </x-kelas.modal> --}}
@props(['id', 'title', 'action' => '#', 'method' => 'POST', 'submit' => 'Simpan', 'width' => 'max-w-2xl'])

<div id="{{ $id }}" tabindex="-1" aria-hidden="true"
    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-[60] justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full {{ $width }} max-h-full">
        <div class="relative bg-white rounded-xl shadow-xl">
            <div class="flex items-center justify-between p-5 border-b border-slate-200">
                <h3 class="text-lg font-extrabold text-[#142344]">{{ $title }}</h3>
                <button type="button" data-modal-hide="{{ $id }}"
                    class="w-9 h-9 inline-flex justify-center items-center rounded-lg text-slate-400 hover:text-[#c6353b] hover:bg-red-50">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 14 14" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="m1 1 12 12M13 1 1 13" />
                    </svg>
                    <span class="sr-only">Tutup</span>
                </button>
            </div>

            <form id="form-{{ $id }}" action="{{ $action }}" method="POST">
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif
                <input type="hidden" name="_modal" value="{{ $id }}">
                <input type="hidden" name="_action" value="{{ $action }}">

                <div class="p-5">{{ $slot }}</div>

                <div class="flex justify-end gap-3 p-5 border-t border-slate-200 bg-slate-50 rounded-b-xl">
                    <button type="button" data-modal-hide="{{ $id }}"
                        class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-100">Batal</button>
                    <button type="submit"
                        class="px-5 py-2.5 text-sm font-semibold text-white bg-[#c6353b] rounded-lg hover:bg-[#a91b30] focus:ring-4 focus:ring-[#c6353b]/30">{{ $submit }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
