@extends('layout')

@section('title', 'Kelas & Jadwal')

@section('content')

    @php
        $tab = $orang ? 'orang' : (session('tab') ?? (str_contains((string) old('_modal'), 'jadwal') ? 'jadwal' : 'kelas'));

        $totalKelas = $kelasList->count();
        $kelasAktif = $kelasList->where('status', 'aktif')->count();
        $kursiTerisi = $kelasList->sum('siswa_aktif_count');
        $sesiAktif = $jadwals->where('status', 'aktif')->count();

        $statusBadge = [
            'aktif' => ['bg-green-50 text-green-700', 'bg-green-600'],
            'selesai' => ['bg-blue-50 text-blue-700', 'bg-blue-600'],
            'nonaktif' => ['bg-red-50 text-red-700', 'bg-red-600'],
        ];

        $kontrol = 'w-full appearance-none rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-4 pr-10 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10';
        $cari = 'w-full rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-10 pr-4 text-sm text-[#142344] outline-none transition placeholder:text-gray-400 focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10';
        $btnMerah = 'inline-flex items-center justify-center gap-2 rounded-lg bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#a7192c]';

        $tabs = [
            'kelas' => 'Daftar Kelas',
            'minggu' => 'Jadwal Mingguan',
            'jadwal' => 'Kelola Jadwal',
            'orang' => 'Jadwal per Guru',
        ];
    @endphp

    {{-- ===== HEADER ===== --}}
    <x-ui.page-header title="Manajemen Kelas & Jadwal"
        subtitle="Kelola kelas, anggota, dan jadwal belajar mingguan LPK Konoha.">

        <button type="button" data-modal-target="modal-create-jadwal" data-modal-toggle="modal-create-jadwal"
            @disabled($kelasList->isEmpty())
            class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#142344]/20 bg-white px-5 py-2.5 text-sm font-semibold text-[#142344] shadow-sm transition hover:bg-[#EAF0FA] disabled:cursor-not-allowed disabled:opacity-50">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Jadwal
        </button>

        <button type="button" data-modal-target="modal-create-kelas" data-modal-toggle="modal-create-kelas"
            class="{{ $btnMerah }}">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Kelas
        </button>
    </x-ui.page-header>

    {{-- ===== NOTIFIKASI ===== --}}
    <x-kelas.alert />

    {{-- ===== KARTU STATISTIK ===== --}}
    <div class="mb-7 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="Total Kelas" :value="$totalKelas" hint="Kelas terdaftar" tone="navy"
            icon="M4 6h16M4 12h16M4 18h7" />

        <x-ui.stat label="Kelas Aktif" :value="$kelasAktif" hint="Sedang berjalan" tone="green"
            icon="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />

        <x-ui.stat label="Kursi Terisi" :value="$kursiTerisi" hint="Siswa aktif di seluruh kelas" tone="blue"
            icon="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />

        <x-ui.stat label="Sesi Aktif / Minggu" :value="$sesiAktif" hint="Jadwal belajar aktif" tone="red"
            icon="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
    </div>

    {{-- ===== TAB (Flowbite) ===== --}}
    <div class="mb-5 rounded-2xl border border-[#142344]/10 bg-white p-1.5 shadow-sm">
        <ul class="flex flex-wrap gap-1" id="kelas-tabs" role="tablist" data-tabs-toggle="#kelas-tab-content"
            data-tabs-active-classes="bg-[#142344] text-white shadow-sm"
            data-tabs-inactive-classes="text-gray-500 hover:bg-[#EAF0FA] hover:text-[#142344]">
            @foreach($tabs as $key => $text)
                <li role="presentation">
                    <button type="button" role="tab" data-tabs-target="#tab-{{ $key }}" aria-controls="tab-{{ $key }}"
                        aria-selected="{{ $tab === $key ? 'true' : 'false' }}"
                        class="rounded-xl px-4 py-2.5 text-sm font-semibold transition {{ $tab === $key ? 'bg-[#142344] text-white shadow-sm' : 'text-gray-500 hover:bg-[#EAF0FA] hover:text-[#142344]' }}">
                        {{ $text }}
                    </button>
                </li>
            @endforeach
        </ul>
    </div>

    <div id="kelas-tab-content">

        {{-- ================= TAB: DAFTAR KELAS ================= --}}
        <div id="tab-kelas" role="tabpanel" data-filter-scope
            class="{{ $tab === 'kelas' ? '' : 'hidden' }} overflow-hidden rounded-2xl border border-[#142344]/10 bg-white shadow-sm">

            <div class="border-b border-gray-100 p-5">
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-[#142344]">Daftar Kelas</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Cari kelas berdasarkan nama, ID, batch, atau wali kelas, lalu saring menurut tingkat dan status.
                    </p>
                </div>

                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div class="relative w-full md:max-w-md">
                        <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m16 16 4 4" />
                        </svg>
                        <input type="search" data-filter-search placeholder="Cari nama kelas, ID, batch, atau wali"
                            class="{{ $cari }}">
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative">
                            <select data-filter="tingkat" class="{{ $kontrol }}">
                                <option value="">Semua Tingkat</option>
                                @foreach(\App\Models\Kelas::TINGKAT as $t)
                                    <option value="{{ $t }}">{{ $t }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </div>

                        <div class="relative">
                            <select data-filter="status" class="{{ $kontrol }}">
                                <option value="">Semua Status</option>
                                @foreach(\App\Models\Kelas::STATUS as $s)
                                    <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                                @endforeach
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
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Kelas</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Tingkat</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Wali Kelas</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Terisi</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Periode</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Status</th>
                            <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach($kelasList as $k)
                            @php
                                $persen = min(100, round($k->siswa_aktif_count / max($k->kapasitas, 1) * 100));
                                $badge = $statusBadge[$k->status] ?? ['bg-slate-100 text-slate-700', 'bg-slate-500'];
                                $payload = array_merge($k->only(['nama_kelas', 'tingkat', 'batch', 'guru_id', 'kapasitas', 'status', 'catatan']), [
                                    'tanggal_mulai' => $k->tanggal_mulai?->format('Y-m-d'),
                                    'tanggal_selesai' => $k->tanggal_selesai?->format('Y-m-d'),
                                ]);
                            @endphp

                            <tr class="transition duration-150 hover:bg-[#F5A8B7]/10" data-filter-row
                                data-tingkat="{{ $k->tingkat }}" data-status="{{ $k->status }}"
                                data-search="{{ strtolower($k->kelas_id . ' ' . $k->nama_kelas . ' ' . $k->batch . ' ' . $k->guru?->nama) }}">

                                <td class="px-5 py-4 text-gray-500">{{ $loop->iteration }}</td>

                                <td class="px-5 py-4">
                                    <a href="{{ route('kelas.show', $k) }}"
                                        class="font-semibold text-[#142344] transition hover:text-[#C82036]">{{ $k->nama_kelas }}</a>
                                    <p class="text-xs text-gray-400">{{ $k->kelas_id }}{{ $k->batch ? ' • ' . $k->batch : '' }}</p>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-md bg-[#EAF0FA] px-3 py-1 text-xs font-semibold text-[#142344]">{{ $k->tingkat }}</span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $k->guru?->nama ?? 'Belum ditentukan' }}</td>

                                <td class="min-w-40 px-5 py-4">
                                    <p class="mb-1.5 text-xs text-gray-500">
                                        <span class="font-semibold text-[#142344]">{{ $k->siswa_aktif_count }}</span> / {{ $k->kapasitas }} siswa
                                    </p>
                                    <div class="h-1.5 w-full rounded-full bg-slate-200">
                                        <div class="h-1.5 rounded-full {{ $persen >= 100 ? 'bg-[#C82036]' : 'bg-[#142344]' }}"
                                            style="width: {{ $persen }}%"></div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-xs text-gray-500">
                                    {{ $k->tanggal_mulai?->format('d/m/Y') ?? '-' }} s.d. {{ $k->tanggal_selesai?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $badge[0] }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $badge[1] }}"></span>
                                        {{ ucfirst($k->status) }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <div class="flex justify-center gap-2">
                                        <x-kelas.aksi type="detail" label="Detail & anggota" :href="route('kelas.show', $k)" />

                                        <x-kelas.aksi type="edit" label="Edit kelas" data-modal-target="modal-edit-kelas"
                                            data-modal-toggle="modal-edit-kelas" data-form="#form-modal-edit-kelas"
                                            data-action="{{ route('kelas.update', $k) }}"
                                            data-fill="{{ json_encode($payload) }}" />

                                        <x-kelas.aksi type="hapus" label="Hapus kelas" data-modal-target="modal-hapus"
                                            data-modal-toggle="modal-hapus" data-form="#form-hapus"
                                            data-action="{{ route('kelas.destroy', $k) }}" data-title="Hapus kelas ini?"
                                            data-message="{{ $k->nama_kelas }} beserta jadwal dan daftar anggotanya akan dihapus permanen." />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p data-filter-empty class="{{ $kelasList->isEmpty() ? '' : 'hidden' }} px-5 py-10 text-center text-sm text-gray-500">
                Belum ada data kelas. Ubah filter atau tambahkan kelas baru.
            </p>

            <div class="border-t border-gray-100 bg-[#FAFBFD] px-5 py-4">
                <p class="text-xs text-gray-500">
                    Menampilkan <span data-filter-count>{{ $kelasList->count() }}</span> dari {{ $kelasList->count() }} kelas.
                </p>
            </div>
        </div>

        {{-- ================= TAB: JADWAL MINGGUAN ================= --}}
        <div id="tab-minggu" role="tabpanel" data-filter-scope class="{{ $tab === 'minggu' ? '' : 'hidden' }}">
            <div class="overflow-hidden rounded-2xl border border-[#142344]/10 bg-white shadow-sm">

                <div class="flex flex-col gap-4 border-b border-gray-100 p-5 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-[#142344]">Jadwal Mingguan</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Klik sesi untuk mengubah jadwalnya.
                        </p>
                    </div>

                    <div class="relative w-full md:w-72">
                        <select data-filter="kelas" class="{{ $kontrol }}">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $k)
                                <option value="{{ $k->kelas_id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                </div>

                <div class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6">
                    @foreach(\App\Models\Jadwal::HARI as $hari)
                        <div class="overflow-hidden rounded-xl border border-[#142344]/10 bg-white">
                            <div class="flex items-center justify-between bg-[#142344] px-4 py-3 text-sm font-bold text-white">
                                <span>{{ $hari }}</span>
                                <span class="rounded-full bg-white/15 px-2 py-0.5 text-[11px] font-semibold">
                                    {{ $jadwals->where('hari', $hari)->count() }}
                                </span>
                            </div>

                            <div class="space-y-2.5 p-3">
                                @forelse($jadwals->where('hari', $hari) as $j)
                                    <button type="button" data-filter-row data-kelas="{{ $j->kelas_id }}"
                                        data-modal-target="modal-edit-jadwal" data-modal-toggle="modal-edit-jadwal"
                                        data-form="#form-modal-edit-jadwal" data-action="{{ route('jadwal.update', $j) }}"
                                        data-fill="{{ json_encode($j->toForm()) }}"
                                        class="block w-full rounded-lg border-l-4 p-3 text-left transition hover:-translate-y-0.5 hover:shadow-md {{ $j->status === 'aktif' ? 'border-[#C82036] bg-[#FCEDEF]' : 'border-slate-300 bg-slate-100 opacity-70' }}">
                                        <p class="text-xs font-bold text-[#C82036]">{{ $j->rentang_jam }}</p>
                                        <p class="text-sm font-semibold text-[#142344]">{{ $j->kelas?->nama_kelas }}</p>
                                        <p class="text-xs text-gray-600">{{ $j->materi_fokus ?: 'Materi umum' }} • {{ $j->ruangan ?: 'Ruang belum diisi' }}</p>
                                        <p class="text-xs text-gray-500">{{ $j->guru?->nama ?? $j->kelas?->guru?->nama ?? 'Pengajar belum diisi' }}</p>
                                        @if($j->status !== 'aktif')
                                            <p class="mt-1 text-xs font-semibold text-slate-600">{{ ucfirst($j->status) }}</p>
                                        @endif
                                    </button>
                                @empty
                                    <p class="py-4 text-center text-xs text-gray-400">Tidak ada sesi</p>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ================= TAB: KELOLA JADWAL ================= --}}
        <div id="tab-jadwal" role="tabpanel" data-filter-scope
            class="{{ $tab === 'jadwal' ? '' : 'hidden' }} overflow-hidden rounded-2xl border border-[#142344]/10 bg-white shadow-sm">

            <div class="border-b border-gray-100 p-5">
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-[#142344]">Kelola Jadwal</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Cari sesi berdasarkan kelas, pengajar, ruangan, atau materi.
                    </p>
                </div>

                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div class="relative w-full md:max-w-md">
                        <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m16 16 4 4" />
                        </svg>
                        <input type="search" data-filter-search placeholder="Cari kelas, pengajar, ruangan, atau materi"
                            class="{{ $cari }}">
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative">
                            <select data-filter="hari" class="{{ $kontrol }}">
                                <option value="">Semua Hari</option>
                                @foreach(\App\Models\Jadwal::HARI as $h)
                                    <option value="{{ $h }}">{{ $h }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </div>

                        <div class="relative">
                            <select data-filter="status" class="{{ $kontrol }}">
                                <option value="">Semua Status</option>
                                @foreach(\App\Models\Jadwal::STATUS as $s)
                                    <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <x-jadwal.tabel :jadwals="$jadwals" />
        </div>

        {{-- ================= TAB: JADWAL PER GURU ================= --}}
        <div id="tab-orang" role="tabpanel" class="{{ $tab === 'orang' ? '' : 'hidden' }}">

            <form method="GET" action="{{ route('kelas.index') }}"
                class="mb-5 flex flex-col gap-3 rounded-2xl border border-[#142344]/10 bg-white p-5 shadow-sm sm:flex-row sm:items-end">
                <div class="flex-1 sm:max-w-sm">
                    <label for="orang-guru" class="mb-2 block text-sm font-semibold text-[#142344]">Pilih Guru</label>
                    <div class="relative">
                        <select id="orang-guru" name="id" class="{{ $kontrol }}">
                            @foreach($gurus as $g)
                                <option value="{{ $g->guru_id }}" @selected($orang?->guru_id === $g->guru_id)>
                                    {{ $g->nama }} ({{ $g->kelas_keahlian }})
                                </option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                </div>

                <button type="submit" class="{{ $btnMerah }}">Tampilkan Jadwal</button>
            </form>

            @if($orang)
                <div class="mb-5 flex items-center gap-4 rounded-2xl border border-[#142344]/10 bg-white p-5 shadow-sm">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EAF0FA] text-lg font-bold text-[#142344]">
                        {{ strtoupper(mb_substr($orang->nama, 0, 1)) }}
                    </div>

                    <div>
                        <p class="font-bold text-[#142344]">
                            {{ $orang->nama }}
                            <span class="ms-1 rounded-md bg-[#EAF0FA] px-2.5 py-1 text-xs font-semibold text-[#142344]">Guru</span>
                        </p>
                        <p class="mt-1 text-sm text-gray-500">
                            Wali kelas: {{ $kelasOrang->pluck('nama_kelas')->join(', ') ?: 'belum ada' }}
                            • {{ $jadwalOrang->where('status', 'aktif')->count() }} sesi aktif per minggu
                        </p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6">
                    @foreach(\App\Models\Jadwal::HARI as $hari)
                        <div class="overflow-hidden rounded-xl border border-[#142344]/10 bg-white shadow-sm">
                            <div class="flex items-center justify-between bg-[#142344] px-4 py-3 text-sm font-bold text-white">
                                <span>{{ $hari }}</span>
                                <span class="rounded-full bg-white/15 px-2 py-0.5 text-[11px] font-semibold">
                                    {{ $jadwalOrang->where('hari', $hari)->count() }}
                                </span>
                            </div>

                            <div class="space-y-2.5 p-3">
                                @forelse($jadwalOrang->where('hari', $hari) as $j)
                                    <div class="rounded-lg border-l-4 p-3 {{ $j->status === 'aktif' ? 'border-[#C82036] bg-[#FCEDEF]' : 'border-slate-300 bg-slate-100 opacity-70' }}">
                                        <p class="text-xs font-bold text-[#C82036]">{{ $j->rentang_jam }}</p>
                                        <p class="text-sm font-semibold text-[#142344]">{{ $j->kelas?->nama_kelas }}</p>
                                        <p class="text-xs text-gray-600">{{ $j->materi_fokus ?: 'Materi umum' }} • {{ $j->ruangan ?: 'Ruang belum diisi' }}</p>
                                    </div>
                                @empty
                                    <p class="py-4 text-center text-xs text-gray-400">Tidak ada sesi</p>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-[#142344]/10 bg-white px-5 py-12 text-center text-sm text-gray-500 shadow-sm">
                    Pilih guru untuk melihat jadwal mengajarnya.
                </div>
            @endif
        </div>
    </div>

    {{-- ===== INFORMASI ===== --}}
    <x-ui.info title="Informasi Kelas & Jadwal">
        Buka Detail pada sebuah kelas untuk mengelola anggota dan jadwalnya. Pengajar sesi mengikuti wali kelas
        kecuali dipilih secara khusus. Menghapus kelas juga menghapus jadwal dan daftar anggotanya.
    </x-ui.info>

    {{-- ===== MODAL ===== --}}
    <x-kelas.modal id="modal-create-kelas" title="Tambah Kelas" :action="route('kelas.store')" submit="Simpan Kelas">
        <x-kelas.form prefix="create_kelas" :gurus="$gurus" />
    </x-kelas.modal>

    <x-kelas.modal id="modal-edit-kelas" title="Edit Kelas" method="PUT" submit="Simpan Perubahan">
        <x-kelas.form prefix="edit_kelas" :gurus="$gurus" />
    </x-kelas.modal>

    <x-kelas.modal id="modal-create-jadwal" title="Tambah Jadwal" :action="route('jadwal.store')" submit="Simpan Jadwal">
        <x-jadwal.form prefix="create_jadwal" :kelas-list="$kelasList" :gurus="$gurus" />
    </x-kelas.modal>

    <x-kelas.modal id="modal-edit-jadwal" title="Edit Jadwal" method="PUT" submit="Simpan Perubahan">
        <x-jadwal.form prefix="edit_jadwal" :kelas-list="$kelasList" :gurus="$gurus" />
    </x-kelas.modal>

    <x-kelas.hapus />

@endsection
