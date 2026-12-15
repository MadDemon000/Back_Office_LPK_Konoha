<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasSiswaController extends Controller
{
    // Memasukkan satu atau beberapa siswa ke kelas
    public function store(Request $request, Kelas $kelas)
    {
        $data = $request->validate([
            'siswa_ids'      => ['required', 'array', 'min:1'],
            'siswa_ids.*'    => ['distinct', Rule::exists('siswas', 'siswa_id')],
            'tanggal_gabung' => ['nullable', 'date'],
        ], [
            'siswa_ids.required' => 'Pilih minimal satu siswa.',
        ]);

        $ids = collect($data['siswa_ids'])
            ->diff($kelas->siswas()->pluck('siswas.siswa_id'));

        $sisa = $kelas->kapasitas - $kelas->siswaAktif()->count();

        if ($ids->count() > $sisa) {
            return back()->withInput()->withErrors([
                'siswa_ids' => 'Kapasitas tidak cukup. Sisa kursi: ' . max($sisa, 0) . '.',
            ]);
        }

        $kelas->siswas()->attach($ids->mapWithKeys(fn ($id) => [$id => [
            'tanggal_gabung' => $data['tanggal_gabung'] ?? now()->toDateString(),
            'status' => 'aktif',
        ]])->all());

        return back()->with('success', $ids->count() . ' siswa berhasil ditambahkan ke kelas.');
    }

    // Mengubah status keanggotaan siswa
    public function update(Request $request, Kelas $kelas, Siswa $siswa)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['aktif', 'lulus', 'pindah', 'keluar'])],
        ]);

        $anggota = $kelas->siswas()->where('siswas.siswa_id', $siswa->siswa_id)->firstOrFail();

        if ($data['status'] === 'aktif'
            && $anggota->pivot->status !== 'aktif'
            && $kelas->siswaAktif()->count() >= $kelas->kapasitas) {
            return back()->withErrors(['status' => 'Kelas sudah penuh.']);
        }

        $kelas->siswas()->updateExistingPivot($siswa->siswa_id, $data);

        return back()->with('success', "Status {$siswa->nama} diperbarui.");
    }

    // Mengeluarkan siswa dari kelas (data siswa tidak ikut terhapus)
    public function destroy(Kelas $kelas, Siswa $siswa)
    {
        $kelas->siswas()->detach($siswa->siswa_id);

        return back()->with('success', "{$siswa->nama} dikeluarkan dari kelas.");
    }
}