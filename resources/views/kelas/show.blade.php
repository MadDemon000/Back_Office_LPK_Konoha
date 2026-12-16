@extends('layout')

@section('title', $kelas->nama_kelas)

@section('content')

    @php
        $kontrol = 'w-full appearance-none rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-4 pr-10 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10';
        $cari = 'w-full rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-10 pr-4 text-sm text-[#142344] outline-none transition placeholder:text-gray-400 focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10';
        $btnMerah = 'inline-flex items-center justify-center gap-2 rounded-lg bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#a7192c] disabled:cursor-not-allowed disabled:opacity-50';

        $terisi = $anggota->where('pivot.status', 'aktif')->count();

        $payload = array_merge($kelas->only(['nama_kelas', 'tingkat', 'batch', 'guru_id', 'kapasitas', 'status', 'catatan']), [
            'tanggal_mulai' => $kelas->tanggal_mulai?->format('Y-m-d'),
            'tanggal_selesai' => $kelas->tanggal_selesai?->format('Y-m-d'),
        ]);

        $info = [
            'Tingkat' => $kelas->tingkat,
            'Batch' => $kelas->batch ?: '-',
            'Wali Kelas' => $kelas->guru?->nama ?? 'Belum ditentukan',
            'Kursi Terisi' => $terisi . ' / ' . $kelas->kapasitas,
            'Periode' => ($kelas->tanggal_mulai?->format('d/m/Y') ?? '-') . ' s.d. ' . ($kelas->tanggal_selesai?->format('d/m/Y') ?? '-'),
            'Status' => ucfirst($kelas->status),
        ];
    @endphp

    {{-- ===== HEADER ===== --}}
    <x-ui.page-header :title="$kelas->nama_kelas" :subtitle="$kelas->kelas_id . ' • Detail kelas, anggota, dan jadwal belajar.'">
        <a href="{{ route('kelas.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#142344]/20 bg-white px-5 py-2.5 text-sm font-semibold text-[#142344] shadow-sm transition hover:bg-[#EAF0FA]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>

        <button type="button" data-modal-target="modal-edit-kelas" data-modal-toggle="modal-edit-kelas"
            data-form="#form-modal-edit-kelas" data-action="{{ route('kelas.update', $kelas) }}"
            data-fill="{{ json_encode($payload) }}" class="{{ $btnMerah }}">
            Edit Kelas
        </button>
    </x-ui.page-header>

    {{-- ===== NOTIFIKASI ===== --}}
    <x-kelas.alert />

    {{-- ===== RINGKASAN KELAS ===== --}}
    <div class="mb-7 overflow-hidden rounded-2xl border border-[#142344]/10 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-5 py-4">
            <h2 class="text-lg font-bold text-[#142344]">Informasi Kelas</h2>
        </div>

        <div class="grid grid-cols-2 gap-5 p-5 lg:grid-cols-6">
            @foreach($info as $judul => $isi)
                <div>
                    <p class="text-xs font-medium text-gray-500">{{ $judul }}</p>
                    <p class="mt-1 text-sm font-bold text-[#142344]">{{ $isi }}</p>
                </div>
            @endforeach

            @if($kelas->catatan)
                <p class="col-span-full border-t border-gray-100 pt-4 text-sm text-gray-600">{{ $kelas->catatan }}</p>
            @endif
        </div>
    </div>

    {{-- ===== ANGGOTA KELAS ===== --}}
    <section data-filter-scope class="mb-7 overflow-hidden rounded-2xl border border-[#142344]/10 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-gray-100 p-5 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#142344]">Anggota Kelas</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $anggota->count() }} siswa terdaftar di kelas ini.</p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative w-full sm:w-72">
                    <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m16 16 4 4" />
                    </svg>
                    <input type="search" data-filter-search placeholder="Cari nama atau ID" class="{{ $cari }}">
                </div>

                <button type="button" data-modal-target="modal-anggota" data-modal-toggle="modal-anggota"
                    @disabled($terisi >= $kelas->kapasitas) class="{{ $btnMerah }}">
                    {{ $terisi >= $kelas->kapasitas ? 'Kelas Penuh' : 'Tambah Siswa' }}
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#142344] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">No</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">ID Siswa</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Nama Siswa</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Tingkat</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Tanggal Gabung</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Status di Kelas</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach($anggota as $s)
                        <tr class="transition duration-150 hover:bg-[#F5A8B7]/10" data-filter-row
                            data-search="{{ strtolower($s->siswa_id . ' ' . $s->nama) }}">

                            <td class="px-5 py-4 text-gray-500">{{ $loop->iteration }}</td>
                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">{{ $s->siswa_id }}</td>
                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">{{ $s->nama }}</td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-md bg-[#EAF0FA] px-3 py-1 text-xs font-semibold text-[#142344]">{{ $s->tingkat }}</span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-gray-500">
                                {{ $s->pivot->tanggal_gabung ? \Carbon\Carbon::parse($s->pivot->tanggal_gabung)->format('d/m/Y') : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <form action="{{ route('kelas.siswa.update', [$kelas, $s]) }}" method="POST" class="relative w-36">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="this.form.submit()" aria-label="Status {{ $s->nama }}"
                                        class="w-full appearance-none rounded-lg border border-[#142344]/15 bg-[#F8FAFC] py-2 pl-3 pr-9 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">
                                        @foreach(['aktif', 'lulus', 'pindah', 'keluar'] as $st)
                                            <option value="{{ $st }}" @selected($s->pivot->status === $st)>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                    <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                    </svg>
                                </form>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <x-kelas.aksi type="hapus" text="Keluarkan" label="Keluarkan dari kelas"
                                    data-modal-target="modal-hapus" data-modal-toggle="modal-hapus"
                                    data-form="#form-hapus"
                                    data-action="{{ route('kelas.siswa.destroy', [$kelas, $s]) }}"
                                    data-title="Keluarkan siswa?"
                                    data-message="{{ $s->nama }} dikeluarkan dari kelas ini. Data siswa tetap tersimpan." />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p data-filter-empty class="{{ $anggota->isEmpty() ? '' : 'hidden' }} px-5 py-10 text-center text-sm text-gray-500">
            Belum ada siswa yang ditampilkan.
        </p>
    </section>

    {{-- ===== JADWAL KELAS ===== --}}
    <section data-filter-scope class="overflow-hidden rounded-2xl border border-[#142344]/10 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-gray-100 p-5 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#142344]">Jadwal Kelas</h2>
                <p class="mt-1 text-sm text-gray-500">Sesi belajar mingguan untuk kelas ini.</p>
            </div>

            <button type="button" data-modal-target="modal-create-jadwal" data-modal-toggle="modal-create-jadwal"
                class="{{ $btnMerah }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Jadwal
            </button>
        </div>

        <x-jadwal.tabel :jadwals="$jadwals" :show-kelas="false" />
    </section>

    {{-- ===== MODAL ===== --}}
    <x-kelas.modal id="modal-edit-kelas" title="Edit Kelas" method="PUT" :action="route('kelas.update', $kelas)"
        submit="Simpan Perubahan">
        <x-kelas.form prefix="edit_kelas" :gurus="$gurus" />
    </x-kelas.modal>

    <x-kelas.modal id="modal-anggota" title="Tambah Siswa ke Kelas" :action="route('kelas.siswa.store', $kelas)"
        submit="Tambahkan">
        <p class="mb-3 text-sm text-gray-500">
            Sisa kursi: <b class="text-[#142344]">{{ max($kelas->kapasitas - $terisi, 0) }}</b>
        </p>

        <div data-filter-scope>
            <input type="search" data-filter-search placeholder="Cari siswa" class="mb-3 {{ $cari }}">

            <div class="max-h-64 divide-y divide-gray-100 overflow-y-auto rounded-xl border border-[#142344]/10">
                @foreach($calonSiswa as $s)
                    <label data-filter-row data-search="{{ strtolower($s->siswa_id . ' ' . $s->nama . ' ' . $s->tingkat) }}"
                        class="flex cursor-pointer items-center gap-3 p-3 transition hover:bg-[#F5A8B7]/10">
                        <input type="checkbox" name="siswa_ids[]" value="{{ $s->siswa_id }}"
                            class="h-4 w-4 rounded border-slate-300 text-[#C82036] focus:ring-[#C82036]/30">
                        <span class="flex-1 text-sm font-semibold text-[#142344]">{{ $s->nama }}</span>
                        <span class="text-xs text-gray-500">{{ $s->siswa_id }} • {{ $s->tingkat }}</span>
                    </label>
                @endforeach
            </div>

            <p data-filter-empty class="{{ $calonSiswa->isEmpty() ? '' : 'hidden' }} py-4 text-center text-sm text-gray-500">
                Tidak ada siswa aktif yang bisa ditambahkan.
            </p>
        </div>

        <div class="mt-4">
            <label for="tanggal_gabung" class="mb-2 block text-sm font-semibold text-[#142344]">Tanggal Gabung</label>
            <input type="date" id="tanggal_gabung" name="tanggal_gabung" value="{{ now()->format('Y-m-d') }}"
                class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">
        </div>
    </x-kelas.modal>

    <x-kelas.modal id="modal-create-jadwal" title="Tambah Jadwal" :action="route('jadwal.store')" submit="Simpan Jadwal">
        <x-jadwal.form prefix="create_jadwal" :kelas-list="$kelasList" :gurus="$gurus" />
    </x-kelas.modal>

    <x-kelas.modal id="modal-edit-jadwal" title="Edit Jadwal" method="PUT" submit="Simpan Perubahan">
        <x-jadwal.form prefix="edit_jadwal" :kelas-list="$kelasList" :gurus="$gurus" />
    </x-kelas.modal>

    <x-kelas.hapus />

@endsection
