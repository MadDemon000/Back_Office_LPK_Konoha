<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mt-8">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-[#142344]">Data Absensi Siswa</h2>
            <p class="text-sm text-gray-500 mt-1">
                Kelola dan pantau data kehadiran siswa.
            </p>
        </div>

        <button type="button" onclick="openModalAbsensi('modalTambahAbsensi')"
            class="bg-[#142344] hover:bg-[#1d315a] text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow-sm transition">
            + Tambah Absensi
        </button>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

        <div class="bg-[#142344]/5 border border-[#142344]/10 rounded-xl p-4">
            <p class="text-sm font-medium text-gray-500">Total Absensi</p>
            <h3 class="text-2xl font-bold text-[#142344] mt-1">
                {{ $totalAbsensi }}
            </h3>
        </div>

        <div class="bg-green-50 border border-green-100 rounded-xl p-4">
            <p class="text-sm font-medium text-green-600">Hadir</p>
            <h3 class="text-2xl font-bold text-green-700 mt-1">
                {{ $totalHadir }}
            </h3>
        </div>

        <div class="bg-red-50 border border-red-100 rounded-xl p-4">
            <p class="text-sm font-medium text-red-600">Tidak Hadir</p>
            <h3 class="text-2xl font-bold text-red-700 mt-1">
                {{ $totalTidakHadir }}
            </h3>
        </div>

    </div>

    {{-- TABEL --}}
    <div class="overflow-x-auto rounded-xl border border-gray-200">
        <table class="w-full min-w-1000px text-sm text-left text-gray-600">

            <thead class="bg-[#142344] text-white uppercase text-xs">
                <tr>
                    <th class="px-5 py-4 font-semibold">No</th>
                    <th class="px-5 py-4 font-semibold">ID Siswa</th>
                    <th class="px-5 py-4 font-semibold">Nama Siswa</th>
                    <th class="px-5 py-4 font-semibold">Tanggal</th>
                    <th class="px-5 py-4 font-semibold">Sesi</th>
                    <th class="px-5 py-4 font-semibold">Kehadiran</th>
                    <th class="px-5 py-4 font-semibold">Catatan</th>
                    <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse ($absensis as $absensi)
                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-5 py-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-5 py-4 font-medium text-[#142344]">
                            {{ $absensi->siswa_id }}
                        </td>

                        <td class="px-5 py-4 font-semibold text-gray-800">
                            {{ $absensi->siswa->nama ?? '-' }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $absensi->tanggal_absen->format('d-m-Y') }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $absensi->sesi ?? '-' }}
                        </td>

                        <td class="px-5 py-4">
                            @if ($absensi->status_kehadiran == 'Hadir')
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                    Hadir
                                </span>
                            @elseif ($absensi->status_kehadiran == 'Izin')
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                    Izin
                                </span>
                            @elseif ($absensi->status_kehadiran == 'Sakit')
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                    Sakit
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                    Alpha
                                </span>
                            @endif
                        </td>

                        <td class="px-5 py-4 max-w-200px">
                            {{ $absensi->catatan ?? '-' }}
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex justify-center items-center gap-3">

                                <button type="button"
                                    onclick="editDataAbsensi(
                                        '{{ $absensi->id }}',
                                        '{{ $absensi->siswa_id }}',
                                        '{{ $absensi->tanggal_absen->format('Y-m-d') }}',
                                        @js($absensi->sesi),
                                        '{{ $absensi->status_kehadiran }}',
                                        @js($absensi->catatan)
                                    )"
                                    class="text-blue-600 hover:text-blue-800 font-semibold transition">
                                    Edit
                                </button>

                                <button type="button"
                                    onclick="bukaModalHapus(
        '{{ route('absensi.destroy', $absensi->id) }}',
        @js($absensi->siswa->nama ?? 'Siswa'),
        'Absensi'
    )"
                                    class="text-red-600 hover:text-red-800 font-semibold transition">
                                    Hapus
                                </button>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-gray-400">
                            Belum ada data absensi.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</div>
