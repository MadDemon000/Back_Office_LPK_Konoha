@extends('layout')
@section('title', 'Kelas & Jadwal')
@section('content')

    @php
        $tab = $orang ? 'orang' : (session('tab') ?? (str_contains((string) old('_modal'), 'jadwal') ? 'jadwal' : 'kelas'));
        $statusStyle = [
            'aktif' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'selesai' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
            'nonaktif' => 'bg-red-50 text-[#c6353b] ring-red-600/20',
        ];
        $control = 'p-2.5 text-sm text-slate-700 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:border-[#142344] focus:ring-2 focus:ring-[#f5a8b7]/40';
        $primary = 'inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold text-white rounded-lg bg-gradient-to-r from-[#c6353b] to-[#d94e67] shadow-md shadow-[#c6353b]/30 hover:brightness-110 disabled:opacity-50 disabled:cursor-not-allowed';
        $stats = [
            ['Total kelas', $kelasList->count(), 'bg-[#142344]', 'text-[#142344]'],
            ['Kelas aktif', $kelasList->where('status', 'aktif')->count(), 'bg-emerald-500', 'text-emerald-600'],
            ['Kursi terisi', $kelasList->sum('siswa_aktif_count'), 'bg-blue-500', 'text-blue-600'],
            ['Sesi aktif / minggu', $jadwals->where('status', 'aktif')->count(), 'bg-[#c6353b]', 'text-[#c6353b]'],
        ];
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <nav class="flex text-xs text-slate-500 mb-1" aria-label="Breadcrumb">
                <a href="{{ route('dashboard') }}" class="hover:text-[#c6353b]">Dashboard</a>
                <span class="mx-2">/</span>
                <span class="text-slate-700 font-medium">Kelas & Jadwal</span>
            </nav>
            <h1 class="text-2xl font-extrabold tracking-tight text-[#142344]">Kelas & jadwal</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola kelas, anggota, dan jadwal belajar mingguan.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row">
            <button type="button" data-modal-target="modal-create-jadwal" data-modal-toggle="modal-create-jadwal"
                @disabled($kelasList->isEmpty())
                class="px-5 py-2.5 text-sm font-semibold text-[#142344] bg-white border border-slate-300 rounded-lg hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed">+ Tambah jadwal</button>
            <button type="button" data-modal-target="modal-create-kelas" data-modal-toggle="modal-create-kelas"
                class="{{ $primary }}">+ Tambah kelas</button>
        </div>
    </div>

    <x-kelas.alert />

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @foreach ($stats as [$title, $count, $bar, $text])
            <div class="relative overflow-hidden bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <span class="absolute left-0 top-0 h-full w-1 {{ $bar }}"></span>
                <p class="text-xs font-medium text-slate-500">{{ $title }}</p>
                <p class="mt-1 text-3xl font-extrabold {{ $text }}">{{ $count }}</p>
            </div>
        @endforeach
    </div>

    {{-- TAB --}}
    <div class="mb-4 border-b border-slate-200">
        <ul class="flex flex-wrap -mb-px text-sm font-semibold" id="kelas-tabs" role="tablist"
            data-tabs-toggle="#kelas-tab-content" data-tabs-active-classes="text-[#c6353b] border-[#c6353b]"
            data-tabs-inactive-classes="text-slate-500 border-transparent hover:text-[#142344]">
            @foreach (['kelas' => 'Daftar kelas', 'minggu' => 'Jadwal mingguan', 'jadwal' => 'Kelola jadwal', 'orang' => 'Jadwal per guru'] as $key => $text)
                <li role="presentation">
                    <button type="button" role="tab" data-tabs-target="#tab-{{ $key }}" aria-controls="tab-{{ $key }}"
                        aria-selected="{{ $tab === $key ? 'true' : 'false' }}" class="px-4 py-3 border-b-2">{{ $text }}</button>
                </li>
            @endforeach
        </ul>
    </div>

    <div id="kelas-tab-content">
        {{-- ===== DAFTAR KELAS ===== --}}
        <div id="tab-kelas" role="tabpanel" data-filter-scope
            class="{{ $tab === 'kelas' ? '' : 'hidden' }} bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="flex flex-col gap-3 p-4 border-b border-slate-200 lg:flex-row lg:justify-between">
                <input type="search" data-filter-search placeholder="Cari nama kelas, ID, batch, atau wali"
                    class="w-full lg:max-w-sm {{ $control }}">
                <div class="flex gap-3">
                    <select data-filter="tingkat" class="pe-10 {{ $control }}">
                        <option value="">Semua tingkat</option>
                        @foreach (\App\Models\Kelas::TINGKAT as $t)
                            <option value="{{ $t }}">{{ $t }}</option>
                        @endforeach
                    </select>
                    <select data-filter="status" class="pe-10 {{ $control }}">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\Kelas::STATUS as $s)
                            <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-xs font-semibold text-[#142344] bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3">Kelas</th>
                            <th class="px-5 py-3">Tingkat</th>
                            <th class="px-5 py-3">Wali kelas</th>
                            <th class="px-5 py-3">Terisi</th>
                            <th class="px-5 py-3">Periode</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($kelasList as $k)
                            @php
                                $persen = min(100, round($k->siswa_aktif_count / max($k->kapasitas, 1) * 100));
                                $payload = array_merge($k->only(['nama_kelas', 'tingkat', 'batch', 'guru_id', 'kapasitas', 'status', 'catatan']), [
                                    'tanggal_mulai' => $k->tanggal_mulai?->format('Y-m-d'),
                                    'tanggal_selesai' => $k->tanggal_selesai?->format('Y-m-d'),
                                ]);
                            @endphp
                            <tr class="hover:bg-slate-50" data-filter-row data-tingkat="{{ $k->tingkat }}" data-status="{{ $k->status }}"
                                data-search="{{ strtolower($k->kelas_id . ' ' . $k->nama_kelas . ' ' . $k->batch . ' ' . $k->guru?->nama) }}">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('kelas.show', $k) }}" class="font-semibold text-[#142344] hover:text-[#c6353b]">{{ $k->nama_kelas }}</a>
                                    <p class="text-xs text-slate-500">{{ $k->kelas_id }}{{ $k->batch ? ' • ' . $k->batch : '' }}</p>
                                </td>
                                <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-md text-xs font-bold bg-[#f5a8b7]/25 text-[#a91b30]">{{ $k->tingkat }}</span></td>
                                <td class="px-5 py-3.5">{{ $k->guru?->nama ?? 'Belum ditentukan' }}</td>
                                <td class="px-5 py-3.5 min-w-36">
                                    <p class="text-xs mb-1">{{ $k->siswa_aktif_count }} / {{ $k->kapasitas }} siswa</p>
                                    <div class="w-full h-1.5 bg-slate-200 rounded-full">
                                        <div class="h-1.5 rounded-full {{ $persen >= 100 ? 'bg-[#c6353b]' : 'bg-[#142344]' }}" style="width: {{ $persen }}%"></div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-xs">{{ $k->tanggal_mulai?->format('d/m/Y') ?? '-' }} s.d. {{ $k->tanggal_selesai?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-5 py-3.5"><span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold ring-1 ring-inset {{ $statusStyle[$k->status] ?? '' }}">{{ ucfirst($k->status) }}</span></td>
                                <td class="px-5 py-3.5">
                                    <div class="flex justify-center gap-1.5">
                                        <x-kelas.aksi type="detail" label="Detail & anggota" :href="route('kelas.show', $k)" />
                                        <x-kelas.aksi type="edit" label="Edit kelas" data-modal-target="modal-edit-kelas"
                                            data-modal-toggle="modal-edit-kelas" data-form="#form-modal-edit-kelas"
                                            data-action="{{ route('kelas.update', $k) }}" data-fill="{{ json_encode($payload) }}" />
                                        <x-kelas.aksi type="hapus" label="Hapus kelas" data-modal-target="modal-hapus"
                                            data-modal-toggle="modal-hapus" data-form="#form-hapus"
                                            data-action="{{ route('kelas.destroy', $k) }}" data-title="Hapus kelas ini?"
                                            data-message="{{ $k->nama_kelas }} beserta jadwal dan daftar anggotanya akan dihapus permanen." />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p data-filter-empty class="{{ $kelasList->isEmpty() ? '' : 'hidden' }} py-12 text-center text-sm text-slate-500">
                🌸 Belum ada data kelas. Ubah filter atau tambahkan kelas baru.
            </p>
            <p class="p-4 border-t border-slate-200 text-sm text-slate-500">
                Menampilkan <span data-filter-count class="font-semibold text-slate-800">{{ $kelasList->count() }}</span>
                dari <span class="font-semibold text-slate-800">{{ $kelasList->count() }}</span> kelas
            </p>
        </div>

        {{-- ===== JADWAL MINGGUAN ===== --}}
        <div id="tab-minggu" role="tabpanel" data-filter-scope class="{{ $tab === 'minggu' ? '' : 'hidden' }}">
            <select data-filter="kelas" class="mb-4 w-full sm:w-72 pe-10 {{ $control }}">
                <option value="">Semua kelas</option>
                @foreach ($kelasList as $k)
                    <option value="{{ $k->kelas_id }}">{{ $k->nama_kelas }}</option>
                @endforeach
            </select>

            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6">
                @foreach (\App\Models\Jadwal::HARI as $hari)
                    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                        <div class="px-4 py-2.5 bg-[#142344] text-white text-sm font-bold">{{ $hari }}</div>
                        <div class="p-3 space-y-2.5">
                            @forelse ($jadwals->where('hari', $hari) as $j)
                                <button type="button" data-filter-row data-kelas="{{ $j->kelas_id }}"
                                    data-modal-target="modal-edit-jadwal" data-modal-toggle="modal-edit-jadwal"
                                    data-form="#form-modal-edit-jadwal" data-action="{{ route('jadwal.update', $j) }}"
                                    data-fill="{{ json_encode($j->toForm()) }}"
                                    class="block w-full text-left p-3 rounded-lg border-l-4 hover:shadow-md transition-shadow {{ $j->status === 'aktif' ? 'border-[#c6353b] bg-[#f5a8b7]/15' : 'border-slate-300 bg-slate-100 opacity-70' }}">
                                    <p class="text-xs font-bold text-[#c6353b]">{{ $j->rentang_jam }}</p>
                                    <p class="text-sm font-semibold text-[#142344]">{{ $j->kelas?->nama_kelas }}</p>
                                    <p class="text-xs text-slate-600">{{ $j->materi_fokus ?: 'Materi umum' }} • {{ $j->ruangan ?: 'Ruang belum diisi' }}</p>
                                    <p class="text-xs text-slate-500">{{ $j->guru?->nama ?? $j->kelas?->guru?->nama ?? 'Pengajar belum diisi' }}</p>
                                    @if ($j->status !== 'aktif')
                                        <p class="text-xs font-semibold text-slate-600">{{ ucfirst($j->status) }}</p>
                                    @endif
                                </button>
                            @empty
                                <p class="py-4 text-center text-xs text-slate-400">Tidak ada sesi</p>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ===== KELOLA JADWAL ===== --}}
        <div id="tab-jadwal" role="tabpanel" data-filter-scope
            class="{{ $tab === 'jadwal' ? '' : 'hidden' }} bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="flex flex-col gap-3 p-4 border-b border-slate-200 lg:flex-row lg:justify-between">
                <input type="search" data-filter-search placeholder="Cari kelas, pengajar, ruangan, atau materi"
                    class="w-full lg:max-w-sm {{ $control }}">
                <div class="flex gap-3">
                    <select data-filter="hari" class="pe-10 {{ $control }}">
                        <option value="">Semua hari</option>
                        @foreach (\App\Models\Jadwal::HARI as $h)
                            <option value="{{ $h }}">{{ $h }}</option>
                        @endforeach
                    </select>
                    <select data-filter="status" class="pe-10 {{ $control }}">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\Jadwal::STATUS as $s)
                            <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <x-jadwal.tabel :jadwals="$jadwals" />
        </div>

        {{-- ===== JADWAL PER GURU / SISWA ===== --}}
        <div id="tab-orang" role="tabpanel" class="{{ $tab === 'orang' ? '' : 'hidden' }}">
            <form method="GET" action="{{ route('kelas.index') }}"
                class="flex flex-col gap-3 p-4 mb-4 bg-white border border-slate-200 rounded-xl shadow-sm sm:flex-row sm:items-end">
                <div class="flex-1 sm:max-w-sm">
                    <label for="orang-guru" class="block mb-1.5 text-xs font-medium text-slate-600">Pilih guru</label>
                    <select id="orang-guru" name="id" class="w-full pe-10 {{ $control }}">
                        @foreach ($gurus as $g)
                            <option value="{{ $g->guru_id }}" @selected($orang?->guru_id === $g->guru_id)>{{ $g->nama }} ({{ $g->kelas_keahlian }})</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="{{ $primary }}">Tampilkan jadwal</button>
            </form>

            @if ($orang)
                <div class="p-4 mb-4 bg-white border border-slate-200 rounded-xl shadow-sm">
                    <p class="font-extrabold text-[#142344]">{{ $orang->nama }}
                        <span class="ms-1 px-2 py-0.5 text-xs rounded-md bg-[#f5a8b7]/25 text-[#a91b30]">Guru</span>
                    </p>
                    <p class="mt-1 text-sm text-slate-600">
                        Wali kelas: 
                        {{ $kelasOrang->pluck('nama_kelas')->join(', ') ?: 'belum ada' }}
                        • {{ $jadwalOrang->where('status', 'aktif')->count() }} sesi aktif per minggu
                    </p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6">
                    @foreach (\App\Models\Jadwal::HARI as $hari)
                        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                            <div class="px-4 py-2.5 bg-[#142344] text-white text-sm font-bold">{{ $hari }}</div>
                            <div class="p-3 space-y-2.5">
                                @forelse ($jadwalOrang->where('hari', $hari) as $j)
                                    <div class="p-3 rounded-lg border-l-4 {{ $j->status === 'aktif' ? 'border-[#c6353b] bg-[#f5a8b7]/15' : 'border-slate-300 bg-slate-100 opacity-70' }}">
                                        <p class="text-xs font-bold text-[#c6353b]">{{ $j->rentang_jam }}</p>
                                        <p class="text-sm font-semibold text-[#142344]">{{ $j->kelas?->nama_kelas }}</p>
                                        <p class="text-xs text-slate-600">{{ $j->materi_fokus ?: 'Materi umum' }} • {{ $j->ruangan ?: 'Ruang belum diisi' }}</p>
                                    </div>
                                @empty
                                    <p class="py-4 text-center text-xs text-slate-400">Tidak ada sesi</p>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="py-12 text-center text-sm text-slate-500">🌸 Pilih guru untuk melihat jadwal mengajarnya.</p>
            @endif
        </div>
    </div>

    {{-- ===== MODAL ===== --}}
    <x-kelas.modal id="modal-create-kelas" title="Tambah kelas" :action="route('kelas.store')" submit="Simpan kelas">
        <x-kelas.form prefix="create_kelas" :gurus="$gurus" />
    </x-kelas.modal>

    <x-kelas.modal id="modal-edit-kelas" title="Edit kelas" method="PUT" submit="Simpan perubahan">
        <x-kelas.form prefix="edit_kelas" :gurus="$gurus" />
    </x-kelas.modal>

    <x-kelas.modal id="modal-create-jadwal" title="Tambah jadwal" :action="route('jadwal.store')" submit="Simpan jadwal">
        <x-jadwal.form prefix="create_jadwal" :kelas-list="$kelasList" :gurus="$gurus" />
    </x-kelas.modal>

    <x-kelas.modal id="modal-edit-jadwal" title="Edit jadwal" method="PUT" submit="Simpan perubahan">
        <x-jadwal.form prefix="edit_jadwal" :kelas-list="$kelasList" :gurus="$gurus" />
    </x-kelas.modal>

    <x-kelas.hapus />
@endsection
