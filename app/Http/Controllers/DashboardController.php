<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Karyawan;
use App\Models\Sertifikasi;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $sekarang = now('Asia/Jakarta')->locale('id');

        // ---------- Sapaan & tanggal ----------
        $jam = $sekarang->hour;
        $salam = match (true) {
            $jam < 11 => 'Selamat pagi',
            $jam < 15 => 'Selamat siang',
            $jam < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };
        $tanggalHariIni = $sekarang->translatedFormat('l, d F Y');
        $user = Auth::user();

        // ---------- Siswa ----------
        $totalSiswa = Siswa::count();

        $statusSiswa = Siswa::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $tingkatSiswa = Siswa::selectRaw('tingkat, COUNT(*) as total')
            ->groupBy('tingkat')
            ->pluck('total', 'tingkat');

        $totalBatch = Siswa::whereNotNull('batch')
            ->where('batch', '!=', '')
            ->distinct()
            ->count('batch');

        $siswaTerbaru = Siswa::orderByDesc('siswa_id')->take(5)->get();

        // ---------- Guru ----------
        $totalGuru = Guru::count();

        $statusGuru = Guru::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $kelasGuru = Guru::selectRaw('kelas_keahlian, COUNT(*) as total')
            ->groupBy('kelas_keahlian')
            ->pluck('total', 'kelas_keahlian');

        // ---------- Karyawan ----------
        $totalKaryawan = Karyawan::count();

        // ---------- Sertifikasi ----------
        $totalSertifikat = Sertifikasi::count();

        $sertifikatBulanIni = Sertifikasi::whereYear('tanggal_terbit', $sekarang->year)
            ->whereMonth('tanggal_terbit', $sekarang->month)
            ->count();

        $sertifikatTerbaru = Sertifikasi::orderByDesc('id_sertifikat')->take(5)->get();

        // Siswa berstatus lulus yang belum punya sertifikat
        $perluSertifikatQuery = Siswa::where('status', 'lulus')->whereDoesntHave('sertifikasis');
        $jumlahPerluSertifikat = (clone $perluSertifikatQuery)->count();
        $perluSertifikat = $perluSertifikatQuery->orderByDesc('siswa_id')->take(5)->get();

        // ---------- Grafik pendaftaran 6 bulan terakhir ----------
        $bulan = collect(range(5, 0))->map(
            fn ($i) => $sekarang->copy()->startOfMonth()->subMonths($i)
        );

        $pendaftarPerBulan = Siswa::whereRaw(
            'COALESCE(tanggal_daftar, DATE(created_at)) >= ?',
            [$bulan->first()->toDateString()]
        )
            ->get(['tanggal_daftar', 'created_at'])
            ->groupBy(fn ($s) => ($s->tanggal_daftar ?? $s->created_at)->format('Y-m'));

        $grafikPendaftaran = $bulan->map(fn ($b) => [
            'label' => $b->translatedFormat('M'),
            'total' => $pendaftarPerBulan->get($b->format('Y-m'), collect())->count(),
        ])->values();

        return view('dashboard', compact(
            'salam',
            'tanggalHariIni',
            'user',
            'totalSiswa',
            'statusSiswa',
            'tingkatSiswa',
            'totalBatch',
            'siswaTerbaru',
            'totalGuru',
            'statusGuru',
            'kelasGuru',
            'totalKaryawan',
            'totalSertifikat',
            'sertifikatBulanIni',
            'sertifikatTerbaru',
            'jumlahPerluSertifikat',
            'perluSertifikat',
            'grafikPendaftaran'
        ));
    }
}