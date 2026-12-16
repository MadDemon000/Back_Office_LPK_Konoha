@extends('layout')

@section('title', 'Siswa')

@section('content')

    @php
        $totalSiswa = $siswas->count();
        $siswaAktif = $siswas->where('status', 'aktif')->count();
        $siswaLulus = $siswas->where('status', 'lulus')->count();
        $siswaNonaktif = $siswas->whereIn('status', ['cuti', 'keluar'])->count();

        // [label, warna badge, warna titik]
        $statusBadge = [
            'aktif' => ['Aktif', 'bg-green-50 text-green-700', 'bg-green-600'],
            'lulus' => ['Lulus', 'bg-blue-50 text-blue-700', 'bg-blue-600'],
            'cuti' => ['Cuti', 'bg-yellow-50 text-yellow-700', 'bg-yellow-500'],
            'keluar' => ['Keluar', 'bg-red-50 text-red-700', 'bg-red-600'],
        ];

        $kontrol = 'w-full appearance-none rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-4 pr-10 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10';
    @endphp

    {{-- ===== HEADER ===== --}}
    <x-ui.page-header title="Manajemen Siswa" subtitle="Kelola data siswa LPK Konoha: tambah, ubah, dan hapus.">
        <button type="button" data-modal-target="modal-create-siswa" data-modal-toggle="modal-create-siswa"
            class="inline-flex items-center gap-2 rounded-lg bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#a7192c]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Siswa
        </button>
    </x-ui.page-header>

    {{-- ===== NOTIFIKASI ===== --}}
    <x-ui.alert />

    {{-- ===== KARTU STATISTIK ===== --}}
    <div class="mb-7 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Total Siswa" :value="$totalSiswa" hint="Data siswa terdaftar" tone="navy"
            icon="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />

        <x-ui.stat label="Siswa Aktif" :value="$siswaAktif" hint="Sedang mengikuti pembelajaran" tone="green"
            icon="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />

        <x-ui.stat label="Siswa Lulus" :value="$siswaLulus" hint="Telah dinyatakan lulus" tone="blue"
            icon="M9 12l2 2 4-4m-2-7l2.2 1.1 2.4-.1.9 2.2 2 1.4-.5 2.4.5 2.4-2 1.4-.9 2.2-2.4-.1L12 21l-2.2-1.1-2.4.1-.9-2.2-2-1.4.5-2.4-.5-2.4 2-1.4.9-2.2 2.4.1L12 3z" />

        <x-ui.stat label="Cuti / Keluar" :value="$siswaNonaktif" hint="Tidak sedang belajar" tone="red"
            icon="M12 3a9 9 0 100 18 9 9 0 000-18zm0 5v4m0 4h.01" />
    </div>

    {{-- ===== TABEL SISWA ===== --}}
    <div class="overflow-hidden rounded-2xl border border-[#142344]/10 bg-white shadow-sm">

        {{-- Judul + pencarian + filter --}}
        <div class="border-b border-gray-100 p-5">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-[#142344]">Daftar Siswa</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Cari siswa berdasarkan nama, ID, email, atau batch, lalu saring menurut tingkat dan status.
                </p>
            </div>

            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">

                <div class="relative w-full md:max-w-md">
                    <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m16 16 4 4" />
                    </svg>

                    <input type="text" id="search-siswa" placeholder="Cari nama, ID, email, atau batch"
                        class="w-full rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-10 pr-4 text-sm text-[#142344] outline-none transition placeholder:text-gray-400 focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <div class="relative">
                        <select id="filter-tingkat" class="{{ $kontrol }}">
                            <option value="">Semua Tingkat</option>
                            @foreach($siswas->pluck('tingkat')->filter()->unique()->sort() as $tingkat)
                                <option value="{{ strtolower($tingkat) }}">{{ $tingkat }}</option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </div>

                    <div class="relative">
                        <select id="filter-status" class="{{ $kontrol }}">
                            <option value="">Semua Status</option>
                            <option value="aktif">Aktif</option>
                            <option value="lulus">Lulus</option>
                            <option value="cuti">Cuti</option>
                            <option value="keluar">Keluar</option>
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#142344] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">No</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">ID Siswa</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Nama Siswa</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Email</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">No. HP</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Tingkat</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Batch</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Status</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabel-siswa" class="divide-y divide-gray-100">

                    @foreach($siswas as $s)
                        @php
                            $payload = [
                                'siswa_id' => $s->siswa_id,
                                'nama' => $s->nama,
                                'email' => $s->email,
                                'no_hp' => $s->no_hp,
                                'alamat' => $s->alamat,
                                'tanggal_lahir' => $s->tanggal_lahir ? \Carbon\Carbon::parse($s->tanggal_lahir)->format('Y-m-d') : '',
                                'jenis_kelamin' => $s->jenis_kelamin,
                                'nama_wali' => $s->nama_wali,
                                'no_hp_wali' => $s->no_hp_wali,
                                'tingkat' => $s->tingkat,
                                'batch' => $s->batch,
                                'tanggal_daftar' => $s->tanggal_daftar ? \Carbon\Carbon::parse($s->tanggal_daftar)->format('Y-m-d') : '',
                                'status' => $s->status,
                                'catatan' => $s->catatan,
                            ];

                            $badge = $statusBadge[$s->status] ?? [ucfirst($s->status), 'bg-slate-100 text-slate-700', 'bg-slate-500'];
                        @endphp

                        <tr class="siswa-row transition duration-150 hover:bg-[#F5A8B7]/10"
                            data-tingkat="{{ strtolower($s->tingkat ?? '') }}" data-status="{{ $s->status }}">

                            <td class="px-5 py-4 text-gray-500">{{ $loop->iteration }}</td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">{{ $s->siswa_id }}</td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">{{ $s->nama }}</td>

                            <td class="whitespace-nowrap px-5 py-4 text-gray-500">{{ $s->email ?: '-' }}</td>

                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $s->no_hp ?: '-' }}</td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-md bg-[#EAF0FA] px-3 py-1 text-xs font-semibold text-[#142344]">
                                    {{ $s->tingkat }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                <span class="hidden">{{ $s->batch }}</span>{{ $s->batch ?: '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $badge[1] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $badge[2] }}"></span>
                                    {{ $badge[0] }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" data-modal-target="modal-edit-siswa" data-modal-toggle="modal-edit-siswa"
                                        data-siswa="{{ json_encode($payload) }}" title="Edit {{ $s->nama }}"
                                        class="btn-edit-siswa rounded-lg bg-[#142344] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#C82036]">
                                        Edit
                                    </button>

                                    <button type="button" data-modal-target="modal-delete-siswa"
                                        data-modal-toggle="modal-delete-siswa" data-id="{{ $s->siswa_id }}"
                                        data-nama="{{ $s->nama }}" title="Hapus {{ $s->nama }}"
                                        class="btn-delete-siswa rounded-lg bg-[#FCEDEF] px-3 py-2 text-xs font-semibold text-[#C82036] transition hover:bg-[#C82036] hover:text-white">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    <tr id="siswa-empty" class="{{ $siswas->isEmpty() ? '' : 'hidden' }}">
                        <td colspan="9" class="px-5 py-10 text-center text-sm text-gray-500">
                            {{ $siswas->isEmpty() ? 'Belum ada data siswa.' : 'Tidak ada siswa yang cocok dengan pencarian atau filter.' }}
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        {{-- Footer --}}
        <div class="border-t border-gray-100 bg-[#FAFBFD] px-5 py-4">
            <p class="text-xs text-gray-500">
                Menampilkan <span id="jumlah-tampil">{{ $totalSiswa }}</span> dari {{ $totalSiswa }} data siswa.
            </p>
        </div>
    </div>

    {{-- ===== INFORMASI ===== --}}
    <x-ui.info title="Informasi Siswa">
        ID siswa dibuat otomatis saat data disimpan. Siswa berstatus Lulus dapat diterbitkan sertifikatnya melalui
        menu Sertifikasi. Data yang dihapus tidak dapat dikembalikan.
    </x-ui.info>

    {{-- ===== MODAL ===== --}}
    <x-siswa.create />
    <x-siswa.edit />

    <x-ui.confirm id="modal-delete-siswa" form-id="form-delete-siswa" title="Hapus siswa ini?">
        Data <span id="delete-siswa-nama" class="font-semibold text-[#142344]">-</span> akan dihapus permanen dan
        tidak bisa dikembalikan.
    </x-ui.confirm>

@endsection

@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const baseUrl = @json(url('siswa'));

            // ---------- Pencarian & filter ----------
            const rows = document.querySelectorAll('#tabel-siswa tr.siswa-row');
            const search = document.getElementById('search-siswa');
            const filterTingkat = document.getElementById('filter-tingkat');
            const filterStatus = document.getElementById('filter-status');
            const kosong = document.getElementById('siswa-empty');
            const jumlah = document.getElementById('jumlah-tampil');

            function terapkanFilter() {
                const keyword = search.value.toLowerCase().trim();
                let tampil = 0;

                rows.forEach(function (row) {
                    const cocok =
                        row.textContent.toLowerCase().includes(keyword) &&
                        (!filterTingkat.value || row.dataset.tingkat === filterTingkat.value) &&
                        (!filterStatus.value || row.dataset.status === filterStatus.value);

                    row.classList.toggle('hidden', !cocok);
                    if (cocok) tampil++;
                });

                jumlah.textContent = tampil;
                kosong.classList.toggle('hidden', tampil > 0 || rows.length === 0);
            }

            search.addEventListener('input', terapkanFilter);
            filterTingkat.addEventListener('change', terapkanFilter);
            filterStatus.addEventListener('change', terapkanFilter);

            // ---------- Isi form edit ----------
            const formEdit = document.getElementById('form-edit-siswa');

            document.querySelectorAll('.btn-edit-siswa').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const data = JSON.parse(btn.dataset.siswa);

                    formEdit.action = baseUrl + '/' + data.siswa_id;
                    document.getElementById('edit-siswa-id').textContent = data.siswa_id;

                    Object.entries(data).forEach(function ([nama, nilai]) {
                        const field = formEdit.querySelector('[name="' + nama + '"]');
                        if (field) field.value = nilai ?? '';
                    });
                });
            });

            // ---------- Konfirmasi hapus ----------
            const formHapus = document.getElementById('form-delete-siswa');

            document.querySelectorAll('.btn-delete-siswa').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    formHapus.action = baseUrl + '/' + btn.dataset.id;
                    document.getElementById('delete-siswa-nama').textContent = btn.dataset.nama;
                });
            });
        });
    </script>
@endpush
