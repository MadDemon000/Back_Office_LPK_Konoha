@extends('layout')
@section('title', 'Dashboard')
@section('content')

    @php
        // ---------- Helper & konfigurasi tampilan ----------
        $persen = fn($n, $total) => $total > 0 ? round(($n / $total) * 100) : 0;

        $statusSiswaConfig = [
            'aktif' => ['Aktif', 'bg-emerald-500'],
            'lulus' => ['Lulus', 'bg-blue-500'],
            'cuti' => ['Cuti', 'bg-amber-500'],
            'keluar' => ['Keluar', 'bg-[#c6353b]'],
        ];

        $statusBadge = [
            'aktif' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'lulus' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
            'cuti' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'keluar' => 'bg-red-50 text-[#c6353b] ring-red-600/20',
        ];

        $tingkatBadge = [
            'N5' => 'bg-[#f5a8b7]/25 text-[#a91b30]',
            'N4' => 'bg-[#142344]/10 text-[#142344]',
            'N3' => 'bg-[#344b9b]/15 text-[#344b9b]',
        ];

        $tingkatBar = [
            'N5' => 'bg-[#f5a8b7]',
            'N4' => 'bg-[#142344]',
            'N3' => 'bg-[#344b9b]',
        ];

        $kelasBar = [
            'N5' => 'bg-[#f5a8b7]',
            'N4' => 'bg-[#142344]',
            'N3' => 'bg-[#344b9b]',
            
        ];

        $maxPendaftar = max(1, $grafikPendaftaran->max('total'));
        $totalPendaftar = $grafikPendaftaran->sum('total');

        $guruAktif = $statusGuru->get('aktif', 0);
        $siswaAktif = $statusSiswa->get('aktif', 0);
        $siswaLulus = $statusSiswa->get('lulus', 0);

        $namaUser = $user->name ?? 'Admin';
        $jabatanUser = $user->role ?? 'Staf LPK Konoha';
    @endphp

    {{-- ============ BANNER SAMBUTAN ============ --}}
    <div
        class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#142344] via-[#1e325c] to-[#344b9b] p-6 sm:p-8 mb-6 text-white shadow-lg shadow-[#142344]/20">
        <div class="absolute -right-12 -top-12 h-52 w-52 rounded-full bg-[#f5a8b7]/20"></div>
        <div class="absolute right-24 -bottom-16 h-44 w-44 rounded-full bg-[#c6353b]/25"></div>
        <div class="absolute right-6 bottom-3 text-6xl opacity-30 select-none hidden sm:block">🌸</div>

        <div class="relative flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-xl">
                <p class="text-sm font-semibold text-[#f5a8b7]">{{ $tanggalHariIni }}</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight">
                    {{ $salam }}, {{ $namaUser }}
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-200">
                    Ringkasan data siswa, guru, dan sertifikasi LPK Konoha.
                    Anda masuk sebagai <span class="font-semibold text-white">{{ $jabatanUser }}</span>.
                </p>

                @if ($jumlahPerluSertifikat > 0)
                    <a href="{{ route('sertifikasi') }}"
                        class="mt-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white ring-1 ring-white/25 hover:bg-white/20 transition-colors">
                        <span class="h-2 w-2 rounded-full bg-[#f5a8b7]"></span>
                        {{ $jumlahPerluSertifikat }} siswa lulus menunggu sertifikat
                    </a>
                @endif
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('siswa.index') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white rounded-lg bg-gradient-to-r from-[#c6353b] to-[#d94e67] shadow-md shadow-black/20 hover:brightness-110 focus:ring-4 focus:ring-[#c6353b]/30">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                    </svg>
                    Tambah siswa
                </a>
                <a href="{{ route('sertifikasi') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-[#142344] bg-white rounded-lg hover:bg-slate-100 focus:ring-4 focus:ring-white/30">
                    Terbitkan sertifikat
                </a>
            </div>
        </div>
    </div>

    {{-- ============ KARTU STATISTIK ============ --}}
    <div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total siswa --}}
        <a href="{{ route('siswa.index') }}"
            class="group relative overflow-hidden bg-white border border-slate-200 rounded-xl p-5 shadow-sm transition hover:border-[#142344]/30 hover:shadow-md">
            <span class="absolute left-0 top-0 h-full w-1 bg-[#142344]"></span>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-500">Total siswa</p>
                    <p class="mt-1 text-3xl font-extrabold text-[#142344]">{{ $totalSiswa }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $siswaAktif }} siswa aktif</p>
                </div>
                <div
                    class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#142344]/10 text-[#142344] transition group-hover:bg-[#142344] group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
        </a>

        {{-- Total guru --}}
        <a href="{{ route('guru.index') }}"
            class="group relative overflow-hidden bg-white border border-slate-200 rounded-xl p-5 shadow-sm transition hover:border-emerald-500/40 hover:shadow-md">
            <span class="absolute left-0 top-0 h-full w-1 bg-emerald-500"></span>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-500">Total guru</p>
                    <p class="mt-1 text-3xl font-extrabold text-emerald-600">{{ $totalGuru }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $guruAktif }} guru aktif mengajar</p>
                </div>
                <div
                    class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-500 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
        </a>

        {{-- Sertifikat diterbitkan --}}
        <a href="{{ route('sertifikasi') }}"
            class="group relative overflow-hidden bg-white border border-slate-200 rounded-xl p-5 shadow-sm transition hover:border-blue-500/40 hover:shadow-md">
            <span class="absolute left-0 top-0 h-full w-1 bg-blue-500"></span>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-500">Sertifikat diterbitkan</p>
                    <p class="mt-1 text-3xl font-extrabold text-blue-600">{{ $totalSertifikat }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $sertifikatBulanIni }} diterbitkan bulan ini</p>
                </div>
                <div
                    class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-500 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                </div>
            </div>
        </a>

        {{-- Menunggu sertifikat --}}
        <a href="{{ route('sertifikasi') }}"
            class="group relative overflow-hidden bg-white border border-slate-200 rounded-xl p-5 shadow-sm transition hover:border-[#c6353b]/40 hover:shadow-md">
            <span class="absolute left-0 top-0 h-full w-1 bg-[#c6353b]"></span>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-500">Menunggu sertifikat</p>
                    <p class="mt-1 text-3xl font-extrabold text-[#c6353b]">{{ $jumlahPerluSertifikat }}</p>
                    <p class="mt-1 text-xs text-slate-500">Siswa lulus belum bersertifikat</p>
                </div>
                <div
                    class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-red-50 text-[#c6353b] transition group-hover:bg-[#c6353b] group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01" />
                    </svg>
                </div>
            </div>
        </a>
    </div>

    {{-- ============ GRAFIK PENDAFTARAN & STATUS SISWA ============ --}}
    <div class="grid grid-cols-1 gap-4 mb-6 lg:grid-cols-3">

        {{-- Pendaftaran 6 bulan terakhir --}}
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl shadow-sm">
            <div class="flex items-start justify-between gap-3 p-5 border-b border-slate-200">
                <div>
                    <h2 class="text-base font-extrabold text-[#142344]">Pendaftaran siswa</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Jumlah siswa baru per bulan dalam 6 bulan terakhir.</p>
                </div>
                <span class="shrink-0 rounded-full bg-[#f5a8b7]/25 px-3 py-1 text-xs font-bold text-[#a91b30]">
                    {{ $totalPendaftar }} siswa baru
                </span>
            </div>

            <div class="p-5">
                <div class="flex h-52 items-stretch gap-3 sm:gap-5">
                    @foreach ($grafikPendaftaran as $item)
                        @php
                            $tinggi = $item['total'] > 0 ? max(6, round(($item['total'] / $maxPendaftar) * 100)) : 3;
                            $terakhir = $loop->last;
                        @endphp
                        <div class="flex flex-1 flex-col items-center gap-2" title="{{ $item['total'] }} siswa">
                            <div class="flex w-full flex-1 items-end">
                                <div class="w-full rounded-t-lg transition-all {{ $item['total'] === 0 ? 'bg-slate-200' : ($terakhir ? 'bg-gradient-to-t from-[#c6353b] to-[#d94e67]' : 'bg-gradient-to-t from-[#142344] to-[#344b9b]') }}"
                                    style="height: {{ $tinggi }}%"></div>
                            </div>
                            <div class="text-center leading-tight">
                                <p class="text-xs font-medium text-slate-500">{{ $item['label'] }}</p>
                                <p class="text-sm font-extrabold text-[#142344]">{{ $item['total'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Status siswa --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm">
            <div class="p-5 border-b border-slate-200">
                <h2 class="text-base font-extrabold text-[#142344]">Status siswa</h2>
                <p class="text-xs text-slate-500 mt-0.5">Komposisi seluruh siswa terdaftar.</p>
            </div>

            <div class="p-5">
                <div class="flex items-end justify-between">
                    <p class="text-4xl font-extrabold text-[#142344]">{{ $totalSiswa }}</p>
                    <p class="text-xs text-slate-500 pb-1.5">siswa terdaftar</p>
                </div>

                {{-- Bar bertumpuk --}}
                <div class="mt-4 flex h-3 w-full overflow-hidden rounded-full bg-slate-100">
                    @foreach ($statusSiswaConfig as $key => [$label, $warna])
                        @if ($statusSiswa->get($key, 0) > 0)
                            <div class="{{ $warna }}" style="width: {{ $persen($statusSiswa->get($key, 0), $totalSiswa) }}%"
                                title="{{ $label }}: {{ $statusSiswa->get($key, 0) }}"></div>
                        @endif
                    @endforeach
                </div>

                <ul class="mt-5 space-y-3">
                    @foreach ($statusSiswaConfig as $key => [$label, $warna])
                        <li class="flex items-center justify-between text-sm">
                            <span class="flex items-center gap-2.5 text-slate-600">
                                <span class="h-2.5 w-2.5 rounded-full {{ $warna }}"></span>
                                {{ $label }}
                            </span>
                            <span class="font-semibold text-slate-800">
                                {{ $statusSiswa->get($key, 0) }}
                                <span
                                    class="ms-1 text-xs font-medium text-slate-400">{{ $persen($statusSiswa->get($key, 0), $totalSiswa) }}%</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- ============ SEBARAN TINGKAT, KELAS GURU, RINGKASAN ============ --}}
    <div class="grid grid-cols-1 gap-4 mb-6 lg:grid-cols-3">

        {{-- Siswa per tingkat --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm">
            <div class="p-5 border-b border-slate-200">
                <h2 class="text-base font-extrabold text-[#142344]">Siswa per tingkat</h2>
                <p class="text-xs text-slate-500 mt-0.5">Sebaran siswa berdasarkan level JLPT.</p>
            </div>
            <div class="p-5 space-y-4">
                @foreach (['N5', 'N4', 'N3'] as $tingkat)
                    @php $jumlah = $tingkatSiswa->get($tingkat, 0); @endphp
                    <div>
                        <div class="mb-1.5 flex items-center justify-between text-sm">
                            <span
                                class="px-2.5 py-0.5 rounded-md text-xs font-bold {{ $tingkatBadge[$tingkat] }}">{{ $tingkat }}</span>
                            <span class="font-semibold text-slate-800">{{ $jumlah }} <span
                                    class="text-xs font-medium text-slate-400">siswa</span></span>
                        </div>
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full {{ $tingkatBar[$tingkat] }}"
                                style="width: {{ $persen($jumlah, $totalSiswa) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Guru per kelas keahlian --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm">
            <div class="p-5 border-b border-slate-200">
                <h2 class="text-base font-extrabold text-[#142344]">Guru per kelas keahlian</h2>
                <p class="text-xs text-slate-500 mt-0.5">Jumlah pengajar di setiap bidang.</p>
            </div>
            <div class="p-5 space-y-4">
                @foreach (array_keys($kelasBar) as $kelas)
                    @php $jumlah = $kelasGuru->get($kelas, 0); @endphp
                    <div>
                        <div class="mb-1.5 flex items-center justify-between text-sm">
                            <span class="font-medium text-slate-700">{{ $kelas }}</span>
                            <span class="font-semibold text-slate-800">{{ $jumlah }} <span
                                    class="text-xs font-medium text-slate-400">guru</span></span>
                        </div>
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full {{ $kelasBar[$kelas] }}"
                                style="width: {{ $persen($jumlah, $totalGuru) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Ringkasan lembaga --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm">
            <div class="p-5 border-b border-slate-200">
                <h2 class="text-base font-extrabold text-[#142344]">Ringkasan lembaga</h2>
                <p class="text-xs text-slate-500 mt-0.5">Gambaran singkat operasional LPK.</p>
            </div>
            <dl class="divide-y divide-slate-100 text-sm">
                <div class="flex items-center justify-between px-5 py-3.5">
                    <dt class="text-slate-600">Karyawan</dt>
                    <dd class="font-bold text-[#142344]">{{ $totalKaryawan }}</dd>
                </div>
                <div class="flex items-center justify-between px-5 py-3.5">
                    <dt class="text-slate-600">Batch tercatat</dt>
                    <dd class="font-bold text-[#142344]">{{ $totalBatch }}</dd>
                </div>
                <div class="flex items-center justify-between px-5 py-3.5">
                    <dt class="text-slate-600">Siswa lulus</dt>
                    <dd class="font-bold text-blue-600">{{ $siswaLulus }}</dd>
                </div>
                <div class="flex items-center justify-between px-5 py-3.5">
                    <dt class="text-slate-600">Guru cuti</dt>
                    <dd class="font-bold text-amber-600">{{ $statusGuru->get('cuti', 0) }}</dd>
                </div>
                <div class="flex items-center justify-between px-5 py-3.5">
                    <dt class="text-slate-600">Guru nonaktif</dt>
                    <dd class="font-bold text-[#c6353b]">{{ $statusGuru->get('nonaktif', 0) }}</dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- ============ SISWA TERBARU & PERLU SERTIFIKAT ============ --}}
    <div class="grid grid-cols-1 gap-4 mb-6 lg:grid-cols-3">

        {{-- Siswa terbaru --}}
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center justify-between gap-3 p-5 border-b border-slate-200">
                <div>
                    <h2 class="text-base font-extrabold text-[#142344]">Siswa terbaru</h2>
                    <p class="text-xs text-slate-500 mt-0.5">5 siswa yang terakhir ditambahkan.</p>
                </div>
                <a href="{{ route('siswa.index') }}"
                    class="text-xs font-semibold text-[#344b9b] hover:text-[#c6353b] transition-colors">Lihat semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-xs font-semibold text-[#142344] bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th scope="col" class="px-5 py-3">Siswa</th>
                            <th scope="col" class="px-5 py-3">Tingkat</th>
                            <th scope="col" class="px-5 py-3">Batch</th>
                            <th scope="col" class="px-5 py-3">Tanggal daftar</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($siswaTerbaru as $s)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-9 h-9 shrink-0 rounded-full bg-[#142344] text-white grid place-items-center text-sm font-bold">
                                            {{ strtoupper(mb_substr($s->nama, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-[#142344] truncate">{{ $s->nama }}</p>
                                            <p class="text-xs text-slate-500">ID {{ $s->siswa_id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span
                                        class="px-2.5 py-1 rounded-md text-xs font-bold {{ $tingkatBadge[$s->tingkat] ?? 'bg-slate-100 text-slate-700' }}">{{ $s->tingkat }}</span>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">{{ $s->batch ?: '-' }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    {{ $s->tanggal_daftar ? $s->tanggal_daftar->format('d M Y') : '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span
                                        class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold ring-1 ring-inset {{ $statusBadge[$s->status] ?? 'bg-slate-50 text-slate-700 ring-slate-300' }}">{{ ucfirst($s->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center">
                                    <div
                                        class="mx-auto mb-3 w-12 h-12 rounded-full bg-[#f5a8b7]/25 grid place-items-center text-2xl">
                                        🌸</div>
                                    <p class="font-semibold text-[#142344]">Belum ada data siswa</p>
                                    <p class="text-sm text-slate-500 mt-1">Tambahkan siswa pertama dari halaman Siswa.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Perlu tindakan: lulus tapi belum bersertifikat --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center justify-between gap-3 p-5 border-b border-slate-200">
                <div>
                    <h2 class="text-base font-extrabold text-[#142344]">Perlu sertifikat</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Siswa lulus yang belum menerima sertifikat.</p>
                </div>
                @if ($jumlahPerluSertifikat > 0)
                    <span class="shrink-0 rounded-full bg-red-50 px-2.5 py-1 text-xs font-bold text-[#c6353b]">
                        {{ $jumlahPerluSertifikat }}
                    </span>
                @endif
            </div>

            @forelse ($perluSertifikat as $s)
                <div class="flex items-center justify-between gap-3 px-5 py-3.5 border-b border-slate-100 last:border-b-0">
                    <div class="flex min-w-0 items-center gap-3">
                        <div
                            class="w-9 h-9 shrink-0 rounded-full bg-[#f5a8b7]/30 text-[#a91b30] grid place-items-center text-sm font-bold">
                            {{ strtoupper(mb_substr($s->nama, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-[#142344] truncate">{{ $s->nama }}</p>
                            <p class="text-xs text-slate-500">ID {{ $s->siswa_id }} &bull; {{ $s->tingkat }}</p>
                        </div>
                    </div>
                    <a href="{{ route('sertifikasi') }}"
                        class="shrink-0 rounded-lg bg-[#142344] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#c6353b]">
                        Terbitkan
                    </a>
                </div>
            @empty
                <div class="py-12 px-5 text-center">
                    <div class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-full bg-emerald-50 text-emerald-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <p class="font-semibold text-[#142344]">Semua sudah beres</p>
                    <p class="text-sm text-slate-500 mt-1">Tidak ada siswa lulus yang menunggu sertifikat.</p>
                </div>
            @endforelse

            @if ($jumlahPerluSertifikat > $perluSertifikat->count())
                <div class="border-t border-slate-200 bg-slate-50 px-5 py-3 text-center">
                    <a href="{{ route('sertifikasi') }}"
                        class="text-xs font-semibold text-[#344b9b] hover:text-[#c6353b] transition-colors">
                        Lihat {{ $jumlahPerluSertifikat - $perluSertifikat->count() }} siswa lainnya
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- ============ SERTIFIKAT TERBARU & AKSES CEPAT ============ --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

        {{-- Sertifikat terbaru --}}
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center justify-between gap-3 p-5 border-b border-slate-200">
                <div>
                    <h2 class="text-base font-extrabold text-[#142344]">Sertifikat terbaru</h2>
                    <p class="text-xs text-slate-500 mt-0.5">5 sertifikat yang terakhir diterbitkan.</p>
                </div>
                <a href="{{ route('sertifikasi') }}"
                    class="text-xs font-semibold text-[#344b9b] hover:text-[#c6353b] transition-colors">Lihat semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-xs font-semibold text-[#142344] bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th scope="col" class="px-5 py-3">Nomor sertifikat</th>
                            <th scope="col" class="px-5 py-3">Nama siswa</th>
                            <th scope="col" class="px-5 py-3">Tingkat</th>
                            <th scope="col" class="px-5 py-3">Tanggal terbit</th>
                            <th scope="col" class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($sertifikatTerbaru as $sertifikat)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-5 py-3.5 font-semibold text-[#142344] whitespace-nowrap">
                                    {{ $sertifikat->nomor_sertifikat }}</td>
                                <td class="px-5 py-3.5 font-medium text-slate-800 whitespace-nowrap">
                                    {{ $sertifikat->nama }}</td>
                                <td class="px-5 py-3.5">
                                    <span
                                        class="px-2.5 py-1 rounded-md text-xs font-bold {{ $tingkatBadge[$sertifikat->tingkat] ?? 'bg-slate-100 text-slate-700' }}">{{ $sertifikat->tingkat }}</span>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('d M Y') }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('sertifikasi.detail', $sertifikat->id_sertifikat) }}"
                                            class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-[#142344] transition hover:bg-[#142344] hover:text-white">
                                            Detail
                                        </a>
                                        <a href="{{ route('sertifikasi.cetak', $sertifikat->id_sertifikat) }}"
                                            target="_blank"
                                            class="rounded-lg bg-[#142344] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#c6353b]">
                                            Cetak
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center">
                                    <div
                                        class="mx-auto mb-3 w-12 h-12 rounded-full bg-[#f5a8b7]/25 grid place-items-center text-2xl">
                                        🌸</div>
                                    <p class="font-semibold text-[#142344]">Belum ada sertifikat</p>
                                    <p class="text-sm text-slate-500 mt-1">Sertifikat yang diterbitkan akan tampil di sini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Akses cepat --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm">
            <div class="p-5 border-b border-slate-200">
                <h2 class="text-base font-extrabold text-[#142344]">Akses cepat</h2>
                <p class="text-xs text-slate-500 mt-0.5">Menuju halaman yang sering dipakai.</p>
            </div>

            <div class="p-3 space-y-1.5">
                <a href="{{ route('siswa.index') }}"
                    class="group flex items-center gap-3 rounded-lg p-3 transition hover:bg-slate-50">
                    <span
                        class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#142344]/10 text-[#142344] transition group-hover:bg-[#142344] group-hover:text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-[#142344]">Kelola siswa</span>
                        <span class="block text-xs text-slate-500">Tambah, ubah, dan hapus data siswa</span>
                    </span>
                </a>

                <a href="{{ route('guru.index') }}"
                    class="group flex items-center gap-3 rounded-lg p-3 transition hover:bg-slate-50">
                    <span
                        class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-500 group-hover:text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-[#142344]">Kelola guru</span>
                        <span class="block text-xs text-slate-500">Atur data dan status pengajar</span>
                    </span>
                </a>

                <a href="{{ route('sertifikasi') }}"
                    class="group flex items-center gap-3 rounded-lg p-3 transition hover:bg-slate-50">
                    <span
                        class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-red-50 text-[#c6353b] transition group-hover:bg-[#c6353b] group-hover:text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-[#142344]">Terbitkan sertifikat</span>
                        <span class="block text-xs text-slate-500">Cetak sertifikat siswa yang lulus</span>
                    </span>
                </a>
            </div>
        </div>
    </div>

@endsection