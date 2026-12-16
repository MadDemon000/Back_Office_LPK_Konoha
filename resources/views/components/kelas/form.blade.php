@props(['prefix', 'gurus'])

@php
    $input = 'w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition placeholder:text-gray-400 focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10';
    $label = 'mb-2 block text-sm font-semibold text-[#142344]';
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="{{ $prefix }}_nama_kelas" class="{{ $label }}">Nama Kelas <span class="text-[#C82036]">*</span></label>
        <input type="text" id="{{ $prefix }}_nama_kelas" name="nama_kelas" maxlength="255" required
            placeholder="Contoh: Kelas N5 Pagi - A" class="{{ $input }}">
    </div>

    <div>
        <label for="{{ $prefix }}_tingkat" class="{{ $label }}">Tingkat <span class="text-[#C82036]">*</span></label>
        <select id="{{ $prefix }}_tingkat" name="tingkat" required class="{{ $input }}">
            @foreach(\App\Models\Kelas::TINGKAT as $t)
                <option value="{{ $t }}">{{ $t }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="{{ $prefix }}_batch" class="{{ $label }}">Batch</label>
        <input type="text" id="{{ $prefix }}_batch" name="batch" maxlength="50" placeholder="Contoh: Batch 12"
            class="{{ $input }}">
    </div>

    <div>
        <label for="{{ $prefix }}_guru_id" class="{{ $label }}">Wali Kelas</label>
        <select id="{{ $prefix }}_guru_id" name="guru_id" class="{{ $input }}">
            <option value="">Belum ditentukan</option>
            @foreach($gurus as $g)
                <option value="{{ $g->guru_id }}">{{ $g->nama }} ({{ $g->kelas_keahlian }}){{ $g->status !== 'aktif' ? ' - ' . $g->status : '' }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="{{ $prefix }}_kapasitas" class="{{ $label }}">Kapasitas <span class="text-[#C82036]">*</span></label>
        <input type="number" id="{{ $prefix }}_kapasitas" name="kapasitas" min="1" max="200" value="20" required
            class="{{ $input }}">
    </div>

    <div>
        <label for="{{ $prefix }}_tanggal_mulai" class="{{ $label }}">Tanggal Mulai</label>
        <input type="date" id="{{ $prefix }}_tanggal_mulai" name="tanggal_mulai" class="{{ $input }}">
    </div>

    <div>
        <label for="{{ $prefix }}_tanggal_selesai" class="{{ $label }}">Tanggal Selesai</label>
        <input type="date" id="{{ $prefix }}_tanggal_selesai" name="tanggal_selesai" class="{{ $input }}">
    </div>

    <div class="sm:col-span-2">
        <label for="{{ $prefix }}_status" class="{{ $label }}">Status <span class="text-[#C82036]">*</span></label>
        <select id="{{ $prefix }}_status" name="status" required class="{{ $input }}">
            @foreach(\App\Models\Kelas::STATUS as $s)
                <option value="{{ $s }}">{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>

    <div class="sm:col-span-2">
        <label for="{{ $prefix }}_catatan" class="{{ $label }}">Catatan</label>
        <textarea id="{{ $prefix }}_catatan" name="catatan" rows="2" class="{{ $input }}"
            placeholder="Catatan tambahan (opsional)"></textarea>
    </div>
</div>
