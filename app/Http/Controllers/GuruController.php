<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::with(['employee', 'tingkatBahasa'])->withCount('jadwalDetails')
            ->orderByDesc('guru_id')->get();

        return view('guru.index', compact('gurus'));
    }

    public function store(Request $request)
    {
        // Karyawan yang sudah dibuat lewat phpMyAdmin (no. HP sama, belum jadi guru) dipakai ulang
        $employee = Employee::where('no_hp', $request->no_hp)->whereDoesntHave('guru')->first() ?? new Employee;
        $data = $this->validasi($request, $employee);

        DB::transaction(function () use ($data, $employee) {
            $employee->fill(Arr::except($data, ['tingkat_id', 'catatan']))->save();
            Guru::create(['employee_id' => $employee->employee_id] + Arr::only($data, ['tingkat_id', 'catatan']));
        });

        return redirect()->route('guru.index')->with('success', 'Guru berhasil ditambahkan.');
    }

    public function update(Request $request, Guru $guru)
    {
        $data = $this->validasi($request, $guru->employee);

        DB::transaction(function () use ($data, $guru) {
            $guru->employee->update(Arr::except($data, ['tingkat_id', 'catatan']));
            $guru->update(Arr::only($data, ['tingkat_id', 'catatan']));
        });

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru)
    {
        if ($guru->jadwalDetails()->exists()) {
            return redirect()->route('guru.index')
                ->with('error', 'Guru masih punya jadwal mengajar. Ganti atau hapus jadwalnya dulu.');
        }

        $nama = $guru->nama;
        $employee = $guru->employee;
        $guru->delete();

        // Data karyawan yang punya akun login tetap disimpan
        if ($employee && ! $employee->user) {
            $employee->delete();
        }

        return redirect()->route('guru.index')->with('success', "Guru {$nama} berhasil dihapus.");
    }

    private function validasi(Request $request, Employee $employee): array
    {
        $unik = fn (string $kolom) => Rule::unique('employees', $kolom)->ignore($employee->employee_id, 'employee_id');

        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255', $unik('email')],
            'no_hp' => ['required', 'string', 'max:20', $unik('no_hp')],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'tgl_masuk' => ['nullable', 'date'],
            'tingkat_id' => ['nullable', 'exists:tingkat_bahasas,tingkat_id'],
            'catatan' => ['nullable', 'string'],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'unique' => ':attribute sudah dipakai.',
        ]);
    }
}
