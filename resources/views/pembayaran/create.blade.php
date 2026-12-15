{{-- TOMBOL TAMBAH PEMBAYARAN --}}
<button type="button" data-modal-target="authentication-modal" data-modal-toggle="authentication-modal"
    class="inline-flex items-center gap-2 rounded-lg bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#a7192c]">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
    </svg>
    Tambah Pembayaran
</button>

{{-- MODAL TAMBAH PEMBAYARAN --}}
<div id="authentication-modal" tabindex="-1" aria-hidden="true"
    class="hidden fixed inset-0 z-50 items-center justify-center overflow-y-auto bg-[#142344]/70 p-4 backdrop-blur-sm">

    <div class="relative my-auto w-full max-w-lg">
        <div class="overflow-hidden rounded-2xl bg-white shadow-2xl">

            {{-- HEADER --}}
            <div class="bg-[#142344] px-6 py-5">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-widest text-[#F5A8B7]">
                            LPK Konoha
                        </span>
                        <h3 class="mt-1 text-xl font-bold text-white">
                            Tambah Data Pembayaran
                        </h3>
                        <p class="mt-1 text-sm text-slate-300">
                            Masukkan informasi pembayaran siswa.
                        </p>
                    </div>

                    <button type="button" data-modal-hide="authentication-modal"
                        class="rounded-lg p-2 text-white/70 transition hover:bg-white/10 hover:text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- FORM --}}
            <form action="{{ route('pembayaran.store') }}" method="POST" class="p-6">
                @csrf

                <div class="max-h-[65vh] space-y-5 overflow-y-auto pr-2">

                    {{-- ID SISWA --}}
                    <div>
                        <label for="siswa_id" class="mb-2 block text-sm font-semibold text-[#142344]">
                            ID Siswa
                        </label>

                        <select id="siswa_id" name="siswa_id"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10"
                            required>
                            <option value="">Pilih ID Siswa</option>

                            @foreach ($siswas as $siswa)
                                <option value="{{ $siswa->siswa_id }}" data-nama="{{ $siswa->nama }}">
                                    {{ $siswa->siswa_id }} - {{ $siswa->nama }}
                                </option>
                            @endforeach
                        </select>

                        @error('siswa_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NAMA SISWA --}}
                    <div>
                        <label for="nama" class="mb-2 block text-sm font-semibold text-[#142344]">
                            Nama Siswa
                        </label>

                        <input type="text" id="nama"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344]"
                            placeholder="Nama siswa otomatis terisi" readonly>
                    </div>

                    {{-- JENIS PEMBAYARAN --}}
                    <div>
                        <label for="jenis_pembayaran" class="mb-2 block text-sm font-semibold text-[#142344]">
                            Jenis Pembayaran
                        </label>

                        <select id="jenis_pembayaran" name="jenis_pembayaran"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10"
                            required>
                            <option value="">Pilih Jenis Pembayaran</option>
                            <option value="pendaftaran">Biaya Pendaftaran</option>
                            <option value="spp">SPP</option>
                            <option value="ujian">Biaya Ujian</option>
                            <option value="lainnya">Lainnya</option>
                        </select>

                        @error('jenis_pembayaran')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PERIODE --}}
                    <div>
                        <label for="periode" class="mb-2 block text-sm font-semibold text-[#142344]">
                            Periode Pembayaran
                        </label>

                        <input type="text" id="periode" name="periode" value="{{ old('periode') }}"
                            placeholder="Contoh: Desember 2026"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">

                        @error('periode')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- JUMLAH TAGIHAN --}}
                    <div>
                        <label for="jumlah_tagihan" class="mb-2 block text-sm font-semibold text-[#142344]">
                            Jumlah Tagihan
                        </label>

                        <input type="number" id="jumlah_tagihan" name="jumlah_tagihan"
                            value="{{ old('jumlah_tagihan') }}" placeholder="Masukkan jumlah tagihan" min="0"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10"
                            required>

                        @error('jumlah_tagihan')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- JUMLAH BAYAR --}}
                    <div>
                        <label for="jumlah_bayar" class="mb-2 block text-sm font-semibold text-[#142344]">
                            Jumlah Bayar
                        </label>

                        <input type="number" id="jumlah_bayar" name="jumlah_bayar"
                            value="{{ old('jumlah_bayar', 0) }}" placeholder="Masukkan jumlah pembayaran"
                            min="0"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10"
                            required>

                        @error('jumlah_bayar')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- TANGGAL JATUH TEMPO --}}
                    <div>
                        <label for="tanggal_jatuh_tempo" class="mb-2 block text-sm font-semibold text-[#142344]">
                            Tanggal Jatuh Tempo
                        </label>

                        <input type="date" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo"
                            value="{{ old('tanggal_jatuh_tempo') }}"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10"
                            required>

                        @error('tanggal_jatuh_tempo')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- TANGGAL BAYAR --}}
                    <div>
                        <label for="tanggal_bayar" class="mb-2 block text-sm font-semibold text-[#142344]">
                            Tanggal Pembayaran
                        </label>

                        <input type="date" id="tanggal_bayar" name="tanggal_bayar"
                            value="{{ old('tanggal_bayar') }}"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">

                        @error('tanggal_bayar')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- METODE PEMBAYARAN --}}
                    <div>
                        <label for="metode_pembayaran" class="mb-2 block text-sm font-semibold text-[#142344]">
                            Metode Pembayaran
                        </label>

                        <select id="metode_pembayaran" name="metode_pembayaran"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10"
                            required>
                            <option value="">Pilih Metode Pembayaran</option>
                            <option value="tunai">Tunai</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="e-wallet">E-Wallet</option>
                        </select>

                        @error('metode_pembayaran')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- CATATAN --}}
                    <div>
                        <label for="catatan" class="mb-2 block text-sm font-semibold text-[#142344]">
                            Catatan
                        </label>

                        <textarea id="catatan" name="catatan" rows="3" placeholder="Masukkan catatan pembayaran (opsional)"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">{{ old('catatan') }}</textarea>

                        @error('catatan')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- TOMBOL --}}
                <div class="mt-7 flex justify-end gap-3 border-t border-slate-200 pt-5">
                    <button type="button" data-modal-hide="authentication-modal"
                        class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                        Batal
                    </button>

                    <button type="submit"
                        class="rounded-lg bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#a7192c]">
                        Simpan Pembayaran
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- JAVASCRIPT OTOMATIS ISI DATA SISWA --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pilihSiswa = document.getElementById('siswa_id');
        const namaSiswa = document.getElementById('nama');

        pilihSiswa.addEventListener('change', function() {
            const pilihan = this.options[this.selectedIndex];

            namaSiswa.value = pilihan.dataset.nama || '';
        });
    });
</script>
