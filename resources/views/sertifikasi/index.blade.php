@extends('layout')

@section('content')
    @php
        $totalSiswa = $siswas->count();

        $sudahDiterbitkan = $siswas
            ->filter(function ($siswa) {
                return $siswa->status == 'lulus' && $siswa->sertifikasis->isNotEmpty();
            })
            ->count();

        $belumDiterbitkan = $totalSiswa - $sudahDiterbitkan;
    @endphp

    {{-- NOTIFIKASI BERHASIL --}}
    @if (session('success'))
        <div class="flex items-center gap-3 p-4 mb-5 text-sm text-green-800 bg-green-50 border border-green-200 rounded-xl"
            role="alert">
            <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16Zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4Z"
                    clip-rule="evenodd" />
            </svg>

            <div class="flex-1">
                <p class="font-semibold">Berhasil!</p>
                <p>{{ session('success') }}</p>
            </div>

            <button type="button" onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">
                &times;
            </button>
        </div>
    @endif

    {{-- NOTIFIKASI GAGAL --}}
    @if (session('error'))
        <div class="flex items-center gap-3 p-4 mb-5 text-sm text-red-800 bg-red-50 border border-red-200 rounded-xl"
            role="alert">
            <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16Zm-1-11a1 1 0 112 0v3a1 1 0 11-2 0V7Zm1 5a1.25 1.25 0 100 2.5A1.25 1.25 0 0010 12Z"
                    clip-rule="evenodd" />
            </svg>

            <div class="flex-1">
                <p class="font-semibold">Gagal!</p>
                <p>{{ session('error') }}</p>
            </div>

            <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">
                &times;
            </button>
        </div>
    @endif

    {{-- NOTIFIKASI VALIDASI --}}
    @if ($errors->any())
        <div class="p-4 mb-5 text-sm text-red-800 bg-red-50 border border-red-200 rounded-xl" role="alert">
            <p class="font-semibold mb-2">Periksa kembali data berikut:</p>

            <ul class="list-disc ms-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="min-h-full bg-[#F1F4F9] p-5 md:p-7 lg:p-8">

        {{-- HEADER --}}
        <div class="mb-8 flex flex-col justify-between gap-5 md:flex-row md:items-center">
            <div>
                <div class="mb-2 flex items-center gap-2">
                    <span class="h-7 w-1 rounded-full bg-[#C82036]"></span>
                    <h1 class="text-2xl font-bold tracking-tight text-[#142344]">
                        Manajemen Sertifikasi
                    </h1>
                </div>

                <p class="ml-3 text-sm text-gray-500">
                    Kelola dan terbitkan sertifikat kelulusan siswa LPK Konoha.
                </p>
            </div>

            {{-- MODAL TAMBAH SERTIFIKAT --}}
            @include('sertifikasi.modal')
        </div>

        {{-- STATISTIK --}}
        <div class="mb-7 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

            {{-- TOTAL SISWA --}}
            <div
                class="group cursor-pointer rounded-2xl border border-[#142344]/10 bg-white p-6 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1.5 hover:border-[#142344]/30 hover:shadow-xl hover:shadow-[#142344]/10">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Siswa</p>
                        <h2 class="mt-2 text-3xl font-bold text-[#142344]">
                            {{ $totalSiswa }}
                        </h2>
                        <p class="mt-1 text-xs text-gray-400">Data siswa terdaftar</p>
                    </div>

                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EAF0FA] text-[#142344] transition-all duration-300 group-hover:scale-110 group-hover:rotate-6 group-hover:bg-[#142344] group-hover:text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a4 4 0 00-5.5-3.7M9 20H2v-2a4 4 0 017.5-1.7M16 3.1a4 4 0 010 7.8M8 3.1a4 4 0 000 7.8M9 20v-2a4 4 0 018 0v2" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- SUDAH DITERBITKAN --}}
            <div
                class="group cursor-pointer rounded-2xl border border-[#142344]/10 bg-white p-6 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1.5 hover:border-green-600/40 hover:shadow-xl hover:shadow-green-700/10">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Sudah Diterbitkan</p>
                        <h2 class="mt-2 text-3xl font-bold text-green-700">
                            {{ $sudahDiterbitkan }}
                        </h2>
                        <p class="mt-1 text-xs text-gray-400">Sertifikat berhasil diterbitkan</p>
                    </div>

                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-700 transition-all duration-300 group-hover:scale-110 group-hover:rotate-6 group-hover:bg-green-700 group-hover:text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m-2-7l2.2 1.1 2.4-.1.9 2.2 2 1.4-.5 2.4.5 2.4-2 1.4-.9 2.2-2.4-.1L12 21l-2.2-1.1-2.4.1-.9-2.2-2-1.4.5-2.4-.5-2.4 2-1.4.9-2.2 2.4.1L12 3z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- BELUM DITERBITKAN --}}
            <div
                class="group cursor-pointer rounded-2xl border border-[#142344]/10 bg-white p-6 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1.5 hover:border-[#C82036]/40 hover:shadow-xl hover:shadow-[#C82036]/10">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Belum Diterbitkan</p>
                        <h2 class="mt-2 text-3xl font-bold text-[#C82036]">
                            {{ $belumDiterbitkan }}
                        </h2>
                        <p class="mt-1 text-xs text-gray-400">Menunggu penerbitan sertifikat</p>
                    </div>

                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#FCEDEF] text-[#C82036] transition-all duration-300 group-hover:scale-110 group-hover:rotate-6 group-hover:bg-[#C82036] group-hover:text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- TABEL SISWA --}}
        <div class="overflow-hidden rounded-2xl border border-[#142344]/10 bg-white shadow-sm">

            {{-- HEADER TABEL --}}
            <div class="border-b border-gray-100 p-5">
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-[#142344]">Daftar Siswa</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Pilih siswa yang telah dinyatakan lulus untuk menerbitkan sertifikat.
                    </p>
                </div>

                {{-- PENCARIAN & FILTER --}}
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">

                    {{-- SEARCH --}}
                    <div class="relative w-full md:max-w-md">
                        <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m16 16 4 4" />
                        </svg>

                        <input type="text" id="searchSiswa" placeholder="Cari nama, ID, atau batch"
                            class="w-full rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-10 pr-4 text-sm text-[#142344] outline-none transition placeholder:text-gray-400 focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">
                    </div>

                    {{-- FILTER --}}
                    <div class="flex gap-3">

                        {{-- FILTER TINGKAT --}}
                        <div class="relative">
                            <select id="filterTingkat"
                                class="w-full appearance-none rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-4 pr-10 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">
                                <option value="">Semua tingkat</option>
                                @foreach ($siswas->pluck('tingkat')->filter()->unique()->sort() as $tingkat)
                                    <option value="{{ strtolower($tingkat) }}">{{ $tingkat }}</option>
                                @endforeach
                            </select>

                            <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </div>

                        {{-- FILTER STATUS --}}
                        <div class="relative">
                            <select id="filterStatus"
                                class="w-full appearance-none rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-4 pr-10 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">
                                <option value="">Semua Status</option>
                                <option value="sudah">Sudah Diterbitkan</option>
                                <option value="belum">Belum Diterbitkan</option>
                            </select>

                            <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ISI TABEL --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-[#142344] text-xs uppercase tracking-wider text-white">
                        <tr>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">No</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">ID Siswa</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Nama Siswa</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Email</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Tingkat</th>
                            <th class="whitespace-nowrap px-5 py-4 font-semibold">Status</th>
                            <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="tabelSiswa" class="divide-y divide-gray-100">

                        @forelse ($siswas as $index => $siswa)
                            <tr class="transition duration-150 hover:bg-[#F5A8B7]/10"
                                data-tingkat="{{ strtolower($siswa->tingkat ?? '') }}"
                                data-status="{{ $siswa->status == 'lulus' && $siswa->sertifikasis->isNotEmpty() ? 'sudah' : 'belum' }}"
                                data-batch="{{ strtolower($siswa->batch ?? '') }}">

                                {{-- NOMOR --}}
                                <td class="px-5 py-4 text-gray-500">
                                    {{ $index + 1 }}
                                </td>

                                {{-- ID SISWA --}}
                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">
                                    {{ $siswa->siswa_id }}
                                </td>

                                {{-- NAMA --}}
                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">
                                    {{ $siswa->nama }}
                                </td>

                                {{-- EMAIL --}}
                                <td class="whitespace-nowrap px-5 py-4 text-gray-500">
                                    {{ $siswa->email ?? '-' }}
                                </td>

                                {{-- TINGKAT --}}
                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex rounded-md bg-[#EAF0FA] px-3 py-1 text-xs font-semibold text-[#142344]">
                                        {{ $siswa->tingkat }}
                                    </span>
                                </td>

                                {{-- STATUS SERTIFIKAT --}}
                                <td class="px-5 py-4">
                                    @if ($siswa->status == 'lulus' && $siswa->sertifikasis->isNotEmpty())
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-600"></span>
                                            Sudah Diterbitkan
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-yellow-500"></span>
                                            Belum Diterbitkan
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="px-5 py-4 text-center">
                                    @if ($siswa->status != 'lulus')
                                        <span class="text-gray-400 text-xs font-medium">
                                            Tidak Tersedia
                                        </span>
                                    @elseif ($siswa->sertifikasis->isEmpty())
                                        <span class="text-yellow-600 text-xs font-medium">
                                            Belum Diterbitkan
                                        </span>
                                    @else
                                        <a href="{{ route('sertifikasi.cetak', $siswa->sertifikasis->first()->id_sertifikat) }}"
                                            target="_blank"
                                            class="inline-flex rounded-lg bg-[#142344] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#C82036]">
                                            Cetak Sertifikat
                                        </a>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-sm text-gray-500">
                                    Belum ada data siswa.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- FOOTER TABEL --}}
            <div class="border-t border-gray-100 bg-[#FAFBFD] px-5 py-4">
                <p class="text-xs text-gray-500">
                    Menampilkan <span id="jumlahTampil">{{ $totalSiswa }}</span> data siswa.
                </p>
            </div>

        </div>
        @include('sertifikasi.riwayat')

        {{-- INFORMASI --}}
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-[#142344]/10 bg-white p-4 shadow-sm">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#EAF0FA] text-[#142344]">
                <svg class="h-5 w-5 text-[#C82036]" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    stroke-width="1.8">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" d="M12 11v5m0-8h.01" />
                </svg>
            </div>

            <div>
                <h3 class="text-sm font-bold text-[#142344]">Informasi Sertifikasi</h3>
                <p class="mt-1 text-sm leading-relaxed text-gray-500">
                    Data siswa ditampilkan langsung dari database LPK Konoha.
                    Sertifikat hanya dapat diterbitkan untuk siswa yang telah dinyatakan lulus.
                </p>
            </div>
        </div>

    </div>

    {{-- JAVASCRIPT PENCARIAN DAN FILTER --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchSiswa');
            const filterTingkat = document.getElementById('filterTingkat');
            const filterStatus = document.getElementById('filterStatus');
            const jumlahTampil = document.getElementById('jumlahTampil');
            const rows = document.querySelectorAll('#tabelSiswa tr[data-status]');

            function terapkanFilter() {
                const keyword = searchInput.value.toLowerCase().trim();
                const tingkat = filterTingkat.value;
                const status = filterStatus.value;
                let tampil = 0;

                rows.forEach(function(row) {
                    const text = row.textContent.toLowerCase() + ' ' + (row.dataset.batch || '');

                    const cocokCari = text.includes(keyword);
                    const cocokTingkat = !tingkat || row.dataset.tingkat === tingkat;
                    const cocokStatus = !status || row.dataset.status === status;

                    const tampilkan = cocokCari && cocokTingkat && cocokStatus;

                    row.style.display = tampilkan ? '' : 'none';

                    if (tampilkan) {
                        tampil++;
                    }
                });

                if (jumlahTampil) {
                    jumlahTampil.textContent = tampil;
                }
            }

            searchInput.addEventListener('input', terapkanFilter);
            filterTingkat.addEventListener('change', terapkanFilter);
            filterStatus.addEventListener('change', terapkanFilter);
        });
    </script>
@endsection
