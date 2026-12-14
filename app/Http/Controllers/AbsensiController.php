<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        // Absensi sudah digabung ke halaman Nilai
        return redirect()->route('nilai.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,siswa_id',
            'tanggal_absen' => 'required|date',
            'sesi' => 'nullable|string|max:50',
            'status_kehadiran' => 'required|in:Hadir,Izin,Sakit,Alpha',
            'catatan' => 'nullable|string|max:1000',
        ]);

        Absensi::create($data);

        return redirect()->route('nilai.index')
            ->with('success', 'Absensi berhasil ditambahkan.');
    }

    public function update(Request $request, Absensi $absensi)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,siswa_id',
            'tanggal_absen' => 'required|date',
            'sesi' => 'nullable|string|max:50',
            'status_kehadiran' => 'required|in:Hadir,Izin,Sakit,Alpha',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $absensi->update($data);

        return redirect()->route('nilai.index')
            ->with('success', 'Absensi berhasil diperbarui.');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();

        return redirect()->route('nilai.index')
            ->with('success', 'Absensi berhasil dihapus.');
    }
}
