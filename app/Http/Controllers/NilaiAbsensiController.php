<?php

namespace App\Http\Controllers;

use App\Models\NilaiAbsen;
use Illuminate\Http\Request;

class NilaiAbsensiController extends Controller
{
    public function index()
    {
        $siswas = NilaiAbsen::orderBy('nama')->get();
        $totalSiswa = $siswas->count();

        $rataRataKelas = $totalSiswa > 0
            ? $siswas->avg(fn($s) => ($s->bunpou + $s->kanji_goi + $s->choukai + $s->kaiwa) / 4)
            : 0;

        $totalHadir = $siswas->sum('total_hadir');
        $totalPertemuan = $siswas->sum('total_pertemuan');
        $persentaseHadir = $totalPertemuan > 0 ? ($totalHadir / $totalPertemuan) * 100 : 100;

        $siapWawancara = $siswas->filter(function ($s) {
            return (($s->bunpou + $s->kanji_goi + $s->choukai + $s->kaiwa) / 4) >= 75;
        })->count();

        return view('nilai-absen.index', compact(
            'siswas', 'totalSiswa', 'rataRataKelas', 'persentaseHadir', 'siapWawancara'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis'       => 'required|string|max:30|unique:nilai_absens,nis',
            'nama'      => 'required|string|max:120',
            'bunpou'    => 'nullable|integer|min:0|max:100',
            'kanji_goi' => 'nullable|integer|min:0|max:100',
            'choukai'   => 'nullable|integer|min:0|max:100',
            'kaiwa'     => 'nullable|integer|min:0|max:100',
        ]);

        NilaiAbsen::create([
            'nis'             => $validated['nis'],
            'nama'            => $validated['nama'],
            'bunpou'          => $validated['bunpou'] ?? 0,
            'kanji_goi'       => $validated['kanji_goi'] ?? 0,
            'choukai'         => $validated['choukai'] ?? 0,
            'kaiwa'           => $validated['kaiwa'] ?? 0,
            'total_hadir'     => 0,
            'total_pertemuan' => 0,
        ]);

        return redirect()->route('nilai-absen.index')->with('success', 'Data siswa baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $siswa = NilaiAbsen::findOrFail($id);

        $validated = $request->validate([
            'nis'             => 'sometimes|required|string|max:30|unique:nilai_absens,nis,' . $siswa->id,
            'nama'            => 'sometimes|required|string|max:120',
            'bunpou'          => 'sometimes|required|integer|min:0|max:100',
            'kanji_goi'       => 'sometimes|required|integer|min:0|max:100',
            'choukai'         => 'sometimes|required|integer|min:0|max:100',
            'kaiwa'           => 'sometimes|required|integer|min:0|max:100',
            'total_hadir'     => 'sometimes|required|integer|min:0',
            'total_pertemuan' => 'sometimes|required|integer|min:0',
            'catatan_sensei'  => 'nullable|string|max:255',
        ]);

        $dataToUpdate = array_intersect_key($validated, $request->all());

        $siswa->update($dataToUpdate);

        return redirect()->route('nilai-absen.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function updateNilai(Request $request)
    {
        if ($request->has('nilai')) {
            foreach ($request->nilai as $id => $scores) {
                NilaiAbsen::where('id', $id)->update([
                    'bunpou'    => $scores['bunpou'] ?? 0,
                    'kanji_goi' => $scores['kanji_goi'] ?? 0,
                    'choukai'   => $scores['choukai'] ?? 0,
                    'kaiwa'     => $scores['kaiwa'] ?? 0,
                ]);
            }
        }

        return redirect()->route('nilai-absen.index')->with('success', 'Perubahan nilai evaluasi berhasil disimpan.');
    }

    public function updateAbsen(Request $request)
    {
        if ($request->has('absen')) {
            foreach ($request->absen as $id => $data) {
                $siswa = NilaiAbsen::find($id);
                if ($siswa) {
                    $status = $data['status'] ?? 'H';
                    $siswa->update([
                        'status_hari_ini' => $status,
                        'total_pertemuan' => $siswa->total_pertemuan + 1,
                        'total_hadir'     => $status === 'H' ? $siswa->total_hadir + 1 : $siswa->total_hadir,
                        'catatan_sensei'  => $data['catatan'] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('nilai-absen.index')->with('success', 'Absensi harian berhasil dicatat.');
    }

    public function destroy($id)
    {
        NilaiAbsen::findOrFail($id)->delete();
        return redirect()->route('nilai-absen.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}