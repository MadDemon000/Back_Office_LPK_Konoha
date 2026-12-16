@extends('layout')

@section('title', 'Manajemen Nilai')

@section('content')

    @php
        $siswaDinilai = $progresSiswa->where('jumlah_bulan', '>', 0)->count();

        $kontrol = 'w-full appearance-none rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-4 pr-10 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10';
        $input = 'w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition placeholder:text-gray-400 focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10';
        $label = 'mb-2 block text-sm font-semibold text-[#142344]';
    @endphp

    {{-- ===== HEADER ===== --}}
    <x-ui.page-header title="Manajemen Nilai Siswa" subtitle="Kelola nilai pembelajaran bahasa Jepang siswa LPK Konoha.">
        <button type="button" data-modal-target="modal-create-nilai" data-modal-toggle="modal-create-nilai"
            class="inline-flex items-center gap-2 rounded-lg bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#a7192c]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Nilai
        </button>
    </x-ui.page-header>

    {{-- ===== NOTIFIKASI ===== --}}
    <x-ui.alert />

    {{-- ===== KARTU STATISTIK ===== --}}
    <div class="mb-7 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
        <x-ui.stat label="Total Siswa" :value="$totalSiswa" hint="Data siswa terdaftar" tone="navy"
            icon="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />

        <x-ui.stat label="Siswa Sudah Dinilai" :value="$siswaDinilai" hint="Memiliki minimal satu nilai bulanan"
            tone="green" icon="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />

        <x-ui.stat label="Nilai Rata-rata" :value="number_format((float) $rataRataKelas, 2, ',', '.')"
            hint="Rata-rata seluruh siswa yang sudah dinilai" tone="red" icon="M3 17l6-6 4 4 8-8M15 7h6v6" />
    </div>

    {{-- ===== TABEL NILAI ===== --}}
    <div class="overflow-hidden rounded-2xl border border-[#142344]/10 bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-[#142344]">Daftar Nilai Siswa</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Data nilai tata bahasa, kanji, pendengaran, dan percakapan. Cari berdasarkan ID atau nama siswa,
                    lalu saring menurut bulan dan status.
                </p>
            </div>

            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">

                <div class="relative w-full md:max-w-md">
                    <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m16 16 4 4" />
                    </svg>

                    <input type="text" id="search-nilai" placeholder="Cari ID atau nama siswa"
                        class="w-full rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-10 pr-4 text-sm text-[#142344] outline-none transition placeholder:text-gray-400 focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <div class="relative">
                        <select id="filter-bulan" class="{{ $kontrol }}">
                            <option value="">Semua Bulan</option>
                            @for($i = 1; $i <= 3; $i++)
                                <option value="{{ $i }}">Bulan {{ $i }}</option>
                            @endfor
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </div>

                    <div class="relative">
                        <select id="filter-status-nilai" class="{{ $kontrol }}">
                            <option value="">Semua Status</option>
                            <option value="lulus">Lulus</option>
                            <option value="remedial">Remedial</option>
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#142344] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">No</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">ID Siswa</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Nama Siswa</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Bulan</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Tata Bahasa</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Kanji</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Pendengaran</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Percakapan</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Rata-rata</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Status</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Progres</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Nilai Akhir</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabel-nilai" class="divide-y divide-gray-100">

                    @foreach($nilais as $nilai)
                        @php
                            $progres = $progresSiswa[$nilai->siswa_id] ?? null;
                            $lulus = $nilai->status === 'Lulus';
                            $payload = [
                                'id' => $nilai->id,
                                'bulan' => $nilai->bulan,
                                'nilai_tata_bahasa' => $nilai->nilai_tata_bahasa,
                                'nilai_kanji' => $nilai->nilai_kanji,
                                'nilai_pendengaran' => $nilai->nilai_pendengaran,
                                'nilai_percakapan' => $nilai->nilai_percakapan,
                                'catatan' => $nilai->catatan,
                            ];
                        @endphp

                        <tr class="nilai-row transition duration-150 hover:bg-[#F5A8B7]/10"
                            data-bulan="{{ $nilai->bulan }}" data-status="{{ strtolower($nilai->status) }}">

                            <td class="px-5 py-4 text-gray-500">{{ $loop->iteration }}</td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">
                                {{ $nilai->siswa->siswa_id ?? $nilai->siswa_id }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">
                                {{ $nilai->siswa->nama ?? 'Siswa tidak ditemukan' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex whitespace-nowrap rounded-md bg-[#EAF0FA] px-3 py-1 text-xs font-semibold text-[#142344]">
                                    Bulan {{ $nilai->bulan }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center text-gray-600">{{ $nilai->nilai_tata_bahasa }}</td>
                            <td class="px-5 py-4 text-center text-gray-600">{{ $nilai->nilai_kanji }}</td>
                            <td class="px-5 py-4 text-center text-gray-600">{{ $nilai->nilai_pendengaran }}</td>
                            <td class="px-5 py-4 text-center text-gray-600">{{ $nilai->nilai_percakapan }}</td>

                            <td class="px-5 py-4 text-center font-bold text-[#142344]">
                                {{ number_format((float) $nilai->rata_rata, 2, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $lulus ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $lulus ? 'bg-green-600' : 'bg-red-600' }}"></span>
                                    {{ $lulus ? 'Lulus' : 'Remedial' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="w-28">
                                    <div class="mb-1 flex justify-between text-xs text-gray-500">
                                        <span>{{ $progres['jumlah_bulan'] ?? 0 }}/3</span>
                                        <span>{{ number_format($progres['persentase'] ?? 0, 2, ',', '.') }}%</span>
                                    </div>
                                    <div class="h-2 overflow-hidden rounded-full bg-gray-200">
                                        <div class="h-full rounded-full bg-[#C82036]"
                                            style="width: {{ $progres['persentase'] ?? 0 }}%"></div>
                                    </div>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center font-bold text-[#142344]">
                                @if(($progres['nilai_akhir'] ?? null) !== null)
                                    {{ number_format((float) $progres['nilai_akhir'], 2, ',', '.') }}
                                    @if(! ($progres['lengkap'] ?? false))
                                        <span class="block text-[10px] font-normal text-gray-400">sementara</span>
                                    @endif
                                @else
                                    <span class="text-xs font-normal text-gray-400">-</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" data-modal-target="modal-edit-nilai"
                                        data-modal-toggle="modal-edit-nilai" data-nilai="{{ json_encode($payload) }}"
                                        title="Edit nilai {{ $nilai->siswa->nama ?? '' }}"
                                        class="btn-edit-nilai rounded-lg bg-[#142344] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#C82036]">
                                        Edit
                                    </button>

                                    <button type="button" data-modal-target="modal-delete-nilai"
                                        data-modal-toggle="modal-delete-nilai" data-id="{{ $nilai->id }}"
                                        data-nama="{{ $nilai->siswa->nama ?? 'Siswa' }} (Bulan {{ $nilai->bulan }})"
                                        title="Hapus nilai {{ $nilai->siswa->nama ?? '' }}"
                                        class="btn-delete-nilai rounded-lg bg-[#FCEDEF] px-3 py-2 text-xs font-semibold text-[#C82036] transition hover:bg-[#C82036] hover:text-white">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    <tr id="nilai-empty" class="{{ $nilais->isEmpty() ? '' : 'hidden' }}">
                        <td colspan="13" class="px-5 py-10 text-center text-sm text-gray-500">
                            {{ $nilais->isEmpty() ? 'Belum ada data nilai siswa.' : 'Tidak ada nilai yang cocok dengan pencarian atau filter.' }}
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 bg-[#FAFBFD] px-5 py-4">
            <p class="text-xs text-gray-500">
                Menampilkan <span id="jumlah-nilai">{{ $nilais->count() }}</span> dari {{ $nilais->count() }} data nilai bulanan.
            </p>
        </div>
    </div>

    {{-- ===== INFORMASI ===== --}}
    <x-ui.info title="Informasi Penilaian">
        Setiap siswa memiliki tiga periode penilaian. Nilai bulanan dihitung dari rata-rata Tata Bahasa, Kanji,
        Pendengaran, dan Percakapan. Progres bertambah 33,33% setiap bulan yang sudah dinilai. Nilai akhir dan rata-rata
        kelas langsung diperbarui setiap ada nilai baru, dan menjadi final setelah ketiga bulan terisi. Status Lulus
        diberikan jika nilai bulanan mencapai 75 atau lebih.
    </x-ui.info>

    {{-- ===== ABSENSI ===== --}}
    @include('nilai.partials.absensi')

    {{-- ===== MODAL NILAI ===== --}}
    <x-ui.modal id="modal-create-nilai" title="Tambah Nilai Siswa" subtitle="Masukkan nilai bulanan siswa."
        :action="route('nilai.store')" submit="Simpan Nilai" width="max-w-2xl">
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="create_nilai_siswa" class="{{ $label }}">Pilih Siswa <span class="text-[#C82036]">*</span></label>
                <select id="create_nilai_siswa" name="siswa_id" required class="{{ $input }}">
                    <option value="">Pilih siswa</option>
                    @foreach($siswas as $siswa)
                        <option value="{{ $siswa->siswa_id }}">{{ $siswa->siswa_id }} - {{ $siswa->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="create_nilai_bulan" class="{{ $label }}">Periode Penilaian <span class="text-[#C82036]">*</span></label>
                <select id="create_nilai_bulan" name="bulan" required class="{{ $input }}">
                    <option value="">Pilih bulan</option>
                    @for($i = 1; $i <= 3; $i++)
                        <option value="{{ $i }}">Bulan {{ $i }}</option>
                    @endfor
                </select>
            </div>

            @foreach(['nilai_tata_bahasa' => 'Nilai Tata Bahasa', 'nilai_kanji' => 'Nilai Kanji', 'nilai_pendengaran' => 'Nilai Pendengaran', 'nilai_percakapan' => 'Nilai Percakapan'] as $nama => $teks)
                <div>
                    <label for="create_{{ $nama }}" class="{{ $label }}">{{ $teks }} <span class="text-[#C82036]">*</span></label>
                    <input type="number" id="create_{{ $nama }}" name="{{ $nama }}" min="0" max="100" required
                        placeholder="0 - 100" class="{{ $input }}">
                </div>
            @endforeach

            <div class="sm:col-span-2">
                <label for="create_nilai_catatan" class="{{ $label }}">Catatan</label>
                <textarea id="create_nilai_catatan" name="catatan" rows="3" class="{{ $input }}"
                    placeholder="Catatan tambahan (opsional)"></textarea>
            </div>
        </div>
    </x-ui.modal>

    <x-ui.modal id="modal-edit-nilai" form-id="form-edit-nilai" title="Ubah Nilai Siswa"
        subtitle="Perbarui nilai pembelajaran siswa." method="PUT" submit="Simpan Perubahan" width="max-w-2xl">
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="edit_nilai_bulan" class="{{ $label }}">Periode Penilaian <span class="text-[#C82036]">*</span></label>
                <select id="edit_nilai_bulan" name="bulan" required class="{{ $input }}">
                    @for($i = 1; $i <= 3; $i++)
                        <option value="{{ $i }}">Bulan {{ $i }}</option>
                    @endfor
                </select>
            </div>

            @foreach(['nilai_tata_bahasa' => 'Nilai Tata Bahasa', 'nilai_kanji' => 'Nilai Kanji', 'nilai_pendengaran' => 'Nilai Pendengaran', 'nilai_percakapan' => 'Nilai Percakapan'] as $nama => $teks)
                <div>
                    <label for="edit_{{ $nama }}" class="{{ $label }}">{{ $teks }} <span class="text-[#C82036]">*</span></label>
                    <input type="number" id="edit_{{ $nama }}" name="{{ $nama }}" min="0" max="100" required
                        class="{{ $input }}">
                </div>
            @endforeach

            <div class="sm:col-span-2">
                <label for="edit_nilai_catatan" class="{{ $label }}">Catatan</label>
                <textarea id="edit_nilai_catatan" name="catatan" rows="3" class="{{ $input }}"
                    placeholder="Catatan tambahan (opsional)"></textarea>
            </div>
        </div>
    </x-ui.modal>

    <x-ui.confirm id="modal-delete-nilai" form-id="form-delete-nilai" title="Hapus nilai ini?">
        Nilai <span id="delete-nilai-nama" class="font-semibold text-[#142344]">-</span> akan dihapus permanen dan
        tidak bisa dikembalikan.
    </x-ui.confirm>

@endsection

@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const baseUrl = @json(url('nilai'));

            // ---------- Pencarian & filter ----------
            const rows = document.querySelectorAll('#tabel-nilai tr.nilai-row');
            const search = document.getElementById('search-nilai');
            const filterBulan = document.getElementById('filter-bulan');
            const filterStatus = document.getElementById('filter-status-nilai');
            const kosong = document.getElementById('nilai-empty');
            const jumlah = document.getElementById('jumlah-nilai');

            function terapkanFilter() {
                const keyword = search.value.toLowerCase().trim();
                let tampil = 0;

                rows.forEach(function (row) {
                    const cocok =
                        row.textContent.toLowerCase().includes(keyword) &&
                        (!filterBulan.value || row.dataset.bulan === filterBulan.value) &&
                        (!filterStatus.value || row.dataset.status === filterStatus.value);

                    row.classList.toggle('hidden', !cocok);
                    if (cocok) tampil++;
                });

                jumlah.textContent = tampil;
                kosong.classList.toggle('hidden', tampil > 0 || rows.length === 0);
            }

            search.addEventListener('input', terapkanFilter);
            filterBulan.addEventListener('change', terapkanFilter);
            filterStatus.addEventListener('change', terapkanFilter);

            // ---------- Isi form edit ----------
            const formEdit = document.getElementById('form-edit-nilai');

            document.querySelectorAll('.btn-edit-nilai').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const d = JSON.parse(btn.dataset.nilai);

                    formEdit.action = baseUrl + '/' + d.id;
                    formEdit.querySelector('[name="bulan"]').value = d.bulan;
                    formEdit.querySelector('[name="nilai_tata_bahasa"]').value = d.nilai_tata_bahasa;
                    formEdit.querySelector('[name="nilai_kanji"]').value = d.nilai_kanji;
                    formEdit.querySelector('[name="nilai_pendengaran"]').value = d.nilai_pendengaran;
                    formEdit.querySelector('[name="nilai_percakapan"]').value = d.nilai_percakapan;
                    formEdit.querySelector('[name="catatan"]').value = d.catatan ?? '';
                });
            });

            // ---------- Konfirmasi hapus ----------
            const formHapus = document.getElementById('form-delete-nilai');

            document.querySelectorAll('.btn-delete-nilai').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    formHapus.action = baseUrl + '/' + btn.dataset.id;
                    document.getElementById('delete-nilai-nama').textContent = btn.dataset.nama;
                });
            });
        });
    </script>
@endpush
