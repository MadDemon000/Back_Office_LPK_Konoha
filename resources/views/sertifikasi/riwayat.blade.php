{{-- RIWAYAT SERTIFIKAT --}}
<div class="mt-7 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

    {{-- HEADER RIWAYAT --}}
    <div class="flex flex-col gap-2 border-b border-gray-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-[#142344]">
                Riwayat Sertifikat Diterbitkan
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Daftar seluruh sertifikat yang telah diterbitkan.
            </p>
        </div>

        <span class="w-fit rounded-full bg-[#F5A8B7]/20 px-4 py-2 text-sm font-semibold text-[#C82036]">
            Total: {{ $daftarSertifikat->count() }} Sertifikat
        </span>
    </div>

    {{-- TABLE --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">

            <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                <tr>
                    <th class="whitespace-nowrap px-6 py-4">No.</th>
                    <th class="whitespace-nowrap px-6 py-4">Nomor Sertifikat</th>
                    <th class="whitespace-nowrap px-6 py-4">ID Siswa</th>
                    <th class="whitespace-nowrap px-6 py-4">Nama Siswa</th>
                    <th class="whitespace-nowrap px-6 py-4">Tingkat</th>
                    <th class="whitespace-nowrap px-6 py-4">Tanggal Terbit</th>
                    <th class="whitespace-nowrap px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse ($daftarSertifikat as $index => $sertifikat)
                    <tr class="transition hover:bg-gray-50">

                        {{-- NOMOR --}}
                        <td class="px-6 py-4">
                            {{ $index + 1 }}
                        </td>

                        {{-- NOMOR SERTIFIKAT --}}
                        <td class="whitespace-nowrap px-6 py-4 font-semibold text-[#142344]">
                            {{ $sertifikat->nomor_sertifikat }}
                        </td>

                        {{-- ID SISWA --}}
                        <td class="px-6 py-4">
                            {{ $sertifikat->id_siswa }}
                        </td>

                        {{-- NAMA SISWA --}}
                        <td class="whitespace-nowrap px-6 py-4 font-medium text-gray-800">
                            {{ $sertifikat->nama }}
                        </td>

                        {{-- TINGKAT --}}
                        <td class="px-6 py-4">
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                {{ $sertifikat->tingkat }}
                            </span>
                        </td>

                        {{-- TANGGAL TERBIT --}}
                        <td class="whitespace-nowrap px-6 py-4">
                            {{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('d-m-Y') }}
                        </td>

                        {{-- AKSI --}}
                        <td class="whitespace-nowrap px-6 py-4">
                            <div class="flex items-center justify-center gap-2">

                                {{-- TOMBOL DETAIL --}}
                                <a href="{{ route('sertifikasi.detail', $sertifikat->id_sertifikat) }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-[#142344] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#20365f]">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>

                                    Detail
                                </a>

                                {{-- TOMBOL HAPUS --}}
                                <button type="button"
                                    data-modal-target="hapus-sertifikat-{{ $sertifikat->id_sertifikat }}"
                                    data-modal-toggle="hapus-sertifikat-{{ $sertifikat->id_sertifikat }}"
                                    class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-red-700">
                                    Hapus
                                </button>

                            </div>
                        </td>

                    </tr>

                    {{-- MODAL KONFIRMASI HAPUS --}}
                    <div id="hapus-sertifikat-{{ $sertifikat->id_sertifikat }}" tabindex="-1" aria-hidden="true"
                        class="hidden fixed inset-0 z-50 items-center justify-center overflow-y-auto overflow-x-hidden">

                        <div class="relative w-full max-w-md p-4">
                            <div class="relative rounded-2xl bg-white shadow-xl">

                                {{-- HEADER MODAL --}}
                                <div
                                    class="flex items-center justify-between rounded-t-2xl border-b border-gray-200 p-5">
                                    <h3 class="text-lg font-bold text-[#142344]">
                                        Hapus Sertifikat?
                                    </h3>

                                    <button type="button"
                                        data-modal-hide="hapus-sertifikat-{{ $sertifikat->id_sertifikat }}"
                                        class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-900">

                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>

                                {{-- BODY MODAL --}}
                                <div class="p-6 text-center">

                                    <div
                                        class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-red-100">
                                        <svg class="h-7 w-7 text-red-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 9v4m0 4h.01M10.3 3.8h3.4l7.1 12.3a2 2 0 0 1-1.7 3H4.9a2 2 0 0 1-1.7-3L10.3 3.8z" />
                                        </svg>
                                    </div>

                                    <p class="mb-2 text-base font-semibold text-gray-800">
                                        Yakin ingin menghapus sertifikat ini?
                                    </p>

                                    <p class="text-sm leading-relaxed text-gray-500">
                                        Sertifikat atas nama
                                        <span class="font-semibold text-[#142344]">
                                            {{ $sertifikat->nama }}
                                        </span>
                                        akan dihapus. Status penerbitan siswa akan berubah menjadi
                                        <span class="font-semibold text-red-600">
                                            Belum Diterbitkan
                                        </span>.
                                    </p>
                                </div>

                                {{-- FOOTER MODAL --}}
                                <div class="flex items-center justify-center gap-3 border-t border-gray-200 p-5">

                                    <button type="button"
                                        data-modal-hide="hapus-sertifikat-{{ $sertifikat->id_sertifikat }}"
                                        class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                                        Batal
                                    </button>

                                    <form action="{{ route('sertifikasi.destroy', $sertifikat->id_sertifikat) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-lg bg-[#C82036] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700">
                                            Ya, Hapus
                                        </button>
                                    </form>

                                </div>

                            </div>
                        </div>
                    </div>

                @empty

                    {{-- DATA KOSONG --}}
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                            Belum ada sertifikat yang diterbitkan.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</div>
