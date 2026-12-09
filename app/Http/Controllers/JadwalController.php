<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class JadwalController extends Controller
{
    public function store(Request $request)
    {
        Jadwal::create($this->validated($request));

        return back()->with('success', 'Jadwal berhasil ditambahkan.')->with('tab', 'jadwal');
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $jadwal->update($this->validated($request, $jadwal));

        return back()->with('success', 'Jadwal berhasil diperbarui.')->with('tab', 'jadwal');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return back()->with('success', 'Jadwal berhasil dihapus.')->with('tab', 'jadwal');
    }

    private function validated(Request $request, ?Jadwal $jadwal = null): array
    {
        $data = $request->validate([
            'kelas_id'     => ['required', Rule::exists('kelas', 'kelas_id')],
            'guru_id'      => ['nullable', Rule::exists('gurus', 'guru_id')],
            'hari'         => ['required', Rule::in(Jadwal::HARI)],
            'jam_mulai'    => ['required', 'date_format:H:i'],
            'jam_selesai'  => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'ruangan'      => ['nullable', 'string', 'max:50'],
            'materi_fokus' => ['nullable', 'string', 'max:100'],
            'status'       => ['required', Rule::in(Jadwal::STATUS)],
        ], [
            'kelas_id.required'   => 'Kelas wajib dipilih.',
            'hari.required'       => 'Hari wajib dipilih.',
            'jam_mulai.required'  => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.after'   => 'Jam selesai harus setelah jam mulai.',
        ]);

        // Samakan format jam menjadi H:i:s (penting untuk SQLite yang membandingkan jam sebagai teks)
        $data['jam_mulai'] .= ':00';
        $data['jam_selesai'] .= ':00';

        if ($data['status'] === 'aktif') {
            $this->cekBentrok($data, $jadwal);
        }

        return $data;
    }

    // Tolak jadwal aktif yang waktunya tumpang tindih untuk kelas, pengajar, atau ruangan yang sama
    private function cekBentrok(array $data, ?Jadwal $jadwal): void
    {
        $kelas = Kelas::find($data['kelas_id']);
        $guruId = ($data['guru_id'] ?? null) ?: $kelas->guru_id; // kosong = wali kelas
        $ruangan = strtolower(trim($data['ruangan'] ?? ''));

        $lain = Jadwal::with('kelas')
            ->where('hari', $data['hari'])
            ->where('status', 'aktif')
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->when($jadwal, fn ($q) => $q->where('jadwal_id', '!=', $jadwal->jadwal_id))
            ->get();

        foreach ($lain as $j) {
            $info = "{$j->kelas->nama_kelas} ({$j->hari} {$j->rentang_jam})";

            if ($j->kelas_id === $data['kelas_id']) {
                $pesan = "Kelas ini sudah punya sesi di waktu tersebut: {$info}.";
            } elseif ($guruId && ($j->guru_id ?: $j->kelas->guru_id) === $guruId) {
                $pesan = "Pengajar sedang mengajar di {$info}.";
            } elseif ($ruangan !== '' && $ruangan !== 'zoom' && $ruangan === strtolower(trim($j->ruangan ?? ''))) {
                $pesan = "Ruangan sudah dipakai oleh {$info}.";
            } else {
                continue;
            }

            throw ValidationException::withMessages(['jam_mulai' => $pesan]);
        }
    }
}