<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\KelasSiswa;
use App\Models\Nilai;
use App\Models\Pembayaran;
use App\Models\Sertifikasi;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private const NAMA_HARI = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public function dashboard()
    {
        $user = Auth::user();
        $sekarang = now('Asia/Jakarta')->locale('id');
        $hariIni = self::NAMA_HARI[$sekarang->dayOfWeekIso];

        // ---------- Hak akses tampilan (selaras dengan middleware CheckRole) ----------
        $role = $this->normalisasiRole($user->role ?? '');
        $isGuru = $role === 'guru';
        $lihatAkademik = in_array($role, ['direktur', 'akademik'], true);
        $lihatAdmin = in_array($role, ['direktur', 'admin'], true);
        $lihatSiswa = ! $isGuru;

        $salam = match (true) {
            $sekarang->hour < 11 => 'Selamat pagi',
            $sekarang->hour < 15 => 'Selamat siang',
            $sekarang->hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        $data = [
            'salam' => $salam,
            'tanggalHariIni' => $sekarang->translatedFormat('l, d F Y'),
            'hariIni' => $hariIni,
            'user' => $user,
            'isGuru' => $isGuru,
            'lihatAkademik' => $lihatAkademik,
            'lihatAdmin' => $lihatAdmin,
            'lihatSiswa' => $lihatSiswa,
        ];

        if ($isGuru) {
            $data += $this->dataGuru($user, $sekarang, $hariIni);
        }

        if ($lihatSiswa) {
            $data += $this->dataSiswa($sekarang);
        }

        if ($lihatAkademik) {
            $data += $this->dataAkademik($hariIni);
        }

        if ($lihatAdmin) {
            $data += $this->dataPembayaran($sekarang);
        }

        return view('dashboard', $data);
    }

    // =====================================================================
    // GURU: jadwal mengajar sendiri dalam seminggu
    // =====================================================================
    private function dataGuru($user, $sekarang, string $hariIni): array
    {
        // Akun guru dihubungkan ke data guru lewat ID karyawan (cadangan: email)
        $guru = null;

        if (! empty($user->employee_id)) {
            $guru = Guru::where('employee_id', $user->employee_id)->first();
        }

        $guru ??= Guru::where('email', $user->email)->first();

        $kosong = [
            'guruProfil' => $guru,
            'jadwalMingguan' => collect(Jadwal::HARI)->mapWithKeys(fn ($h) => [$h => collect()]),
            'kelasDiampu' => collect(),
            'sesiBerikutnya' => null,
            'selisihHari' => null,
            'jumlahSesiMinggu' => 0,
            'jumlahSesiHariIni' => 0,
            'siswaSaya' => 0,
            'rataNilaiSaya' => null,
            'remedialSaya' => 0,
            'kehadiranSaya' => null,
        ];

        if (! $guru) {
            return $kosong;
        }

        // Aturan sama dengan tab "Jadwal per guru" di halaman Kelas & Jadwal:
        // pengajar sesi, atau wali kelas bila pengajar sesi dikosongkan
        $jadwalGuru = Jadwal::with(['kelas' => fn ($q) => $q->withCount('siswaAktif')])
            ->orderBy('jam_mulai')
            ->get()
            ->filter(fn ($j) => ($j->guru_id ?: $j->kelas?->guru_id) === $guru->guru_id)
            ->values();

        $jadwalMingguan = collect(Jadwal::HARI)->mapWithKeys(
            fn ($h) => [$h => $jadwalGuru->where('hari', $h)->values()]
        );

        // Kelas yang diampu: wali kelas atau punya sesi mengajar
        $idKelas = $jadwalGuru->pluck('kelas_id')->unique();

        $kelasDiampu = Kelas::withCount('siswaAktif')
            ->where('status', 'aktif')
            ->where(fn ($q) => $q->where('guru_id', $guru->guru_id)->orWhereIn('kelas_id', $idKelas))
            ->orderBy('nama_kelas')
            ->get();

        // Siswa aktif di seluruh kelas yang diampu
        $idSiswa = KelasSiswa::whereIn('kelas_id', $kelasDiampu->pluck('kelas_id'))
            ->where('status', 'aktif')
            ->pluck('siswa_id')
            ->unique();

        $rataNilai = $idSiswa->isNotEmpty() ? Nilai::whereIn('siswa_id', $idSiswa)->avg('rata_rata') : null;
        $remedial = $idSiswa->isNotEmpty()
            ? Nilai::whereIn('siswa_id', $idSiswa)->where('status', 'Remedial')->count()
            : 0;

        $absensiBulanIni = $idSiswa->isNotEmpty()
            ? Absensi::whereIn('siswa_id', $idSiswa)
                ->whereBetween('tanggal_absen', [
                    $sekarang->copy()->startOfMonth()->toDateString(),
                    $sekarang->copy()->endOfMonth()->toDateString(),
                ])
                ->pluck('status_kehadiran')
            : collect();

        $kehadiran = $absensiBulanIni->isNotEmpty()
            ? round($absensiBulanIni->filter(fn ($s) => $s === 'Hadir')->count() / $absensiBulanIni->count() * 100)
            : null;

        [$sesiBerikutnya, $selisihHari] = $this->cariSesiBerikutnya($jadwalGuru, $sekarang);

        return [
            'guruProfil' => $guru,
            'jadwalMingguan' => $jadwalMingguan,
            'kelasDiampu' => $kelasDiampu,
            'sesiBerikutnya' => $sesiBerikutnya,
            'selisihHari' => $selisihHari,
            'jumlahSesiMinggu' => $jadwalGuru->where('status', 'aktif')->count(),
            'jumlahSesiHariIni' => $jadwalGuru->where('hari', $hariIni)->where('status', 'aktif')->count(),
            'siswaSaya' => $idSiswa->count(),
            'rataNilaiSaya' => $rataNilai !== null ? round($rataNilai, 1) : null,
            'remedialSaya' => $remedial,
            'kehadiranSaya' => $kehadiran,
        ];
    }

    // Sesi aktif terdekat dari sekarang (hari ini yang belum selesai, lalu hari-hari berikutnya)
    private function cariSesiBerikutnya($jadwalGuru, $sekarang): array
    {
        $aktif = $jadwalGuru->where('status', 'aktif');
        $jamSekarang = $sekarang->format('H:i');

        for ($i = 0; $i < 7; $i++) {
            $namaHari = self::NAMA_HARI[(($sekarang->dayOfWeekIso - 1 + $i) % 7) + 1];
            $kandidat = $aktif->where('hari', $namaHari)->sortBy('jam_mulai');

            if ($i === 0) {
                $kandidat = $kandidat->filter(fn ($j) => substr($j->jam_selesai, 0, 5) > $jamSekarang);
            }

            if ($kandidat->isNotEmpty()) {
                return [$kandidat->first(), $i];
            }
        }

        return [null, null];
    }

    // =====================================================================
    // SISWA & GURU (semua role kecuali guru)
    // =====================================================================
    private function dataSiswa($sekarang): array
    {
        $statusSiswa = Siswa::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $tingkatSiswa = Siswa::selectRaw('tingkat, COUNT(*) as total')->groupBy('tingkat')->pluck('total', 'tingkat');

        // Pendaftaran 6 bulan terakhir
        $bulan = collect(range(5, 0))->map(fn ($i) => $sekarang->copy()->startOfMonth()->subMonths($i));

        $pendaftar = Siswa::whereRaw('COALESCE(tanggal_daftar, DATE(created_at)) >= ?', [$bulan->first()->toDateString()])
            ->get(['tanggal_daftar', 'created_at'])
            ->groupBy(fn ($s) => ($s->tanggal_daftar ?? $s->created_at)->format('Y-m'));

        $grafikPendaftaran = $bulan->map(fn ($b) => [
            'label' => $b->translatedFormat('M'),
            'total' => $pendaftar->get($b->format('Y-m'), collect())->count(),
        ])->values();

        return [
            'totalSiswa' => $statusSiswa->sum(),
            'statusSiswa' => $statusSiswa,
            'tingkatSiswa' => $tingkatSiswa,
            'grafikPendaftaran' => $grafikPendaftaran,
            'siswaTerbaru' => Siswa::orderByDesc('siswa_id')->take(5)->get(),
            'guruAktif' => Guru::where('status', 'aktif')->count(),
            'totalGuru' => Guru::count(),
        ];
    }

    // =====================================================================
    // AKADEMIK: kelas, agenda hari ini, sertifikat
    // =====================================================================
    private function dataAkademik(string $hariIni): array
    {
        $kelasAktif = Kelas::with('guru')
            ->withCount('siswaAktif')
            ->where('status', 'aktif')
            ->get();

        $agendaHariIni = Jadwal::with(['kelas.guru', 'guru'])
            ->where('hari', $hariIni)
            ->where('status', 'aktif')
            ->orderBy('jam_mulai')
            ->get();

        $belumSertifikat = Siswa::where('status', 'lulus')->whereDoesntHave('sertifikasis');

        return [
            'kelasAktif' => $kelasAktif,
            'kelasTerisi' => $kelasAktif
                ->sortByDesc(fn ($k) => $k->siswa_aktif_count / max($k->kapasitas, 1))
                ->take(5)
                ->values(),
            'kursiTerisi' => $kelasAktif->sum('siswa_aktif_count'),
            'kursiTotal' => $kelasAktif->sum('kapasitas'),
            'agendaHariIni' => $agendaHariIni,
            'totalSertifikat' => Sertifikasi::count(),
            'sertifikatTerbaru' => Sertifikasi::orderByDesc('id_sertifikat')->take(5)->get(),
            'jumlahBelumSertifikat' => (clone $belumSertifikat)->count(),
            'belumSertifikat' => $belumSertifikat->orderByDesc('siswa_id')->take(5)->get(),
        ];
    }

    // =====================================================================
    // ADMINISTRASI: pembayaran
    // =====================================================================
    private function dataPembayaran($sekarang): array
    {
        $totalTagihan = (int) Pembayaran::sum('jumlah_tagihan');
        $terkumpul = (int) Pembayaran::sum('jumlah_bayar');

        $belumLunas = Pembayaran::where('status', '!=', 'lunas');

        return [
            'totalTagihan' => $totalTagihan,
            'terkumpul' => $terkumpul,
            'piutang' => max(0, $totalTagihan - $terkumpul),
            'jumlahBelumLunas' => (clone $belumLunas)->count(),
            'terlambatBayar' => (clone $belumLunas)
                ->whereNotNull('tanggal_jatuh_tempo')
                ->whereDate('tanggal_jatuh_tempo', '<', $sekarang->toDateString())
                ->count(),
            'jatuhTempo' => Pembayaran::with('siswa')
                ->where('status', '!=', 'lunas')
                ->whereNotNull('tanggal_jatuh_tempo')
                ->orderBy('tanggal_jatuh_tempo')
                ->take(5)
                ->get(),
        ];
    }

    // Samakan penamaan role dengan middleware CheckRole
    private function normalisasiRole(string $role): string
    {
        return match (strtolower(trim($role))) {
            'direktur', 'direktur utama' => 'direktur',
            'akademik', 'kepala akademik' => 'akademik',
            'admin', 'administrasi' => 'admin',
            'guru' => 'guru',
            default => strtolower(trim($role)),
        };
    }
}