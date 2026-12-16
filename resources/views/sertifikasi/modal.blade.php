{{-- TOMBOL TAMBAH SERTIFIKAT --}}
<button type="button" data-modal-target="authentication-modal" data-modal-toggle="authentication-modal"
    class="inline-flex items-center gap-2 rounded-lg bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#a7192c]">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
    </svg>
    Tambah Sertifikat
</button>

{{-- MODAL TAMBAH SERTIFIKAT --}}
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
                            Tambah Data Sertifikat
                        </h3>
                        <p class="mt-1 text-sm text-slate-300">
                            Masukkan informasi penerbitan sertifikat siswa.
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
            <form action="{{ route('sertifikasi.store') }}" method="POST" class="p-6">
                @csrf

                <div class="space-y-5">

                    {{-- ID SISWA --}}
                    <div>
                        <label for="id_siswa" class="mb-2 block text-sm font-semibold text-[#142344]">
                            ID Siswa
                        </label>

                        <select id="id_siswa" name="id_siswa"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10"
                            required>
                            <option value="">Pilih ID Siswa</option>

                            @foreach ($siswas as $siswa)
                                @if ($siswa->status == 'lulus' && $siswa->sertifikasis->isEmpty())
                                    <option value="{{ $siswa->siswa_id }}" data-nama="{{ $siswa->nama }}"
                                        data-tingkat="{{ $siswa->tingkat }}">
                                        {{ $siswa->siswa_id }} - {{ $siswa->nama }}
                                    </option>
                                @endif
                            @endforeach
                        </select>

                        @error('id_siswa')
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

                    {{-- TINGKAT --}}
                    <div>
                        <label for="tingkat" class="mb-2 block text-sm font-semibold text-[#142344]">
                            Tingkat
                        </label>

                        <input type="text" id="tingkat"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344]"
                            placeholder="Tingkat otomatis terisi" readonly>
                    </div>

                    {{-- NOMOR SERTIFIKAT OTOMATIS --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#142344]">
                            Nomor Sertifikat
                        </label>

                        <div class="rounded-lg border border-[#142344]/15 bg-[#F1F4F9] px-4 py-3">
                            <p id="previewNomor" class="text-sm font-bold tracking-wide text-[#142344]">
                                LPK-KNH/SERT/.../{{ date('Y') }}/XXX
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Nomor sertifikat dibuat otomatis setelah data berhasil disimpan.
                            </p>
                        </div>
                    </div>

                    {{-- TANGGAL TERBIT --}}
                    <div>
                        <label for="tanggal_terbit" class="mb-2 block text-sm font-semibold text-[#142344]">
                            Tanggal Terbit
                        </label>

                        <input type="date" id="tanggal_terbit" name="tanggal_terbit"
                            value="{{ old('tanggal_terbit') }}"
                            class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10"
                            required>

                        @error('tanggal_terbit')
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
                        Simpan Sertifikat
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- JAVASCRIPT OTOMATIS ISI DATA SISWA --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pilihSiswa = document.getElementById('id_siswa');
        const namaSiswa = document.getElementById('nama');
        const tingkatSiswa = document.getElementById('tingkat');
        const tanggalTerbit = document.getElementById('tanggal_terbit');
        const previewNomor = document.getElementById('previewNomor');

        // Pratinjau nomor: tingkat dari data siswa, tahun dari tanggal terbit
        function perbaruiNomor() {
            const tingkat = (tingkatSiswa.value || '').trim().toUpperCase() || '...';
            const tahun = tanggalTerbit.value ? tanggalTerbit.value.slice(0, 4) : new Date().getFullYear();

            previewNomor.textContent = 'LPK-KNH/SERT/' + tingkat + '/' + tahun + '/XXX';
        }

        pilihSiswa.addEventListener('change', function() {
            const pilihan = this.options[this.selectedIndex];

            namaSiswa.value = pilihan.dataset.nama || '';
            tingkatSiswa.value = pilihan.dataset.tingkat || '';
            perbaruiNomor();
        });

        tanggalTerbit.addEventListener('change', perbaruiNomor);
        perbaruiNomor();
    });
</script>
