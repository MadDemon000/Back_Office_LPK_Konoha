{{-- Tabel jadwal (dipakai di halaman daftar & detail kelas) --}}
@props(['jadwals', 'showKelas' => true])

@php
    $statusStyle = [
        'aktif' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'libur' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'selesai' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
    ];
@endphp

<div class="overflow-x-auto">
    <table class="w-full text-sm text-left text-slate-600">
        <thead class="text-xs font-semibold text-[#142344] bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-5 py-3">Hari & jam</th>
                @if ($showKelas)
                    <th class="px-5 py-3">Kelas</th>
                @endif
                <th class="px-5 py-3">Pengajar</th>
                <th class="px-5 py-3">Ruangan</th>
                <th class="px-5 py-3">Materi</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($jadwals as $j)
                @php $pengajar = $j->guru?->nama ?? $j->kelas?->guru?->nama ?? '-'; @endphp
                <tr class="hover:bg-slate-50" data-filter-row data-hari="{{ $j->hari }}" data-status="{{ $j->status }}"
                    data-search="{{ strtolower($j->hari . ' ' . $j->kelas?->nama_kelas . ' ' . $pengajar . ' ' . $j->ruangan . ' ' . $j->materi_fokus) }}">
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <p class="font-semibold text-[#142344]">{{ $j->hari }}</p>
                        <p class="text-xs text-slate-500">{{ $j->rentang_jam }}</p>
                    </td>
                    @if ($showKelas)
                        <td class="px-5 py-3.5">{{ $j->kelas?->nama_kelas }}</td>
                    @endif
                    <td class="px-5 py-3.5">{{ $pengajar }}</td>
                    <td class="px-5 py-3.5">{{ $j->ruangan ?: '-' }}</td>
                    <td class="px-5 py-3.5">{{ $j->materi_fokus ?: '-' }}</td>
                    <td class="px-5 py-3.5">
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold ring-1 ring-inset {{ $statusStyle[$j->status] ?? '' }}">{{ ucfirst($j->status) }}</span>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex justify-center gap-1.5">
                            <x-kelas.aksi type="edit" label="Edit jadwal" data-modal-target="modal-edit-jadwal"
                                data-modal-toggle="modal-edit-jadwal" data-form="#form-modal-edit-jadwal"
                                data-action="{{ route('jadwal.update', $j) }}" data-fill="{{ json_encode($j->toForm()) }}" />
                            <x-kelas.aksi type="hapus" label="Hapus jadwal" data-modal-target="modal-hapus"
                                data-modal-toggle="modal-hapus" data-form="#form-hapus"
                                data-action="{{ route('jadwal.destroy', $j) }}" data-title="Hapus jadwal ini?"
                                data-message="Sesi {{ $j->hari }} {{ $j->rentang_jam }} akan dihapus permanen." />
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<p data-filter-empty class="{{ $jadwals->isEmpty() ? '' : 'hidden' }} py-12 text-center text-sm text-slate-500">
    🌸 Belum ada jadwal yang bisa ditampilkan.
</p>
