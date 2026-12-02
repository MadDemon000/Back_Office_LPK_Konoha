@extends('layout')
@section('title', 'Siswa')
@section('content')

    @php
        // Data dari controller ($siswas). Jika belum ada, pakai contoh agar tampilan bisa dilihat dulu.
        $siswas =
            $siswas ??
            collect([
                [
                    'siswa_id' => 2026001,
                    'nama' => 'Ahmad Fauzi',
                    'email' => 'ahmad@email.com',
                    'no_hp' => '081234567890',
                    'alamat' => 'Bekasi',
                    'tanggal_lahir' => '2004-03-12',
                    'jenis_kelamin' => 'Laki-laki',
                    'nama_wali' => 'Budi Santoso',
                    'no_hp_wali' => '081200001111',
                    'tingkat' => 'N5',
                    'batch' => 'Batch 12',
                    'tanggal_daftar' => '2026-01-10',
                    'status' => 'aktif',
                    'catatan' => null,
                ],
                [
                    'siswa_id' => 2026002,
                    'nama' => 'Siti Rahma',
                    'email' => 'siti@email.com',
                    'no_hp' => '081298765432',
                    'alamat' => 'Jakarta Utara',
                    'tanggal_lahir' => '2003-07-21',
                    'jenis_kelamin' => 'Perempuan',
                    'nama_wali' => 'Hasan',
                    'no_hp_wali' => '081200002222',
                    'tingkat' => 'N4',
                    'batch' => 'Batch 11',
                    'tanggal_daftar' => '2025-11-02',
                    'status' => 'aktif',
                    'catatan' => null,
                ],
                [
                    'siswa_id' => 2026003,
                    'nama' => 'Dimas Prakoso',
                    'email' => null,
                    'no_hp' => '085711112222',
                    'alamat' => 'Depok',
                    'tanggal_lahir' => '2002-11-05',
                    'jenis_kelamin' => 'Laki-laki',
                    'nama_wali' => null,
                    'no_hp_wali' => null,
                    'tingkat' => 'N3',
                    'batch' => 'Batch 10',
                    'tanggal_daftar' => '2025-06-18',
                    'status' => 'lulus',
                    'catatan' => 'Lulus JLPT N3',
                ],
                [
                    'siswa_id' => 2026004,
                    'nama' => 'Nadia Putri',
                    'email' => 'nadia@email.com',
                    'no_hp' => null,
                    'alamat' => null,
                    'tanggal_lahir' => null,
                    'jenis_kelamin' => 'Perempuan',
                    'nama_wali' => null,
                    'no_hp_wali' => null,
                    'tingkat' => 'N5',
                    'batch' => 'Batch 12',
                    'tanggal_daftar' => '2026-01-10',
                    'status' => 'cuti',
                    'catatan' => null,
                ],
            ])->map(fn($row) => (object) $row);

        $statusStyle = [
            'aktif' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'lulus' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
            'cuti' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'keluar' => 'bg-red-50 text-[#c6353b] ring-red-600/20',
        ];
        $tingkatStyle = [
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
                <span class="text-slate-700 font-medium">Siswa</span>
            </nav>
            <h1 class="text-2xl font-extrabold tracking-tight text-[#142344]">Data siswa</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola data siswa LPK Konoha: tambah, ubah, dan hapus.</p>
        </div>

        <button type="button" data-modal-target="modal-create-siswa" data-modal-toggle="modal-create-siswa"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold text-white rounded-lg bg-gradient-to-r from-[#c6353b] to-[#d94e67] shadow-md shadow-[#c6353b]/30 hover:brightness-110 focus:ring-4 focus:ring-[#c6353b]/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
            </svg>
            Tambah siswa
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
        @foreach ([['Total siswa', $siswas->count(), 'bg-[#142344]', 'text-[#142344]'], ['Aktif', $siswas->where('status', 'aktif')->count(), 'bg-emerald-500', 'text-emerald-600'], ['Lulus', $siswas->where('status', 'lulus')->count(), 'bg-blue-500', 'text-blue-600'], ['Cuti / keluar', $siswas->whereIn('status', ['cuti', 'keluar'])->count(), 'bg-[#c6353b]', 'text-[#c6353b]']] as [$title, $count, $bar, $text])
            <div class="relative overflow-hidden bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <span class="absolute left-0 top-0 h-full w-1 {{ $bar }}"></span>
                <p class="text-xs font-medium text-slate-500">{{ $title }}</p>
                <p class="mt-1 text-3xl font-extrabold {{ $text }}">{{ $count }}</p>
            </div>
        @endforeach
    </div>

    {{-- ============ TABEL SISWA ============ --}}
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

        {{-- Toolbar: cari & filter --}}
        <div class="flex flex-col gap-3 p-4 border-b border-slate-200 lg:flex-row lg:items-center lg:justify-between">
            <div class="relative w-full lg:max-w-sm">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 20 20">
                        <path stroke-linecap="round" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                    </svg>
                </div>
                <input type="search" id="search-siswa" placeholder="Cari nama, ID, atau batch"
                    class="block w-full ps-10 p-2.5 text-sm text-slate-800 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:border-[#142344] focus:ring-2 focus:ring-[#f5a8b7]/40">
            </div>

            <div class="flex gap-3">
                <div class="flex gap-3">
                    <select id="filter-tingkat"
                        class="bg-slate-50 border border-slate-300 text-slate-700 text-sm rounded-lg p-2.5 pe-10 focus:outline-none focus:border-[#142344] focus:ring-2 focus:ring-[#f5a8b7]/40">
                        <option value="">Semua tingkat</option>
                        <option value="N5">N5</option>
                        <option value="N4">N4</option>
                        <option value="N3">N3</option>
                    </select>
                    <select id="filter-status"
                        class="bg-slate-50 border border-slate-300 text-slate-700 text-sm rounded-lg p-2.5 pe-10 focus:outline-none focus:border-[#142344] focus:ring-2 focus:ring-[#f5a8b7]/40">
                        <option value="">Semua status</option>
                        <option value="aktif">Aktif</option>
                        <option value="lulus">Lulus</option>
                        <option value="cuti">Cuti</option>
                        <option value="keluar">Keluar</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs font-semibold text-[#142344] bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th scope="col" class="px-5 py-3">ID</th>
                        <th scope="col" class="px-5 py-3">Siswa</th>
                        <th scope="col" class="px-5 py-3">Tingkat</th>
                        <th scope="col" class="px-5 py-3">Batch</th>
                        <th scope="col" class="px-5 py-3">No. HP</th>
                        <th scope="col" class="px-5 py-3">Status</th>
                        <th scope="col" class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="siswa-table-body" class="divide-y divide-slate-100">
                    @foreach ($siswas as $s)
                        @php
                            $payload = [
                                'siswa_id' => $s->siswa_id,
                                'nama' => $s->nama,
                                'email' => $s->email,
                                'no_hp' => $s->no_hp,
                                'alamat' => $s->alamat,
                                'tanggal_lahir' => $s->tanggal_lahir
                                    ? \Carbon\Carbon::parse($s->tanggal_lahir)->format('Y-m-d')
                                    : '',
                                'jenis_kelamin' => $s->jenis_kelamin,
                                'nama_wali' => $s->nama_wali,
                                'no_hp_wali' => $s->no_hp_wali,
                                'tingkat' => $s->tingkat,
                                'batch' => $s->batch,
                                'tanggal_daftar' => $s->tanggal_daftar
                                    ? \Carbon\Carbon::parse($s->tanggal_daftar)->format('Y-m-d')
                                    : '',
                                'status' => $s->status,
                                'catatan' => $s->catatan,
                            ];
                        @endphp
                        <tr class="siswa-row hover:bg-slate-50 transition-colors"
                            data-search="{{ strtolower($s->siswa_id . ' ' . $s->nama . ' ' . $s->batch) }}"
                            data-tingkat="{{ $s->tingkat }}" data-status="{{ $s->status }}">
                            <td class="px-5 py-3.5 font-semibold text-slate-800 whitespace-nowrap">{{ $s->siswa_id }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 shrink-0 rounded-full bg-[#142344] text-white grid place-items-center text-sm font-bold">
                                        {{ strtoupper(mb_substr($s->nama, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-[#142344] truncate">{{ $s->nama }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ $s->email ?: 'Email belum diisi' }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span
                                    class="px-2.5 py-1 rounded-md text-xs font-bold {{ $tingkatStyle[$s->tingkat] ?? 'bg-slate-100 text-slate-700' }}">{{ $s->tingkat }}</span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">{{ $s->batch ?: '-' }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">{{ $s->no_hp ?: '-' }}</td>
                            <td class="px-5 py-3.5">
                                <span
                                    class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold ring-1 ring-inset {{ $statusStyle[$s->status] ?? 'bg-slate-50 text-slate-700 ring-slate-300' }}">{{ ucfirst($s->status) }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-center gap-1.5">
                                    {{-- Edit --}}
                                    <button type="button" data-modal-target="modal-edit-siswa"
                                        data-modal-toggle="modal-edit-siswa" data-siswa="{{ json_encode($payload) }}"
                                        class="btn-edit-siswa p-2 rounded-lg text-[#142344] bg-slate-100 hover:bg-[#142344] hover:text-white transition-colors"
                                        title="Edit {{ $s->nama }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                        <span class="sr-only">Edit</span>
                                    </button>
                                    {{-- Hapus --}}
                                    <button type="button" data-modal-target="modal-delete-siswa"
                                        data-modal-toggle="modal-delete-siswa" data-id="{{ $s->siswa_id }}"
                                        data-nama="{{ $s->nama }}"
                                        class="btn-delete-siswa p-2 rounded-lg text-[#c6353b] bg-red-50 hover:bg-[#c6353b] hover:text-white transition-colors"
                                        title="Hapus {{ $s->nama }}">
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

            {{-- Kondisi kosong (ditampilkan JS saat tidak ada hasil / data kosong) --}}
            <div id="siswa-empty" class="{{ $siswas->isEmpty() ? '' : 'hidden' }} py-14 text-center">
                <div class="mx-auto mb-3 w-12 h-12 rounded-full bg-[#f5a8b7]/25 grid place-items-center text-2xl">🌸</div>
                <p class="font-semibold text-[#142344]">Belum ada data siswa</p>
                <p class="text-sm text-slate-500 mt-1">Ubah kata kunci atau filter, atau tambahkan siswa baru.</p>
            </div>
        </div>

        {{-- Footer tabel --}}
        <div class="flex flex-col gap-2 p-4 border-t border-slate-200 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-500">
                Menampilkan <span id="siswa-count" class="font-semibold text-slate-800">{{ $siswas->count() }}</span>
                dari <span class="font-semibold text-slate-800">{{ $siswas->count() }}</span> siswa
            </p>
            {{-- Jika controller memakai paginate(): {{ $siswas->links() }} --}}
        </div>
    </div>

    {{-- ============ KOMPONEN MODAL ============ --}}
    <x-siswa.create />
    <x-siswa.edit />

    {{-- Modal konfirmasi hapus --}}
    <div id="modal-delete-siswa" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-[60] justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-xl shadow-xl p-6 text-center">
                <div class="mx-auto mb-4 w-14 h-14 rounded-full bg-red-50 grid place-items-center text-[#c6353b]">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </div>
                <h3 class="text-lg font-extrabold text-[#142344]">Hapus siswa ini?</h3>
                <p class="mt-2 text-sm text-slate-500">
                    Data <span id="delete-siswa-nama" class="font-semibold text-slate-800">-</span> akan dihapus
                    permanen dan tidak bisa dikembalikan.
                </p>

                <form id="form-delete-siswa" action="#" method="POST" class="mt-6 flex justify-center gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" data-modal-hide="modal-delete-siswa"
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
            const baseUrl = @json(url('siswa'));

            // ---------- Cari & filter ----------
            const rows = document.querySelectorAll('.siswa-row');
            const search = document.getElementById('search-siswa');
            const fTingkat = document.getElementById('filter-tingkat');
            const fStatus = document.getElementById('filter-status');
            const empty = document.getElementById('siswa-empty');
            const count = document.getElementById('siswa-count');

            function applyFilter() {
                const q = search.value.trim().toLowerCase();
                let visible = 0;

                rows.forEach(row => {
                    const show =
                        row.dataset.search.includes(q) &&
                        (!fTingkat.value || row.dataset.tingkat === fTingkat.value) &&
                        (!fStatus.value || row.dataset.status === fStatus.value);

                    row.classList.toggle('hidden', !show);
                    if (show) visible++;
                });

                count.textContent = visible;
                empty.classList.toggle('hidden', visible > 0);
            }

            [search, fTingkat, fStatus].forEach(el => el.addEventListener('input', applyFilter));

            // ---------- Isi form edit ----------
            const editForm = document.getElementById('form-edit-siswa');

            document.querySelectorAll('.btn-edit-siswa').forEach(btn => {
                btn.addEventListener('click', () => {
                    const data = JSON.parse(btn.dataset.siswa);

                    editForm.action = `${baseUrl}/${data.siswa_id}`;
                    document.getElementById('edit-siswa-id').textContent = data.siswa_id;

                    Object.entries(data).forEach(([name, value]) => {
                        const field = editForm.querySelector(`[name="${name}"]`);
                        if (field) field.value = value ?? '';
                    });
                });
            });

            // ---------- Konfirmasi hapus ----------
            const deleteForm = document.getElementById('form-delete-siswa');

            document.querySelectorAll('.btn-delete-siswa').forEach(btn => {
                btn.addEventListener('click', () => {
                    deleteForm.action = `${baseUrl}/${btn.dataset.id}`;
                    document.getElementById('delete-siswa-nama').textContent = btn.dataset.nama;
                });
            });
        });
    </script>
@endpush
