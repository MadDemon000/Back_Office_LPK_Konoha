<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NilaiController extends Controller
{
    // Jumlah periode penilaian per siswa
    private const MAX_BULAN = 3;

    public function index()
    {
        // Mengambil seluruh nilai beserta data siswa
        $nilais = Nilai::with('siswa')
            ->orderBy('siswa_id')
            ->orderBy('bulan')
            ->get();

        // Semua siswa tetap tersedia untuk input nilai bulan berikutnya
        $siswas = Siswa::orderBy('nama')->get();

        // Mengambil data absensi beserta data siswa
        $absensis = Absensi::with('siswa')
            ->latest('tanggal_absen')
            ->latest()
            ->get();

        $totalSiswa = Siswa::count();
        $totalNilai = $nilais->count();

        // Menghitung progres dan nilai akhir setiap siswa
        $progresSiswa = $siswas->mapWithKeys(function ($siswa) use ($nilais) {
            $nilaiSiswa = $nilais->where('siswa_id', $siswa->siswa_id);

            $jumlahBulan = $nilaiSiswa->count();

            $persentase = round(($jumlahBulan / self::MAX_BULAN) * 100, 2);

            // Nilai akhir (rata-rata) langsung dihitung dari bulan yang sudah ada,
            // tidak perlu menunggu seluruh bulan terisi
            $nilaiAkhir = $jumlahBulan > 0
                ? round($nilaiSiswa->avg('rata_rata'), 2)
                : null;

            return [
                $siswa->siswa_id => [
                    'jumlah_bulan' => $jumlahBulan,
                    'persentase' => $persentase,
                    'nilai_akhir' => $nilaiAkhir,
                    'lengkap' => $jumlahBulan >= self::MAX_BULAN,
                    'bulan_berikutnya' => $jumlahBulan < self::MAX_BULAN
                        ? $jumlahBulan + 1
                        : null,
                ]
            ];
        });

        // Rata-rata kelas dihitung dari rata-rata setiap siswa yang sudah punya nilai
        $nilaiAkhirKelas = $progresSiswa
            ->pluck('nilai_akhir')
            ->filter(fn ($nilai) => $nilai !== null);

        $rataRataKelas = $nilaiAkhirKelas->isNotEmpty()
            ? round($nilaiAkhirKelas->avg(), 2)
            : 0;

        // Statistik absensi
        $totalAbsensi = $absensis->count();

        $totalHadir = $absensis
            ->where('status_kehadiran', 'Hadir')
            ->count();

        $totalTidakHadir = $absensis
            ->whereIn('status_kehadiran', ['Izin', 'Sakit', 'Alpha'])
            ->count();

        return view('nilai.index', compact(
            'nilais',
            'siswas',
            'totalSiswa',
            'totalNilai',
            'rataRataKelas',
            'progresSiswa',
            'absensis',
            'totalAbsensi',
            'totalHadir',
            'totalTidakHadir'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,siswa_id',

            'bulan' => 'required|integer|min:1|max:3',

            'nilai_tata_bahasa' => 'required|integer|min:0|max:100',
            'nilai_kanji' => 'required|integer|min:0|max:100',
            'nilai_pendengaran' => 'required|integer|min:0|max:100',
            'nilai_percakapan' => 'required|integer|min:0|max:100',

            'catatan' => 'nullable|string|max:1000',
        ]);

        // Memastikan siswa tidak memiliki nilai pada bulan yang sama
        $sudahAda = Nilai::where('siswa_id', $data['siswa_id'])
            ->where('bulan', $data['bulan'])
            ->exists();

        if ($sudahAda) {
            return redirect()->route('nilai.index')
                ->with('error', 'Nilai siswa untuk bulan tersebut sudah tersedia.');
        }

        // Menghitung rata-rata nilai bulanan
        $rataRata = (
            $data['nilai_tata_bahasa'] +
            $data['nilai_kanji'] +
            $data['nilai_pendengaran'] +
            $data['nilai_percakapan']
        ) / 4;

        $data['rata_rata'] = round($rataRata, 2);
        $data['status'] = $rataRata >= 75 ? 'Lulus' : 'Remedial';

        Nilai::create($data);

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai Bulan ' . $data['bulan'] . ' berhasil ditambahkan.');
    }

    public function update(Request $request, Nilai $nilai)
{
    $data = $request->validate([
        'bulan' => [
            'required',
            'integer',
            'min:1',
            'max:3',
            Rule::unique('nilais', 'bulan')
                ->where(function ($query) use ($nilai) {
                    return $query->where('siswa_id', $nilai->siswa_id);
                })
                ->ignore($nilai->id),
        ],

        'nilai_tata_bahasa' => 'required|integer|min:0|max:100',
        'nilai_kanji' => 'required|integer|min:0|max:100',
        'nilai_pendengaran' => 'required|integer|min:0|max:100',
        'nilai_percakapan' => 'required|integer|min:0|max:100',

        'catatan' => 'nullable|string|max:1000',
    ]);

    // Menghitung ulang rata-rata nilai bulanan
    $rataRata = (
        $data['nilai_tata_bahasa'] +
        $data['nilai_kanji'] +
        $data['nilai_pendengaran'] +
        $data['nilai_percakapan']
    ) / 4;

    $data['rata_rata'] = round($rataRata, 2);
    $data['status'] = $rataRata >= 75 ? 'Lulus' : 'Remedial';

    $nilai->update($data);

    return redirect()->route('nilai.index')
        ->with('success', 'Nilai berhasil diperbarui.');
}

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil dihapus.');
    }
}
