<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\DetailPembayaran;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RealRashid\SweetAlert\Facades\Alert;

class PembayaranController extends Controller
{
    // MENAMPILKAN DATA PEMBAYARAN
    public function index()
    {
        $dataPembayaran = Pembayaran::with([
            'siswa',
            'detailPembayarans'
        ])->get();

        // KELOMPOKKAN BERDASARKAN SISWA DAN JENIS PEMBAYARAN
        $pembayarans = $dataPembayaran
            ->groupBy(function ($item) {
                return $item->siswa_id . '-' . $item->jenis_pembayaran;
            })
            ->map(function ($items) {

                $pembayaran = clone $items->first();

                // HITUNG TOTAL TAGIHAN DAN PEMBAYARAN
                $totalTagihan = $items->sum('jumlah_tagihan');
                $totalBayar = $items->sum('jumlah_bayar');

                // GABUNGKAN PERIODE
                $periode = $items->pluck('periode')
                    ->filter()
                    ->unique()
                    ->values()
                    ->implode(', ');

                // GABUNGKAN ID TAGIHAN
                $daftarId = $items->pluck('pembayaran_id')->implode(', ');

                // TENTUKAN STATUS PEMBAYARAN
                if ($totalBayar >= $totalTagihan) {
                    $status = 'lunas';
                } elseif ($totalBayar > 0) {
                    $status = 'sebagian';
                } else {
                    $status = 'belum_bayar';
                }

                // SIMPAN DATA HASIL PENGELOMPOKAN
                $pembayaran->setAttribute('daftar_pembayaran_id', $daftarId);
                $pembayaran->periode = $periode ?: '-';
                $pembayaran->jumlah_tagihan = $totalTagihan;
                $pembayaran->jumlah_bayar = $totalBayar;
                $pembayaran->sisa_tagihan = $totalTagihan - $totalBayar;
                $pembayaran->status = $status;

                // SIMPAN DATA TAGIHAN ASLI
                $pembayaran->setRelation('pembayaran_items', $items);

                return $pembayaran;
            })
            ->values();

        $siswas = Siswa::all();

        return view('pembayaran.index', compact('pembayarans', 'siswas'));
    }

    // MENAMBAHKAN TAGIHAN PEMBAYARAN
    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,siswa_id',
            'jenis_pembayaran' => 'required|array|min:1',
            'jenis_pembayaran.*' => 'required|in:pendaftaran,spp,buku|distinct',
            'periode' => 'nullable|string|max:50',
            'tanggal_jatuh_tempo' => 'required|date',
            'catatan' => 'nullable|string',
        ]);

        // AMBIL DATA SISWA
        $siswa = Siswa::findOrFail($data['siswa_id']);

        $jenisPembayaran = $data['jenis_pembayaran'];
        $periode = $data['periode'] ?? null;

        // CEK PERIODE SPP
        if (in_array('spp', $jenisPembayaran) && !$periode) {
            throw ValidationException::withMessages([
                'periode' => 'Periode SPP wajib diisi.',
            ]);
        }

        // HITUNG NOMINAL SPP BERDASARKAN TINGKAT
        $nominalSpp = 0;
        $tingkat = strtoupper($siswa->tingkat);

        if (in_array('spp', $jenisPembayaran)) {

            if (!preg_match('/^N[1-5]$/', $tingkat)) {
                throw ValidationException::withMessages([
                    'siswa_id' => 'Tingkat siswa tidak valid untuk perhitungan SPP.',
                ]);
            }

            $nomorTingkat = (int) str_replace('N', '', $tingkat);

            $nominalSpp = 200000 + ((5 - $nomorTingkat) * 50000);
        }

        // CEK BIAYA PENDAFTARAN AGAR TIDAK DOBEL
        if (
            in_array('pendaftaran', $jenisPembayaran) &&
            Pembayaran::where('siswa_id', $siswa->siswa_id)
                ->where('jenis_pembayaran', 'pendaftaran')
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'jenis_pembayaran' => 'Biaya pendaftaran siswa ini sudah pernah dibuat.',
            ]);
        }

        // CEK SPP AGAR TIDAK DOBEL PADA PERIODE YANG SAMA
        if (
            in_array('spp', $jenisPembayaran) &&
            Pembayaran::where('siswa_id', $siswa->siswa_id)
                ->where('jenis_pembayaran', 'spp')
                ->where('periode', $periode)
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'periode' => 'Tagihan SPP untuk periode tersebut sudah pernah dibuat.',
            ]);
        }

        // NOMINAL SETIAP JENIS PEMBAYARAN
        $nominalTagihan = [
            'pendaftaran' => 50000,
            'spp' => $nominalSpp,
            'buku' => 25000,
        ];

        // SIMPAN SETIAP TAGIHAN SEBAGAI DATA TERPISAH
        DB::transaction(function () use (
            $jenisPembayaran,
            $nominalTagihan,
            $siswa,
            $periode,
            $data
        ) {
            foreach ($jenisPembayaran as $jenis) {

                Pembayaran::create([
                    'pembayaran_id' => Pembayaran::generateId(),
                    'siswa_id' => $siswa->siswa_id,
                    'jenis_pembayaran' => $jenis,
                    'periode' => $jenis === 'spp' ? $periode : null,
                    'jumlah_tagihan' => $nominalTagihan[$jenis],
                    'jumlah_bayar' => 0,
                    'tanggal_jatuh_tempo' => $data['tanggal_jatuh_tempo'],
                    'tanggal_bayar' => null,
                    'metode_pembayaran' => null,
                    'bukti_pembayaran' => null,
                    'status' => 'belum_bayar',
                    'catatan' => $data['catatan'] ?? null,
                ]);
            }
        });

        Alert::success('Success!', 'New Payment Added!')->flash();

        return redirect()->route('pembayaran.index');
    }

    // MENGUBAH DATA TAGIHAN
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,siswa_id',
            'jenis_pembayaran' => 'required|in:' . implode(',', array_keys(Pembayaran::JENIS)),
            'periode' => 'nullable|string|max:50',
            'jumlah_tagihan' => 'required|integer|min:1',
            'tanggal_jatuh_tempo' => 'nullable|date',
            'catatan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data, $id) {

            $pembayaran = Pembayaran::where('pembayaran_id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            $jumlahSudahDibayar = (int) $pembayaran->jumlah_bayar;
            $jumlahTagihanBaru = (int) $data['jumlah_tagihan'];

            // TAGIHAN TIDAK BOLEH LEBIH KECIL DARI PEMBAYARAN
            if ($jumlahTagihanBaru < $jumlahSudahDibayar) {
                throw ValidationException::withMessages([
                    'jumlah_tagihan' => 'Jumlah tagihan tidak boleh lebih kecil dari jumlah yang sudah dibayar.',
                ]);
            }

            // TENTUKAN STATUS PEMBAYARAN
            if ($jumlahSudahDibayar >= $jumlahTagihanBaru) {
                $status = 'lunas';
            } elseif ($jumlahSudahDibayar > 0) {
                $status = 'sebagian';
            } else {
                $status = 'belum_bayar';
            }

            // UPDATE DATA TAGIHAN
            $pembayaran->update([
                'siswa_id' => $data['siswa_id'],
                'jenis_pembayaran' => $data['jenis_pembayaran'],
                'periode' => $data['periode'] ?? null,
                'jumlah_tagihan' => $jumlahTagihanBaru,
                'tanggal_jatuh_tempo' => $data['tanggal_jatuh_tempo'] ?? null,
                'status' => $status,
                'catatan' => $data['catatan'] ?? null,
            ]);
        });

        Alert::success('Success!', 'Payment Data Updated!')->flash();

        return redirect()->route('pembayaran.index');
    }

    // MENGHAPUS DATA PEMBAYARAN
    public function delete($id)
    {
        $pembayaran = Pembayaran::with('detailPembayarans')
            ->findOrFail($id);

        // KUMPULKAN BUKTI PEMBAYARAN
        $daftarBukti = collect([
            $pembayaran->bukti_pembayaran
        ]);

        foreach ($pembayaran->detailPembayarans as $detail) {
            $daftarBukti->push($detail->bukti_pembayaran);
        }

        // HAPUS TAGIHAN DAN DETAIL
        DB::transaction(function () use ($pembayaran) {
            $pembayaran->delete();
        });

        // HAPUS FILE BUKTI DARI STORAGE
        foreach ($daftarBukti->filter()->unique() as $bukti) {
            Storage::disk('public')->delete($bukti);
        }

        Alert::success('Success!', 'Payment Data Deleted!')->flash();

        return redirect()->route('pembayaran.index');
    }

    // MENAMPILKAN RIWAYAT PEMBAYARAN SISWA
    public function riwayat($id)
    {
        $siswa = Siswa::where('siswa_id', $id)->firstOrFail();

        $pembayarans = Pembayaran::with([
            'detailPembayarans' => function ($query) {
                $query->orderBy('tanggal_bayar')
                    ->orderBy('created_at');
            }
        ])
            ->where('siswa_id', $id)
            ->get();

        return view('pembayaran.riwayat', compact('siswa', 'pembayarans'));
    }

    // Menampilkan file bukti pembayaran (tidak bergantung pada symlink public/storage)
    public function bukti(Request $request)
    {
        $path = (string) $request->query('path');

        abort_if(
            ! str_starts_with($path, 'bukti-pembayaran/') || str_contains($path, '..'),
            404
        );

        $lokasi = storage_path('app/public/' . $path);

        abort_unless(is_file($lokasi), 404);

        return response()->file($lokasi);
    }
}
