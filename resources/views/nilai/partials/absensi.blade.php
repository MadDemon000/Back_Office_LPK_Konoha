@php
    $inputAbs = 'w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition placeholder:text-gray-400 focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10';
    $labelAbs = 'mb-2 block text-sm font-semibold text-[#142344]';
    $kontrolAbs = 'w-full appearance-none rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-4 pr-10 text-sm text-[#142344] outline-none transition focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10';

    // [warna badge, warna titik]
    $badgeAbsensi = [
        'Hadir' => ['bg-green-50 text-green-700', 'bg-green-600'],
        'Izin' => ['bg-blue-50 text-blue-700', 'bg-blue-600'],
        'Sakit' => ['bg-amber-50 text-amber-700', 'bg-amber-500'],
        'Alpha' => ['bg-red-50 text-red-700', 'bg-red-600'],
    ];
@endphp

<div class="mt-12">

    {{-- ===== HEADER ===== --}}
    <x-ui.page-header title="Data Absensi Siswa" subtitle="Kelola dan pantau data kehadiran siswa.">
        <button type="button" data-modal-target="modal-create-absensi" data-modal-toggle="modal-create-absensi"
            class="inline-flex items-center gap-2 rounded-lg bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#a7192c]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Absensi
        </button>
    </x-ui.page-header>

    {{-- ===== KARTU STATISTIK ===== --}}
    <div class="mb-7 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
        <x-ui.stat label="Total Absensi" :value="$totalAbsensi" hint="Seluruh catatan kehadiran" tone="navy"
            icon="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />

        <x-ui.stat label="Hadir" :value="$totalHadir" hint="Siswa hadir mengikuti sesi" tone="green"
            icon="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />

        <x-ui.stat label="Tidak Hadir" :value="$totalTidakHadir" hint="Izin, sakit, atau alpha" tone="red"
            icon="M12 3a9 9 0 100 18 9 9 0 000-18zm0 5v4m0 4h.01" />
    </div>

    {{-- ===== TABEL ABSENSI ===== --}}
    <div class="overflow-hidden rounded-2xl border border-[#142344]/10 bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-[#142344]">Daftar Absensi</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Cari berdasarkan ID, nama siswa, atau sesi, lalu saring menurut status kehadiran.
                </p>
            </div>

            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div class="relative w-full md:max-w-md">
                    <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m16 16 4 4" />
                    </svg>

                    <input type="text" id="search-absensi" placeholder="Cari ID, nama siswa, atau sesi"
                        class="w-full rounded-xl border border-[#142344]/15 bg-[#F8FAFC] py-3 pl-10 pr-4 text-sm text-[#142344] outline-none transition placeholder:text-gray-400 focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10">
                </div>

                <div class="relative">
                    <select id="filter-status-absensi" class="{{ $kontrolAbs }}">
                        <option value="">Semua Status</option>
                        @foreach(array_keys($badgeAbsensi) as $status)
                            <option value="{{ strtolower($status) }}">{{ $status }}</option>
                        @endforeach
                    </select>
                    <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#142344] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">No</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">ID Siswa</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Nama Siswa</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Tanggal</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Sesi</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Kehadiran</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Catatan</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabel-absensi" class="divide-y divide-gray-100">

                    @foreach($absensis as $absensi)
                        @php
                            $badge = $badgeAbsensi[$absensi->status_kehadiran] ?? ['bg-slate-100 text-slate-700', 'bg-slate-500'];
                            $payloadAbs = [
                                'id' => $absensi->id,
                                'siswa_id' => $absensi->siswa_id,
                                'tanggal_absen' => $absensi->tanggal_absen->format('Y-m-d'),
                                'sesi' => $absensi->sesi,
                                'status_kehadiran' => $absensi->status_kehadiran,
                                'catatan' => $absensi->catatan,
                            ];
                        @endphp

                        <tr class="absensi-row transition duration-150 hover:bg-[#F5A8B7]/10"
                            data-status="{{ strtolower($absensi->status_kehadiran) }}">

                            <td class="px-5 py-4 text-gray-500">{{ $loop->iteration }}</td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">{{ $absensi->siswa_id }}</td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">
                                {{ $absensi->siswa->nama ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                {{ $absensi->tanggal_absen->format('d-m-Y') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $absensi->sesi ?: '-' }}</td>

                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $badge[0] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $badge[1] }}"></span>
                                    {{ $absensi->status_kehadiran }}
                                </span>
                            </td>

                            <td class="max-w-xs px-5 py-4 text-gray-500">{{ $absensi->catatan ?: '-' }}</td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" data-modal-target="modal-edit-absensi"
                                        data-modal-toggle="modal-edit-absensi" data-absensi="{{ json_encode($payloadAbs) }}"
                                        title="Edit absensi {{ $absensi->siswa->nama ?? '' }}"
                                        class="btn-edit-absensi rounded-lg bg-[#142344] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#C82036]">
                                        Edit
                                    </button>

                                    <button type="button" data-modal-target="modal-delete-absensi"
                                        data-modal-toggle="modal-delete-absensi" data-id="{{ $absensi->id }}"
                                        data-nama="{{ $absensi->siswa->nama ?? 'Siswa' }} ({{ $absensi->tanggal_absen->format('d-m-Y') }})"
                                        title="Hapus absensi {{ $absensi->siswa->nama ?? '' }}"
                                        class="btn-delete-absensi rounded-lg bg-[#FCEDEF] px-3 py-2 text-xs font-semibold text-[#C82036] transition hover:bg-[#C82036] hover:text-white">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    <tr id="absensi-empty" class="{{ $absensis->isEmpty() ? '' : 'hidden' }}">
                        <td colspan="8" class="px-5 py-10 text-center text-sm text-gray-500">
                            {{ $absensis->isEmpty() ? 'Belum ada data absensi.' : 'Tidak ada absensi yang cocok dengan pencarian atau filter.' }}
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 bg-[#FAFBFD] px-5 py-4">
            <p class="text-xs text-gray-500">
                Menampilkan <span id="jumlah-absensi">{{ $absensis->count() }}</span> dari {{ $absensis->count() }} data absensi.
            </p>
        </div>
    </div>

    <x-ui.info title="Informasi Absensi">
        Status Hadir dihitung sebagai kehadiran, sedangkan Izin, Sakit, dan Alpha dihitung sebagai tidak hadir. Data
        yang dihapus tidak dapat dikembalikan.
    </x-ui.info>
</div>

{{-- ===== MODAL ABSENSI ===== --}}
<x-ui.modal id="modal-create-absensi" title="Tambah Absensi" subtitle="Tambahkan data kehadiran siswa."
    :action="route('absensi.store')" submit="Simpan Absensi">
    <div class="space-y-4">
        <div>
            <label for="create_absensi_siswa" class="{{ $labelAbs }}">Nama Siswa <span class="text-[#C82036]">*</span></label>
            <select id="create_absensi_siswa" name="siswa_id" required class="{{ $inputAbs }}">
                <option value="">Pilih siswa</option>
                @foreach($siswas as $siswa)
                    <option value="{{ $siswa->siswa_id }}">{{ $siswa->siswa_id }} - {{ $siswa->nama }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="create_absensi_tanggal" class="{{ $labelAbs }}">Tanggal Absensi <span class="text-[#C82036]">*</span></label>
            <input type="date" id="create_absensi_tanggal" name="tanggal_absen" required value="{{ date('Y-m-d') }}"
                class="{{ $inputAbs }}">
        </div>

        <div>
            <label for="create_absensi_sesi" class="{{ $labelAbs }}">Sesi</label>
            <input type="text" id="create_absensi_sesi" name="sesi" maxlength="50" placeholder="Contoh: Pagi"
                class="{{ $inputAbs }}">
        </div>

        <div>
            <label for="create_absensi_status" class="{{ $labelAbs }}">Status Kehadiran <span class="text-[#C82036]">*</span></label>
            <select id="create_absensi_status" name="status_kehadiran" required class="{{ $inputAbs }}">
                @foreach(array_keys($badgeAbsensi) as $status)
                    <option value="{{ $status }}">{{ $status }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="create_absensi_catatan" class="{{ $labelAbs }}">Catatan</label>
            <textarea id="create_absensi_catatan" name="catatan" rows="3" class="{{ $inputAbs }}"
                placeholder="Masukkan catatan jika ada"></textarea>
        </div>
    </div>
</x-ui.modal>

<x-ui.modal id="modal-edit-absensi" form-id="form-edit-absensi" title="Edit Absensi"
    subtitle="Perbarui informasi kehadiran siswa." method="PUT" submit="Simpan Perubahan">
    <div class="space-y-4">
        <div>
            <label for="edit_absensi_siswa" class="{{ $labelAbs }}">Nama Siswa <span class="text-[#C82036]">*</span></label>
            <select id="edit_absensi_siswa" name="siswa_id" required class="{{ $inputAbs }}">
                @foreach($siswas as $siswa)
                    <option value="{{ $siswa->siswa_id }}">{{ $siswa->siswa_id }} - {{ $siswa->nama }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="edit_absensi_tanggal" class="{{ $labelAbs }}">Tanggal Absensi <span class="text-[#C82036]">*</span></label>
            <input type="date" id="edit_absensi_tanggal" name="tanggal_absen" required class="{{ $inputAbs }}">
        </div>

        <div>
            <label for="edit_absensi_sesi" class="{{ $labelAbs }}">Sesi</label>
            <input type="text" id="edit_absensi_sesi" name="sesi" maxlength="50" placeholder="Contoh: Pagi"
                class="{{ $inputAbs }}">
        </div>

        <div>
            <label for="edit_absensi_status" class="{{ $labelAbs }}">Status Kehadiran <span class="text-[#C82036]">*</span></label>
            <select id="edit_absensi_status" name="status_kehadiran" required class="{{ $inputAbs }}">
                @foreach(array_keys($badgeAbsensi) as $status)
                    <option value="{{ $status }}">{{ $status }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="edit_absensi_catatan" class="{{ $labelAbs }}">Catatan</label>
            <textarea id="edit_absensi_catatan" name="catatan" rows="3" class="{{ $inputAbs }}"
                placeholder="Masukkan catatan jika ada"></textarea>
        </div>
    </div>
</x-ui.modal>

<x-ui.confirm id="modal-delete-absensi" form-id="form-delete-absensi" title="Hapus absensi ini?">
    Absensi <span id="delete-absensi-nama" class="font-semibold text-[#142344]">-</span> akan dihapus permanen dan
    tidak bisa dikembalikan.
</x-ui.confirm>

@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const baseUrl = @json(url('absensi'));

            // ---------- Pencarian & filter ----------
            const rows = document.querySelectorAll('#tabel-absensi tr.absensi-row');
            const search = document.getElementById('search-absensi');
            const filterStatus = document.getElementById('filter-status-absensi');
            const kosong = document.getElementById('absensi-empty');
            const jumlah = document.getElementById('jumlah-absensi');

            function terapkanFilter() {
                const keyword = search.value.toLowerCase().trim();
                let tampil = 0;

                rows.forEach(function (row) {
                    const cocok =
                        row.textContent.toLowerCase().includes(keyword) &&
                        (!filterStatus.value || row.dataset.status === filterStatus.value);

                    row.classList.toggle('hidden', !cocok);
                    if (cocok) tampil++;
                });

                jumlah.textContent = tampil;
                kosong.classList.toggle('hidden', tampil > 0 || rows.length === 0);
            }

            search.addEventListener('input', terapkanFilter);
            filterStatus.addEventListener('change', terapkanFilter);

            // ---------- Isi form edit ----------
            const formEdit = document.getElementById('form-edit-absensi');

            document.querySelectorAll('.btn-edit-absensi').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const d = JSON.parse(btn.dataset.absensi);

                    formEdit.action = baseUrl + '/' + d.id;
                    formEdit.querySelector('[name="siswa_id"]').value = d.siswa_id;
                    formEdit.querySelector('[name="tanggal_absen"]').value = d.tanggal_absen;
                    formEdit.querySelector('[name="sesi"]').value = d.sesi ?? '';
                    formEdit.querySelector('[name="status_kehadiran"]').value = d.status_kehadiran;
                    formEdit.querySelector('[name="catatan"]').value = d.catatan ?? '';
                });
            });

            // ---------- Konfirmasi hapus ----------
            const formHapus = document.getElementById('form-delete-absensi');

            document.querySelectorAll('.btn-delete-absensi').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    formHapus.action = baseUrl + '/' + btn.dataset.id;
                    document.getElementById('delete-absensi-nama').textContent = btn.dataset.nama;
                });
            });
        });
    </script>
@endpush
