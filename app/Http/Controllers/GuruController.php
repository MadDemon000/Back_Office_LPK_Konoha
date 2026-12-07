<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    // Menampilkan daftar guru
    public function index()
    {
        $gurus = Guru::orderByDesc('guru_id')->get();

        return view('guru.index', compact('gurus'));
    }

    // Menyimpan guru baru (guru_id dibuat otomatis oleh model)
    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        Guru::create($data);

        return redirect()->route('guru.index')
            ->with('success', 'Guru berhasil ditambahkan.');
    }

    // Memperbarui data guru
    public function update(Request $request, Guru $guru)
    {
        $data = $request->validate($this->rules($guru), $this->messages());

        $guru->update($data);

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    // Menghapus guru
    public function destroy(Guru $guru)
    {
        $nama = $guru->nama;

        $guru->delete();

        return redirect()->route('guru.index')
            ->with('success', "Guru {$nama} berhasil dihapus.");
    }

    private function rules(?Guru $guru = null): array
    {
        return [
            'employee_id'    => [
                'nullable', 'string', 'max:30',
                Rule::unique('gurus', 'employee_id')->ignore($guru?->guru_id, 'guru_id'),
            ],
            'nama'           => ['required', 'string', 'max:255'],
            'email'          => [
                'nullable', 'email', 'max:255',
                Rule::unique('gurus', 'email')->ignore($guru?->guru_id, 'guru_id'),
            ],
            'no_hp'          => ['nullable', 'string', 'max:25'],
            'alamat'         => ['nullable', 'string'],
            'jenis_kelamin'  => ['nullable', Rule::in(['Laki-laki', 'Perempuan'])],
            'kelas_keahlian' => ['required', Rule::in(['N5', 'N4', 'N3', 'Kaiwa', 'Bunka / Magang'])],
            'tanggal_masuk'  => ['nullable', 'date'],
            'status'         => ['required', Rule::in(['aktif', 'cuti', 'nonaktif'])],
            'catatan'        => ['nullable', 'string'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama.required'           => 'Nama guru wajib diisi.',
            'email.email'             => 'Format email tidak valid.',
            'email.unique'            => 'Email sudah dipakai guru lain.',
            'employee_id.unique'      => 'ID karyawan sudah dipakai guru lain.',
            'kelas_keahlian.required' => 'Kelas keahlian wajib dipilih.',
            'kelas_keahlian.in'       => 'Kelas keahlian tidak valid.',
            'status.required'         => 'Status wajib dipilih.',
            'status.in'               => 'Status tidak valid.',
        ];
    }
}