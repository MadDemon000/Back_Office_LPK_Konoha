<?php

namespace App\Http\Controllers;

use App\Models\Sertifikasi;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SertifikatController extends Controller
{
    // Menampilkan daftar seluruh siswa beserta sertifikatnya
    public function index()
    {
        $siswas = Siswa::with('sertifikasis')
            ->orderByDesc('siswa_id')
            ->get();

        $daftarSertifikat = Sertifikasi::orderBy('id_sertifikat', 'asc')
            ->get();

        return view('sertifikasi.index', compact(
            'siswas',
            'daftarSertifikat'
        ));
    }

    // Menerbitkan sertifikat
    public function store(Request $request)
    {
        // Validasi data
        $data = $request->validate(
            $this->rules(),
            $this->messages()
        );

        // Mengambil data siswa
        $siswa = Siswa::findOrFail($data['id_siswa']);

        // Memastikan siswa sudah lulus
        if ($siswa->status != 'lulus') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Sertifikat hanya dapat diterbitkan untuk siswa yang sudah lulus.');
        }

        // Memastikan siswa belum memiliki sertifikat
        if ($siswa->sertifikasis()->exists()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Siswa ini sudah memiliki sertifikat.');
        }

        // Format nomor sertifikat: tingkat mengikuti data siswa, tahun mengikuti tanggal terbit
        $tingkat = strtoupper(trim($siswa->tingkat));
        $tahun = Carbon::parse($data['tanggal_terbit'])->format('Y');

        $prefix = 'LPK-KNH/SERT/'.$tingkat.'/'.$tahun.'/';

        // Mengambil nomor urut sertifikat terakhir
        $nomorTerakhir = Sertifikasi::where(
            'nomor_sertifikat',
            'like',
            $prefix.'%'
        )
            ->pluck('nomor_sertifikat')
            ->map(function ($nomor) use ($prefix) {
                return (int) substr($nomor, strlen($prefix));
            })
            ->max() ?? 0;

        // Membuat nomor sertifikat berikutnya
        $nomorSertifikat = $prefix.str_pad(
            $nomorTerakhir + 1,
            3,
            '0',
            STR_PAD_LEFT
        );

        // Menyimpan sertifikat
        Sertifikasi::create([
            'id_siswa' => $siswa->siswa_id,
            'nomor_sertifikat' => $nomorSertifikat,
            'tanggal_terbit' => $data['tanggal_terbit'],
            'nama' => $siswa->nama,
            'tingkat' => $siswa->tingkat,
        ]);

        return redirect()->route('sertifikasi')
            ->with('success', 'Sertifikat berhasil diterbitkan dengan nomor '.$nomorSertifikat);
    }

    // Menampilkan halaman cetak sertifikat
    public function cetak($id)
    {
        $sertifikat = Sertifikasi::where('id_sertifikat', $id)
            ->firstOrFail();

        $siswa = Siswa::where('siswa_id', $sertifikat->id_siswa)
            ->firstOrFail();

        return view('sertifikasi.cetak', compact('sertifikat', 'siswa'));
    }

    // Aturan validasi
    private function rules(): array
    {
        return [
            'id_siswa' => ['required', 'exists:siswas,siswa_id'],
            'tanggal_terbit' => ['required', 'date'],
        ];
    }

    // Pesan validasi
    private function messages(): array
    {
        return [
            'id_siswa.required' => 'Siswa wajib dipilih.',
            'id_siswa.exists' => 'Data siswa tidak ditemukan.',
            'tanggal_terbit.required' => 'Tanggal terbit wajib diisi.',
            'tanggal_terbit.date' => 'Format tanggal terbit tidak valid.',
        ];
    }

    public function detail($id)
    {
        $sertifikat = Sertifikasi::where('id_sertifikat', $id)
            ->firstOrFail();

        return view('sertifikasi.detail', compact('sertifikat'));
    }


public function destroy($id)
{
    $sertifikat = Sertifikasi::where('id_sertifikat', $id)
        ->firstOrFail();

    $sertifikat->delete();

    return redirect()->route('sertifikasi')
        ->with('success', 'Sertifikat berhasil dihapus. Status penerbitan siswa telah diperbarui.');
}
}
