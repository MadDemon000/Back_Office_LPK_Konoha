<?php
namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\DetailPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class DetailPembayaranController extends Controller
// MENYIMPAN DETAIL PEMBAYARAN
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'pembayaran_id' => 'required|exists:pembayarans,pembayaran_id',
            'jumlah_bayar' => 'required|integer|min:1',
            'tanggal_bayar' => 'required|date',
            'metode_pembayaran' => 'nullable|in:tunai,transfer,qris',
            'bukti_pembayaran' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
            'catatan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $data) {

            // AMBIL TAGIHAN DAN KUNCI DATA
            $pembayaran = Pembayaran::where(
                'pembayaran_id',
                $data['pembayaran_id']
            )->lockForUpdate()->firstOrFail();

            // HITUNG SISA TAGIHAN
            $sisaTagihan = $pembayaran->jumlah_tagihan - $pembayaran->jumlah_bayar;

            // CEK JUMLAH PEMBAYARAN
            if ($data['jumlah_bayar'] > $sisaTagihan) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => 'Jumlah pembayaran melebihi sisa tagihan.',
                ]);
            }

            // UPLOAD BUKTI PEMBAYARAN
            $bukti = null;

            if ($request->hasFile('bukti_pembayaran')) {
                $bukti = $request->file('bukti_pembayaran')
                    ->store('bukti-pembayaran', 'public');
            }

            // SIMPAN DETAIL PEMBAYARAN
            DetailPembayaran::create([
                'pembayaran_id' => $pembayaran->pembayaran_id,
                'jumlah_bayar' => $data['jumlah_bayar'],
                'tanggal_bayar' => $data['tanggal_bayar'],
                'metode_pembayaran' => $data['metode_pembayaran'] ?? null,
                'bukti_pembayaran' => $bukti,
                'catatan' => $data['catatan'] ?? null,
            ]);

            // UPDATE TOTAL PEMBAYARAN
            $pembayaran->jumlah_bayar += $data['jumlah_bayar'];

            // TENTUKAN STATUS
            if ($pembayaran->jumlah_bayar >= $pembayaran->jumlah_tagihan) {
                $pembayaran->status = 'lunas';
            } elseif ($pembayaran->jumlah_bayar > 0) {
                $pembayaran->status = 'sebagian';
            } else {
                $pembayaran->status = 'belum_bayar';
            }

            $pembayaran->tanggal_bayar = $data['tanggal_bayar'];
            $pembayaran->metode_pembayaran = $data['metode_pembayaran'] ?? null;

            if ($bukti) {
                $pembayaran->bukti_pembayaran = $bukti;
            }

            $pembayaran->save();
        });

        // KEMBALI KE HALAMAN SEBELUMNYA
        return redirect()->back()->with(
            'success',
            'Pembayaran berhasil disimpan.'
        );
    }

}