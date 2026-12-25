<?php

namespace App\Http\Controllers;

use App\Models\{Absensi, Guru, JadwalDetail, Kelas, Nilai, Payment, RiwayatTingkat, Sertifikat, Siswa};
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    private const NAMA_HARI = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public function dashboard()
    {
        $user = Auth::user();
        $sekarang = now('Asia/Jakarta')->locale('id');
        $hariIni = self::NAMA_HARI[$sekarang->dayOfWeekIso];

        // ---------- Hak akses tampilan (selaras dengan middleware CheckRole) ----------
        $role = $this->normalisasiRole($user->namaRole());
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
        $guru = $user->employee_id ? Guru::with('employee')->where('employee_id', $user->employee_id)->first() : null;

        $kosong = [
            'guruProfil' => $guru,
            'jadwalMingguan' => collect(self::HARI)->mapWithKeys(fn ($h) => [$h => collect()]),
            'kelasDiampu' => collect(),
            'sesiBerikutnya' => null,
            'selisihHari' => null,
            'jumlahSesiMinggu' => 0,
            'jumlahSesiHariIni' => 0,
            'siswaSaya' => 0,
            'rataNilaiSaya' => null,
            'dinilaiSaya' => 0,
            'kehadiranSaya' => null,
        ];

        if (! $guru) {
            return $kosong;
        }

        // Aturan sama dengan tab "Jadwal per guru" di halaman Kelas & Jadwal:
        // pengajar sesi, atau wali kelas bila pengajar sesi dikosongkan
        $jadwalGuru = $this->jadwalBerjalan()->where('guru_id', $guru->guru_id)->values();

        $jadwalMingguan = collect(self::HARI)->mapWithKeys(
            fn ($h) => [$h => $jadwalGuru->where('hari', $h)->values()]
        );

        // Kelas yang diampu: wali kelas atau punya sesi mengajar
        $kelasDiampu = $this->kelasAktif()
            ->whereIn('kelas_id', $jadwalGuru->pluck('kelas_id')->unique())->values();

        $idSiswa = $kelasDiampu->flatMap(fn ($k) => $k->siswas->whereNull('pivot.tgl_keluar')->pluck('siswa_id'))->unique();

        // Rata-rata dari lima komponen nilai
        $nilai = Nilai::whereIn('siswa_id', $idSiswa)->get()->map(fn ($n) => collect([
            $n->kosakata, $n->kanji, $n->tata_bahasa, $n->membaca, $n->mendengar,
        ])->filter(fn ($v) => $v !== null)->avg())->filter(fn ($v) => $v !== null);
        $rataNilai = $nilai->avg();

        $absensiBulanIni = $idSiswa->isNotEmpty()
            ? Absensi::whereIn('siswa_id', $idSiswa)
                ->whereBetween('tgl', [
                    $sekarang->copy()->startOfMonth()->toDateString(),
                    $sekarang->copy()->endOfMonth()->toDateString(),
                ])
                ->pluck('kehadiran')
            : collect();

        $kehadiran = $absensiBulanIni->isNotEmpty()
            ? round($absensiBulanIni->filter(fn ($s) => strtolower($s) === 'hadir')->count() / $absensiBulanIni->count() * 100)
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
            'dinilaiSaya' => Nilai::whereIn('siswa_id', $idSiswa)->distinct()->count('siswa_id'),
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
    private function jadwalBerjalan()
    {
        $tanggal = now('Asia/Jakarta')->toDateString();

        return JadwalDetail::with(['guru.employee', 'kelas' => fn ($q) => $q->withCount([
            'siswas as siswa_aktif_count' => fn ($s) => $s->whereNull('pendaftaran_kelas.tgl_keluar'),
        ])])
            ->whereHas('jadwalHeader.periode', fn ($q) => $q
                ->whereDate('tgl_mulai', '<=', $tanggal)->whereDate('tgl_selesai', '>=', $tanggal))
            ->orderBy('jam_mulai')
            ->get();
    }

    private function kelasAktif()
    {
        return Kelas::with(['tingkatBahasa', 'periode', 'siswas', 'jadwalDetails.guru.employee'])
            ->where('status', 'aktif')
            ->orderBy('nama_kelas')
            ->get()
            ->each(function ($k) {
                $k->siswa_aktif_count = $k->siswas->whereNull('pivot.tgl_keluar')->count();
                $k->tingkat = $k->tingkatBahasa?->nama_tingkat;
                $k->batch = $k->periode?->periode;
                $k->setRelation('guru', $k->jadwalDetails->first()?->guru);
            });
    }

    private function dataSiswa($sekarang): array
    {
        $siswa = Siswa::with(['tingkatBahasa', 'sertifikats', 'pendaftaranKelas.kelas.periode'])
            ->orderByDesc('siswa_id')->get();
        $bulan = collect(range(5, 0))->map(fn ($i) => $sekarang->copy()->startOfMonth()->subMonths($i));
        $perBulan = $siswa->countBy(fn ($s) => $s->created_at?->format('Y-m') ?? '-');

        return [
            'totalSiswa' => $siswa->count(),
            'statusSiswa' => $siswa->countBy(fn ($s) => $s->status),
            'tingkatSiswa' => $siswa->countBy(fn ($s) => $s->tingkat ?? '-'),
            'grafikPendaftaran' => $bulan->map(fn ($b) => [
                'label' => $b->copy()->locale('id')->translatedFormat('M'),
                'total' => $perBulan->get($b->format('Y-m'), 0),
            ])->values(),
            'siswaTerbaru' => $siswa->take(5),
            'totalGuru' => Guru::count(),
        ];
    }

    private function dataAkademik(string $hariIni): array
    {
        $kelasAktif = $this->kelasAktif();

        // Siswa yang sudah lulus suatu tingkat tetapi sertifikatnya belum terbit
        $belum = RiwayatTingkat::with(['siswa.tingkatBahasa', 'siswa.sertifikats'])
            ->whereNotNull('tgl_lulus')->latest('tgl_lulus')->get()
            ->reject(fn ($r) => $r->siswa->sertifikats->contains('tingkat_id', $r->tingkat_id))
            ->pluck('siswa')->unique('siswa_id')->values();

        return [
            'kelasAktif' => $kelasAktif,
            'kelasTerisi' => $kelasAktif->sortByDesc(fn ($k) => $k->siswa_aktif_count / max($k->kapasitas, 1))->take(5)->values(),
            'kursiTerisi' => $kelasAktif->sum('siswa_aktif_count'),
            'kursiTotal' => $kelasAktif->sum('kapasitas'),
            'agendaHariIni' => $this->jadwalBerjalan()->where('hari', $hariIni)->values(),
            'sertifikatTerbaru' => Sertifikat::with(['siswa', 'tingkatBahasa'])->latest('tgl_terbit')->take(5)->get(),
            'jumlahBelumSertifikat' => $belum->count(),
            'belumSertifikat' => $belum->take(5),
        ];
    }

    private function dataPembayaran($sekarang): array
    {
        $bulanIni = Payment::whereBetween('tgl_pembayaran', [
            $sekarang->copy()->startOfMonth(), $sekarang->copy()->endOfMonth(),
        ]);

        return [
            'totalPembayaran' => (float) Payment::sum('nominal'),
            'jumlahTransaksi' => Payment::count(),
            'pembayaranBulanIni' => (float) (clone $bulanIni)->sum('nominal'),
            'transaksiBulanIni' => $bulanIni->count(),
            'pembayaranTerbaru' => Payment::with(['siswa', 'jenisPembayaran'])->latest('tgl_pembayaran')->take(5)->get(),
        ];
    }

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