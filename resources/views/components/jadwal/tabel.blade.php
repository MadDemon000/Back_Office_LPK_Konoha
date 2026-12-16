@props(['jadwals', 'showKelas' => true])

@php
    $statusBadge = [
        'aktif' => ['bg-green-50 text-green-700', 'bg-green-600'],
        'libur' => ['bg-yellow-50 text-yellow-700', 'bg-yellow-500'],
        'selesai' => ['bg-blue-50 text-blue-700', 'bg-blue-600'],
    ];
@endphp

<div class="overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-[#142344] text-xs uppercase tracking-wider text-white">
            <tr>
                <th class="whitespace-nowrap px-5 py-4 font-semibold">Hari &amp; Jam</th>
                @if($showKelas)
                    <th class="whitespace-nowrap px-5 py-4 font-semibold">Kelas</th>
                @endif
                <th class="whitespace-nowrap px-5 py-4 font-semibold">Pengajar</th>
                <th class="whitespace-nowrap px-5 py-4 font-semibold">Ruangan</th>
                <th class="whitespace-nowrap px-5 py-4 font-semibold">Materi</th>
                <th class="whitespace-nowrap px-5 py-4 font-semibold">Status</th>
                <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
            @foreach($jadwals as $j)
                @php
                    $pengajar = $j->guru?->nama ?? $j->kelas?->guru?->nama ?? '-';
                    $badge = $statusBadge[$j->status] ?? ['bg-slate-100 text-slate-700', 'bg-slate-500'];
                @endphp

                <tr class="transition duration-150 hover:bg-[#F5A8B7]/10" data-filter-row data-hari="{{ $j->hari }}"
                    data-status="{{ $j->status }}"
                    data-search="{{ strtolower($j->hari . ' ' . $j->kelas?->nama_kelas . ' ' . $pengajar . ' ' . $j->ruangan . ' ' . $j->materi_fokus) }}">

                    <td class="whitespace-nowrap px-5 py-4">
                        <p class="font-semibold text-[#142344]">{{ $j->hari }}</p>
                        <p class="text-xs font-semibold text-[#C82036]">{{ $j->rentang_jam }}</p>
                    </td>

                    @if($showKelas)
                        <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#142344]">{{ $j->kelas?->nama_kelas }}</td>
                    @endif

                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $pengajar }}</td>
                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $j->ruangan ?: '-' }}</td>
                    <td class="px-5 py-4 text-gray-600">{{ $j->materi_fokus ?: '-' }}</td>

                    <td class="px-5 py-4">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $badge[0] }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $badge[1] }}"></span>
                            {{ ucfirst($j->status) }}
                        </span>
                    </td>

                    <td class="whitespace-nowrap px-5 py-4">
                        <div class="flex justify-center gap-2">
                            <x-kelas.aksi type="edit" label="Edit jadwal" data-modal-target="modal-edit-jadwal"
                                data-modal-toggle="modal-edit-jadwal" data-form="#form-modal-edit-jadwal"
                                data-action="{{ route('jadwal.update', $j) }}"
                                data-fill="{{ json_encode($j->toForm()) }}" />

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

<p data-filter-empty class="{{ $jadwals->isEmpty() ? '' : 'hidden' }} px-5 py-10 text-center text-sm text-gray-500">
    Belum ada jadwal yang bisa ditampilkan.
</p>
