{{-- resources/views/components/guru/form.blade.php --}}
{{-- Pemakaian: <x-guru.form prefix="create" /> atau <x-guru.form prefix="edit" /> --}}
@props(['prefix' => 'create'])

@php
    $input = 'bg-slate-50 border border-slate-300 text-slate-800 text-sm rounded-lg block w-full p-2.5 pe-10 placeholder:text-slate-400 focus:outline-none focus:border-[#142344] focus:ring-2 focus:ring-[#f5a8b7]/40';
    $label = 'block mb-1.5 text-sm font-medium text-slate-700';
    $section = 'text-sm font-bold text-[#142344] pb-2 mb-4 border-b border-slate-200';
@endphp

<div class="space-y-6">

    {{-- DATA PRIBADI --}}
    <div>
        <h4 class="{{ $section }}">Data pribadi</h4>
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="{{ $prefix }}_nama" class="{{ $label }}">Nama lengkap <span class="text-[#c6353b]">*</span></label>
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
                <label for="{{ $prefix }}_jenis_kelamin" class="{{ $label }}">Jenis kelamin</label>
                <select id="{{ $prefix }}_jenis_kelamin" name="jenis_kelamin" class="{{ $input }}">
                    <option value="">Pilih jenis kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div>
                <label for="{{ $prefix }}_employee_id" class="{{ $label }}">ID karyawan</label>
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

    {{-- DATA PENGAJARAN --}}
    <div>
        <h4 class="{{ $section }}">Data pengajaran</h4>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="{{ $prefix }}_kelas_keahlian" class="{{ $label }}">Kelas keahlian <span class="text-[#c6353b]">*</span></label>
                <select id="{{ $prefix }}_kelas_keahlian" name="kelas_keahlian" class="{{ $input }}" required>
                    <option value="N5">N5</option>
                    <option value="N4">N4</option>
                    <option value="N3">N3</option>
                    <option value="Kaiwa">Kaiwa</option>
                    <option value="Bunka / Magang">Bunka / Magang</option>
                </select>
            </div>

            <div>
                <label for="{{ $prefix }}_tanggal_masuk" class="{{ $label }}">Tanggal masuk</label>
                <input type="date" id="{{ $prefix }}_tanggal_masuk" name="tanggal_masuk" class="{{ $input }}">
            </div>

            <div>
                <label for="{{ $prefix }}_status" class="{{ $label }}">Status <span class="text-[#c6353b]">*</span></label>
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