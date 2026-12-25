<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::with(['tingkatBahasa', 'sertifikats', 'pendaftaranKelas.kelas.periode'])
            ->orderByDesc('siswa_id')->get();

        return view('siswa.index', compact('siswas'));
    }

    public function store(Request $request)
    {
        Siswa::create($this->validasi($request));

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Siswa $siswa)
    {
        $siswa->update($this->validasi($request, $siswa));

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        try {
            $siswa->delete();
        } catch (QueryException $e) {
            return redirect()->route('siswa.index')
                ->with('error', 'Siswa tidak bisa dihapus karena masih punya data nilai, pembayaran, sertifikat, atau riwayat tingkat.');
        }

        return redirect()->route('siswa.index')->with('success', "Siswa {$siswa->nama} berhasil dihapus.");
    }

    private function validasi(Request $request, ?Siswa $siswa = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('siswas', 'email')->ignore($siswa?->siswa_id, 'siswa_id')],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'tempat_lahir' => ['nullable', 'string', 'max:50'],
            'tgl_lahir' => ['nullable', 'date'],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'nama_wali' => ['nullable', 'string', 'max:100'],
            'no_hp_wali' => ['nullable', 'string', 'max:20'],
            'tingkat_id' => ['nullable', 'exists:tingkat_bahasas,tingkat_id'],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'email.unique' => 'Email sudah dipakai siswa lain.',
        ]);
    }
}
