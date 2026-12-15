<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index()
    {
        $kelasList = Kelas::with('guru')
            ->withCount(['siswaAktif', 'jadwals'])
            ->orderByDesc('kelas_id')
            ->get();

        $jadwals = Jadwal::with(['kelas.guru', 'guru'])
            ->orderBy('jam_mulai')
            ->get()
            ->sortBy(fn ($j) => array_search($j->hari, Jadwal::HARI))
            ->values();

        $gurus = Guru::orderBy('nama')->get();

        // Tampilan jadwal per guru (?id=GURU_ID)
        $orang = Guru::find(request('id'));
        $jadwalOrang = $orang
            ? $jadwals->filter(fn ($j) => ($j->guru_id ?: $j->kelas?->guru_id) === $orang->guru_id)->values()
            : collect();
        $kelasOrang = $orang ? $kelasList->filter(fn ($k) => $k->guru_id === $orang->guru_id)->values() : collect();

        return view('kelas.index', compact('kelasList', 'jadwals', 'gurus', 'orang', 'kelasOrang', 'jadwalOrang'));
    }

    public function show(Kelas $kelas)
    {
        $kelas->load(['guru', 'jadwals.guru']);

        $anggota = $kelas->siswas()->orderBy('nama')->get();

        // Siswa aktif yang belum terdaftar di kelas ini, tingkat yang sama ditampilkan dulu
        $calonSiswa = Siswa::where('status', 'aktif')
            ->whereNotIn('siswa_id', $anggota->pluck('siswa_id'))
            ->orderBy('nama')
            ->get()
            ->sortBy(fn ($s) => $s->tingkat === $kelas->tingkat ? 0 : 1)
            ->values();

        $jadwals = $kelas->jadwals
            ->sortBy(fn ($j) => array_search($j->hari, Jadwal::HARI) . $j->jam_mulai)
            ->values();

        $kelasList = collect([$kelas]);
        $gurus = Guru::orderBy('nama')->get();

        return view('kelas.show', compact('kelas', 'anggota', 'calonSiswa', 'jadwals', 'kelasList', 'gurus'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        $kelas = Kelas::create($data);

        return redirect()->route('kelas.index')
            ->with('success', "Kelas {$kelas->nama_kelas} berhasil ditambahkan.");
    }

    public function update(Request $request, Kelas $kelas)
    {
        $data = $request->validate($this->rules(), $this->messages());

        $terisi = $kelas->siswaAktif()->count();

        if ($data['kapasitas'] < $terisi) {
            return back()->withInput()->withErrors([
                'kapasitas' => "Kapasitas tidak boleh kurang dari jumlah siswa aktif ({$terisi}).",
            ]);
        }

        $kelas->update($data);

        return back()->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        $nama = $kelas->nama_kelas;

        $kelas->delete(); // jadwal & anggota ikut terhapus (cascade)

        return redirect()->route('kelas.index')
            ->with('success', "Kelas {$nama} berhasil dihapus.");
    }

    private function rules(): array
    {
        return [
            'nama_kelas'      => ['required', 'string', 'max:255'],
            'tingkat'         => ['required', Rule::in(Kelas::TINGKAT)],
            'batch'           => ['nullable', 'string', 'max:50'],
            'guru_id'         => ['nullable', Rule::exists('gurus', 'guru_id')],
            'kapasitas'       => ['required', 'integer', 'min:1', 'max:200'],
            'tanggal_mulai'   => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status'          => ['required', Rule::in(Kelas::STATUS)],
            'catatan'         => ['nullable', 'string'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'tingkat.required'    => 'Tingkat wajib dipilih.',
            'kapasitas.required'  => 'Kapasitas wajib diisi.',
            'kapasitas.min'       => 'Kapasitas minimal 1 siswa.',
            'kapasitas.max'       => 'Kapasitas maksimal 200 siswa.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ];
    }
}