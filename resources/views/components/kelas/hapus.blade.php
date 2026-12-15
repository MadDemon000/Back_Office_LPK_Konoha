{{-- Modal konfirmasi hapus. Judul, pesan, dan action diisi lewat JS --}}
<div id="modal-hapus" tabindex="-1" aria-hidden="true"
    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-[60] justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-xl shadow-xl p-6 text-center">
            <div class="mx-auto mb-4 w-14 h-14 rounded-full bg-red-50 grid place-items-center text-2xl font-extrabold text-[#c6353b]">!</div>
            <h3 id="hapus-judul" class="text-lg font-extrabold text-[#142344]">Hapus data ini?</h3>
            <p id="hapus-pesan" class="mt-2 text-sm text-slate-500"></p>
            <form id="form-hapus" action="#" method="POST" class="mt-6 flex justify-center gap-3">
                @csrf
                @method('DELETE')
                <button type="button" data-modal-hide="modal-hapus"
                    class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-100">Batal</button>
                <button type="submit"
                    class="px-5 py-2.5 text-sm font-semibold text-white bg-[#c6353b] rounded-lg hover:bg-[#a91b30]">Ya, lanjutkan</button>
            </form>
        </div>
    </div>
</div>

@once
    @push('script')
        <style>
            /* Backdrop modal harus di atas navbar (z-50) & sidebar (z-40) */
            body>div[modal-backdrop] { z-index: 55 !important; }
        </style>
    @endpush
@endonce
