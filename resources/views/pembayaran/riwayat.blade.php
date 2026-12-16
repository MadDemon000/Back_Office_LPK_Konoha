@extends('layout')

@section('title','Riwayat Pembayaran')

@section('content')

    <div>

        
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2">
                    <span class="h-7 w-1 rounded-full bg-[#C82036]"></span>
                    <h1 class="text-2xl font-bold tracking-tight text-[#142344]">
                        Riwayat Pembayaran
                    </h1>
                </div>
                <p class="ml-3 text-sm text-gray-500">
                    Daftar riwayat tagihan dan transaksi pembayaran siswa.
                </p>
            </div>

            <a href="{{ route('pembayaran.index') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
        </div>

        
        <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-[#142344]">
                Informasi Siswa
            </h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <p class="text-sm text-gray-500">ID Siswa</p>
                    <p class="font-semibold text-gray-800">
                        {{ $siswa->siswa_id }}

                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Nama Siswa</p>
                    <p class="font-semibold text-gray-800">
                        {{ $siswa->nama }}

                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Tingkat</p>
                    <p class="font-semibold text-gray-800">
                        {{ $siswa->tingkat }}

                    </p>
                </div>
            </div>
        </div>

        
        <?php
            $totalTagihan = $pembayarans->sum('jumlah_tagihan');
            $totalDibayar = $pembayarans->sum('jumlah_bayar');
            $sisaTagihan = $totalTagihan - $totalDibayar;
        ?>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Tagihan</p>
                <h3 class="mt-2 text-xl font-bold text-[#142344]">
                    Rp{{ number_format($totalTagihan, 0, ',', '.') }}

                </h3>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Dibayar</p>
                <h3 class="mt-2 text-xl font-bold text-green-600">
                    Rp{{ number_format($totalDibayar, 0, ',', '.') }}

                </h3>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Sisa Tagihan</p>
                <h3 class="mt-2 text-xl font-bold text-red-600">
                    Rp{{ number_format($sisaTagihan, 0, ',', '.') }}

                </h3>
            </div>

        </div>

        
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">
                <h2 class="font-bold text-[#142344]">
                    Daftar Tagihan
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">

                    <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                        <tr>
                            <th class="px-5 py-4">No</th>
                            <th class="px-5 py-4">ID Tagihan</th>
                            <th class="px-5 py-4">Jenis</th>
                            <th class="px-5 py-4">Periode</th>
                            <th class="px-5 py-4">Total Tagihan</th>
                            <th class="px-5 py-4">Dibayar</th>
                            <th class="px-5 py-4">Sisa</th>
                            <th class="px-5 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($pembayarans as $index => $item)

                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4">
                                    {{ $index + 1 }}

                                </td>

                                <td class="px-5 py-4 font-medium text-gray-800">
                                    {{ $item->pembayaran_id }}

                                </td>

                                <td class="px-5 py-4 capitalize">
                                    {{ $item->jenis_pembayaran }}

                                </td>

                                <td class="px-5 py-4">
                                    {{ $item->periode ?? '-' }}

                                </td>

                                <td class="px-5 py-4">
                                    Rp{{ number_format($item->jumlah_tagihan, 0, ',', '.') }}

                                </td>

                                <td class="px-5 py-4 text-green-600">
                                    Rp{{ number_format($item->jumlah_bayar, 0, ',', '.') }}

                                </td>

                                <td class="px-5 py-4 text-red-600">
                                    Rp{{ number_format($item->jumlah_tagihan - $item->jumlah_bayar, 0, ',', '.') }}

                                </td>

                                <td class="px-5 py-4">
                                    @if($item->status == 'lunas')
                                        <span
                                            class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Lunas
                                        </span>
                                    @elseif($item->status == 'sebagian')
                                        <span
                                            class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                            Sebagian
                                        </span>
                                    @else
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                            Belum Bayar
                                        </span>
                                    @endif
                                </td>
                            </tr>

                            
                            <tr class="bg-gray-50">
                                <td colspan="8" class="px-5 py-4">

                                    <p class="mb-3 font-semibold text-[#142344]">
                                        Detail Transaksi Pembayaran
                                    </p>

                                    @if($item->detailPembayarans->count() > 0)
                                        <div class="overflow-x-auto">
                                            <table class="w-full text-left text-xs">

                                                <thead class="text-gray-500">
                                                    <tr>
                                                        <th class="px-3 py-2">Tanggal Bayar</th>
                                                        <th class="px-3 py-2">Jumlah Bayar</th>
                                                        <th class="px-3 py-2">Metode</th>
                                                        <th class="px-3 py-2">Bukti</th>
                                                        <th class="px-3 py-2">Catatan</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="divide-y divide-gray-200">

                                                    @foreach($item->detailPembayarans as $detail)
                                                        <tr>
                                                            <td class="px-3 py-3">
                                                                {{ \Carbon\Carbon::parse($detail->tanggal_bayar)->format('d-m-Y') }}

                                                            </td>

                                                            <td class="px-3 py-3 font-semibold text-green-600">
                                                                Rp{{ number_format($detail->jumlah_bayar, 0, ',', '.') }}

                                                            </td>

                                                            <td class="px-3 py-3 capitalize">
                                                                {{ $detail->metode_pembayaran ?? '-' }}

                                                            </td>

                                                            <td class="px-3 py-3">
                                                                @if($detail->bukti_pembayaran)
                                                                    <button type="button"
                                                                        onclick="lihatBukti('{{ route('pembayaran.bukti', ['path' => $detail->bukti_pembayaran]) }}')"
                                                                        class="inline-flex items-center gap-2 rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">

                                                                        <svg class="h-4 w-4" fill="none"
                                                                            stroke="currentColor" viewBox="0 0 24 24"
                                                                            stroke-width="2">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7Z" />
                                                                            <circle cx="12" cy="12" r="3" />
                                                                        </svg>

                                                                        Lihat Bukti
                                                                    </button>
                                                                @else
                                                                    <span class="text-gray-400">Belum ada bukti</span>
                                                                @endif
                                                            </td>

                                                            <td class="px-3 py-3">
                                                                {{ $detail->catatan ?? '-' }}

                                                            </td>
                                                        </tr>
                                                    @endforeach

                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <p class="text-sm text-gray-500">
                                            Belum ada transaksi pembayaran.
                                        </p>
                                    @endif

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="px-5 py-8 text-center text-gray-500">
                                    Belum ada data pembayaran siswa.
                                </td>
                            </tr>

                        @endif

                    </tbody>
                </table>
            </div>
        </div>

    </div>
@include('pembayaran.modal-bukti')
@endsection

