@extends('layout')

@section('title', 'Guru')

@section('content')

    @php
        $totalGuru = $gurus->count();
        $guruAktif = $gurus->where('status', 'aktif')->count();
        $guruCuti = $gurus->where('status', 'cuti')->count();
        $guruNonaktif = $gurus->where('status', 'nonaktif')->count();

        // [label, warna badge, warna titik]
        $statusBadge = [
            'aktif' => ['Aktif', 'bg-green-50 text-green-700', 'bg-green-600'],
            'cuti' => ['Cuti', 'bg-yellow-50 text-yellow-700', 'bg-yellow-500'],
            'nonaktif' => ['Nonaktif', 'bg-red-50 text-red-700', 'bg-red-600'],
        ];

        $kontrol = 'w-full appearance-none rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-4 pr-10 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10';
    @endphp

    {{-- ===== HEADER ===== --}}
    <x-ui.page-header title="Manajemen Guru" subtitle="Kelola data pengajar LPK Konoha: tambah, ubah, dan hapus.">
        <button type="button" data-modal-target="modal-create-guru" data-modal-toggle="modal-create-guru"
            class="inline-flex items-center gap-2 rounded-lg bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#a7192c]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Guru
        </button>
    </x-ui.page-header>

    {{-- ===== NOTIFIKASI ===== --}}
    <x-ui.alert />

    {{-- ===== KARTU STATISTIK ===== --}}
    <div class="mb-7 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Total Guru" :value="$totalGuru" hint="Data pengajar terdaftar" tone="navy"
            icon="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />

        <x-ui.stat label="Guru Aktif" :value="$guruAktif" hint="Sedang mengajar" tone="green"
            icon="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />

        <x-ui.stat label="Guru Cuti" :value="$guruCuti" hint="Sementara tidak mengajar" tone="amber"
            icon="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />

        <x-ui.stat label="Guru Nonaktif" :value="$guruNonaktif" hint="Tidak lagi mengajar" tone="red"
            icon="M12 3a9 9 0 100 18 9 9 0 000-18zm0 5v4m0 4h.01" />
    </div>

    {{-- ===== TABEL GURU ===== --}}
    <div class="overflow-hidden rounded-2xl border border-[#142344]/10 bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-[#142344]">Daftar Guru</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Cari guru berdasarkan nama, ID, atau email, lalu saring menurut kelas keahlian dan status.
                </p>
            </div>

            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">

                <div class="relative w-full md:max-w-md">
                    <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m16 16 4 4" />
                    </svg>

                    <input type="text" id="search-guru" placeholder="Cari nama, ID, atau email"
                        class="w-full rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-10 pr-4 text-sm text-[#142344] outline-none transition placeholder:text-gray-400 focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <div class="relative">
                        <select id="filter-kelas" class="{{ $kontrol }}">
                            <option value="">Semua Kelas Keahlian</option>
                            @foreach($gurus->pluck('kelas_keahlian')->filter()->unique()->sort() as $keahlian)
                                <option value="{{ strtolower($keahlian) }}">{{ $keahlian }}</option>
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
                            <option value="cuti">Cuti</option>
                            <option value="nonaktif">Nonaktif</option>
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
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">ID Guru</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Nama Guru</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Email</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">No. HP</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Kelas Keahlian</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Tanggal Masuk</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Status</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabel-guru" class="divide-y divide-gray-100">

                    @foreach($gurus as $g)
                        @php
                            $payload = [
                                'guru_id' => $g->guru_id,
                                'employee_id' => $g->employee_id,
                                'nama' => $g->nama,
                                'email' => $g->email,
                                'no_hp' => $g->no_hp,
                                'alamat' => $g->alamat,
                                'kelas_keahlian' => $g->kelas_keahlian,
                                'jenis_kelamin' => $g->jenis_kelamin,
                                'tanggal_masuk' => $g->tanggal_masuk ? \Carbon\Carbon::parse($g->tanggal_masuk)->format('Y-m-d') : '',
                                'status' => $g->status,
                                'catatan' => $g->catatan,
                            ];

                            $badge = $statusBadge[$g->status] ?? [ucfirst($g->status), 'bg-slate-100 text-slate-700', 'bg-slate-500'];
                        @endphp

                        <tr class="guru-row transition duration-150 hover:bg-[#F5A8B7]/10"
                            data-kelas="{{ strtolower($g->kelas_keahlian ?? '') }}" data-status="{{ $g->status }}">

                            <td class="px-5 py-4 text-gray-500">{{ $loop->iteration }}</td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">{{ $g->guru_id }}</td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">{{ $g->nama }}</td>

                            <td class="whitespace-nowrap px-5 py-4 text-gray-500">{{ $g->email ?: '-' }}</td>

                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $g->no_hp ?: '-' }}</td>

                            <td class="px-5 py-4">
                                <span class="inline-flex whitespace-nowrap rounded-md bg-[#EAF0FA] px-3 py-1 text-xs font-semibold text-[#142344]">
                                    {{ $g->kelas_keahlian }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-gray-500">
                                {{ $g->tanggal_masuk ? \Carbon\Carbon::parse($g->tanggal_masuk)->format('d/m/Y') : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $badge[1] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $badge[2] }}"></span>
                                    {{ $badge[0] }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" data-modal-target="modal-edit-guru" data-modal-toggle="modal-edit-guru"
                                        data-guru="{{ json_encode($payload) }}" title="Edit {{ $g->nama }}"
                                        class="btn-edit-guru rounded-lg bg-[#142344] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#C82036]">
                                        Edit
                                    </button>

                                    <button type="button" data-modal-target="modal-delete-guru"
                                        data-modal-toggle="modal-delete-guru" data-id="{{ $g->guru_id }}"
                                        data-nama="{{ $g->nama }}" title="Hapus {{ $g->nama }}"
                                        class="btn-delete-guru rounded-lg bg-[#FCEDEF] px-3 py-2 text-xs font-semibold text-[#C82036] transition hover:bg-[#C82036] hover:text-white">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    <tr id="guru-empty" class="{{ $gurus->isEmpty() ? '' : 'hidden' }}">
                        <td colspan="9" class="px-5 py-10 text-center text-sm text-gray-500">
                            {{ $gurus->isEmpty() ? 'Belum ada data guru.' : 'Tidak ada guru yang cocok dengan pencarian atau filter.' }}
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 bg-[#FAFBFD] px-5 py-4">
            <p class="text-xs text-gray-500">
                Menampilkan <span id="jumlah-tampil">{{ $totalGuru }}</span> dari {{ $totalGuru }} data guru.
            </p>
        </div>
    </div>

    {{-- ===== INFORMASI ===== --}}
    <x-ui.info title="Informasi Guru">
        ID guru dibuat otomatis saat data disimpan. Guru yang terdaftar dapat dipilih sebagai wali kelas atau
        pengajar sesi pada menu Kelas &amp; Jadwal. Data yang dihapus tidak dapat dikembalikan.
    </x-ui.info>

    {{-- ===== MODAL ===== --}}
    <x-guru.create />
    <x-guru.edit />

    <x-ui.confirm id="modal-delete-guru" form-id="form-delete-guru" title="Hapus guru ini?">
        Data <span id="delete-guru-nama" class="font-semibold text-[#142344]">-</span> akan dihapus permanen dan
        tidak bisa dikembalikan.
    </x-ui.confirm>

@endsection

@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const baseUrl = @json(url('guru'));

            // ---------- Pencarian & filter ----------
            const rows = document.querySelectorAll('#tabel-guru tr.guru-row');
            const search = document.getElementById('search-guru');
            const filterKelas = document.getElementById('filter-kelas');
            const filterStatus = document.getElementById('filter-status');
            const kosong = document.getElementById('guru-empty');
            const jumlah = document.getElementById('jumlah-tampil');

            function terapkanFilter() {
                const keyword = search.value.toLowerCase().trim();
                let tampil = 0;

                rows.forEach(function (row) {
                    const cocok =
                        row.textContent.toLowerCase().includes(keyword) &&
                        (!filterKelas.value || row.dataset.kelas === filterKelas.value) &&
                        (!filterStatus.value || row.dataset.status === filterStatus.value);

                    row.classList.toggle('hidden', !cocok);
                    if (cocok) tampil++;
                });

                jumlah.textContent = tampil;
                kosong.classList.toggle('hidden', tampil > 0 || rows.length === 0);
            }

            search.addEventListener('input', terapkanFilter);
            filterKelas.addEventListener('change', terapkanFilter);
            filterStatus.addEventListener('change', terapkanFilter);

            // ---------- Isi form edit ----------
            const formEdit = document.getElementById('form-edit-guru');

            document.querySelectorAll('.btn-edit-guru').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const data = JSON.parse(btn.dataset.guru);

                    formEdit.action = baseUrl + '/' + data.guru_id;
                    document.getElementById('edit-guru-id').textContent = data.guru_id;

                    Object.entries(data).forEach(function ([nama, nilai]) {
                        const field = formEdit.querySelector('[name="' + nama + '"]');
                        if (field) field.value = nilai ?? '';
                    });
                });
            });

            // ---------- Konfirmasi hapus ----------
            const formHapus = document.getElementById('form-delete-guru');

            document.querySelectorAll('.btn-delete-guru').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    formHapus.action = baseUrl + '/' + btn.dataset.id;
                    document.getElementById('delete-guru-nama').textContent = btn.dataset.nama;
                });
            });
        });
    </script>
@endpush
