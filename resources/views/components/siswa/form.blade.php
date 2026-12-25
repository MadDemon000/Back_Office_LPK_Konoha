@props(['prefix' => 'create'])

@php
    $tingkats = \App\Models\TingkatBahasa::orderByDesc('nama_tingkat')->get();
    $input = 'w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition placeholder:text-gray-400 focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10';
    $label = 'mb-2 block text-sm font-semibold text-[#142344]';
    $section = 'mb-4 flex items-center gap-2 border-b border-gray-100 pb-2 text-sm font-bold text-[#142344]';
@endphp

<div class="space-y-7">
    <div>
        <h4 class="{{ $section }}"><span class="h-4 w-1 rounded-full bg-[#C82036]"></span>Data Pribadi</h4>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="{{ $prefix }}_nama" class="{{ $label }}">Nama Lengkap <span class="text-[#C82036]">*</span></label>
                <input type="text" id="{{ $prefix }}_nama" name="nama" class="{{ $input }}" maxlength="100" required>
            </div>
            <div>
                <label for="{{ $prefix }}_email" class="{{ $label }}">Email</label>
                <input type="email" id="{{ $prefix }}_email" name="email" class="{{ $input }}">
            </div>
            <div>
                <label for="{{ $prefix }}_no_hp" class="{{ $label }}">No. HP <span class="text-[#C82036]">*</span></label>
                <input type="text" id="{{ $prefix }}_no_hp" name="no_hp" class="{{ $input }}" maxlength="20" required>
            </div>
            <div>
                <label for="{{ $prefix }}_gender" class="{{ $label }}">Jenis Kelamin <span class="text-[#C82036]">*</span></label>
                <select id="{{ $prefix }}_gender" name="gender" class="{{ $input }}" required>
                    <option value="">Pilih jenis kelamin</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div>
                <label for="{{ $prefix }}_tempat_lahir" class="{{ $label }}">Tempat Lahir</label>
                <input type="text" id="{{ $prefix }}_tempat_lahir" name="tempat_lahir" class="{{ $input }}" maxlength="50">
            </div>
            <div>
                <label for="{{ $prefix }}_tgl_lahir" class="{{ $label }}">Tanggal Lahir</label>
                <input type="date" id="{{ $prefix }}_tgl_lahir" name="tgl_lahir" class="{{ $input }}">
            </div>
            <div class="sm:col-span-2">
                <label for="{{ $prefix }}_alamat" class="{{ $label }}">Alamat</label>
                <textarea id="{{ $prefix }}_alamat" name="alamat" class="{{ $input }}" rows="2"></textarea>
            </div>
        </div>
    </div>
    <div>
        <h4 class="{{ $section }}"><span class="h-4 w-1 rounded-full bg-[#C82036]"></span>Data Wali</h4>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="{{ $prefix }}_nama_wali" class="{{ $label }}">Nama Wali</label>
                <input type="text" id="{{ $prefix }}_nama_wali" name="nama_wali" class="{{ $input }}" maxlength="100">
            </div>
            <div>
                <label for="{{ $prefix }}_no_hp_wali" class="{{ $label }}">No. HP Wali</label>
                <input type="text" id="{{ $prefix }}_no_hp_wali" name="no_hp_wali" class="{{ $input }}" maxlength="20">
            </div>
        </div>
    </div>
    <div>
        <h4 class="{{ $section }}"><span class="h-4 w-1 rounded-full bg-[#C82036]"></span>Data Akademik</h4>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="{{ $prefix }}_tingkat_id" class="{{ $label }}">Tingkat</label>
                <select id="{{ $prefix }}_tingkat_id" name="tingkat_id" class="{{ $input }}">
                    <option value="">Belum ditentukan</option>
                    @foreach ($tingkats as $t)
                        <option value="{{ $t->tingkat_id }}">{{ $t->nama_tingkat }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>
