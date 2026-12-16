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
                    placeholder="Contoh: Tanaka Hiroshi" required>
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
                <label for="{{ $prefix }}_employee_id" class="{{ $label }}">ID Karyawan</label>
                <input type="text" id="{{ $prefix }}_employee_id" name="employee_id" maxlength="30"
                    class="{{ $input }}" placeholder="Opsional, contoh: KRY005">
            </div>

            <div class="sm:col-span-2">
                <label for="{{ $prefix }}_alamat" class="{{ $label }}">Alamat</label>
                <textarea id="{{ $prefix }}_alamat" name="alamat" rows="2" class="{{ $input }}"
                    placeholder="Alamat lengkap guru"></textarea>
            </div>
        </div>
    </div>

    {{-- Data pengajaran --}}
    <div>
        <h4 class="{{ $section }}"><span class="h-4 w-1 rounded-full bg-[#C82036]"></span>Data Pengajaran</h4>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="{{ $prefix }}_kelas_keahlian" class="{{ $label }}">
                    Kelas Keahlian <span class="text-[#C82036]">*</span>
                </label>
                <select id="{{ $prefix }}_kelas_keahlian" name="kelas_keahlian" class="{{ $input }}" required>
                    <option value="N5">N5</option>
                    <option value="N4">N4</option>
                    <option value="N3">N3</option>
                    <option value="Kaiwa">Kaiwa</option>
                    <option value="Bunka / Magang">Bunka / Magang</option>
                </select>
            </div>

            <div>
                <label for="{{ $prefix }}_tanggal_masuk" class="{{ $label }}">Tanggal Masuk</label>
                <input type="date" id="{{ $prefix }}_tanggal_masuk" name="tanggal_masuk" class="{{ $input }}">
            </div>

            <div>
                <label for="{{ $prefix }}_status" class="{{ $label }}">
                    Status <span class="text-[#C82036]">*</span>
                </label>
                <select id="{{ $prefix }}_status" name="status" class="{{ $input }}" required>
                    <option value="aktif">Aktif</option>
                    <option value="cuti">Cuti</option>
                    <option value="nonaktif">Nonaktif</option>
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
