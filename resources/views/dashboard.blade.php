@extends('layout')
@section('title', 'Dashboard')
@section('content')

    @php
        // ---------- Helper ----------
        $persen = fn($n, $total) => $total > 0 ? round(($n / $total) * 100) : 0;
        $rp = fn($n) => 'Rp' . number_format($n, 0, ',', '.');
        $rpRingkas = fn($n) => $n >= 1000000
            ? 'Rp' . rtrim(rtrim(number_format($n / 1000000, 1, ',', '.'), '0'), ',') . ' jt'
            : 'Rp' . number_format($n, 0, ',', '.');

        // ---------- Gaya (senada dengan Sertifikasi, Nilai, Pembayaran) ----------
        $panel = 'rounded-2xl border border-[#142344]/10 bg-white shadow-sm';
        $panelHead = 'flex items-center justify-between gap-3 border-b border-gray-100 px-5 py-4';
        $panelTitle = 'text-base font-bold text-[#142344]';
        $panelSub = 'mt-0.5 text-xs text-gray-500';
        $panelLink = 'text-xs font-semibold text-[#344b9b] transition hover:text-[#C82036]';
        $thead = 'bg-gray-50 text-xs uppercase text-gray-600';

        // ---------- Ikon (outline 24x24) ----------
        $ikon = [
            'siswa' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
            'guru' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
            'kalender' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
            'jam' => 'M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z',
            'cek' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
            'uang' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z',
            'peringatan' => 'M12 9v4m0 4h.01M10.3 3.8h3.4l7.1 12.3a2 2 0 0 1-1.7 3H4.9a2 2 0 0 1-1.7-3L10.3 3.8z',
            'catatan' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
            'kelas' => 'M4 6h16M4 12h16M4 18h7',
        ];

        // Warna tile ikon
        $tNavy = 'bg-[#EAF0FA] text-[#142344]';
        $tHijau = 'bg-green-50 text-green-700';
        $tBiru = 'bg-blue-50 text-blue-600';
        $tKuning = 'bg-amber-50 text-amber-600';
        $tMerah = 'bg-[#FCEDEF] text-[#C82036]';

        $statusSiswaConfig = [
            'aktif' => ['Aktif', 'bg-emerald-500'],
            'lulus' => ['Lulus', 'bg-blue-500'],
            'cuti' => ['Cuti', 'bg-amber-500'],
            'keluar' => ['Keluar', 'bg-[#c6353b]'],
        ];
        $statusBadge = [
            'aktif' => 'bg-green-50 text-green-700',
            'lulus' => 'bg-blue-50 text-blue-700',
            'cuti' => 'bg-yellow-50 text-yellow-700',
            'keluar' => 'bg-red-50 text-red-700',
        ];
        $tingkatBadge = [
            'N5' => 'bg-[#f5a8b7]/25 text-[#a91b30]',
            'N4' => 'bg-[#142344]/10 text-[#142344]',
            'N3' => 'bg-[#344b9b]/15 text-[#344b9b]',
        ];

        // ---------- Kartu statistik ----------
        // [label, nilai, keterangan, ikon, tile, warna angka, link]
        $stats = [];

        if ($isGuru) {
            $stats = [
                ['Sesi hari ini', $jumlahSesiHariIni, $hariIni, 'kalender', $tMerah, 'text-[#C82036]', null],
                ['Sesi minggu ini', $jumlahSesiMinggu, 'Sesi berstatus aktif', 'jam', $tNavy, 'text-[#142344]', null],
                ['Kelas diampu', $kelasDiampu->count(), 'Kelas aktif', 'kelas', $tBiru, 'text-blue-600', null],
                ['Siswa saya', $siswaSaya, 'Siswa aktif di kelas saya', 'siswa', $tHijau, 'text-green-700', null],
            ];
        } else {
            $direktur = $lihatAkademik && $lihatAdmin;

            $stats[] = ['Siswa aktif', $statusSiswa->get('aktif', 0), 'Dari ' . $totalSiswa . ' siswa terdaftar', 'siswa', $tNavy, 'text-[#142344]', $lihatAkademik ? route('siswa.index') : null];

            if ($direktur || (! $lihatAkademik && ! $lihatAdmin)) {
                $stats[] = ['Guru aktif', $guruAktif, 'Dari ' . $totalGuru . ' guru', 'guru', $tHijau, 'text-green-700', $lihatAkademik ? route('guru.index') : null];
            }

            if ($lihatAkademik) {
                $stats[] = ['Kelas aktif', $kelasAktif->count(), $kursiTerisi . ' dari ' . $kursiTotal . ' kursi terisi', 'kelas', $tBiru, 'text-blue-600', route('kelas.index')];
                $stats[] = ['Sesi hari ini', $agendaHariIni->count(), $hariIni, 'kalender', $tKuning, 'text-amber-600', route('kelas.index')];
                $stats[] = ['Menunggu sertifikat', $jumlahBelumSertifikat, 'Siswa lulus belum bersertifikat', 'cek', $tMerah, 'text-[#C82036]', route('sertifikasi')];
            }

            if ($lihatAdmin) {
                if (! $direktur) {
                    $stats[] = ['Terkumpul', $rpRingkas($terkumpul), 'Dari tagihan ' . $rpRingkas($totalTagihan), 'uang', $tHijau, 'text-green-700', route('pembayaran.index')];
                }
                $stats[] = ['Piutang', $rpRingkas($piutang), $jumlahBelumLunas . ' tagihan belum lunas', 'uang', $tMerah, 'text-[#C82036]', route('pembayaran.index')];
                if (! $direktur) {
                    $stats[] = ['Terlambat bayar', $terlambatBayar, 'Melewati jatuh tempo', 'peringatan', $tKuning, 'text-amber-600', route('pembayaran.index')];
                }
            }

            if (! $lihatAkademik && ! $lihatAdmin) {
                $stats[] = ['Siswa lulus', $statusSiswa->get('lulus', 0), 'Seluruh angkatan', 'cek', $tBiru, 'text-blue-600', null];
            }
        }

        $kolomStat = [
            2 => 'xl:grid-cols-2',
            3 => 'xl:grid-cols-3',
            4 => 'xl:grid-cols-4',
            6 => 'xl:grid-cols-3',
        ][count($stats)] ?? 'xl:grid-cols-3';

        $labelSesi = null;
        if ($isGuru && $sesiBerikutnya) {
            $labelSesi = $selisihHari === 0 ? 'Hari ini' : ($selisihHari === 1 ? 'Besok' : $sesiBerikutnya->hari);
        }

        $subJudul = $isGuru
            ? 'Jadwal mengajar dan perkembangan siswa Anda di LPK Konoha.'
            : 'Ringkasan operasional LPK Konoha berdasarkan data terbaru.';
    @endphp

    {{-- ============ HERO ============ --}}
    @php
        $salamJepang = match ($salam) {
            'Selamat pagi' => 'おはようございます',
            'Selamat malam' => 'こんばんは',
            default => 'こんにちは',
        };
        $tanggalSaja = \Illuminate\Support\Str::after($tanggalHariIni, ', ');

        // Tombol aksi cepat sesuai role
        $aksi = [];
        if ($isGuru) {
            $aksi[] = ['Input nilai & absensi', route('nilai.index'), true];
        } else {
            if ($lihatAkademik) {
                $aksi[] = ['Tambah siswa', route('siswa.index'), true];
                $aksi[] = ['Terbitkan sertifikat', route('sertifikasi'), false];
            }
            if ($lihatAdmin) {
                $aksi[] = ['Catat pembayaran', route('pembayaran.index'), ! $lihatAkademik];
            }
        }

        // Ringkasan singkat berupa chip
        $chip = [];
        if ($isGuru) {
            $chip[] = $jumlahSesiHariIni . ' sesi mengajar hari ini';
            if ($sesiBerikutnya) {
                $chip[] = 'Berikutnya: ' . $sesiBerikutnya->kelas?->nama_kelas . ', ' . substr($sesiBerikutnya->jam_mulai, 0, 5);
            }
        } else {
            if ($lihatAkademik) {
                $chip[] = $agendaHariIni->count() . ' sesi kelas hari ini';
                if ($jumlahBelumSertifikat > 0) {
                    $chip[] = $jumlahBelumSertifikat . ' siswa menunggu sertifikat';
                }
            }
            if ($lihatAdmin && $terlambatBayar > 0) {
                $chip[] = $terlambatBayar . ' tagihan terlambat bayar';
            }
            if (! $lihatAkademik && ! $lihatAdmin) {
                $chip[] = $totalSiswa . ' siswa terdaftar';
            }
        }
    @endphp

    <div class="relative mb-6 overflow-hidden rounded-2xl border-b-4 border-[#C82036] bg-gradient-to-br from-[#142344] via-[#1b2f5e] to-[#344b9b] p-6 text-white shadow-lg shadow-[#142344]/20 sm:p-8">
        {{-- Hiasan --}}
        <div class="pointer-events-none absolute -right-12 -top-16 h-64 w-64 rounded-full bg-[#f5a8b7]/15"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 h-56 w-56 rounded-full bg-[#C82036]/20"></div>
        <div class="pointer-events-none absolute bottom-2 right-1/3 hidden select-none text-7xl opacity-20 lg:block">🌸</div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-[#f5a8b7] ring-1 ring-white/20">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#f5a8b7]"></span>
                    {{ $user->role }}
                </span>

                <p class="mt-4 text-sm font-semibold text-[#f5a8b7]">{{ $salamJepang }}</p>
                <h1 class="mt-1 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">
                    {{ $salam }}, {{ $user->name }}
                </h1>
                <p class="mt-2 text-sm text-slate-200 sm:text-base">{{ $subJudul }}</p>

                @if (count($chip))
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($chip as $teks)
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold ring-1 ring-white/20">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#C82036] ring-2 ring-white/40"></span>
                                {{ $teks }}
                            </span>
                        @endforeach
                    </div>
                @endif

                @if (count($aksi))
                    <div class="mt-5 flex flex-wrap gap-3">
                        @foreach ($aksi as [$teks, $url, $utama])
                            <a href="{{ $url }}"
                                class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold transition focus:outline-none focus:ring-4 {{ $utama ? 'bg-[#C82036] text-white shadow-md shadow-black/20 hover:bg-[#a7192c] focus:ring-[#C82036]/40' : 'bg-white text-[#142344] hover:bg-slate-100 focus:ring-white/30' }}">
                                {{ $teks }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Jam & tanggal --}}
            <div class="w-full shrink-0 rounded-2xl bg-white/10 px-8 py-5 text-center ring-1 ring-white/20 backdrop-blur-sm lg:w-64">
                <p class="text-sm font-semibold text-[#f5a8b7]">{{ $hariIni }}</p>
                <p class="mt-1 text-5xl font-extrabold tabular-nums tracking-tight"><span id="jam-live">--.--</span></p>
                <p class="mt-1 text-xs text-slate-300">WIB</p>
                <div class="mx-auto my-3 h-px w-16 bg-white/20"></div>
                <p class="text-sm font-medium text-slate-100">{{ $tanggalSaja }}</p>
            </div>
        </div>
    </div>

    {{-- ============ KARTU STATISTIK ============ --}}
    <div class="mb-6 grid grid-cols-1 gap-5 sm:grid-cols-2 {{ $kolomStat }}">
        @foreach ($stats as [$label, $nilai, $ket, $icon, $tile, $warnaAngka, $href])
            @php $tag = $href ? 'a' : 'div'; @endphp
            <{{ $tag }} @if ($href) href="{{ $href }}" @endif
                class="group rounded-2xl border border-[#142344]/10 bg-white p-5 shadow-sm transition {{ $href ? 'hover:-translate-y-1 hover:shadow-lg' : '' }}">
                <div class="flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
                        <h2 class="mt-1.5 text-3xl font-bold {{ $warnaAngka }}">{{ $nilai }}</h2>
                        <p class="mt-1 truncate text-xs text-gray-400">{{ $ket }}</p>
                    </div>
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $tile }} transition group-hover:scale-110">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon[$icon] }}" />
                        </svg>
                    </div>
                </div>
            </{{ $tag }}>
        @endforeach
    </div>

    {{-- ===================================================================== --}}
    {{-- TAMPILAN GURU                                                        --}}
    {{-- ===================================================================== --}}
    @if ($isGuru)

        @if (! $guruProfil)
            <div id="alert-guru" class="mb-6 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800" role="alert">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon['peringatan'] }}" />
                </svg>
                <div class="flex-1">
                    <p class="font-semibold">Akun Anda belum terhubung ke data guru.</p>
                    <p class="mt-0.5">Minta bagian akademik mengisi ID karyawan
                        <span class="font-semibold">{{ $user->employee_id ?? '-' }}</span>
                        pada data guru Anda agar jadwal mengajar tampil di sini.</p>
                </div>
                <button type="button" data-dismiss-target="#alert-guru" aria-label="Tutup"
                    class="text-amber-600 hover:text-amber-800">&times;</button>
            </div>
        @else
            {{-- Sesi berikutnya --}}
            @if ($sesiBerikutnya)
                <div class="mb-6 flex flex-col gap-4 rounded-2xl bg-gradient-to-r from-[#142344] to-[#344b9b] p-5 text-white shadow-sm sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white/10">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon['jam'] }}" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-[#f5a8b7]">Sesi berikutnya &bull; {{ $labelSesi }}</p>
                            <p class="truncate text-lg font-bold">{{ $sesiBerikutnya->kelas?->nama_kelas }}</p>
                            <p class="text-sm text-slate-200">
                                {{ $sesiBerikutnya->materi_fokus ?: 'Materi umum' }} &bull; {{ $sesiBerikutnya->ruangan ?: 'Ruang belum diisi' }}
                                &bull; {{ $sesiBerikutnya->kelas?->siswa_aktif_count ?? 0 }} siswa
                            </p>
                        </div>
                    </div>
                    <div class="rounded-xl bg-white/10 px-5 py-2.5 text-center">
                        <p class="text-xs text-slate-300">Pukul</p>
                        <p class="text-lg font-bold">{{ $sesiBerikutnya->rentang_jam }}</p>
                    </div>
                </div>
            @endif

            {{-- Jadwal mengajar --}}
            @php $sesiHariIni = $jadwalMingguan->get($hariIni, collect()); @endphp
            <div class="mb-6 {{ $panel }}">
                <div class="{{ $panelHead }} flex-wrap">
                    <div>
                        <h2 class="{{ $panelTitle }}">Jadwal mengajar saya</h2>
                        <p class="{{ $panelSub }}">{{ $guruProfil->nama }} &bull; diambil langsung dari data Kelas & Jadwal.</p>
                    </div>

                    <ul id="jadwal-tabs" class="flex flex-wrap gap-1 rounded-xl bg-slate-100 p-1 text-sm font-semibold" role="tablist"
                        data-tabs-toggle="#jadwal-tab-content"
                        data-tabs-active-classes="bg-[#142344] text-white shadow-sm"
                        data-tabs-inactive-classes="text-slate-600 hover:bg-white">
                        <li role="presentation">
                            <button type="button" role="tab" id="tab-btn-minggu" data-tabs-target="#tab-minggu" aria-controls="tab-minggu"
                                aria-selected="true" class="rounded-lg px-4 py-1.5 transition">Seminggu</button>
                        </li>
                        <li role="presentation">
                            <button type="button" role="tab" id="tab-btn-hariini" data-tabs-target="#tab-hariini" aria-controls="tab-hariini"
                                aria-selected="false" class="rounded-lg px-4 py-1.5 transition">
                                Hari ini
                                <span class="ms-1 rounded-full bg-[#C82036] px-1.5 py-0.5 text-[10px] font-bold text-white">{{ $sesiHariIni->count() }}</span>
                            </button>
                        </li>
                    </ul>
                </div>

                <div id="jadwal-tab-content" class="p-5">

                    {{-- TAB SEMINGGU --}}
                    <div id="tab-minggu" role="tabpanel">
                        @if ($jadwalMingguan->sum(fn($s) => $s->count()) === 0)
                            <div class="py-12 text-center">
                                <div class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-full bg-[#f5a8b7]/25 text-2xl">🌸</div>
                                <p class="font-semibold text-[#142344]">Belum ada jadwal mengajar</p>
                                <p class="mt-1 text-sm text-gray-500">Jadwal diatur oleh bagian akademik dan akan tampil otomatis di sini.</p>
                            </div>
                        @else
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6">
                                @foreach ($jadwalMingguan as $hari => $sesiHari)
                                    @php $kolomHariIni = $hari === $hariIni; @endphp
                                    <div class="overflow-hidden rounded-xl border bg-white {{ $kolomHariIni ? 'border-[#C82036]/40 ring-2 ring-[#C82036]/15' : 'border-gray-200' }}">
                                        <div class="flex items-center justify-between px-3 py-2 text-sm font-bold text-white {{ $kolomHariIni ? 'bg-[#C82036]' : 'bg-[#142344]' }}">
                                            <span>{{ $hari }}</span>
                                            @if ($kolomHariIni)
                                                <span class="rounded-full bg-white/20 px-2 py-0.5 text-[11px] font-semibold">Hari ini</span>
                                            @else
                                                <span class="text-xs font-medium text-white/60">{{ $sesiHari->count() }} sesi</span>
                                            @endif
                                        </div>
                                        <div class="space-y-2 p-2.5">
                                            @forelse ($sesiHari as $j)
                                                <div @if ($kolomHariIni && $j->status === 'aktif') data-sesi data-mulai="{{ substr($j->jam_mulai, 0, 5) }}" data-selesai="{{ substr($j->jam_selesai, 0, 5) }}" @endif
                                                    class="rounded-lg border-l-4 p-2.5 transition {{ $j->status === 'aktif' ? 'border-[#C82036] bg-[#f5a8b7]/15' : 'border-slate-300 bg-slate-100 opacity-70' }}">
                                                    <div class="flex items-center justify-between gap-2">
                                                        <p class="text-xs font-bold text-[#C82036]">{{ $j->rentang_jam }}</p>
                                                        <span data-live class="hidden rounded-full bg-[#C82036] px-1.5 py-0.5 text-[10px] font-bold text-white">Berlangsung</span>
                                                    </div>
                                                    <p class="text-sm font-semibold leading-snug text-[#142344]">{{ $j->kelas?->nama_kelas }}</p>
                                                    <p class="text-xs text-slate-600">{{ $j->materi_fokus ?: 'Materi umum' }} &bull; {{ $j->ruangan ?: 'Ruang belum diisi' }}</p>
                                                    <p class="text-xs text-slate-500">
                                                        {{ $j->kelas?->siswa_aktif_count ?? 0 }} siswa
                                                        @if ($j->status !== 'aktif')
                                                            <span class="font-semibold text-slate-600">&bull; {{ ucfirst($j->status) }}</span>
                                                        @endif
                                                    </p>
                                                </div>
                                            @empty
                                                <p class="py-4 text-center text-xs text-gray-400">Tidak ada sesi</p>
                                            @endforelse
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- TAB HARI INI --}}
                    <div id="tab-hariini" role="tabpanel" class="hidden">
                        @if ($sesiHariIni->isEmpty())
                            <div class="py-12 text-center">
                                <div class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-full bg-[#f5a8b7]/25 text-2xl">🌸</div>
                                <p class="font-semibold text-[#142344]">Tidak ada sesi mengajar hari ini</p>
                                <p class="mt-1 text-sm text-gray-500">Selamat beristirahat, sampai jumpa di sesi berikutnya.</p>
                            </div>
                        @else
                            <ol class="relative ms-3 border-s border-gray-200">
                                @foreach ($sesiHariIni as $j)
                                    <li class="mb-5 ms-6 last:mb-0 transition" @if ($j->status === 'aktif') data-sesi data-mulai="{{ substr($j->jam_mulai, 0, 5) }}" data-selesai="{{ substr($j->jam_selesai, 0, 5) }}" @endif>
                                        <span class="absolute -start-3 flex h-6 w-6 items-center justify-center rounded-full bg-[#f5a8b7]/40 ring-4 ring-white">
                                            <span class="h-2 w-2 rounded-full bg-[#C82036]"></span>
                                        </span>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <time class="text-sm font-bold text-[#C82036]">{{ $j->rentang_jam }}</time>
                                            <span data-live class="hidden rounded-full bg-[#C82036] px-2 py-0.5 text-[10px] font-bold text-white">Berlangsung</span>
                                            @if ($j->status !== 'aktif')
                                                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-600">{{ ucfirst($j->status) }}</span>
                                            @endif
                                        </div>
                                        <h3 class="text-base font-bold text-[#142344]">{{ $j->kelas?->nama_kelas }}</h3>
                                        <p class="text-sm text-gray-500">
                                            {{ $j->materi_fokus ?: 'Materi umum' }} &bull; {{ $j->ruangan ?: 'Ruang belum diisi' }}
                                            &bull; {{ $j->kelas?->siswa_aktif_count ?? 0 }} siswa
                                        </p>
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Kelas diampu & perkembangan siswa --}}
            <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
                <div class="{{ $panel }} xl:col-span-2">
                    <div class="{{ $panelHead }}">
                        <div>
                            <h2 class="{{ $panelTitle }}">Kelas yang saya ampu</h2>
                            <p class="{{ $panelSub }}">Wali kelas atau pengajar sesi.</p>
                        </div>
                        <span class="rounded-full bg-[#F5A8B7]/20 px-3 py-1 text-xs font-semibold text-[#C82036]">{{ $kelasDiampu->count() }} kelas</span>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse ($kelasDiampu as $k)
                            @php $isi = $persen($k->siswa_aktif_count, $k->kapasitas); @endphp
                            <div class="flex items-center gap-4 px-5 py-3.5">
                                <span class="rounded-md px-2.5 py-1 text-xs font-bold {{ $tingkatBadge[$k->tingkat] ?? 'bg-slate-100 text-slate-700' }}">{{ $k->tingkat }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-[#142344]">{{ $k->nama_kelas }}</p>
                                    <p class="text-xs text-gray-500">{{ $k->kelas_id }}{{ $k->batch ? ' • ' . $k->batch : '' }}</p>
                                </div>
                                <div class="w-36 shrink-0">
                                    <p class="mb-1 text-right text-xs text-gray-500">{{ $k->siswa_aktif_count }} / {{ $k->kapasitas }} siswa</p>
                                    <div class="h-2 w-full rounded-full bg-gray-200">
                                        <div class="h-2 rounded-full {{ $isi >= 100 ? 'bg-[#C82036]' : 'bg-[#142344]' }}" style="width: {{ min(100, $isi) }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="py-12 text-center text-sm text-gray-500">🌸 Belum ada kelas aktif yang Anda ampu.</p>
                        @endforelse
                    </div>
                </div>

                <div class="{{ $panel }}">
                    <div class="{{ $panelHead }}">
                        <div>
                            <h2 class="{{ $panelTitle }}">Perkembangan siswa saya</h2>
                            <p class="{{ $panelSub }}">Dari nilai & absensi kelas Anda.</p>
                        </div>
                    </div>
                    <div class="space-y-4 p-5">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Rata-rata nilai</span>
                            <span class="font-bold text-[#142344]">{{ $rataNilaiSaya ?? '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Nilai remedial</span>
                            <span class="rounded-full px-3 py-0.5 text-xs font-semibold {{ $remedialSaya > 0 ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }}">{{ $remedialSaya }}</span>
                        </div>
                        <div>
                            <div class="mb-1.5 flex items-center justify-between text-sm">
                                <span class="text-gray-600">Kehadiran bulan ini</span>
                                <span class="font-bold text-green-700">{{ $kehadiranSaya !== null ? $kehadiranSaya . '%' : '-' }}</span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-gray-200">
                                <div class="h-2 rounded-full bg-green-600" style="width: {{ $kehadiranSaya ?? 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 p-4">
                        <a href="{{ route('nilai.index') }}"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-[#C82036]/20 transition hover:bg-[#a7192c]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon['catatan'] }}" />
                            </svg>
                            Input nilai & absensi
                        </a>
                    </div>
                </div>
            </div>
        @endif

    {{-- ===================================================================== --}}
    {{-- TAMPILAN STAF                                                         --}}
    {{-- ===================================================================== --}}
    @else
        @php
            $maxPendaftar = max(1, $grafikPendaftaran->max('total'));
            $totalPendaftar = $grafikPendaftaran->sum('total');
            $spanPendaftaran = ($lihatAkademik || $lihatAdmin) ? '' : 'xl:col-span-2';
        @endphp

        <div class="mb-6 grid grid-flow-dense grid-cols-1 gap-5 xl:grid-cols-3">

            {{-- Agenda hari ini (timeline) --}}
            @if ($lihatAkademik)
                <div class="{{ $panel }} xl:col-span-2">
                    <div class="{{ $panelHead }}">
                        <div>
                            <h2 class="{{ $panelTitle }}">Agenda hari ini</h2>
                            <p class="{{ $panelSub }}">{{ $hariIni }} &bull; {{ $agendaHariIni->count() }} sesi aktif</p>
                        </div>
                        <a href="{{ route('kelas.index') }}" class="{{ $panelLink }}">Kelas & jadwal</a>
                    </div>
                    <div class="max-h-80 overflow-y-auto p-5">
                        @if ($agendaHariIni->isEmpty())
                            <div class="py-10 text-center">
                                <div class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-full bg-[#f5a8b7]/25 text-2xl">🌸</div>
                                <p class="font-semibold text-[#142344]">Tidak ada sesi hari ini</p>
                                <p class="mt-1 text-sm text-gray-500">Jadwal baru dapat ditambahkan dari halaman Kelas & Jadwal.</p>
                            </div>
                        @else
                            <ol class="relative ms-3 border-s border-gray-200">
                                @foreach ($agendaHariIni as $j)
                                    <li class="mb-5 ms-6 last:mb-0 transition" data-sesi data-mulai="{{ substr($j->jam_mulai, 0, 5) }}" data-selesai="{{ substr($j->jam_selesai, 0, 5) }}">
                                        <span class="absolute -start-3 flex h-6 w-6 items-center justify-center rounded-full bg-[#f5a8b7]/40 ring-4 ring-white">
                                            <span class="h-2 w-2 rounded-full bg-[#C82036]"></span>
                                        </span>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <time class="text-sm font-bold text-[#C82036]">{{ $j->rentang_jam }}</time>
                                            <span data-live class="hidden rounded-full bg-[#C82036] px-2 py-0.5 text-[10px] font-bold text-white">Berlangsung</span>
                                        </div>
                                        <h3 class="text-sm font-bold text-[#142344]">{{ $j->kelas?->nama_kelas }}</h3>
                                        <p class="text-xs text-gray-500">
                                            {{ $j->guru?->nama ?? ($j->kelas?->guru?->nama ?? 'Pengajar belum diisi') }}
                                            &bull; {{ $j->materi_fokus ?: 'Materi umum' }} &bull; {{ $j->ruangan ?: 'Ruang belum diisi' }}
                                        </p>
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Status siswa --}}
            <div class="{{ $panel }}">
                <div class="{{ $panelHead }}">
                    <div>
                        <h2 class="{{ $panelTitle }}">Status siswa</h2>
                        <p class="{{ $panelSub }}">{{ $totalSiswa }} siswa terdaftar</p>
                    </div>
                    @if ($lihatAkademik)
                        <a href="{{ route('siswa.index') }}" class="{{ $panelLink }}">Kelola</a>
                    @endif
                </div>
                <div class="p-5">
                    <div class="flex h-3 w-full overflow-hidden rounded-full bg-gray-200">
                        @foreach ($statusSiswaConfig as $key => [$label, $warna])
                            @if ($statusSiswa->get($key, 0) > 0)
                                <div class="{{ $warna }}" style="width: {{ $persen($statusSiswa->get($key, 0), $totalSiswa) }}%"
                                    title="{{ $label }}: {{ $statusSiswa->get($key, 0) }}"></div>
                            @endif
                        @endforeach
                    </div>

                    <ul class="mt-4 space-y-2.5">
                        @foreach ($statusSiswaConfig as $key => [$label, $warna])
                            <li class="flex items-center justify-between text-sm">
                                <span class="flex items-center gap-2.5 text-gray-600">
                                    <span class="h-2.5 w-2.5 rounded-full {{ $warna }}"></span>{{ $label }}
                                </span>
                                <span class="font-semibold text-gray-800">
                                    {{ $statusSiswa->get($key, 0) }}
                                    <span class="ms-1 text-xs font-medium text-gray-400">{{ $persen($statusSiswa->get($key, 0), $totalSiswa) }}%</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-5 grid grid-cols-3 gap-2 border-t border-gray-100 pt-4">
                        @foreach (['N5', 'N4', 'N3'] as $t)
                            <div class="rounded-xl px-3 py-2.5 text-center {{ $tingkatBadge[$t] }}">
                                <p class="text-xl font-bold leading-none">{{ $tingkatSiswa->get($t, 0) }}</p>
                                <p class="mt-1 text-xs font-semibold">{{ $t }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Pendaftaran siswa --}}
            <div class="{{ $panel }} {{ $spanPendaftaran }}">
                <div class="{{ $panelHead }}">
                    <div>
                        <h2 class="{{ $panelTitle }}">Pendaftaran siswa</h2>
                        <p class="{{ $panelSub }}">6 bulan terakhir</p>
                    </div>
                    <span class="rounded-full bg-[#F5A8B7]/20 px-3 py-1 text-xs font-semibold text-[#C82036]">{{ $totalPendaftar }} siswa baru</span>
                </div>
                <div class="p-5">
                    <div class="flex h-40 items-stretch gap-2 border-b border-gray-200 pb-0">
                        @foreach ($grafikPendaftaran as $item)
                            @php $tinggi = $item['total'] > 0 ? max(8, round(($item['total'] / $maxPendaftar) * 100)) : 3; @endphp
                            <div class="flex flex-1 items-end">
                                <div data-tooltip-target="tt-bar-{{ $loop->index }}" data-tooltip-placement="top"
                                    class="w-full rounded-t-lg transition hover:opacity-80 {{ $item['total'] === 0 ? 'bg-gray-200' : ($loop->last ? 'bg-gradient-to-t from-[#C82036] to-[#d94e67]' : 'bg-gradient-to-t from-[#142344] to-[#344b9b]') }}"
                                    style="height: {{ $tinggi }}%"></div>
                                <div id="tt-bar-{{ $loop->index }}" role="tooltip"
                                    class="tooltip invisible absolute z-10 inline-block rounded-lg bg-[#142344] px-3 py-2 text-xs font-medium text-white opacity-0 shadow-sm transition-opacity duration-300">
                                    {{ $item['total'] }} siswa baru
                                    <div class="tooltip-arrow" data-popper-arrow></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-2 flex gap-2">
                        @foreach ($grafikPendaftaran as $item)
                            <div class="flex-1 text-center leading-tight">
                                <p class="text-xs text-gray-500">{{ $item['label'] }}</p>
                                <p class="text-sm font-bold text-[#142344]">{{ $item['total'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            @if ($lihatAkademik)
                {{-- Keterisian kelas --}}
                <div class="{{ $panel }}">
                    <div class="{{ $panelHead }}">
                        <div>
                            <h2 class="{{ $panelTitle }}">Keterisian kelas</h2>
                            <p class="{{ $panelSub }}">Kelas aktif paling penuh</p>
                        </div>
                        <a href="{{ route('kelas.index') }}" class="{{ $panelLink }}">Lihat semua</a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse ($kelasTerisi as $k)
                            @php $isi = $persen($k->siswa_aktif_count, $k->kapasitas); @endphp
                            <a href="{{ route('kelas.show', $k) }}" class="block px-5 py-3 transition hover:bg-gray-50">
                                <div class="mb-1.5 flex items-center justify-between gap-2">
                                    <p class="truncate text-sm font-semibold text-[#142344]">{{ $k->nama_kelas }}</p>
                                    <p class="shrink-0 text-xs font-medium text-gray-500">{{ $k->siswa_aktif_count }}/{{ $k->kapasitas }}</p>
                                </div>
                                <div class="h-2 w-full rounded-full bg-gray-200">
                                    <div class="h-2 rounded-full {{ $isi >= 100 ? 'bg-[#C82036]' : 'bg-[#142344]' }}" style="width: {{ min(100, $isi) }}%"></div>
                                </div>
                                <p class="mt-1 truncate text-xs text-gray-400">{{ $k->guru?->nama ?? 'Wali kelas belum ditentukan' }}</p>
                            </a>
                        @empty
                            <p class="py-12 text-center text-sm text-gray-500">🌸 Belum ada kelas aktif.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Perlu sertifikat --}}
                <div class="{{ $panel }}">
                    <div class="{{ $panelHead }}">
                        <div>
                            <h2 class="{{ $panelTitle }}">Perlu sertifikat</h2>
                            <p class="{{ $panelSub }}">Siswa lulus yang belum bersertifikat</p>
                        </div>
                        @if ($jumlahBelumSertifikat > 0)
                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">{{ $jumlahBelumSertifikat }}</span>
                        @endif
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse ($belumSertifikat as $s)
                            <div class="flex items-center justify-between gap-3 px-5 py-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#f5a8b7]/30 text-sm font-bold text-[#a91b30]">
                                        {{ strtoupper(mb_substr($s->nama, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-[#142344]">{{ $s->nama }}</p>
                                        <p class="text-xs text-gray-500">ID {{ $s->siswa_id }} &bull; {{ $s->tingkat }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('sertifikasi') }}"
                                    class="shrink-0 rounded-lg bg-[#142344] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#C82036]">Terbitkan</a>
                            </div>
                        @empty
                            <div class="py-12 text-center">
                                <div class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-full bg-green-50 text-green-700">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <p class="font-semibold text-[#142344]">Semua sudah beres</p>
                                <p class="mt-1 text-sm text-gray-500">Tidak ada siswa lulus yang menunggu.</p>
                            </div>
                        @endforelse
                    </div>
                    @if ($jumlahBelumSertifikat > $belumSertifikat->count())
                        <div class="border-t border-gray-100 bg-[#FAFBFD] px-5 py-3 text-center">
                            <a href="{{ route('sertifikasi') }}" class="{{ $panelLink }}">
                                Lihat {{ $jumlahBelumSertifikat - $belumSertifikat->count() }} siswa lainnya
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            @if ($lihatAdmin)
                {{-- Tagihan jatuh tempo --}}
                <div class="{{ $panel }} {{ $lihatAkademik ? 'xl:col-span-2' : 'xl:col-span-3' }}">
                    <div class="{{ $panelHead }}">
                        <div>
                            <h2 class="{{ $panelTitle }}">Tagihan jatuh tempo</h2>
                            <p class="{{ $panelSub }}">5 tagihan belum lunas dengan jatuh tempo terdekat</p>
                        </div>
                        <a href="{{ route('pembayaran.index') }}" class="{{ $panelLink }}">Pembayaran</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="{{ $thead }}">
                                <tr>
                                    <th class="whitespace-nowrap px-5 py-3">Siswa</th>
                                    <th class="whitespace-nowrap px-5 py-3">Tagihan</th>
                                    <th class="whitespace-nowrap px-5 py-3">Sisa</th>
                                    <th class="whitespace-nowrap px-5 py-3">Jatuh tempo</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($jatuhTempo as $p)
                                    @php
                                        $sisa = max(0, $p->jumlah_tagihan - $p->jumlah_bayar);
                                        $tempo = \Carbon\Carbon::parse($p->tanggal_jatuh_tempo);
                                        $terlambat = $tempo->copy()->endOfDay()->isPast();
                                    @endphp
                                    <tr class="transition hover:bg-gray-50">
                                        <td class="px-5 py-3 font-semibold text-[#142344]">{{ $p->siswa?->nama ?? 'Siswa #' . $p->siswa_id }}</td>
                                        <td class="px-5 py-3">
                                            {{ \App\Models\Pembayaran::JENIS[$p->jenis_pembayaran] ?? ucfirst($p->jenis_pembayaran) }}{{ $p->periode ? ' • ' . $p->periode : '' }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3 font-semibold text-gray-800">{{ $rp($sisa) }}</td>
                                        <td class="whitespace-nowrap px-5 py-3">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $terlambat ? 'bg-red-50 text-red-700' : 'bg-yellow-50 text-yellow-700' }}">
                                                {{ $terlambat ? 'Terlambat • ' : '' }}{{ $tempo->format('d M Y') }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-12 text-center text-sm text-gray-500">🌸 Tidak ada tagihan yang belum lunas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Ringkasan pembayaran --}}
                <div class="{{ $panel }}">
                    @php $persenBayar = $persen($terkumpul, $totalTagihan); @endphp
                    <div class="{{ $panelHead }}">
                        <div>
                            <h2 class="{{ $panelTitle }}">Ringkasan pembayaran</h2>
                            <p class="{{ $panelSub }}">Seluruh tagihan siswa</p>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="mb-1.5 flex items-center justify-between text-sm">
                            <span class="text-gray-600">Terkumpul</span>
                            <span class="font-bold text-green-700">{{ $persenBayar }}%</span>
                        </div>
                        <div class="h-2.5 w-full rounded-full bg-gray-200">
                            <div class="h-2.5 rounded-full bg-green-600" style="width: {{ $persenBayar }}%"></div>
                        </div>
                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex items-center justify-between"><dt class="text-gray-600">Total tagihan</dt><dd class="font-bold text-[#142344]">{{ $rp($totalTagihan) }}</dd></div>
                            <div class="flex items-center justify-between"><dt class="text-gray-600">Terkumpul</dt><dd class="font-bold text-green-700">{{ $rp($terkumpul) }}</dd></div>
                            <div class="flex items-center justify-between"><dt class="text-gray-600">Piutang</dt><dd class="font-bold text-[#C82036]">{{ $rp($piutang) }}</dd></div>
                            <div class="flex items-center justify-between border-t border-gray-100 pt-3"><dt class="text-gray-600">Terlambat bayar</dt><dd><span class="rounded-full bg-red-50 px-3 py-0.5 text-xs font-semibold text-red-700">{{ $terlambatBayar }}</span></dd></div>
                        </dl>
                    </div>
                </div>
            @endif

            {{-- Aktivitas terbaru (tab) --}}
            <div class="{{ $panel }} overflow-hidden xl:col-span-3">
                <div class="border-b border-gray-100 px-5">
                    <ul id="dash-tabs" class="-mb-px flex flex-wrap text-sm font-semibold" role="tablist"
                        data-tabs-toggle="#dash-tab-content" data-tabs-active-classes="text-[#C82036] border-[#C82036]"
                        data-tabs-inactive-classes="text-gray-500 border-transparent hover:text-[#142344]">
                        <li role="presentation">
                            <button type="button" role="tab" data-tabs-target="#dash-tab-siswa" aria-controls="dash-tab-siswa"
                                aria-selected="true" class="border-b-2 px-4 py-4">Siswa terbaru</button>
                        </li>
                        @if ($lihatAkademik)
                            <li role="presentation">
                                <button type="button" role="tab" data-tabs-target="#dash-tab-sertifikat" aria-controls="dash-tab-sertifikat"
                                    aria-selected="false" class="border-b-2 px-4 py-4">Sertifikat terbaru</button>
                            </li>
                        @endif
                    </ul>
                </div>

                <div id="dash-tab-content">
                    <div id="dash-tab-siswa" role="tabpanel" class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="{{ $thead }}">
                                <tr>
                                    <th class="whitespace-nowrap px-5 py-3">Siswa</th>
                                    <th class="whitespace-nowrap px-5 py-3">Tingkat</th>
                                    <th class="whitespace-nowrap px-5 py-3">Batch</th>
                                    <th class="whitespace-nowrap px-5 py-3">Tanggal daftar</th>
                                    <th class="whitespace-nowrap px-5 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($siswaTerbaru as $s)
                                    <tr class="transition hover:bg-[#F5A8B7]/10">
                                        <td class="px-5 py-3">
                                            <div class="flex items-center gap-3">
                                                <div class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#142344] text-sm font-bold text-white">
                                                    {{ strtoupper(mb_substr($s->nama, 0, 1)) }}
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="truncate font-semibold text-[#142344]">{{ $s->nama }}</p>
                                                    <p class="text-xs text-gray-500">ID {{ $s->siswa_id }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3">
                                            <span class="rounded-md px-2.5 py-1 text-xs font-bold {{ $tingkatBadge[$s->tingkat] ?? 'bg-slate-100 text-slate-700' }}">{{ $s->tingkat }}</span>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3">{{ $s->batch ?: '-' }}</td>
                                        <td class="whitespace-nowrap px-5 py-3">{{ $s->tanggal_daftar?->format('d M Y') ?? '-' }}</td>
                                        <td class="px-5 py-3">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusBadge[$s->status] ?? 'bg-gray-100 text-gray-700' }}">{{ ucfirst($s->status) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-12 text-center text-sm text-gray-500">🌸 Belum ada data siswa.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($lihatAkademik)
                        <div id="dash-tab-sertifikat" role="tabpanel" class="hidden overflow-x-auto">
                            <table class="w-full text-left text-sm text-gray-600">
                                <thead class="{{ $thead }}">
                                    <tr>
                                        <th class="whitespace-nowrap px-5 py-3">Nomor sertifikat</th>
                                        <th class="whitespace-nowrap px-5 py-3">Nama siswa</th>
                                        <th class="whitespace-nowrap px-5 py-3">Tingkat</th>
                                        <th class="whitespace-nowrap px-5 py-3">Tanggal terbit</th>
                                        <th class="whitespace-nowrap px-5 py-3 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse ($sertifikatTerbaru as $sertifikat)
                                        <tr class="transition hover:bg-gray-50">
                                            <td class="whitespace-nowrap px-5 py-3 font-semibold text-[#142344]">{{ $sertifikat->nomor_sertifikat }}</td>
                                            <td class="whitespace-nowrap px-5 py-3 font-medium text-gray-800">{{ $sertifikat->nama }}</td>
                                            <td class="px-5 py-3">
                                                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">{{ $sertifikat->tingkat }}</span>
                                            </td>
                                            <td class="whitespace-nowrap px-5 py-3">{{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('d-m-Y') }}</td>
                                            <td class="px-5 py-3">
                                                <div class="flex items-center justify-center gap-2">
                                                    <a href="{{ route('sertifikasi.detail', $sertifikat->id_sertifikat) }}"
                                                        class="rounded-lg bg-[#142344] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#20365f]">Detail</a>
                                                    <a href="{{ route('sertifikasi.cetak', $sertifikat->id_sertifikat) }}" target="_blank"
                                                        class="rounded-lg bg-[#C82036] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#a7192c]">Cetak</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="py-12 text-center text-sm text-gray-500">🌸 Belum ada sertifikat yang diterbitkan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

@endsection

@push('script')
    <script>
        // Jam WIB & penanda sesi "Berlangsung" (memakai atribut data-sesi / data-mulai / data-selesai)
        document.addEventListener('DOMContentLoaded', () => {
            const jam = document.getElementById('jam-live');
            const fmt = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                hourCycle: 'h23',
            });

            function perbarui() {
                const sekarang = fmt.format(new Date()); // "HH:MM"
                if (jam) jam.textContent = sekarang.replace(':', '.');

                document.querySelectorAll('[data-sesi]').forEach(el => {
                    const berlangsung = sekarang >= el.dataset.mulai && sekarang < el.dataset.selesai;
                    const selesai = sekarang >= el.dataset.selesai;

                    el.querySelectorAll('[data-live]').forEach(b => b.classList.toggle('hidden', !berlangsung));
                    el.classList.toggle('opacity-60', selesai);
                });
            }

            perbarui();
            setInterval(perbarui, 30000);
        });
    </script>
@endpush
