<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nilai & Absensi Siswa - Back Office LPK Konoha</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 0.9rem;
            color: #212529;
        }
        .topbar {
            background-color: #1e293b;
            color: #ffffff;
            border-bottom: 3px solid #991b1b;
        }
        .card-stat {
            background: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 14px 18px;
        }
        .card-stat .label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #6c757d;
            font-weight: 600;
        }
        .card-stat .value {
            font-size: 1.45rem;
            font-weight: 700;
            color: #1e293b;
            margin-top: 2px;
        }
        .table-wrapper {
            background: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }
        .table thead th {
            background-color: #f8f9fa;
            color: #334155;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            border-bottom: 2px solid #dee2e6;
            vertical-align: middle;
        }
        .table tbody td {
            vertical-align: middle;
        }
        .badge-status {
            font-weight: 600;
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 3px;
        }
    </style>
</head>
<body>

    <!-- Navbar Back Office -->
    <nav class="navbar navbar-expand-lg topbar py-2 mb-4">
        <div class="container-fluid px-4">
            <span class="navbar-brand text-white fw-bold fs-6 mb-0">
                LPK KONOHA <span class="fw-normal text-secondary mx-1">|</span> <span class="fw-normal fs-6 text-light">Back Office Akademik</span>
            </span>
            <div class="d-flex gap-3 text-light small">
                <a href="{{ url('/dashboard') }}" class="text-decoration-none text-light opacity-75">Dashboard</a>
                <a href="{{ route('nilai-absen.index') }}" class="text-decoration-none text-white fw-semibold border-bottom border-danger">Nilai & Absensi</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 pb-5">

        <!-- Header & Tombol Tambah -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h5 class="fw-bold mb-0 text-dark">Rekapitulasi Nilai Evaluasi & Absensi Siswa</h5>
                <small class="text-muted">Data penilaian bahasa Jepang, kedisiplinan 5S, dan kehadiran pelatihan pra-pemberangkatan.</small>
            </div>
            <button type="button" class="btn btn-dark btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Data Siswa
            </button>
        </div>

        <!-- Notifikasi Flash Message -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2 px-3 small" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 small">
                <strong>Terjadi kesalahan input:</strong>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Ringkasan Statistik -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card-stat">
                    <div class="label">Total Siswa Aktif</div>
                    <div class="value">{{ $totalSiswa }} <span class="fs-6 fw-normal text-muted">Orang</span></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-stat">
                    <div class="label">Rata-Rata Nilai Kelas</div>
                    <div class="value">{{ $rataRataKelas }} <span class="fs-6 fw-normal text-muted">/ 100</span></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-stat">
                    <div class="label">Rata-Rata Kehadiran</div>
                    <div class="value">{{ $rataKehadiran }}%</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-stat">
                    <div class="label">Rekomendasi Mensetsu</div>
                    <div class="value text-success">{{ $siapMensetsu }} <span class="fs-6 fw-normal text-muted">Siswa</span></div>
                </div>
            </div>
        </div>

        <!-- Filter & Pencarian -->
        <div class="table-wrapper">
            <div class="p-3 border-bottom bg-white">
                <form method="GET" action="{{ route('nilai-absen.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari NIS atau Nama Siswa...">
                    </div>
                    <div class="col-md-3">
                        <select name="bidang" class="form-select form-select-sm">
                            <option value="">-- Semua Bidang Kerja --</option>
                            <option value="Kaigo (Perawat Lansia)" {{ request('bidang') == 'Kaigo (Perawat Lansia)' ? 'selected' : '' }}>Kaigo (Perawat Lansia)</option>
                            <option value="Manufaktur / Pengolahan" {{ request('bidang') == 'Manufaktur / Pengolahan' ? 'selected' : '' }}>Manufaktur / Pengolahan</option>
                            <option value="Konstruksi" {{ request('bidang') == 'Konstruksi' ? 'selected' : '' }}>Konstruksi</option>
                            <option value="Pertanian" {{ request('bidang') == 'Pertanian' ? 'selected' : '' }}>Pertanian</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-secondary btn-sm px-3">Filter</button>
                        @if(request('search') || request('bidang'))
                            <a href="{{ route('nilai-absen.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Tabel Data -->
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead>
                        <tr>
                            <th rowspan="2" class="text-center" style="width: 45px;">No</th>
                            <th rowspan="2">NIS / Nama Siswa</th>
                            <th rowspan="2">Kelas & Bidang</th>
                            <th colspan="5" class="text-center">Evaluasi Nilai (KKM 75)</th>
                            <th colspan="5" class="text-center">Rekap Absensi (Hari)</th>
                            <th rowspan="2" class="text-center">Status</th>
                            <th rowspan="2" class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                        <tr>
                            <th class="text-center">Bunpou</th>
                            <th class="text-center">Choukai</th>
                            <th class="text-center">Kaiwa</th>
                            <th class="text-center">5S</th>
                            <th class="text-center bg-light">Rata2</th>
                            <th class="text-center text-success">H</th>
                            <th class="text-center text-warning">S</th>
                            <th class="text-center text-info">I</th>
                            <th class="text-center text-danger">A</th>
                            <th class="text-center bg-light">% Hadir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dataSiswa as $index => $siswa)
                            <tr>
                                <td class="text-center text-muted">{{ $dataSiswa->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $siswa->nama_siswa }}</div>
                                    <div class="small text-muted">NIS: {{ $siswa->nis }}</div>
                                </td>
                                <td>
                                    <div class="small fw-semibold">{{ $siswa->kelas_angkatan }}</div>
                                    <div class="small text-muted">{{ $siswa->bidang_kerja }}</div>
                                </td>

                                <!-- Nilai -->
                                <td class="text-center">{{ $siswa->nilai_bunpou }}</td>
                                <td class="text-center">{{ $siswa->nilai_choukai }}</td>
                                <td class="text-center">{{ $siswa->nilai_kaiwa }}</td>
                                <td class="text-center">{{ $siswa->nilai_etos_5s }}</td>
                                <td class="text-center fw-bold {{ $siswa->rata_rata_nilai < 75 ? 'text-danger' : 'text-dark' }}">
                                    {{ $siswa->rata_rata_nilai }}
                                </td>

                                <!-- Absensi -->
                                <td class="text-center">{{ $siswa->hadir }}</td>
                                <td class="text-center">{{ $siswa->sakit }}</td>
                                <td class="text-center">{{ $siswa->izin }}</td>
                                <td class="text-center fw-semibold {{ $siswa->alpa > 0 ? 'text-danger' : '' }}">{{ $siswa->alpa }}</td>
                                <td class="text-center fw-bold">{{ $siswa->persentase_kehadiran }}%</td>

                                <!-- Status -->
                                <td class="text-center">
                                    @if($siswa->status_mensetsu === 'Siap Mensetsu')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle badge-status">Siap Mensetsu</span>
                                    @elseif($siswa->status_mensetsu === 'Pembinaan')
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle badge-status">Pembinaan</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle badge-status">Remedial</span>
                                    @endif
                                </td>

                                <!-- Aksi CRUD -->
                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-outline-primary btn-sm py-0 px-2 btn-edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit"
                                            data-id="{{ $siswa->id }}"
                                            data-nis="{{ $siswa->nis }}"
                                            data-nama="{{ $siswa->nama_siswa }}"
                                            data-kelas="{{ $siswa->kelas_angkatan }}"
                                            data-bidang="{{ $siswa->bidang_kerja }}"
                                            data-bunpou="{{ $siswa->nilai_bunpou }}"
                                            data-choukai="{{ $siswa->nilai_choukai }}"
                                            data-kaiwa="{{ $siswa->nilai_kaiwa }}"
                                            data-etos="{{ $siswa->nilai_etos_5s }}"
                                            data-hadir="{{ $siswa->hadir }}"
                                            data-sakit="{{ $siswa->sakit }}"
                                            data-izin="{{ $siswa->izin }}"
                                            data-alpa="{{ $siswa->alpa }}"
                                            data-terlambat="{{ $siswa->terlambat }}"
                                            data-catatan="{{ $siswa->catatan_pembina }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('nilai-absen.destroy', $siswa->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data nilai & absensi milik {{ $siswa->nama_siswa }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="15" class="text-center py-4 text-muted">
                                    Belum ada data nilai dan absensi siswa yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($dataSiswa->hasPages())
                <div class="p-3 border-top">
                    {{ $dataSiswa->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    <!-- MODAL TAMBAH DATA (CREATE) -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('nilai-absen.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header py-2 bg-light">
                    <h6 class="modal-title fw-bold">Input Nilai & Absensi Siswa Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">NIS <span class="text-danger">*</span></label>
                            <input type="text" name="nis" class="form-control form-control-sm" placeholder="KNH-2026-001" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                            <input type="text" name="nama_siswa" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kelas / Angkatan <span class="text-danger">*</span></label>
                            <input type="text" name="kelas_angkatan" class="form-control form-control-sm" placeholder="Contoh: Angkatan 15 - Kelas A" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Bidang Kerja <span class="text-danger">*</span></label>
                            <select name="bidang_kerja" class="form-select form-select-sm" required>
                                <option value="Kaigo (Perawat Lansia)">Kaigo (Perawat Lansia)</option>
                                <option value="Manufaktur / Pengolahan">Manufaktur / Pengolahan</option>
                                <option value="Konstruksi">Konstruksi</option>
                                <option value="Pertanian">Pertanian</option>
                            </select>
                        </div>

                        <div class="col-12"><hr class="my-1"><small class="fw-bold text-muted text-uppercase">Komponen Nilai (0 - 100)</small></div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Bunpou (Tata Bahasa)</label>
                            <input type="number" name="nilai_bunpou" min="0" max="100" value="0" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Choukai (Pendengaran)</label>
                            <input type="number" name="nilai_choukai" min="0" max="100" value="0" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Kaiwa (Percakapan)</label>
                            <input type="number" name="nilai_kaiwa" min="0" max="100" value="0" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Etos Kerja & 5S</label>
                            <input type="number" name="nilai_etos_5s" min="0" max="100" value="0" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-12"><hr class="my-1"><small class="fw-bold text-muted text-uppercase">Rekap Kehadiran (Jumlah Hari)</small></div>
                        <div class="col-4 col-md">
                            <label class="form-label small">Hadir</label>
                            <input type="number" name="hadir" min="0" value="0" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-4 col-md">
                            <label class="form-label small">Sakit</label>
                            <input type="number" name="sakit" min="0" value="0" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-4 col-md">
                            <label class="form-label small">Izin</label>
                            <input type="number" name="izin" min="0" value="0" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-md">
                            <label class="form-label small">Alpa</label>
                            <input type="number" name="alpa" min="0" value="0" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-md">
                            <label class="form-label small">Terlambat</label>
                            <input type="number" name="terlambat" min="0" value="0" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label small">Catatan Sensei / Pembina</label>
                            <textarea name="catatan_pembina" rows="2" class="form-control form-control-sm" placeholder="Opsional..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark btn-sm px-3">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT DATA (UPDATE) -->
    <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form id="formEdit" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header py-2 bg-light">
                    <h6 class="modal-title fw-bold">Perbarui Nilai & Absensi Siswa</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">NIS <span class="text-danger">*</span></label>
                            <input type="text" name="nis" id="edit_nis" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                            <input type="text" name="nama_siswa" id="edit_nama" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kelas / Angkatan <span class="text-danger">*</span></label>
                            <input type="text" name="kelas_angkatan" id="edit_kelas" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Bidang Kerja <span class="text-danger">*</span></label>
                            <select name="bidang_kerja" id="edit_bidang" class="form-select form-select-sm" required>
                                <option value="Kaigo (Perawat Lansia)">Kaigo (Perawat Lansia)</option>
                                <option value="Manufaktur / Pengolahan">Manufaktur / Pengolahan</option>
                                <option value="Konstruksi">Konstruksi</option>
                                <option value="Pertanian">Pertanian</option>
                            </select>
                        </div>

                        <div class="col-12"><hr class="my-1"><small class="fw-bold text-muted text-uppercase">Komponen Nilai (0 - 100)</small></div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Bunpou</label>
                            <input type="number" name="nilai_bunpou" id="edit_bunpou" min="0" max="100" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Choukai</label>
                            <input type="number" name="nilai_choukai" id="edit_choukai" min="0" max="100" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Kaiwa</label>
                            <input type="number" name="nilai_kaiwa" id="edit_kaiwa" min="0" max="100" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Etos Kerja & 5S</label>
                            <input type="number" name="nilai_etos_5s" id="edit_etos" min="0" max="100" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-12"><hr class="my-1"><small class="fw-bold text-muted text-uppercase">Rekap Kehadiran (Jumlah Hari)</small></div>
                        <div class="col-4 col-md">
                            <label class="form-label small">Hadir</label>
                            <input type="number" name="hadir" id="edit_hadir" min="0" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-4 col-md">
                            <label class="form-label small">Sakit</label>
                            <input type="number" name="sakit" id="edit_sakit" min="0" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-4 col-md">
                            <label class="form-label small">Izin</label>
                            <input type="number" name="izin" id="edit_izin" min="0" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-md">
                            <label class="form-label small">Alpa</label>
                            <input type="number" name="alpa" id="edit_alpa" min="0" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6 col-md">
                            <label class="form-label small">Terlambat</label>
                            <input type="number" name="terlambat" id="edit_terlambat" min="0" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label small">Catatan Sensei / Pembina</label>
                            <textarea name="catatan_pembina" id="edit_catatan" rows="2" class="form-control form-control-sm"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mengisi otomatis data siswa ke dalam Modal Edit saat tombol Edit diklik
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.dataset.id;
                document.getElementById('formEdit').action = `/nilai-absen/${id}`;
                document.getElementById('edit_nis').value = this.dataset.nis;
                document.getElementById('edit_nama').value = this.dataset.nama;
                document.getElementById('edit_kelas').value = this.dataset.kelas;
                document.getElementById('edit_bidang').value = this.dataset.bidang;
                document.getElementById('edit_bunpou').value = this.dataset.bunpou;
                document.getElementById('edit_choukai').value = this.dataset.choukai;
                document.getElementById('edit_kaiwa').value = this.dataset.kaiwa;
                document.getElementById('edit_etos').value = this.dataset.etos;
                document.getElementById('edit_hadir').value = this.dataset.hadir;
                document.getElementById('edit_sakit').value = this.dataset.sakit;
                document.getElementById('edit_izin').value = this.dataset.izin;
                document.getElementById('edit_alpa').value = this.dataset.alpa;
                document.getElementById('edit_terlambat').value = this.dataset.terlambat;
                document.getElementById('edit_catatan').value = this.dataset.catatan || '';
            });
        });
    </script>
</body>
</html>