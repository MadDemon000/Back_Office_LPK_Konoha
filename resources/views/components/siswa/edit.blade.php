{{-- resources/views/components/siswa/edit.blade.php --}}
{{-- Pemakaian: <x-siswa.edit /> | form diisi & action diatur lewat JS di index (tombol .btn-edit-siswa) --}}
<div id="modal-edit-siswa" tabindex="-1" aria-hidden="true"
    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-[60] justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-3xl max-h-full">
        <div class="relative bg-white rounded-xl shadow-xl">

            {{-- Header --}}
            <div class="flex items-center justify-between p-5 border-b border-slate-200 rounded-t-xl">
                <div>
                    <h3 class="text-lg font-extrabold text-[#142344]">Edit siswa</h3>
                    <p class="text-xs text-slate-500 mt-0.5">ID siswa: <span id="edit-siswa-id"
                            class="font-semibold text-slate-700">-</span></p>
                </div>
                <button type="button" data-modal-hide="modal-edit-siswa"
                    class="text-slate-400 hover:text-[#c6353b] hover:bg-red-50 rounded-lg text-sm w-9 h-9 inline-flex justify-center items-center transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 14 14" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                    <span class="sr-only">Tutup</span>
                </button>
            </div>

            <form id="form-edit-siswa" action="#" method="POST">
                @csrf
                @method('PUT')

                {{-- Isi form --}}
                <div class="p-5">
                    <x-siswa.form prefix="edit" />
                </div>

                {{-- Footer --}}
                <div class="flex items-center justify-end gap-3 p-5 border-t border-slate-200 bg-slate-50 rounded-b-xl">
                    <button type="button" data-modal-hide="modal-edit-siswa"
                        class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-100 focus:ring-2 focus:ring-slate-200">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 text-sm font-semibold text-white bg-[#142344] rounded-lg hover:bg-[#1e325c] focus:ring-4 focus:ring-[#142344]/30 shadow-md shadow-[#142344]/20">
                        Simpan perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>