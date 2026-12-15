{{-- MODAL TAMBAH ABSENSI --}}
<div id="modalTambahAbsensi"
    class="hidden fixed inset-0 z-50 items-center justify-center bg-gray-900/60 backdrop-blur-sm p-4">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">

        {{-- HEADER MODAL --}}
        <div class="bg-[#142344] px-6 py-5 flex justify-between items-center">
            <div>
                <h2 class="text-lg font-bold text-white">Tambah Absensi</h2>
                <p class="text-sm text-gray-300 mt-1">
                    Tambahkan data kehadiran siswa.
                </p>
            </div>

            <button type="button" onclick="closeModalAbsensi('modalTambahAbsensi')"
                class="text-gray-300 hover:text-white text-2xl transition">
                &times;
            </button>
        </div>

        {{-- FORM --}}
        <form action="{{ route('absensi.store') }}" method="POST">
            @csrf

            <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">

                {{-- NAMA SISWA --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Siswa
                    </label>

                    <select name="siswa_id" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#142344] focus:border-[#142344] outline-none transition">
                        <option value="">-- Pilih Siswa --</option>

                        @foreach (\App\Models\Siswa::orderBy('nama')->get() as $siswa)
                            <option value="{{ $siswa->siswa_id }}">
                                {{ $siswa->siswa_id }} - {{ $siswa->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- TANGGAL ABSENSI --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tanggal Absensi
                    </label>

                    <input type="date" name="tanggal_absen" required value="{{ date('Y-m-d') }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#142344] focus:border-[#142344] outline-none transition">
                </div>

                {{-- SESI --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Sesi
                    </label>

                    <input type="text" name="sesi" placeholder="Contoh: Pagi"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#142344] focus:border-[#142344] outline-none transition">
                </div>

                {{-- STATUS KEHADIRAN --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Status Kehadiran
                    </label>

                    <select name="status_kehadiran" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#142344] focus:border-[#142344] outline-none transition">
                        <option value="Hadir">Hadir</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Alpha">Alpha</option>
                    </select>
                </div>

                {{-- CATATAN --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Catatan
                    </label>

                    <textarea name="catatan" rows="3" placeholder="Masukkan catatan jika ada..."
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#142344] focus:border-[#142344] outline-none transition resize-none"></textarea>
                </div>

            </div>

            {{-- FOOTER MODAL --}}
            <div class="bg-gray-50 border-t border-gray-200 px-6 py-4 flex justify-end gap-3">

                <button type="button" onclick="closeModalAbsensi('modalTambahAbsensi')"
                    class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-100 transition">
                    Batal
                </button>

                <button type="submit"
                    class="px-5 py-2.5 bg-[#142344] text-white rounded-lg text-sm font-semibold hover:bg-[#1d315a] shadow-sm transition">
                    Simpan Absensi
                </button>

            </div>
        </form>
    </div>
</div>
