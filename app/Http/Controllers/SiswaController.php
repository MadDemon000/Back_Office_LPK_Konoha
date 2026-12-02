<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    // Menampilkan daftar siswa
    public function index()
    {
        $siswas = Siswa::orderByDesc('siswa_id')->get();

        return view('siswa.index', compact('siswas'));
    }

    // Menyimpan siswa baru (siswa_id dibuat otomatis oleh model)
    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        Siswa::create($data);

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa berhasil ditambahkan.');
    }

    // Memperbarui data siswa
    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate($this->rules($siswa), $this->messages());

        $siswa->update($data);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Menghapus siswa
    public function destroy(Siswa $siswa)
    {
        $nama = $siswa->nama;

        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', "Siswa {$nama} berhasil dihapus.");
    }

    // Aturan validasi (dipakai store & update)
    private function rules(?Siswa $siswa = null): array
    {
        return [
            'nama'           => ['required', 'string', 'max:255'],
            'email'          => [
                'nullable', 'email', 'max:255',
                Rule::unique('siswas', 'email')->ignore($siswa?->siswa_id, 'siswa_id'),
            ],
            'no_hp'          => ['nullable', 'string', 'max:25'],
            'alamat'         => ['nullable', 'string'],
            'tanggal_lahir'  => ['nullable', 'date'],
            'jenis_kelamin'  => ['nullable', Rule::in(['Laki-laki', 'Perempuan'])],
            'nama_wali'      => ['nullable', 'string', 'max:255'],
            'no_hp_wali'     => ['nullable', 'string', 'max:25'],
            'tingkat'        => ['required', Rule::in(['N5', 'N4', 'N3'])],
            'batch'          => ['nullable', 'string', 'max:255'],
            'tanggal_daftar' => ['nullable', 'date'],
            'status'         => ['required', Rule::in(['aktif', 'lulus', 'cuti', 'keluar'])],
            'catatan'        => ['nullable', 'string'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama.required'    => 'Nama siswa wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'email.unique'     => 'Email sudah dipakai siswa lain.',
            'tingkat.required' => 'Tingkat wajib dipilih.',
            'tingkat.in'       => 'Tingkat harus N5, N4, atau N3.',
            'status.required'  => 'Status wajib dipilih.',
            'status.in'        => 'Status tidak valid.',
        ];
    }
}