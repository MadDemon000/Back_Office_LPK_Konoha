@extends('layout')
@section('title', 'Nilai & Absensi')

@section('content')
<style>
    .konoha-wrapper {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        color: #1f2937;
    }

    .header-strip {
        background: #ffffff;
        border-left: 5px solid #c82333;
        border-radius: 6px;
        padding: 20px 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        margin-bottom: 24px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
    }

    .header-strip h2 {
        font-size: 1.35rem;
        font-weight: 700;
        margin: 0 0 4px 0;
        color: #111827;
        letter-spacing: -0.01em;
    }

    .header-strip p {
        margin: 0;
        font-size: 0.875rem;
        color: #6b7280;
    }

    .header-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .batch-tag {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 4px;
        white-space: nowrap;
    }

    .metric-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }

    .metric-box {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 16px 18px;
    }

    .metric-box .label {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #6b7280;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .metric-box .val {
        font-size: 1.5rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.2;
    }

    .metric-box .sub {
        font-size: 0.78rem;
        color: #6b7280;
        margin-top: 4px;
    }

    .konoha-tabs {
        display: flex;
        border-bottom: 2px solid #e5e7eb;
        margin-bottom: 20px;
        gap: 24px;
    }

    .konoha-tab-btn {
        background: none;
        border: none;
        padding: 10px 4px;
        font-size: 0.92rem;
        font-weight: 600;
        color: #6b7280;
        cursor: pointer;
        position: relative;
        transition: color 0.15s;
    }

    .konoha-tab-btn:hover {
        color: #111827;
    }

    .konoha-tab-btn.active {
        color: #c82333;
    }

    .konoha-tab-btn.active::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: -2px;
        height: 2px;
        background-color: #c82333;
    }

    .table-toolbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .filter-group {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .konoha-input, .konoha-select {
        border: 1px solid #d1d5db;
        border-radius: 5px;
        padding: 7px 12px;
        font-size: 0.86rem;
        background-color: #fff;
        color: #1f2937;
        outline: none;
    }

    .konoha-input:focus, .konoha-select:focus {
        border-color: #374151;
    }

    .btn-action-primary {
        background-color: #1f2937;
        color: #fff;
        border: none;
        border-radius: 5px;
        padding: 8px 16px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s;
        white-space: nowrap;
    }

    .btn-action-primary:hover {
        background-color: #111827;
    }

    .btn-action-outline {
        background-color: #ffffff;
        color: #1f2937;
        border: 1px solid #d1d5db;
        border-radius: 5px;
        padding: 7px 14px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s;
        white-space: nowrap;
    }

    .btn-action-outline:hover {
        background-color: #f9fafb;
    }

    .table-container {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        overflow-x: auto;
    }

    .konoha-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 0.87rem;
    }

    .konoha-table thead {
        background-color: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }

    .konoha-table th {
        padding: 12px 14px;
        font-weight: 600;
        color: #374151;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        white-space: nowrap;
    }

    .konoha-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }

    .konoha-table tbody tr:hover {
        background-color: #fcfcfd;
    }

    .siswa-info {
        display: flex;
        flex-direction: column;
    }

    .siswa-nama {
        font-weight: 600;
        color: #111827;
    }

    .siswa-nis {
        font-size: 0.76rem;
        color: #6b7280;
        font-family: monospace;
    }

    .status-pill {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 4px;
        font-size: 0.76rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .pill-lulus { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .pill-remedial { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
    .pill-hadir { background: #eff6ff; color: #1e40af; }
    .pill-izin { background: #fef3c7; color: #92400e; }

    .score-text {
        display: inline-block;
        font-weight: 600;
        font-size: 0.88rem;
        color: #111827;
    }

    .catatan-text {
        display: inline-block;
        font-size: 0.86rem;
        color: #374151;
    }

    .absen-radio-group {
        display: flex;
        gap: 6px;
    }

    .absen-radio-group label {
        cursor: pointer;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 4px 8px;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        user-select: none;
        transition: all 0.12s;
        margin-bottom: 0;
    }

    .absen-radio-group input[type="radio"] {
        display: none;
    }

    .absen-radio-group input[value="H"]:checked + label {
        background: #1e40af; color: #fff; border-color: #1e40af;
    }
    .absen-radio-group input[value="I"]:checked + label {
        background: #d97706; color: #fff; border-color: #d97706;
    }
    .absen-radio-group input[value="S"]:checked + label {
        background: #059669; color: #fff; border-color: #059669;
    }
    .absen-radio-group input[value="A"]:checked + label {
        background: #dc2626; color: #fff; border-color: #dc2626;
    }

    .aksi-group {
        display: inline-flex;
        gap: 6px;
        justify-content: center;
    }

    .btn-edit-row {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #1e293b;
        border-radius: 4px;
        padding: 3px 8px;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-edit-row:hover {
        background: #f1f5f9;
    }

    .btn-delete-row {
        background: none;
        border: 1px solid #fecaca;
        color: #dc2626;
        border-radius: 4px;
        padding: 3px 8px;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-delete-row:hover {
        background: #fef2f2;
    }

    .tab-pane { display: none; }
    .tab-pane.active { display: block; }

    /* Modal Kustom Mandiri */
    .k-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 16px;
    }

    .k-modal-overlay.is-open {
        display: flex;
    }

    .k-modal-card {
        background: #ffffff;
        border-radius: 8px;
        width: 100%;
        max-width: 520px;
        box-shadow: 0 20px 35px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
    }

    .k-modal-header {
        padding: 14px 18px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f9fafb;
    }

    .k-modal-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: #111827;
    }

    .k-modal-close {
        background: none;
        border: none;
        font-size: 1.25rem;
        line-height: 1;
        color: #6b7280;
        cursor: pointer;
        padding: 0 4px;
    }

    .k-modal-close:hover {
        color: #111827;
    }

    .k-modal-body {
        padding: 18px;
        overflow-y: auto;
    }

    .k-modal-footer {
        padding: 12px 18px;
        border-top: 1px solid #e5e7eb;
        background: #f9fafb;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }

    .k-form-group {
        margin-bottom: 12px;
    }

    .k-form-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 5px;
    }

    .k-form-control {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #d1d5db;
        border-radius: 5px;
        padding: 7px 10px;
        font-size: 0.86rem;
        color: #111827;
        background: #ffffff;
    }

    .k-form-control:focus {
        outline: none;
        border-color: #1f2937;
    }

    .k-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    @media (max-width: 576px) {
        .k-grid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="konoha-wrapper py-3">
    @if(session('success'))
        <div class="alert alert-success py-2 px-3 mb-3" style="font-size: 0.875rem;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger py-2 px-3 mb-3" style="font-size: 0.875rem;">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Header Dokumen -->
    <div class="header-strip">
        <div>
            <h2>Evaluasi Akademik & Presensi Siswa</h2>
            <p>LPK Konoha — Program Pemagangan Jepang (Nihongo & Fisik Dasar)</p>
        </div>
        <div class="header-actions">
            <span class="batch-tag">{{ $angkatanAktif ?? 'Angkatan XIV • Kelas A (Tokutei Ginou)' }}</span>
            <button type="button" class="btn-action-primary" id="btnBukaTambah">+ Tambah Siswa</button>
        </div>
    </div>

    <!-- Ringkasan Statistik Dinamis -->
    <div class="metric-row">
        <div class="metric-box">
            <div class="label">Total Siswa Aktif</div>
            <div class="val">{{ $totalSiswa }} <span style="font-size: 0.9rem; font-weight: 500; color: #6b7280;">Orang</span></div>
            <div class="sub">Terdaftar pada kelas aktif</div>
        </div>
        <div class="metric-box">
            <div class="label">Rata-rata Nilai Evaluasi</div>
            <div class="val">{{ number_format($rataRataKelas, 1) }}</div>
            <div class="sub">Batas minimal kelulusan: 75.0</div>
        </div>
        <div class="metric-box">
            <div class="label">Kehadiran Bulan Ini</div>
            <div class="val" style="color: #065f46;">{{ number_format($persentaseHadir, 1) }}%</div>
            <div class="sub">Akumulasi sesi pagi & siang</div>
        </div>
        <div class="metric-box">
            <div class="label">Siap Wawancara</div>
            <div class="val">{{ $siapWawancara }} <span style="font-size: 0.9rem; font-weight: 500; color: #6b7280;">Siswa</span></div>
            <div class="sub">Memenuhi syarat nilai ≥ 75.0</div>
        </div>
    </div>

    <!-- Tab Navigasi -->
    <div class="konoha-tabs">
        <button type="button" class="konoha-tab-btn active" data-target="tab-nilai">Rekap & Input Nilai</button>
        <button type="button" class="konoha-tab-btn" data-target="tab-absen">Absensi Harian (Taisou & Kelas)</button>
    </div>

    <!-- TAB 1: NILAI -->
    <div id="tab-nilai" class="tab-pane active">
        <div class="table-toolbar">
            <div class="filter-group">
                <input type="text" id="searchSiswaNilai" class="konoha-input" placeholder="Cari nama atau NIS siswa...">
                <select id="filterStatusNilai" class="konoha-select">
                    <option value="all">Semua Status</option>
                    <option value="lulus">Lulus (≥ 75)</option>
                    <option value="remedial">Remedial (&lt; 75)</option>
                </select>
            </div>
        </div>

        <div class="table-container">
            <table class="konoha-table" id="tabelNilai">
                <thead>
                    <tr>
                        <th style="width: 45px;">No</th>
                        <th>Nama Siswa / NIS</th>
                        <th class="text-center">Bunpou (Tata Bahasa)</th>
                        <th class="text-center">Kanji & Goi</th>
                        <th class="text-center">Choukai (Listening)</th>
                        <th class="text-center">Kaiwa (Percakapan)</th>
                        <th class="text-center">Rata-rata</th>
                        <th>Status</th>
                        <th class="text-center" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswas as $index => $siswa)
                        @php
                            $avg = round(($siswa->bunpou + $siswa->kanji_goi + $siswa->choukai + $siswa->kaiwa) / 4, 1);
                            $isLulus = $avg >= 75;
                        @endphp
                        <tr class="row-nilai" data-status="{{ $isLulus ? 'lulus' : 'remedial' }}">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="siswa-info">
                                    <span class="siswa-nama">{{ $siswa->nama }}</span>
                                    <span class="siswa-nis">{{ $siswa->nis }}</span>
                                </div>
                            </td>
                            <td class="text-center"><span class="score-text">{{ $siswa->bunpou }}</span></td>
                            <td class="text-center"><span class="score-text">{{ $siswa->kanji_goi }}</span></td>
                            <td class="text-center"><span class="score-text">{{ $siswa->choukai }}</span></td>
                            <td class="text-center"><span class="score-text">{{ $siswa->kaiwa }}</span></td>
                            <td class="text-center fw-bold avg-cell">{{ number_format($avg, 1) }}</td>
                            <td class="status-cell">
                                @if($isLulus)
                                    <span class="status-pill pill-lulus">Lulus</span>
                                @else
                                    <span class="status-pill pill-remedial">Remedial</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="aksi-group">
                                    <button type="button"
                                            class="btn-edit-row btn-edit-nilai"
                                            data-id="{{ $siswa->id }}"
                                            data-nis="{{ $siswa->nis }}"
                                            data-nama="{{ $siswa->nama }}"
                                            data-bunpou="{{ $siswa->bunpou }}"
                                            data-kanji="{{ $siswa->kanji_goi }}"
                                            data-choukai="{{ $siswa->choukai }}"
                                            data-kaiwa="{{ $siswa->kaiwa }}">
                                        Edit
                                    </button>
                                    <button type="button" class="btn-delete-row" onclick="hapusSiswa({{ $siswa->id }}, '{{ $siswa->nama }}')">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">Belum ada data siswa. Klik "+ Tambah Siswa" untuk memulai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 2: ABSENSI -->
    <div id="tab-absen" class="tab-pane">
        <form action="{{ route('nilai-absen.update-absen') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="table-toolbar">
                <div class="filter-group">
                    <input type="date" name="tanggal" class="konoha-input" value="{{ request('tanggal', date('Y-m-d')) }}">
                    <select name="sesi" class="konoha-select">
                        <option value="pagi">Sesi Pagi (07:30 - Taisou & Nihongo)</option>
                        <option value="siang">Sesi Siang (13:00 - Choukai & Fisik)</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn-action-outline" id="btnHadirSemua">Tandai Hadir Semua</button>
                    <button type="submit" class="btn-action-primary">Simpan Absensi</button>
                </div>
            </div>

            <div class="table-container">
                <table class="konoha-table" id="tabelAbsen">
                    <thead>
                        <tr>
                            <th style="width: 45px;">No</th>
                            <th>Nama Siswa / NIS</th>
                            <th>Status Kehadiran (H / I / S / A)</th>
                            <th>Total Hadir Bulan Ini</th>
                            <th>Catatan Sensei</th>
                            <th class="text-center" style="width: 80px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($siswas as $index => $siswa)
                            @php
                                $persen = $siswa->total_pertemuan > 0
                                    ? round(($siswa->total_hadir / $siswa->total_pertemuan) * 100, 1)
                                    : 100;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="siswa-info">
                                        <span class="siswa-nama">{{ $siswa->nama }}</span>
                                        <span class="siswa-nis">{{ $siswa->nis }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="absen-radio-group">
                                        <input type="radio" name="absen[{{ $siswa->id }}][status]" id="h_{{ $siswa->id }}" value="H" {{ ($siswa->status_hari_ini ?? 'H') === 'H' ? 'checked' : '' }}>
                                        <label for="h_{{ $siswa->id }}">Hadir</label>

                                        <input type="radio" name="absen[{{ $siswa->id }}][status]" id="i_{{ $siswa->id }}" value="I" {{ ($siswa->status_hari_ini ?? '') === 'I' ? 'checked' : '' }}>
                                        <label for="i_{{ $siswa->id }}">Izin</label>

                                        <input type="radio" name="absen[{{ $siswa->id }}][status]" id="s_{{ $siswa->id }}" value="S" {{ ($siswa->status_hari_ini ?? '') === 'S' ? 'checked' : '' }}>
                                        <label for="s_{{ $siswa->id }}">Sakit</label>

                                        <input type="radio" name="absen[{{ $siswa->id }}][status]" id="a_{{ $siswa->id }}" value="A" {{ ($siswa->status_hari_ini ?? '') === 'A' ? 'checked' : '' }}>
                                        <label for="a_{{ $siswa->id }}">Alpha</label>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-pill {{ $persen >= 90 ? 'pill-hadir' : 'pill-izin' }}">
                                        {{ $siswa->total_hadir }} / {{ $siswa->total_pertemuan }} Hari ({{ $persen }}%)
                                    </span>
                                </td>
                                <td>
                                    <span class="catatan-text">{{ $siswa->catatan_sensei ?: '-' }}</span>
                                </td>
                                <td class="text-center">
                                    <button type="button"
                                            class="btn-edit-row btn-edit-absen"
                                            data-id="{{ $siswa->id }}"
                                            data-nis="{{ $siswa->nis }}"
                                            data-nama="{{ $siswa->nama }}"
                                            data-hadir="{{ $siswa->total_hadir }}"
                                            data-pertemuan="{{ $siswa->total_pertemuan }}"
                                            data-catatan="{{ $siswa->catatan_sensei }}">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data siswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</div>

<!-- Form Hidden untuk Delete -->
<form id="formDeleteSiswa" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<!-- Modal Tambah Siswa -->
<div class="k-modal-overlay" id="modalTambahSiswa">
    <div class="k-modal-card">
        <form action="{{ route('nilai-absen.store') }}" method="POST">
            @csrf
            <div class="k-modal-header">
                <h6 class="k-modal-title">Tambah Data Siswa Baru</h6>
                <button type="button" class="k-modal-close" data-close-kmodal>&times;</button>
            </div>
            <div class="k-modal-body">
                <div class="k-form-group">
                    <label class="k-form-label">Nomor Induk Siswa (NIS)</label>
                    <input type="text" name="nis" class="k-form-control" placeholder="Contoh: KNH-2026-030" required>
                </div>
                <div class="k-form-group">
                    <label class="k-form-label">Nama Lengkap Siswa</label>
                    <input type="text" name="nama" class="k-form-control" placeholder="Nama lengkap sesuai paspor/KTP" required>
                </div>
                <div class="k-grid-2">
                    <div class="k-form-group">
                        <label class="k-form-label">Nilai Bunpou</label>
                        <input type="number" name="bunpou" class="k-form-control" value="0" min="0" max="100">
                    </div>
                    <div class="k-form-group">
                        <label class="k-form-label">Nilai Kanji & Goi</label>
                        <input type="number" name="kanji_goi" class="k-form-control" value="0" min="0" max="100">
                    </div>
                    <div class="k-form-group">
                        <label class="k-form-label">Nilai Choukai</label>
                        <input type="number" name="choukai" class="k-form-control" value="0" min="0" max="100">
                    </div>
                    <div class="k-form-group">
                        <label class="k-form-label">Nilai Kaiwa</label>
                        <input type="number" name="kaiwa" class="k-form-control" value="0" min="0" max="100">
                    </div>
                </div>
            </div>
            <div class="k-modal-footer">
                <button type="button" class="btn-action-outline" data-close-kmodal>Batal</button>
                <button type="submit" class="btn-action-primary">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Nilai (Tab Rekap & Input Nilai) -->
<div class="k-modal-overlay" id="modalEditNilai">
    <div class="k-modal-card">
        <form id="formEditNilai" method="POST">
            @csrf
            @method('PUT')
            <div class="k-modal-header">
                <h6 class="k-modal-title">Edit Nilai Siswa</h6>
                <button type="button" class="k-modal-close" data-close-kmodal>&times;</button>
            </div>
            <div class="k-modal-body">
                <div class="k-grid-2">
                    <div class="k-form-group">
                        <label class="k-form-label">Nomor Induk Siswa (NIS)</label>
                        <input type="text" name="nis" id="edit_nilai_nis" class="k-form-control" required>
                    </div>
                    <div class="k-form-group">
                        <label class="k-form-label">Nama Lengkap Siswa</label>
                        <input type="text" name="nama" id="edit_nilai_nama" class="k-form-control" required>
                    </div>
                </div>

                <div class="k-grid-2">
                    <div class="k-form-group">
                        <label class="k-form-label">Nilai Bunpou</label>
                        <input type="number" name="bunpou" id="edit_bunpou" class="k-form-control" min="0" max="100" required>
                    </div>
                    <div class="k-form-group">
                        <label class="k-form-label">Nilai Kanji & Goi</label>
                        <input type="number" name="kanji_goi" id="edit_kanji" class="k-form-control" min="0" max="100" required>
                    </div>
                    <div class="k-form-group">
                        <label class="k-form-label">Nilai Choukai</label>
                        <input type="number" name="choukai" id="edit_choukai" class="k-form-control" min="0" max="100" required>
                    </div>
                    <div class="k-form-group" style="margin-bottom: 0;">
                        <label class="k-form-label">Nilai Kaiwa</label>
                        <input type="number" name="kaiwa" id="edit_kaiwa" class="k-form-control" min="0" max="100" required>
                    </div>
                </div>
            </div>
            <div class="k-modal-footer">
                <button type="button" class="btn-action-outline" data-close-kmodal>Batal</button>
                <button type="submit" class="btn-action-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Absensi (Tab Absensi Harian) -->
<div class="k-modal-overlay" id="modalEditAbsen">
    <div class="k-modal-card">
        <form id="formEditAbsen" method="POST">
            @csrf
            @method('PUT')
            <div class="k-modal-header">
                <h6 class="k-modal-title">Edit Absensi Siswa</h6>
                <button type="button" class="k-modal-close" data-close-kmodal>&times;</button>
            </div>
            <div class="k-modal-body">
                <div class="k-grid-2">
                    <div class="k-form-group">
                        <label class="k-form-label">Nomor Induk Siswa (NIS)</label>
                        <input type="text" name="nis" id="edit_absen_nis" class="k-form-control" required>
                    </div>
                    <div class="k-form-group">
                        <label class="k-form-label">Nama Lengkap Siswa</label>
                        <input type="text" name="nama" id="edit_absen_nama" class="k-form-control" required>
                    </div>
                </div>

                <div class="k-grid-2">
                    <div class="k-form-group">
                        <label class="k-form-label">Total Hadir (Hari)</label>
                        <input type="number" name="total_hadir" id="edit_hadir" class="k-form-control" min="0" required>
                    </div>
                    <div class="k-form-group">
                        <label class="k-form-label">Total Pertemuan (Hari)</label>
                        <input type="number" name="total_pertemuan" id="edit_pertemuan" class="k-form-control" min="0" required>
                    </div>
                </div>

                <div class="k-form-group" style="margin-bottom: 0;">
                    <label class="k-form-label">Catatan Sensei</label>
                    <input type="text" name="catatan_sensei" id="edit_catatan" class="k-form-control" placeholder="Keterangan tambahan (opsional)...">
                </div>
            </div>
            <div class="k-modal-footer">
                <button type="button" class="btn-action-outline" data-close-kmodal>Batal</button>
                <button type="submit" class="btn-action-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Navigasi Tab
    const tabBtns = document.querySelectorAll('.konoha-tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanes.forEach(p => p.classList.remove('active'));

            btn.classList.add('active');
            document.getElementById(btn.dataset.target).classList.add('active');
        });
    });

    // 2. Buka / Tutup Modal
    function openKModal(id) {
        const el = document.getElementById(id);
        if (el) el.classList.add('is-open');
    }

    function closeAllKModal() {
        document.querySelectorAll('.k-modal-overlay').forEach(el => {
            el.classList.remove('is-open');
        });
    }

    const btnBukaTambah = document.getElementById('btnBukaTambah');
    if (btnBukaTambah) {
        btnBukaTambah.addEventListener('click', () => openKModal('modalTambahSiswa'));
    }

    document.querySelectorAll('[data-close-kmodal]').forEach(btn => {
        btn.addEventListener('click', closeAllKModal);
    });

    document.querySelectorAll('.k-modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) closeAllKModal();
        });
    });

    // Isi data ke Modal Edit Nilai (Tab Rekap & Input Nilai)
    document.querySelectorAll('.btn-edit-nilai').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            document.getElementById('formEditNilai').action = `/nilai-absen/${id}`;
            document.getElementById('edit_nilai_nis').value = this.dataset.nis;
            document.getElementById('edit_nilai_nama').value = this.dataset.nama;
            document.getElementById('edit_bunpou').value = this.dataset.bunpou;
            document.getElementById('edit_kanji').value = this.dataset.kanji;
            document.getElementById('edit_choukai').value = this.dataset.choukai;
            document.getElementById('edit_kaiwa').value = this.dataset.kaiwa;
            openKModal('modalEditNilai');
        });
    });

    // Isi data ke Modal Edit Absensi (Tab Absensi Harian)
    document.querySelectorAll('.btn-edit-absen').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            document.getElementById('formEditAbsen').action = `/nilai-absen/${id}`;
            document.getElementById('edit_absen_nis').value = this.dataset.nis;
            document.getElementById('edit_absen_nama').value = this.dataset.nama;
            document.getElementById('edit_hadir').value = this.dataset.hadir;
            document.getElementById('edit_pertemuan').value = this.dataset.pertemuan;
            document.getElementById('edit_catatan').value = this.dataset.catatan || '';
            openKModal('modalEditAbsen');
        });
    });

    // 3. Pencarian & Filter Status pada Tab Nilai
    const searchInput = document.getElementById('searchSiswaNilai');
    const filterStatus = document.getElementById('filterStatusNilai');

    function filterTabelNilai() {
        const keyword = searchInput.value.toLowerCase();
        const status = filterStatus.value;

        document.querySelectorAll('#tabelNilai tbody tr.row-nilai').forEach(row => {
            const nama = row.querySelector('.siswa-nama').textContent.toLowerCase();
            const nis = row.querySelector('.siswa-nis').textContent.toLowerCase();
            const rowStatus = row.dataset.status;

            const matchKeyword = nama.includes(keyword) || nis.includes(keyword);
            const matchStatus = (status === 'all') || (rowStatus === status);

            row.style.display = (matchKeyword && matchStatus) ? '' : 'none';
        });
    }

    if (searchInput) searchInput.addEventListener('input', filterTabelNilai);
    if (filterStatus) filterStatus.addEventListener('change', filterTabelNilai);

    // 4. Tombol "Tandai Hadir Semua" di Tab Absensi
    const btnHadirSemua = document.getElementById('btnHadirSemua');
    if (btnHadirSemua) {
        btnHadirSemua.addEventListener('click', () => {
            document.querySelectorAll('#tabelAbsen input[type="radio"][value="H"]').forEach(radio => {
                radio.checked = true;
            });
        });
    }
});

// 5. Konfirmasi Hapus Siswa
function hapusSiswa(id, nama) {
    if (confirm(`Yakin ingin menghapus data nilai & absensi atas nama ${nama}?`)) {
        const form = document.getElementById('formDeleteSiswa');
        form.action = `/nilai-absen/${id}`;
        form.submit();
    }
}
</script>
@endpush