@props(['prefix' => 'create'])

@php
    $input = 'w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition placeholder:text-gray-400 focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10';
    $label = 'mb-2 block text-sm font-semibold text-[#142344]';
    $section = 'mb-4 flex items-center gap-2 border-b border-gray-100 pb-2 text-sm font-bold text-[#142344]';
@endphp

<div class="space-y-7">

    {{-- Data pribadi --}}
    <div>
        <h4 class="{{ $section }}"><span class="h-4 w-1 rounded-full bg-[#C82036]"></span>Data Pribadi</h4>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="{{ $prefix }}_nama" class="{{ $label }}">
                    Nama Lengkap <span class="text-[#C82036]">*</span>
                </label>
                <input type="text" id="{{ $prefix }}_nama" name="nama" class="{{ $input }}"
                    placeholder="Contoh: Ahmad Fauzi" required>
            </div>

            <div>
                <label for="{{ $prefix }}_email" class="{{ $label }}">Email</label>
                <input type="email" id="{{ $prefix }}_email" name="email" class="{{ $input }}"
                    placeholder="nama@email.com">
            </div>

            <div>
                <label for="{{ $prefix }}_no_hp" class="{{ $label }}">No. HP</label>
                <input type="text" id="{{ $prefix }}_no_hp" name="no_hp" maxlength="25" class="{{ $input }}"
                    placeholder="08xxxxxxxxxx">
            </div>

            <div>
                <label for="{{ $prefix }}_jenis_kelamin" class="{{ $label }}">Jenis Kelamin</label>
                <select id="{{ $prefix }}_jenis_kelamin" name="jenis_kelamin" class="{{ $input }}">
                    <option value="">Pilih jenis kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div>
                <label for="{{ $prefix }}_tanggal_lahir" class="{{ $label }}">Tanggal Lahir</label>
                <input type="date" id="{{ $prefix }}_tanggal_lahir" name="tanggal_lahir" class="{{ $input }}">
            </div>

            <div class="sm:col-span-2">
                <label for="{{ $prefix }}_alamat" class="{{ $label }}">Alamat</label>
                <textarea id="{{ $prefix }}_alamat" name="alamat" rows="2" class="{{ $input }}"
                    placeholder="Alamat lengkap siswa"></textarea>
            </div>
        </div>
    </div>

    {{-- Data wali --}}
    <div>
        <h4 class="{{ $section }}"><span class="h-4 w-1 rounded-full bg-[#C82036]"></span>Data Wali</h4>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="{{ $prefix }}_nama_wali" class="{{ $label }}">Nama Wali</label>
                <input type="text" id="{{ $prefix }}_nama_wali" name="nama_wali" class="{{ $input }}"
                    placeholder="Nama orang tua / wali">
            </div>

            <div>
                <label for="{{ $prefix }}_no_hp_wali" class="{{ $label }}">No. HP Wali</label>
                <input type="text" id="{{ $prefix }}_no_hp_wali" name="no_hp_wali" maxlength="25"
                    class="{{ $input }}" placeholder="08xxxxxxxxxx">
            </div>
        </div>
    </div>

    {{-- Data akademik --}}
    <div>
        <h4 class="{{ $section }}"><span class="h-4 w-1 rounded-full bg-[#C82036]"></span>Data Akademik</h4>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="{{ $prefix }}_tingkat" class="{{ $label }}">
                    Tingkat <span class="text-[#C82036]">*</span>
                </label>
                <select id="{{ $prefix }}_tingkat" name="tingkat" class="{{ $input }}" required>
                    <option value="N5">N5</option>
                    <option value="N4">N4</option>
                    <option value="N3">N3</option>
                </select>
            </div>

            <div>
                <label for="{{ $prefix }}_batch" class="{{ $label }}">Batch</label>
                <input type="text" id="{{ $prefix }}_batch" name="batch" class="{{ $input }}"
                    placeholder="Contoh: Batch 12">
            </div>

            <div>
                <label for="{{ $prefix }}_tanggal_daftar" class="{{ $label }}">Tanggal Daftar</label>
                <input type="date" id="{{ $prefix }}_tanggal_daftar" name="tanggal_daftar" class="{{ $input }}">
            </div>

            <div>
                <label for="{{ $prefix }}_status" class="{{ $label }}">
                    Status <span class="text-[#C82036]">*</span>
                </label>
                <select id="{{ $prefix }}_status" name="status" class="{{ $input }}" required>
                    <option value="aktif">Aktif</option>
                    <option value="lulus">Lulus</option>
                    <option value="cuti">Cuti</option>
                    <option value="keluar">Keluar</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="{{ $prefix }}_catatan" class="{{ $label }}">Catatan</label>
                <textarea id="{{ $prefix }}_catatan" name="catatan" rows="2" class="{{ $input }}"
                    placeholder="Catatan tambahan (opsional)"></textarea>
            </div>
        </div>
    </div>

</div>
