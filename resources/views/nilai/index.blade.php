@extends('layout')

@section('title', 'Manajemen Nilai')

@section('content')

    <div class="min-h-full bg-[#F1F4F9] p-5 md:p-7 lg:p-8">

        {{-- HEADER --}}
        <div class="mb-8 flex flex-col justify-between gap-5 md:flex-row md:items-center">
            <div>
                <div class="mb-2 flex items-center gap-2">
                    <span class="h-7 w-1 rounded-full bg-[#C82036]"></span>
                    <h1 class="text-2xl font-bold tracking-tight text-[#142344]">
                        Manajemen Nilai Siswa
                    </h1>
                </div>
                <p class="ml-3 text-sm text-gray-500">
                    Kelola nilai pembelajaran bahasa Jepang siswa LPK Konoha.
                </p>
            </div>

            <button type="button" onclick="bukaModalTambah()"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#C82036] px-5 py-3 text-sm font-semibold text-white shadow-md shadow-[#C82036]/20 transition hover:bg-[#a7192c]">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                Tambah Nilai
            </button>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div
                class="mb-5 flex items-center justify-between rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div
                class="mb-5 flex items-center justify-between rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <span>{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()">&times;</button>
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

        {{-- STATISTIK NILAI --}}
        <div class="mb-7 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total Siswa</p>
                        <h2 class="mt-2 text-3xl font-bold text-[#142344]">{{ $totalSiswa }}</h2>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 017.75-1.35M15 7a4 4 0 11-8 0 4 4 0 018 0zm6 4a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Siswa Sudah Dinilai</p>
                        <h2 class="mt-2 text-3xl font-bold text-[#142344]">{{ $totalNilai }}</h2>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Nilai Rata-rata</p>
                        <h2 class="mt-2 text-3xl font-bold text-[#142344]">
                            {{ number_format((float) $rataRataKelas, 2, ',', '.') }}
                        </h2>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-[#C82036]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8M15 7h6v6" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- TABEL NILAI --}}
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

            <div class="flex flex-col justify-between gap-3 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-bold text-[#142344]">Daftar Nilai Siswa</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Data nilai tata bahasa, kanji, pendengaran, dan percakapan.
                    </p>
                </div>

                <div class="relative">
                    <input type="text" id="cariNilai" placeholder="Cari ID atau nama siswa..."
                        class="w-full rounded-xl border border-gray-200 py-2.5 pl-4 pr-4 text-sm outline-none focus:border-[#142344] focus:ring-1 focus:ring-[#142344] sm:w-64">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-1350px text-left text-sm">
                    <thead class="bg-[#142344] text-xs uppercase text-white">
                        <tr>
                            <th class="px-5 py-4 text-center">No</th>
                            <th class="px-5 py-4">ID Siswa</th>
                            <th class="px-5 py-4">Nama Siswa</th>
                            <th class="px-5 py-4 text-center">Bulan</th>
                            <th class="px-5 py-4 text-center">Tata Bahasa</th>
                            <th class="px-5 py-4 text-center">Kanji</th>
                            <th class="px-5 py-4 text-center">Pendengaran</th>
                            <th class="px-5 py-4 text-center">Percakapan</th>
                            <th class="px-5 py-4 text-center">Rata-rata</th>
                            <th class="px-5 py-4 text-center">Status Bulanan</th>
                            <th class="px-5 py-4 text-center">Progres</th>
                            <th class="px-5 py-4 text-center">Nilai Akhir</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100" id="tabelNilai">
                        @forelse ($nilais as $index => $nilai)
                            @php
                                $progres = $progresSiswa[$nilai->siswa_id] ?? null;
                            @endphp

                            <tr class="baris-nilai transition hover:bg-gray-50">
                                <td class="px-5 py-4 text-center text-gray-500">{{ $index + 1 }}</td>

                                <td class="px-5 py-4 font-semibold text-[#142344]">
                                    {{ $nilai->siswa->siswa_id ?? '-' }}
                                </td>

                                <td class="px-5 py-4 font-medium text-gray-700">
                                    {{ $nilai->siswa->nama ?? 'Siswa tidak ditemukan' }}
                                </td>

                                <td class="px-5 py-4 text-center font-semibold text-[#142344]">
                                    Bulan {{ $nilai->bulan }}
                                </td>

                                <td class="px-5 py-4 text-center">{{ $nilai->nilai_tata_bahasa }}</td>
                                <td class="px-5 py-4 text-center">{{ $nilai->nilai_kanji }}</td>
                                <td class="px-5 py-4 text-center">{{ $nilai->nilai_pendengaran }}</td>
                                <td class="px-5 py-4 text-center">{{ $nilai->nilai_percakapan }}</td>

                                <td class="px-5 py-4 text-center font-bold text-[#142344]">
                                    {{ number_format((float) $nilai->rata_rata, 2, ',', '.') }}
                                </td>

                                <td class="px-5 py-4 text-center">
                                    @if ($nilai->status === 'Lulus')
                                        <span
                                            class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Lulus</span>
                                    @else
                                        <span
                                            class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Remedial</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <div class="mx-auto w-28">
                                        <div class="mb-1 flex justify-between text-xs text-gray-500">
                                            <span>{{ $progres['jumlah_bulan'] ?? 0 }}/6</span>
                                            <span>{{ number_format($progres['persentase'] ?? 0, 2, ',', '.') }}%</span>
                                        </div>
                                        <div class="h-2 overflow-hidden rounded-full bg-gray-200">
                                            <div class="h-full rounded-full bg-[#C82036]"
                                                style="width: {{ $progres['persentase'] ?? 0 }}%"></div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-center font-bold text-[#142344]">
                                    @if (($progres['nilai_akhir'] ?? null) !== null)
                                        {{ number_format((float) $progres['nilai_akhir'], 2, ',', '.') }}
                                    @else
                                        <span class="text-xs font-normal text-gray-400">Belum lengkap</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <button type="button" onclick="bukaModalEdit(this)"
                                            data-id="{{ $nilai->id }}" data-bulan="{{ $nilai->bulan }}"
                                            data-tata="{{ $nilai->nilai_tata_bahasa }}"
                                            data-kanji="{{ $nilai->nilai_kanji }}"
                                            data-pendengaran="{{ $nilai->nilai_pendengaran }}"
                                            data-percakapan="{{ $nilai->nilai_percakapan }}"
                                            data-catatan="{{ $nilai->catatan }}"
                                            class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                            Edit
                                        </button>

                                        {{-- TOMBOL HAPUS NILAI --}}
                                        <button type="button"
                                            onclick="bukaModalHapus(
                                                '{{ route('nilai.destroy', $nilai->id) }}',
                                                @js($nilai->siswa->nama ?? 'Siswa'),
                                                'Nilai'
                                            )"
                                            class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                            Hapus
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="px-5 py-12 text-center text-gray-500">
                                    Belum ada data nilai siswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-100 bg-[#FAFBFD] px-5 py-4">
                <p class="text-xs text-gray-500">
                    Menampilkan {{ $nilais->count() }} data nilai bulanan dari seluruh siswa.
                </p>
            </div>

        </div>

        {{-- INFORMASI --}}
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-[#142344]/10 bg-white p-4 shadow-sm">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#EAF0FA] text-[#142344]">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" d="M12 11v5m0-8h.01" />
                </svg>
            </div>

            <div>
                <h3 class="text-sm font-bold text-[#142344]">Informasi Penilaian</h3>
                <p class="mt-1 text-sm leading-relaxed text-gray-500">
                    Setiap siswa memiliki enam periode penilaian. Nilai bulanan dihitung dari rata-rata
                    Tata Bahasa, Kanji, Pendengaran, dan Percakapan. Progres bertambah 16,67% setiap bulan
                    yang sudah dinilai. Nilai akhir dihitung dari rata-rata enam nilai bulanan setelah
                    seluruh bulan terisi. Status Lulus diberikan jika nilai bulanan mencapai 75 atau lebih.
                </p>
            </div>
        </div>

        {{-- TABEL ABSENSI --}}
        @include('nilai.partials.absensi')

    </div>

    {{-- MODAL TAMBAH NILAI --}}
    <div id="modalTambah"
        class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-[#142344]/60 p-4 backdrop-blur-sm">

        <div class="my-auto w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl">

            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-5">
                <div>
                    <h3 class="text-lg font-bold text-[#142344]">Tambah Nilai Siswa</h3>
                    <p class="mt-1 text-sm text-gray-500">Masukkan data nilai siswa.</p>
                </div>
                <button type="button" onclick="tutupModal('modalTambah')"
                    class="text-2xl text-gray-400 hover:text-gray-700">&times;</button>
            </div>

            <form action="{{ route('nilai.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Pilih Siswa</label>
                        <select name="siswa_id" required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#142344] focus:ring-1 focus:ring-[#142344]">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach ($siswas as $siswa)
                                <option value="{{ $siswa->siswa_id }}">
                                    {{ $siswa->siswa_id }} - {{ $siswa->nama }}
                                </option>
                            @endforeach
                        </select>
                        @if ($siswas->isEmpty())
                            <p class="mt-2 text-xs text-red-600">
                                Belum ada data siswa yang dapat dipilih. Siswa yang sudah memiliki nilai bulan sebelumnya
                                tetap dapat dipilih untuk bulan berikutnya.
                            </p>
                        @endif
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Periode Penilaian</label>
                        <select name="bulan" required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#142344] focus:ring-1 focus:ring-[#142344]">
                            <option value="">Pilih Bulan</option>
                            @for ($i = 1; $i <= 6; $i++)
                                <option value="{{ $i }}">Bulan {{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Nilai Tata Bahasa</label>
                        <input type="number" name="nilai_tata_bahasa" min="0" max="100" required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#142344] focus:ring-1 focus:ring-[#142344]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Nilai Kanji</label>
                        <input type="number" name="nilai_kanji" min="0" max="100" required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#142344] focus:ring-1 focus:ring-[#142344]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Nilai Pendengaran</label>
                        <input type="number" name="nilai_pendengaran" min="0" max="100" required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#142344] focus:ring-1 focus:ring-[#142344]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Nilai Percakapan</label>
                        <input type="number" name="nilai_percakapan" min="0" max="100" required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#142344] focus:ring-1 focus:ring-[#142344]">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Catatan</label>
                        <textarea name="catatan" rows="3"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#142344] focus:ring-1 focus:ring-[#142344]"
                            placeholder="Catatan tambahan (opsional)"></textarea>
                    </div>

                </div>

                <div class="flex justify-end gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4">
                    <button type="button" onclick="tutupModal('modalTambah')"
                        class="rounded-xl border border-gray-200 bg-white px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-100">
                        Batal
                    </button>

                    <button type="submit" {{ $siswas->isEmpty() ? 'disabled' : '' }}
                        class="rounded-xl bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#a7192c] disabled:cursor-not-allowed disabled:opacity-50">
                        Simpan Nilai
                    </button>
                </div>
            </form>

        </div>
    </div>

    {{-- MODAL EDIT NILAI --}}
    <div id="modalEdit"
        class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-[#142344]/60 p-4 backdrop-blur-sm">

        <div class="my-auto w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl">

            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-5">
                <div>
                    <h3 class="text-lg font-bold text-[#142344]">Ubah Nilai Siswa</h3>
                    <p class="mt-1 text-sm text-gray-500">Perbarui nilai pembelajaran siswa.</p>
                </div>
                <button type="button" onclick="tutupModal('modalEdit')"
                    class="text-2xl text-gray-400 hover:text-gray-700">&times;</button>
            </div>

            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Periode Penilaian</label>
                        <select name="bulan" id="editBulan" required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#142344]">
                            @for ($bulan = 1; $bulan <= 6; $bulan++)
                                <option value="{{ $bulan }}">Bulan {{ $bulan }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Nilai Tata Bahasa</label>
                        <input type="number" name="nilai_tata_bahasa" id="editTata" min="0" max="100"
                            required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#142344]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Nilai Kanji</label>
                        <input type="number" name="nilai_kanji" id="editKanji" min="0" max="100" required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#142344]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Nilai Pendengaran</label>
                        <input type="number" name="nilai_pendengaran" id="editPendengaran" min="0"
                            max="100" required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#142344]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Nilai Percakapan</label>
                        <input type="number" name="nilai_percakapan" id="editPercakapan" min="0" max="100"
                            required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#142344]">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">Catatan</label>
                        <textarea name="catatan" id="editCatatan" rows="3"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#142344]"></textarea>
                    </div>

                </div>

                <div class="flex justify-end gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4">
                    <button type="button" onclick="tutupModal('modalEdit')"
                        class="rounded-xl border border-gray-200 bg-white px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-100">
                        Batal
                    </button>

                    <button type="submit"
                        class="rounded-xl bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#a7192c]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>

    {{-- INCLUDE MODAL ABSENSI --}}
    @include('nilai.partials.modal')
    @include('nilai.partials.edit')

    {{-- MODAL KONFIRMASI HAPUS NILAI DAN ABSENSI --}}
    <div id="modalKonfirmasiHapus"
        class="fixed inset-0 z-100 hidden items-center justify-center bg-gray-900/50 p-4 backdrop-blur-sm">

        <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">

            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-5">
                <h3 id="judulHapus" class="text-lg font-bold text-[#142344]">
                    Hapus Data?
                </h3>

                <button type="button" onclick="tutupModalHapus()" class="text-2xl text-gray-400 hover:text-gray-700">
                    &times;
                </button>
            </div>

            <div class="px-6 py-6 text-center">

                <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-full bg-red-100">
                    <svg class="h-7 w-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z" />
                    </svg>
                </div>

                <p class="mb-2 font-semibold text-gray-800">
                    Yakin ingin menghapus data ini?
                </p>

                <p class="text-sm leading-relaxed text-gray-500">
                    Data <span id="jenisHapus" class="font-semibold text-red-600"></span>
                    atas nama
                    <span id="namaHapus" class="font-semibold text-gray-800"></span>
                    akan dihapus secara permanen.
                </p>
            </div>

            <div class="flex justify-center gap-3 border-t border-gray-200 px-5 py-5">

                <button type="button" onclick="tutupModalHapus()"
                    class="rounded-xl border border-gray-300 bg-white px-6 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-100">
                    Batal
                </button>

                <form id="formKonfirmasiHapus" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="rounded-xl bg-[#C82036] px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#a7192c]">
                        Ya, Hapus
                    </button>
                </form>

            </div>
        </div>
    </div>

    {{-- JAVASCRIPT NILAI --}}
    <script>
        function bukaModalTambah() {
            document.getElementById('modalTambah').classList.remove('hidden');
            document.getElementById('modalTambah').classList.add('flex');
        }

        function bukaModalEdit(button) {
            const id = button.dataset.id;

            document.getElementById('formEdit').action = `/nilai/${id}`;
            document.getElementById('editBulan').value = button.dataset.bulan;
            document.getElementById('editTata').value = button.dataset.tata;
            document.getElementById('editKanji').value = button.dataset.kanji;
            document.getElementById('editPendengaran').value = button.dataset.pendengaran;
            document.getElementById('editPercakapan').value = button.dataset.percakapan;
            document.getElementById('editCatatan').value = button.dataset.catatan || '';

            document.getElementById('modalEdit').classList.remove('hidden');
            document.getElementById('modalEdit').classList.add('flex');
        }

        function tutupModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.getElementById(id).classList.remove('flex');
        }

        // MODAL KONFIRMASI HAPUS
        function bukaModalHapus(url, nama, jenis) {
            document.getElementById('formKonfirmasiHapus').action = url;
            document.getElementById('judulHapus').textContent = 'Hapus ' + jenis + '?';
            document.getElementById('jenisHapus').textContent = jenis;
            document.getElementById('namaHapus').textContent = nama;

            const modal = document.getElementById('modalKonfirmasiHapus');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModalHapus() {
            const modal = document.getElementById('modalKonfirmasiHapus');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        const modalHapus = document.getElementById('modalKonfirmasiHapus');

        modalHapus.addEventListener('click', function(event) {
            if (event.target === this) {
                tutupModalHapus();
            }
        });

        // PENCARIAN NILAI
        const inputCariNilai = document.getElementById('cariNilai');

        if (inputCariNilai) {
            inputCariNilai.addEventListener('keyup', function() {
                const keyword = this.value.toLowerCase();

                document.querySelectorAll('.baris-nilai').forEach(function(baris) {
                    baris.style.display = baris.innerText.toLowerCase().includes(keyword) ? '' : 'none';
                });
            });
        }

        // TUTUP MODAL NILAI KETIKA KLIK DI LUAR
        ['modalTambah', 'modalEdit'].forEach(function(id) {
            const modal = document.getElementById(id);

            if (modal) {
                modal.addEventListener('click', function(event) {
                    if (event.target === this) {
                        tutupModal(id);
                    }
                });
            }
        });
    </script>

    {{-- JAVASCRIPT ABSENSI --}}
    @include('nilai.partials.script')

@endsection
