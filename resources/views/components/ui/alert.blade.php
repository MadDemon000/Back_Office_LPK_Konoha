{{-- Notifikasi sukses / gagal / error validasi (gaya seragam dengan Pembayaran & Sertifikasi) --}}
@if(session('success'))
    <div class="mb-5 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="alert">
        <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
                d="M10 18a8 8 0 100-16 8 8 0 000 16Zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4Z"
                clip-rule="evenodd" />
        </svg>

        <div class="flex-1">
            <p class="font-semibold">Berhasil!</p>
            <p>{{ session('success') }}</p>
        </div>

        <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup"
            class="text-green-600 hover:text-green-800">&times;</button>
    </div>
@endif

@if(session('error'))
    <div class="mb-5 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
        <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
                d="M10 18a8 8 0 100-16 8 8 0 000 16Zm-1-11a1 1 0 112 0v3a1 1 0 11-2 0V7Zm1 5a1.25 1.25 0 100 2.5A1.25 1.25 0 0010 12Z"
                clip-rule="evenodd" />
        </svg>

        <div class="flex-1">
            <p class="font-semibold">Gagal!</p>
            <p>{{ session('error') }}</p>
        </div>

        <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup"
            class="text-red-600 hover:text-red-800">&times;</button>
    </div>
@endif

@if($errors->any())
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
        <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>

        <ul class="ms-5 list-disc space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>

    {{-- Dipakai script halaman Kelas & Jadwal untuk membuka kembali modal yang gagal disimpan --}}
    @if(old('_modal'))
        <div id="reopen-modal" class="hidden"
            data-state="{{ json_encode(['modal' => old('_modal'), 'action' => old('_action'), 'old' => (object) \Illuminate\Support\Arr::except(session()->getOldInput(), ['_token', '_method', '_modal', '_action'])]) }}">
        </div>
    @endif
@endif
