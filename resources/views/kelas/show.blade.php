@extends('layout')
@section('title', $kelas->nama_kelas)
@section('content')

    @php
        $control = 'p-2.5 text-sm text-slate-700 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:border-[#142344] focus:ring-2 focus:ring-[#f5a8b7]/40';
        $primary = 'px-4 py-2.5 text-sm font-semibold text-white rounded-lg bg-gradient-to-r from-[#c6353b] to-[#d94e67] shadow-md shadow-[#c6353b]/30 hover:brightness-110 disabled:opacity-50 disabled:cursor-not-allowed';
        $terisi = $anggota->where('pivot.status', 'aktif')->count();
        $payload = array_merge($kelas->only(['nama_kelas', 'tingkat', 'batch', 'guru_id', 'kapasitas', 'status', 'catatan']), [
            'tanggal_mulai' => $kelas->tanggal_mulai?->format('Y-m-d'),
            'tanggal_selesai' => $kelas->tanggal_selesai?->format('Y-m-d'),
        ]);
        $info = [
            'Tingkat' => $kelas->tingkat,
            'Batch' => $kelas->batch ?: '-',
            'Wali kelas' => $kelas->guru?->nama ?? 'Belum ditentukan',
            'Kursi terisi' => $terisi . ' / ' . $kelas->kapasitas,
            'Periode' => ($kelas->tanggal_mulai?->format('d/m/Y') ?? '-') . ' s.d. ' . ($kelas->tanggal_selesai?->format('d/m/Y') ?? '-'),
            'Status' => ucfirst($kelas->status),
        ];
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <nav class="flex text-xs text-slate-500 mb-1" aria-label="Breadcrumb">
                <a href="{{ route('dashboard') }}" class="hover:text-[#c6353b]">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('kelas.index') }}" class="hover:text-[#c6353b]">Kelas & Jadwal</a>
                <span class="mx-2">/</span>
                <span class="text-slate-700 font-medium">{{ $kelas->kelas_id }}</span>
            </nav>
            <h1 class="text-2xl font-extrabold tracking-tight text-[#142344]">{{ $kelas->nama_kelas }}</h1>
        </div>
        <button type="button" data-modal-target="modal-edit-kelas" data-modal-toggle="modal-edit-kelas"
            data-form="#form-modal-edit-kelas" data-action="{{ route('kelas.update', $kelas) }}"
            data-fill="{{ json_encode($payload) }}"
            class="px-5 py-2.5 text-sm font-semibold text-white bg-[#142344] rounded-lg hover:bg-[#1e325c]">Edit kelas</button>
    </div>

    <x-kelas.alert />

    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4 p-5 mb-6 bg-white border border-slate-200 rounded-xl shadow-sm">
        @foreach ($info as $judul => $isi)
            <div>
                <p class="text-xs text-slate-500">{{ $judul }}</p>
                <p class="mt-1 text-sm font-bold text-[#142344]">{{ $isi }}</p>
            </div>
        @endforeach
        @if ($kelas->catatan)
            <p class="col-span-full pt-3 border-t border-slate-100 text-sm text-slate-600">{{ $kelas->catatan }}</p>
        @endif
    </div>

    {{-- ===== ANGGOTA KELAS ===== --}}
    <section data-filter-scope class="mb-6 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="flex flex-col gap-3 p-4 border-b border-slate-200 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-extrabold text-[#142344]">Anggota kelas ({{ $anggota->count() }})</h2>
            <div class="flex flex-col gap-3 sm:flex-row">
                <input type="search" data-filter-search placeholder="Cari nama atau ID" class="{{ $control }}">
                <button type="button" data-modal-target="modal-anggota" data-modal-toggle="modal-anggota"
                    @disabled($terisi >= $kelas->kapasitas) class="{{ $primary }}">
                    {{ $terisi >= $kelas->kapasitas ? 'Kelas penuh' : '+ Tambah siswa' }}
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs font-semibold text-[#142344] bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">ID</th>
                        <th class="px-5 py-3">Siswa</th>
                        <th class="px-5 py-3">Tingkat</th>
                        <th class="px-5 py-3">Tanggal gabung</th>
                        <th class="px-5 py-3">Status di kelas</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($anggota as $s)
                        <tr class="hover:bg-slate-50" data-filter-row data-search="{{ strtolower($s->siswa_id . ' ' . $s->nama) }}">
                            <td class="px-5 py-3 font-semibold text-slate-800">{{ $s->siswa_id }}</td>
                            <td class="px-5 py-3 font-semibold text-[#142344]">{{ $s->nama }}</td>
                            <td class="px-5 py-3">{{ $s->tingkat }}</td>
                            <td class="px-5 py-3">{{ $s->pivot->tanggal_gabung ? \Carbon\Carbon::parse($s->pivot->tanggal_gabung)->format('d/m/Y') : '-' }}</td>
                            <td class="px-5 py-3">
                                <form action="{{ route('kelas.siswa.update', [$kelas, $s]) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="this.form.submit()" aria-label="Status {{ $s->nama }}" class="pe-10 {{ $control }}">
                                        @foreach (['aktif', 'lulus', 'pindah', 'keluar'] as $st)
                                            <option value="{{ $st }}" @selected($s->pivot->status === $st)>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-5 py-3 text-center">
                                <x-kelas.aksi type="hapus" label="Keluarkan dari kelas" data-modal-target="modal-hapus"
                                    data-modal-toggle="modal-hapus" data-form="#form-hapus"
                                    data-action="{{ route('kelas.siswa.destroy', [$kelas, $s]) }}" data-title="Keluarkan siswa?"
                                    data-message="{{ $s->nama }} dikeluarkan dari kelas ini. Data siswa tetap tersimpan." />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p data-filter-empty class="{{ $anggota->isEmpty() ? '' : 'hidden' }} py-12 text-center text-sm text-slate-500">🌸 Belum ada siswa yang ditampilkan.</p>
    </section>

    {{-- ===== JADWAL KELAS ===== --}}
    <section data-filter-scope class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between gap-3 p-4 border-b border-slate-200">
            <h2 class="font-extrabold text-[#142344]">Jadwal kelas</h2>
            <button type="button" data-modal-target="modal-create-jadwal" data-modal-toggle="modal-create-jadwal"
                class="{{ $primary }}">+ Tambah jadwal</button>
        </div>
        <x-jadwal.tabel :jadwals="$jadwals" :show-kelas="false" />
    </section>

    {{-- ===== MODAL ===== --}}
    <x-kelas.modal id="modal-edit-kelas" title="Edit kelas" method="PUT" :action="route('kelas.update', $kelas)" submit="Simpan perubahan">
        <x-kelas.form prefix="edit_kelas" :gurus="$gurus" />
    </x-kelas.modal>

    <x-kelas.modal id="modal-anggota" title="Tambah siswa ke kelas" :action="route('kelas.siswa.store', $kelas)" submit="Tambahkan">
        <p class="mb-3 text-sm text-slate-500">Sisa kursi: <b class="text-[#142344]">{{ max($kelas->kapasitas - $terisi, 0) }}</b></p>
        <div data-filter-scope>
            <input type="search" data-filter-search placeholder="Cari siswa" class="w-full mb-3 {{ $control }}">
            <div class="max-h-64 overflow-y-auto border border-slate-200 rounded-lg divide-y divide-slate-100">
                @foreach ($calonSiswa as $s)
                    <label data-filter-row data-search="{{ strtolower($s->siswa_id . ' ' . $s->nama . ' ' . $s->tingkat) }}"
                        class="flex items-center gap-3 p-3 cursor-pointer hover:bg-slate-50">
                        <input type="checkbox" name="siswa_ids[]" value="{{ $s->siswa_id }}"
                            class="w-4 h-4 rounded border-slate-300 text-[#c6353b] focus:ring-[#f5a8b7]">
                        <span class="flex-1 text-sm font-medium text-[#142344]">{{ $s->nama }}</span>
                        <span class="text-xs text-slate-500">{{ $s->siswa_id }} • {{ $s->tingkat }}</span>
                    </label>
                @endforeach
            </div>
            <p data-filter-empty class="{{ $calonSiswa->isEmpty() ? '' : 'hidden' }} py-4 text-center text-sm text-slate-500">Tidak ada siswa aktif yang bisa ditambahkan.</p>
        </div>
        <label for="tanggal_gabung" class="block mt-4 mb-1.5 text-sm font-medium text-slate-700">Tanggal gabung</label>
        <input type="date" id="tanggal_gabung" name="tanggal_gabung" value="{{ now()->format('Y-m-d') }}" class="w-full {{ $control }}">
    </x-kelas.modal>

    <x-kelas.modal id="modal-create-jadwal" title="Tambah jadwal" :action="route('jadwal.store')" submit="Simpan jadwal">
        <x-jadwal.form prefix="create_jadwal" :kelas-list="$kelasList" :gurus="$gurus" />
    </x-kelas.modal>

    <x-kelas.modal id="modal-edit-jadwal" title="Edit jadwal" method="PUT" submit="Simpan perubahan">
        <x-jadwal.form prefix="edit_jadwal" :kelas-list="$kelasList" :gurus="$gurus" />
    </x-kelas.modal>

    <x-kelas.hapus />
@endsection
