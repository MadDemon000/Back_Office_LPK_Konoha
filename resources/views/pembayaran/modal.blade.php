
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
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-[#142344]/70 p-4 backdrop-blur-sm">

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
                            Pilih tagihan yang ingin dibuat untuk siswa.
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

            {{-- FORM TAMBAH PEMBAYARAN --}}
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
                                <option value="{{ $siswa->siswa_id }}"
                                    data-nama="{{ $siswa->nama }}"
                                    data-tingkat="{{ $siswa->tingkat }}"
                                    @selected(old('siswa_id') == $siswa->siswa_id)>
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

                    {{-- TINGKAT SISWA --}}
                    <div>
                        <label for="tingkat" class="mb-2 block text-sm font-semibold text-[#142344]">
                            Tingkat Siswa
                        </label>

                        <input type="text" id="tingkat"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344]"
                            placeholder="Tingkat otomatis terisi" readonly>
                    </div>

                    {{-- JENIS PEMBAYARAN --}}
                    <div>
                        <label class="mb-3 block text-sm font-semibold text-[#142344]">
                            Pilih Jenis Tagihan
                        </label>

                        <div class="space-y-3">

                            {{-- PENDAFTARAN --}}
                            <label
                                class="flex cursor-pointer items-center justify-between rounded-lg border border-slate-200 p-3 transition hover:bg-slate-50">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" name="jenis_pembayaran[]" value="pendaftaran"
                                        class="jenis-tagihan h-4 w-4 rounded border-slate-300 text-[#C82036] focus:ring-[#C82036]"
                                        @checked(in_array('pendaftaran', old('jenis_pembayaran', [])))>

                                    <span class="text-sm font-medium text-[#142344]">
                                        Pendaftaran
                                    </span>
                                </div>

                                <span class="text-sm font-semibold text-[#C82036]">
                                    Rp50.000
                                </span>
                            </label>

                            {{-- SPP --}}
                            <label
                                class="flex cursor-pointer items-center justify-between rounded-lg border border-slate-200 p-3 transition hover:bg-slate-50">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" name="jenis_pembayaran[]" value="spp"
                                        class="jenis-tagihan h-4 w-4 rounded border-slate-300 text-[#C82036] focus:ring-[#C82036]"
                                        @checked(in_array('spp', old('jenis_pembayaran', [])))>

                                    <span class="text-sm font-medium text-[#142344]">
                                        SPP Bulanan
                                    </span>
                                </div>

                                <span id="nominalSpp" class="text-sm font-semibold text-[#C82036]">
                                    Pilih siswa terlebih dahulu
                                </span>
                            </label>

                            {{-- BUKU --}}
                            <label
                                class="flex cursor-pointer items-center justify-between rounded-lg border border-slate-200 p-3 transition hover:bg-slate-50">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" name="jenis_pembayaran[]" value="buku"
                                        class="jenis-tagihan h-4 w-4 rounded border-slate-300 text-[#C82036] focus:ring-[#C82036]"
                                        @checked(in_array('buku', old('jenis_pembayaran', [])))>

                                    <span class="text-sm font-medium text-[#142344]">
                                        Buku
                                    </span>
                                </div>

                                <span class="text-sm font-semibold text-[#C82036]">
                                    Rp25.000
                                </span>
                            </label>

                        </div>

                        @error('jenis_pembayaran')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        @error('jenis_pembayaran.*')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PERIODE SPP --}}
                    <div id="bagianPeriode" class="hidden">
                        <label for="periode" class="mb-2 block text-sm font-semibold text-[#142344]">
                            Periode SPP
                        </label>

                        <input type="text" id="periode" name="periode"
                            value="{{ old('periode') }}"
                            placeholder="Contoh: Desember 2026"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">

                        @error('periode')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- TOTAL TAGIHAN --}}
                    <div class="rounded-xl border border-[#C82036]/20 bg-[#C82036]/5 p-4">
                        <p class="text-sm font-semibold text-[#142344]">
                            Total Tagihan
                        </p>

                        <p id="totalTagihan" class="mt-1 text-2xl font-extrabold text-[#C82036]">
                            Rp0
                        </p>
                    </div>

                    {{-- TANGGAL JATUH TEMPO --}}
                    <div>
                        <label for="tanggal_jatuh_tempo"
                            class="mb-2 block text-sm font-semibold text-[#142344]">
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

                    {{-- CATATAN --}}
                    <div>
                        <label for="catatan" class="mb-2 block text-sm font-semibold text-[#142344]">
                            Catatan
                        </label>

                        <textarea id="catatan" name="catatan" rows="3"
                            placeholder="Masukkan catatan (opsional)"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">{{ old('catatan') }}</textarea>

                        @error('catatan')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- TOMBOL FORM --}}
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

{{-- JAVASCRIPT OTOMATIS --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const pilihSiswa = document.getElementById('siswa_id');
        const namaSiswa = document.getElementById('nama');
        const tingkatSiswa = document.getElementById('tingkat');
        const nominalSpp = document.getElementById('nominalSpp');
        const bagianPeriode = document.getElementById('bagianPeriode');
        const inputPeriode = document.getElementById('periode');
        const totalTagihan = document.getElementById('totalTagihan');

        const pilihanTagihan = document.querySelectorAll('.jenis-tagihan');

        // FORMAT RUPIAH
        function formatRupiah(nominal) {
            return 'Rp' + new Intl.NumberFormat('id-ID').format(nominal);
        }

        // MENGHITUNG NOMINAL SPP BERDASARKAN TINGKAT
        function hitungNominalSpp(tingkat) {
            const nomorTingkat = parseInt(String(tingkat).replace('N', ''));

            if (nomorTingkat >= 1 && nomorTingkat <= 5) {
                return 200000 + ((5 - nomorTingkat) * 50000);
            }

            return 0;
        }

        // MENAMPILKAN DATA SISWA
        function tampilkanDataSiswa() {
            const pilihan = pilihSiswa.options[pilihSiswa.selectedIndex];

            const nama = pilihan.dataset.nama || '';
            const tingkat = pilihan.dataset.tingkat || '';

            namaSiswa.value = nama;
            tingkatSiswa.value = tingkat;

            const biayaSpp = hitungNominalSpp(tingkat);

            if (biayaSpp > 0) {
                nominalSpp.textContent = formatRupiah(biayaSpp);
            } else {
                nominalSpp.textContent = tingkat
                    ? 'Tingkat tidak dikenali'
                    : 'Pilih siswa terlebih dahulu';
            }

            hitungTagihan();
        }

        // MENGHITUNG TOTAL TAGIHAN
        function hitungTagihan() {
            const pilihan = pilihSiswa.options[pilihSiswa.selectedIndex];
            const tingkat = pilihan.dataset.tingkat || '';

            let total = 0;

            pilihanTagihan.forEach(function(item) {

                if (!item.checked) {
                    return;
                }

                if (item.value === 'pendaftaran') {
                    total += 50000;
                }

                if (item.value === 'spp') {
                    total += hitungNominalSpp(tingkat);
                }

                if (item.value === 'buku') {
                    total += 25000;
                }

            });

            totalTagihan.textContent = formatRupiah(total);

            // MENAMPILKAN PERIODE JIKA SPP DIPILIH
            const pilihSpp = document.querySelector(
                'input[name="jenis_pembayaran[]"][value="spp"]'
            ).checked;

            bagianPeriode.classList.toggle('hidden', !pilihSpp);
            inputPeriode.required = pilihSpp;

            if (!pilihSpp) {
                inputPeriode.value = '';
            }
        }

        // EVENT PILIH SISWA
        pilihSiswa.addEventListener('change', tampilkanDataSiswa);

        // EVENT PILIH JENIS TAGIHAN
        pilihanTagihan.forEach(function(item) {
            item.addEventListener('change', hitungTagihan);
        });

        // MENAMPILKAN KEMBALI DATA JIKA VALIDASI GAGAL
        tampilkanDataSiswa();

    });
</script>
