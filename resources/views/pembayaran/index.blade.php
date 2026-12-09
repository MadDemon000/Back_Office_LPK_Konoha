@extends('layout')

@section('title', 'Pembayaran')

@section('content')

    @php
        $totalPembayaran = $pembayarans->count();
        $sudahDibayar = $pembayarans->where('status', 'lunas')->count();
        $belumDibayar = $pembayarans->where('status', 'belum_bayar')->count();
        $sebagianDibayar = $pembayarans->where('status', 'sebagian')->count();
    @endphp

    <div class="min-h-full bg-[#F1F4F9] p-5 md:p-7 lg:p-8">

        {{-- HEADER --}}
        <div class="mb-8 flex flex-col justify-between gap-5 md:flex-row md:items-center">
            <div>
                <div class="mb-2 flex items-center gap-2">
                    <span class="h-7 w-1 rounded-full bg-[#C82036]"></span>
                    <h1 class="text-2xl font-bold tracking-tight text-[#142344]">
                        Manajemen Pembayaran
                    </h1>
                </div>

                <p class="ml-3 text-sm text-gray-500">
                    Kelola dan pantau pembayaran siswa LPK Konoha.
                </p>
            </div>

            {{-- MODAL TAMBAH TAGIHAN --}}
            @include('pembayaran.modal', ['siswas' => $siswas])
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div
                class="mb-5 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                <div class="flex-1">
                    <p class="font-semibold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>

                <button type="button" onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">
                    &times;
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <div class="flex-1">
                    <p class="font-semibold">Gagal!</p>
                    <p>{{ session('error') }}</p>
                </div>

                <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">
                    &times;
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>

                <ul class="ms-5 list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- STATISTIK --}}
        <div class="mb-7 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

            {{-- TOTAL --}}
            <div
                class="rounded-2xl border border-[#142344]/10 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Pembayaran</p>
                        <h2 class="mt-2 text-3xl font-bold text-[#142344]">
                            {{ $totalPembayaran }}
                        </h2>
                        <p class="mt-1 text-xs text-gray-400">Kelompok pembayaran</p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#EAF0FA] text-[#142344]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path stroke-linecap="round" d="M3 10h18M7 15h3" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- LUNAS --}}
            <div
                class="rounded-2xl border border-[#142344]/10 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Sudah Lunas</p>
                        <h2 class="mt-2 text-3xl font-bold text-green-700">
                            {{ $sudahDibayar }}
                        </h2>
                        <p class="mt-1 text-xs text-gray-400">Kelompok pembayaran lunas</p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m5 2a8 8 0 11-16 0 8 8 0 0116 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- BELUM LUNAS --}}
            <div
                class="rounded-2xl border border-[#142344]/10 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Belum Dibayar</p>
                        <h2 class="mt-2 text-3xl font-bold text-[#C82036]">
                            {{ $belumDibayar + $sebagianDibayar }}
                        </h2>
                        <p class="mt-1 text-xs text-gray-400">Termasuk pembayaran sebagian</p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#FCEDEF] text-[#C82036]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" d="M12 8v4m0 4h.01" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- TABEL PEMBAYARAN --}}
        <div class="overflow-hidden rounded-2xl border border-[#142344]/10 bg-white shadow-sm">

            {{-- HEADER TABEL --}}
            <div class="border-b border-gray-100 p-5">
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-[#142344]">Daftar Pembayaran</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Data tagihan dikelompokkan berdasarkan siswa dan jenis pembayaran.
                    </p>
                </div>

                {{-- SEARCH DAN FILTER --}}
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">

                    <div class="relative w-full md:max-w-md">
                        <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m16 16 4 4" />
                        </svg>

                        <input type="text" id="searchPembayaran" placeholder="Cari ID tagihan, nama siswa, atau bulan"
                            class="w-full rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-10 pr-4 text-sm text-[#142344] outline-none transition placeholder:text-gray-400 focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <select id="filterJenis"
                            class="w-full rounded-xl border border-[#142344]/15 bg-[#F8FAFC] px-4 py-3 text-sm text-[#142344] outline-none focus:border-[#C82036]">
                            <option value="">Semua Jenis</option>
                            <option value="pendaftaran">Pendaftaran</option>
                            <option value="spp">SPP</option>
                            <option value="buku">Buku</option>
                            <option value="seragam">Seragam</option>
                            <option value="lainnya">Lainnya</option>
                        </select>

                        <select id="filterStatus"
                            class="w-full rounded-xl border border-[#142344]/15 bg-[#F8FAFC] px-4 py-3 text-sm text-[#142344] outline-none focus:border-[#C82036]">
                            <option value="">Semua Status</option>
                            <option value="lunas">Lunas</option>
                            <option value="sebagian">Sebagian</option>
                            <option value="belum_bayar">Belum Dibayar</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- ISI TABEL --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#142344] text-xs uppercase tracking-wider text-white">
                        <tr>
                            <th class="whitespace-nowrap px-5 py-4">No</th>
                            <th class="whitespace-nowrap px-5 py-4">ID Tagihan</th>
                            <th class="whitespace-nowrap px-5 py-4">ID Siswa</th>
                            <th class="whitespace-nowrap px-5 py-4">Nama Siswa</th>
                            <th class="whitespace-nowrap px-5 py-4">Tingkat</th>
                            <th class="whitespace-nowrap px-5 py-4">Jenis Pembayaran</th>
                            <th class="whitespace-nowrap px-5 py-4">Bulan</th>
                            <th class="whitespace-nowrap px-5 py-4">Jumlah Tagihan</th>
                            <th class="whitespace-nowrap px-5 py-4">Jatuh Tempo</th>
                            <th class="whitespace-nowrap px-5 py-4">Terbayar</th>
                            <th class="whitespace-nowrap px-5 py-4">Sisa Tagihan</th>
                            <th class="whitespace-nowrap px-5 py-4">Status</th>
                            <th class="whitespace-nowrap px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="tabelPembayaran" class="divide-y divide-gray-100">

                        @forelse ($pembayarans as $index => $pembayaran)
                            <tr class="transition duration-150 hover:bg-[#F5A8B7]/10"
                                data-jenis="{{ strtolower($pembayaran->jenis_pembayaran ?? '') }}"
                                data-status="{{ $pembayaran->status }}">

                                <td class="px-5 py-4 text-gray-500">{{ $index + 1 }}</td>

                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">
                                    <div class="max-w-xs whitespace-normal">
                                        {{ $pembayaran->daftar_pembayaran_id }}
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                    {{ $pembayaran->siswa_id }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">
                                    {{ $pembayaran->siswa->nama ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                    {{ $pembayaran->siswa->tingkat ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                    {{ ucfirst(str_replace('_', ' ', $pembayaran->jenis_pembayaran)) }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                    {{ $pembayaran->periode ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">
                                    Rp{{ number_format($pembayaran->jumlah_tagihan, 0, ',', '.') }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-gray-500">
                                    {{ $pembayaran->tanggal_jatuh_tempo
                                        ? \Carbon\Carbon::parse($pembayaran->tanggal_jatuh_tempo)->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-green-700">
                                    Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#C82036]">
                                    Rp{{ number_format($pembayaran->sisa_tagihan, 0, ',', '.') }}
                                </td>

                                {{-- STATUS --}}
                                <td class="whitespace-nowrap px-5 py-4">
                                    @if ($pembayaran->status == 'lunas')
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-600"></span>
                                            Lunas
                                        </span>
                                    @elseif ($pembayaran->status == 'sebagian')
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                                            Sebagian
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-yellow-500"></span>
                                            Belum Dibayar
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="whitespace-nowrap px-5 py-4 text-center">
                                    <div class="flex flex-col items-center gap-2">

                                        <a href="{{ route('pembayaran.riwayat', $pembayaran->siswa_id) }}"
                                            class="rounded-lg bg-blue-100 px-3 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-200">
                                            Riwayat
                                        </a>

                                        @php
                                            $tagihanBelumLunas = $pembayaran->pembayaran_items->filter(function (
                                                $item,
                                            ) {
                                                return $item->jumlah_bayar < $item->jumlah_tagihan;
                                            });
                                        @endphp

                                        @forelse ($tagihanBelumLunas as $item)
                                            <button type="button"
                                                class="btnBayar rounded-lg bg-[#142344] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#C82036]"
                                                data-id="{{ $item->pembayaran_id }}"
                                                data-nama="{{ $pembayaran->siswa->nama ?? '-' }}"
                                                data-jenis="{{ ucfirst(str_replace('_', ' ', $item->jenis_pembayaran)) }}"
                                                data-periode="{{ $item->periode ?? '-' }}"
                                                data-tagihan="{{ $item->jumlah_tagihan }}"
                                                data-terbayar="{{ $item->jumlah_bayar }}"
                                                data-sisa="{{ $item->jumlah_tagihan - $item->jumlah_bayar }}">
                                                Bayar {{ $item->periode ?? ucfirst($item->jenis_pembayaran) }}
                                            </button>
                                        @empty
                                            <span class="text-xs font-medium text-gray-400">Selesai</span>
                                        @endforelse

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="px-5 py-10 text-center text-sm text-gray-500">
                                    Belum ada data pembayaran.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- FOOTER --}}
            <div class="border-t border-gray-100 bg-[#FAFBFD] px-5 py-4">
                <p class="text-xs text-gray-500">
                    Menampilkan
                    <span id="jumlahTampil">{{ $totalPembayaran }}</span>
                    data pembayaran.
                </p>
            </div>
        </div>

        {{-- INFORMASI --}}
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-[#142344]/10 bg-white p-4 shadow-sm">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#EAF0FA]">
                <svg class="h-5 w-5 text-[#C82036]" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    stroke-width="1.8">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" d="M12 11v5m0-8h.01" />
                </svg>
            </div>

            <div>
                <h3 class="text-sm font-bold text-[#142344]">Informasi Pembayaran</h3>
                <p class="mt-1 text-sm leading-relaxed text-gray-500">
                    Data pembayaran dikelompokkan berdasarkan siswa dan jenis pembayaran.
                    Bulan dengan jenis pembayaran yang sama akan digabungkan.
                    Tombol Bayar akan mencatat pembayaran untuk setiap tagihan secara terpisah.
                </p>
            </div>
        </div>

    </div>

    {{-- MODAL CATAT PEMBAYARAN --}}
    <div id="modalBayar" tabindex="-1"
        class="fixed inset-0 z-60 hidden items-center justify-center overflow-y-auto bg-[#142344]/70 p-4 backdrop-blur-sm">

        <div class="relative my-auto w-full max-w-lg">
            <div class="overflow-hidden rounded-2xl bg-white shadow-2xl">

                {{-- HEADER MODAL --}}
                <div class="bg-[#142344] px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-widest text-[#F5A8B7]">
                                LPK Konoha
                            </span>

                            <h3 class="mt-1 text-xl font-bold text-white">
                                Catat Pembayaran
                            </h3>

                            <p class="mt-1 text-sm text-slate-300">
                                Masukkan pembayaran yang diterima dari siswa.
                            </p>
                        </div>

                        <button type="button" id="tutupModal"
                            class="rounded-lg p-2 text-white/70 transition hover:bg-white/10 hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- FORM PEMBAYARAN --}}
                <form action="{{ route('detail-pembayaran.store') }}" method="POST" enctype="multipart/form-data"
                    class="p-6">

                    @csrf

                    <div class="max-h-[65vh] space-y-5 overflow-y-auto pr-2">

                        <input type="hidden" name="pembayaran_id" id="bayarPembayaranId">

                        {{-- INFORMASI SISWA --}}
                        <div class="rounded-xl border border-[#142344]/10 bg-[#F8FAFC] p-4">
                            <div class="mb-3">
                                <p class="text-xs font-medium text-gray-500">Nama Siswa</p>
                                <p id="bayarNamaSiswa" class="mt-1 font-bold text-[#142344]">-</p>
                            </div>

                            <div class="mb-3">
                                <p class="text-xs font-medium text-gray-500">Jenis Tagihan</p>
                                <p id="bayarJenisTagihan" class="mt-1 font-semibold text-[#142344]">-</p>
                            </div>

                            <div>
                                <p class="text-xs font-medium text-gray-500">Periode</p>
                                <p id="bayarPeriode" class="mt-1 font-semibold text-[#142344]">-</p>
                            </div>
                        </div>

                        {{-- RINGKASAN TAGIHAN --}}
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl border border-gray-200 p-3">
                                <p class="text-xs text-gray-500">Total Tagihan</p>
                                <p id="bayarTotalTagihan" class="mt-1 font-bold text-[#142344]">Rp0</p>
                            </div>

                            <div class="rounded-xl border border-green-200 bg-green-50 p-3">
                                <p class="text-xs text-green-700">Sudah Dibayar</p>
                                <p id="bayarSudahDibayar" class="mt-1 font-bold text-green-700">Rp0</p>
                            </div>
                        </div>

                        {{-- SISA TAGIHAN --}}
                        <div class="rounded-xl border border-[#C82036]/20 bg-[#C82036]/5 p-4">
                            <p class="text-sm font-semibold text-[#142344]">Sisa Tagihan</p>
                            <p id="bayarSisaTagihan" class="mt-1 text-2xl font-extrabold text-[#C82036]">
                                Rp0
                            </p>
                        </div>

                        {{-- JUMLAH BAYAR --}}
                        <div>
                            <label for="bayarJumlah" class="mb-2 block text-sm font-semibold text-[#142344]">
                                Jumlah Pembayaran
                            </label>

                            <input type="number" name="jumlah_bayar" id="bayarJumlah" min="1" step="1"
                                required placeholder="Masukkan nominal pembayaran"
                                class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">

                            <p class="mt-1 text-xs text-gray-400">
                                Nominal tidak boleh melebihi sisa tagihan.
                            </p>

                            @error('jumlah_bayar')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- TANGGAL BAYAR --}}
                        <div>
                            <label for="tanggal_bayar" class="mb-2 block text-sm font-semibold text-[#142344]">
                                Tanggal Pembayaran
                            </label>

                            <input type="date" name="tanggal_bayar" id="tanggal_bayar" value="{{ date('Y-m-d') }}"
                                required
                                class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">

                            @error('tanggal_bayar')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- METODE PEMBAYARAN --}}
                        <div>
                            <label for="metode_pembayaran" class="mb-2 block text-sm font-semibold text-[#142344]">
                                Metode Pembayaran
                            </label>

                            <select name="metode_pembayaran" id="metode_pembayaran"
                                class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">
                                <option value="">Pilih Metode Pembayaran</option>
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer</option>
                                <option value="qris">QRIS</option>
                            </select>

                            @error('metode_pembayaran')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- BUKTI PEMBAYARAN --}}
                        <div>
                            <label for="bukti_pembayaran" class="mb-2 block text-sm font-semibold text-[#142344]">
                                Bukti Pembayaran
                            </label>

                            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran"
                                accept=".jpg,.jpeg,.png,.pdf"
                                class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] file:mr-3 file:rounded-md file:border-0 file:bg-[#142344] file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white">

                            <p class="mt-1 text-xs text-gray-400">
                                Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.
                            </p>

                            @error('bukti_pembayaran')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- CATATAN --}}
                        <div>
                            <label for="catatanBayar" class="mb-2 block text-sm font-semibold text-[#142344]">
                                Catatan
                            </label>

                            <textarea name="catatan" id="catatanBayar" rows="3" placeholder="Masukkan catatan pembayaran (opsional)"
                                class="w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10"></textarea>

                            @error('catatan')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- TOMBOL MODAL --}}
                    <div class="mt-7 flex justify-end gap-3 border-t border-slate-200 pt-5">
                        <button type="button" id="batalModal"
                            class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                            Batal
                        </button>

                        <button type="submit"
                            class="rounded-lg bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#a7192c]">
                            Simpan Pembayaran
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    {{-- JAVASCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // 1. PENCARIAN DAN FILTER
            const searchInput = document.getElementById('searchPembayaran');
            const filterJenis = document.getElementById('filterJenis');
            const filterStatus = document.getElementById('filterStatus');
            const jumlahTampil = document.getElementById('jumlahTampil');

            const rows = document.querySelectorAll('#tabelPembayaran tr[data-status]');

            function terapkanFilter() {
                const keyword = searchInput.value.toLowerCase().trim();
                const jenis = filterJenis.value;
                const status = filterStatus.value;

                let totalTampil = 0;

                rows.forEach(function(row) {
                    const teksBaris = row.textContent.toLowerCase();

                    const cocokPencarian = teksBaris.includes(keyword);
                    const cocokJenis = !jenis || row.dataset.jenis === jenis;
                    const cocokStatus = !status || row.dataset.status === status;

                    const tampilkan = cocokPencarian && cocokJenis && cocokStatus;

                    row.style.display = tampilkan ? '' : 'none';

                    if (tampilkan) {
                        totalTampil++;
                    }
                });

                jumlahTampil.textContent = totalTampil;
            }

            searchInput.addEventListener('input', terapkanFilter);
            filterJenis.addEventListener('change', terapkanFilter);
            filterStatus.addEventListener('change', terapkanFilter);

            // 2. ELEMENT MODAL
            const modal = document.getElementById('modalBayar');

            const inputId = document.getElementById('bayarPembayaranId');
            const inputNama = document.getElementById('bayarNamaSiswa');
            const inputJenis = document.getElementById('bayarJenisTagihan');
            const inputPeriode = document.getElementById('bayarPeriode');

            const inputTotal = document.getElementById('bayarTotalTagihan');
            const inputTerbayar = document.getElementById('bayarSudahDibayar');
            const inputSisa = document.getElementById('bayarSisaTagihan');

            const inputJumlah = document.getElementById('bayarJumlah');

            const tombolTutup = document.getElementById('tutupModal');
            const tombolBatal = document.getElementById('batalModal');

            // 3. FORMAT RUPIAH
            function formatRupiah(nominal) {
                return 'Rp' + new Intl.NumberFormat('id-ID').format(nominal);
            }

            // 4. MEMBUKA MODAL
            function bukaModalPembayaran(data) {
                const tagihan = Number(data.tagihan);
                const terbayar = Number(data.terbayar);
                const sisa = Number(data.sisa);

                inputId.value = data.id;
                inputNama.textContent = data.nama;
                inputJenis.textContent = data.jenis;
                inputPeriode.textContent = data.periode;

                inputTotal.textContent = formatRupiah(tagihan);
                inputTerbayar.textContent = formatRupiah(terbayar);
                inputSisa.textContent = formatRupiah(sisa);

                inputJumlah.value = '';
                inputJumlah.max = sisa;

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            // 5. TOMBOL BAYAR
            document.querySelectorAll('.btnBayar').forEach(function(button) {
                button.addEventListener('click', function() {
                    bukaModalPembayaran({
                        id: this.dataset.id,
                        nama: this.dataset.nama,
                        jenis: this.dataset.jenis,
                        periode: this.dataset.periode,
                        tagihan: this.dataset.tagihan,
                        terbayar: this.dataset.terbayar,
                        sisa: this.dataset.sisa
                    });
                });
            });

            // 6. MENUTUP MODAL
            function tutupModalPembayaran() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            tombolTutup.addEventListener('click', tutupModalPembayaran);
            tombolBatal.addEventListener('click', tutupModalPembayaran);

            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    tutupModalPembayaran();
                }
            });

            // 7. BATAS NOMINAL PEMBAYARAN
            inputJumlah.addEventListener('input', function() {
                const sisa = Number(this.max);
                const jumlah = Number(this.value);

                if (jumlah > sisa) {
                    this.value = sisa;
                }

                if (jumlah < 0) {
                    this.value = '';
                }
            });

        });
    </script>

@endsection
