@extends('layout')
@section('title', 'Guru')
@section('content')

    @php
        // Data dari controller ($gurus). Jika belum ada, pakai contoh agar tampilan bisa dilihat dulu.
        $gurus = $gurus ?? collect([
            ['guru_id' => 'GRU2026001', 'employee_id' => 'KRY005', 'nama' => 'Tanaka Hiroshi', 'email' => 'tanaka@email.com', 'no_hp' => '081234567890', 'alamat' => 'Jakarta Utara', 'kelas_keahlian' => 'N3', 'jenis_kelamin' => 'Laki-laki', 'tanggal_masuk' => '2024-04-01', 'status' => 'aktif', 'catatan' => null],
            ['guru_id' => 'GRU2026002', 'employee_id' => null, 'nama' => 'Sari Wulandari', 'email' => 'sari@email.com', 'no_hp' => '081298765432', 'alamat' => 'Bekasi', 'kelas_keahlian' => 'N5', 'jenis_kelamin' => 'Perempuan', 'tanggal_masuk' => '2025-01-15', 'status' => 'aktif', 'catatan' => null],
            ['guru_id' => 'GRU2026003', 'employee_id' => null, 'nama' => 'Budi Hartono', 'email' => null, 'no_hp' => '085711112222', 'alamat' => null, 'kelas_keahlian' => 'Kaiwa', 'jenis_kelamin' => 'Laki-laki', 'tanggal_masuk' => null, 'status' => 'cuti', 'catatan' => 'Cuti sampai bulan depan'],
        ])->map(fn($row) => (object) $row);

        $statusStyle = [
            'aktif' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'cuti' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'nonaktif' => 'bg-red-50 text-[#c6353b] ring-red-600/20',
        ];
        $kelasStyle = [
            'N5' => 'bg-[#f5a8b7]/25 text-[#a91b30]',
            'N4' => 'bg-[#142344]/10 text-[#142344]',
            'N3' => 'bg-[#344b9b]/15 text-[#344b9b]',
        ];
    @endphp

    {{-- ============ HEADER HALAMAN ============ --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <nav class="flex text-xs text-slate-500 mb-1" aria-label="Breadcrumb">
                <a href="{{ route('dashboard') }}" class="hover:text-[#c6353b]">Dashboard</a>
                <span class="mx-2">/</span>
                <span class="text-slate-700 font-medium">Guru</span>
            </nav>
            <h1 class="text-2xl font-extrabold tracking-tight text-[#142344]">Data guru</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola data pengajar LPK Konoha: tambah, ubah, dan hapus.</p>
        </div>

        <button type="button" data-modal-target="modal-create-guru" data-modal-toggle="modal-create-guru"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold text-white rounded-lg bg-gradient-to-r from-[#c6353b] to-[#d94e67] shadow-md shadow-[#c6353b]/30 hover:brightness-110 focus:ring-4 focus:ring-[#c6353b]/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
            </svg>
            Tambah guru
        </button>
    </div>

    {{-- ============ NOTIFIKASI ============ --}}
    @if (session('success'))
        <div id="alert-success"
            class="flex items-center p-4 mb-5 text-sm text-emerald-800 border border-emerald-200 rounded-lg bg-emerald-50"
            role="alert">
            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path
                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
            </svg>
            <span class="ms-3 font-medium">{{ session('success') }}</span>
            <button type="button" data-dismiss-target="#alert-success" aria-label="Tutup"
                class="ms-auto -mx-1.5 -my-1.5 p-1.5 rounded-lg hover:bg-emerald-100">
                <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                </svg>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 mb-5 text-sm text-red-800 border border-red-200 rounded-lg bg-red-50" role="alert">
            <p class="font-semibold mb-1">Data belum bisa disimpan:</p>
            <ul class="list-disc ms-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ============ KARTU STATISTIK ============ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @foreach ([['Total guru', $gurus->count(), 'bg-[#142344]', 'text-[#142344]'], ['Aktif', $gurus->where('status', 'aktif')->count(), 'bg-emerald-500', 'text-emerald-600'], ['Cuti', $gurus->where('status', 'cuti')->count(), 'bg-amber-500', 'text-amber-600'], ['Nonaktif', $gurus->where('status', 'nonaktif')->count(), 'bg-[#c6353b]', 'text-[#c6353b]']] as [$title, $count, $bar, $text])
            <div class="relative overflow-hidden bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <span class="absolute left-0 top-0 h-full w-1 {{ $bar }}"></span>
                <p class="text-xs font-medium text-slate-500">{{ $title }}</p>
                <p class="mt-1 text-3xl font-extrabold {{ $text }}">{{ $count }}</p>
            </div>
        @endforeach
    </div>

    {{-- ============ TABEL GURU ============ --}}
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

        {{-- Toolbar: cari & filter --}}
        <div class="flex flex-col gap-3 p-4 border-b border-slate-200 lg:flex-row lg:items-center lg:justify-between">
            <div class="relative w-full lg:max-w-sm">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 20 20">
                        <path stroke-linecap="round" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                    </svg>
                </div>
                <input type="search" id="search-guru" placeholder="Cari nama, ID, atau email"
                    class="block w-full ps-10 p-2.5 text-sm text-slate-800 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:border-[#142344] focus:ring-2 focus:ring-[#f5a8b7]/40">
            </div>

            <div class="flex gap-3">
                <select id="filter-kelas"
                    class="bg-slate-50 border border-slate-300 text-slate-700 text-sm rounded-lg p-2.5 pe-10 focus:outline-none focus:border-[#142344] focus:ring-2 focus:ring-[#f5a8b7]/40">
                    <option value="">Semua kelas</option>
                    <option value="N5">N5</option>
                    <option value="N4">N4</option>
                    <option value="N3">N3</option>
                    </select>
                <select id="filter-status"
                    class="bg-slate-50 border border-slate-300 text-slate-700 text-sm rounded-lg p-2.5 pe-10 focus:outline-none focus:border-[#142344] focus:ring-2 focus:ring-[#f5a8b7]/40">
                    <option value="">Semua status</option>
                    <option value="aktif">Aktif</option>
                    <option value="cuti">Cuti</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs font-semibold text-[#142344] bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th scope="col" class="px-5 py-3">ID</th>
                        <th scope="col" class="px-5 py-3">Guru</th>
                        <th scope="col" class="px-5 py-3">Kelas keahlian</th>
                        <th scope="col" class="px-5 py-3">No. HP</th>
                        <th scope="col" class="px-5 py-3">Tanggal masuk</th>
                        <th scope="col" class="px-5 py-3">Status</th>
                        <th scope="col" class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($gurus as $g)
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
                        @endphp
                        <tr class="guru-row hover:bg-slate-50 transition-colors"
                            data-search="{{ strtolower($g->guru_id . ' ' . $g->nama . ' ' . $g->email) }}"
                            data-kelas="{{ $g->kelas_keahlian }}" data-status="{{ $g->status }}">
                            <td class="px-5 py-3.5 font-semibold text-slate-800 whitespace-nowrap">{{ $g->guru_id }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 shrink-0 rounded-full bg-[#142344] text-white grid place-items-center text-sm font-bold">
                                        {{ strtoupper(mb_substr($g->nama, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-[#142344] truncate">{{ $g->nama }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ $g->email ?: 'Email belum diisi' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span
                                    class="px-2.5 py-1 rounded-md text-xs font-bold whitespace-nowrap {{ $kelasStyle[$g->kelas_keahlian] ?? 'bg-slate-100 text-slate-700' }}">{{ $g->kelas_keahlian }}</span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">{{ $g->no_hp ?: '-' }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                {{ $g->tanggal_masuk ? \Carbon\Carbon::parse($g->tanggal_masuk)->format('d M Y') : '-' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span
                                    class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold ring-1 ring-inset {{ $statusStyle[$g->status] ?? 'bg-slate-50 text-slate-700 ring-slate-300' }}">{{ ucfirst($g->status) }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-center gap-1.5">
                                    {{-- Edit --}}
                                    <button type="button" data-modal-target="modal-edit-guru"
                                        data-modal-toggle="modal-edit-guru" data-guru="{{ json_encode($payload) }}"
                                        class="btn-edit-guru p-2 rounded-lg text-[#142344] bg-slate-100 hover:bg-[#142344] hover:text-white transition-colors"
                                        title="Edit {{ $g->nama }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                        <span class="sr-only">Edit</span>
                                    </button>
                                    {{-- Hapus --}}
                                    <button type="button" data-modal-target="modal-delete-guru"
                                        data-modal-toggle="modal-delete-guru" data-id="{{ $g->guru_id }}"
                                        data-nama="{{ $g->nama }}"
                                        class="btn-delete-guru p-2 rounded-lg text-[#c6353b] bg-red-50 hover:bg-[#c6353b] hover:text-white transition-colors"
                                        title="Hapus {{ $g->nama }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                        <span class="sr-only">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Kondisi kosong --}}
            <div id="guru-empty" class="{{ $gurus->isEmpty() ? '' : 'hidden' }} py-14 text-center">
                <div class="mx-auto mb-3 w-12 h-12 rounded-full bg-[#f5a8b7]/25 grid place-items-center text-2xl">🌸</div>
                <p class="font-semibold text-[#142344]">Belum ada data guru</p>
                <p class="text-sm text-slate-500 mt-1">Ubah kata kunci atau filter, atau tambahkan guru baru.</p>
            </div>
        </div>

        {{-- Footer tabel --}}
        <div class="flex flex-col gap-2 p-4 border-t border-slate-200 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-500">
                Menampilkan <span id="guru-count" class="font-semibold text-slate-800">{{ $gurus->count() }}</span>
                dari <span class="font-semibold text-slate-800">{{ $gurus->count() }}</span> guru
            </p>
        </div>
    </div>

    {{-- ============ KOMPONEN MODAL ============ --}}
    <x-guru.create />
    <x-guru.edit />

    {{-- Modal konfirmasi hapus --}}
    <div id="modal-delete-guru" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-[60] justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-xl shadow-xl p-6 text-center">
                <div class="mx-auto mb-4 w-14 h-14 rounded-full bg-red-50 grid place-items-center text-[#c6353b]">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </div>
                <h3 class="text-lg font-extrabold text-[#142344]">Hapus guru ini?</h3>
                <p class="mt-2 text-sm text-slate-500">
                    Data <span id="delete-guru-nama" class="font-semibold text-slate-800">-</span> akan dihapus
                    permanen dan tidak bisa dikembalikan.
                </p>

                <form id="form-delete-guru" action="#" method="POST" class="mt-6 flex justify-center gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" data-modal-hide="modal-delete-guru"
                        class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-100 focus:ring-2 focus:ring-slate-200">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 text-sm font-semibold text-white bg-[#c6353b] rounded-lg hover:bg-[#a91b30] focus:ring-4 focus:ring-[#c6353b]/30">
                        Ya, hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <style>
        /* Backdrop modal Flowbite harus di atas navbar (z-50) & sidebar (z-40) */
        body>div[modal-backdrop] {
            z-index: 55 !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const baseUrl = @json(url('guru'));

            // ---------- Cari & filter ----------
            const rows = document.querySelectorAll('.guru-row');
            const search = document.getElementById('search-guru');
            const fKelas = document.getElementById('filter-kelas');
            const fStatus = document.getElementById('filter-status');
            const empty = document.getElementById('guru-empty');
            const count = document.getElementById('guru-count');

            function applyFilter() {
                const q = search.value.trim().toLowerCase();
                let visible = 0;

                rows.forEach(row => {
                    const show =
                        row.dataset.search.includes(q) &&
                        (!fKelas.value || row.dataset.kelas === fKelas.value) &&
                        (!fStatus.value || row.dataset.status === fStatus.value);

                    row.classList.toggle('hidden', !show);
                    if (show) visible++;
                });

                count.textContent = visible;
                empty.classList.toggle('hidden', visible > 0);
            }

            [search, fKelas, fStatus].forEach(el => el.addEventListener('input', applyFilter));

            // ---------- Isi form edit ----------
            const editForm = document.getElementById('form-edit-guru');

            document.querySelectorAll('.btn-edit-guru').forEach(btn => {
                btn.addEventListener('click', () => {
                    const data = JSON.parse(btn.dataset.guru);

                    editForm.action = `${baseUrl}/${data.guru_id}`;
                    document.getElementById('edit-guru-id').textContent = data.guru_id;

                    Object.entries(data).forEach(([name, value]) => {
                        const field = editForm.querySelector(`[name="${name}"]`);
                        if (field) field.value = value ?? '';
                    });
                });
            });

            // ---------- Konfirmasi hapus ----------
            const deleteForm = document.getElementById('form-delete-guru');

            document.querySelectorAll('.btn-delete-guru').forEach(btn => {
                btn.addEventListener('click', () => {
                    deleteForm.action = `${baseUrl}/${btn.dataset.id}`;
                    document.getElementById('delete-guru-nama').textContent = btn.dataset.nama;
                });
            });
        });
    </script>
@endpush