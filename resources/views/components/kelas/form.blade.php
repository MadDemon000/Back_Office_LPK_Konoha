{{-- Field form kelas --}}
@props(['prefix', 'gurus'])

@php
    $input = 'block w-full p-2.5 text-sm text-slate-800 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:border-[#142344] focus:ring-2 focus:ring-[#f5a8b7]/40';
    $label = 'block mb-1.5 text-sm font-medium text-slate-700';
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="{{ $prefix }}_nama_kelas" class="{{ $label }}">Nama kelas <span class="text-[#c6353b]">*</span></label>
        <input type="text" id="{{ $prefix }}_nama_kelas" name="nama_kelas" maxlength="255" required
            placeholder="Contoh: Kelas N5 Pagi - A" class="{{ $input }}">
    </div>
    <div>
        <label for="{{ $prefix }}_tingkat" class="{{ $label }}">Tingkat <span class="text-[#c6353b]">*</span></label>
        <select id="{{ $prefix }}_tingkat" name="tingkat" required class="{{ $input }}">
            @foreach (\App\Models\Kelas::TINGKAT as $t)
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
        <label for="{{ $prefix }}_guru_id" class="{{ $label }}">Wali kelas</label>
        <select id="{{ $prefix }}_guru_id" name="guru_id" class="{{ $input }}">
            <option value="">Belum ditentukan</option>
            @foreach ($gurus as $g)
                <option value="{{ $g->guru_id }}">{{ $g->nama }} ({{ $g->kelas_keahlian }}){{ $g->status !== 'aktif' ? ' - ' . $g->status : '' }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="{{ $prefix }}_kapasitas" class="{{ $label }}">Kapasitas <span class="text-[#c6353b]">*</span></label>
        <input type="number" id="{{ $prefix }}_kapasitas" name="kapasitas" min="1" max="200" value="20" required
            class="{{ $input }}">
    </div>
    <div>
        <label for="{{ $prefix }}_tanggal_mulai" class="{{ $label }}">Tanggal mulai</label>
        <input type="date" id="{{ $prefix }}_tanggal_mulai" name="tanggal_mulai" class="{{ $input }}">
    </div>
    <div>
        <label for="{{ $prefix }}_tanggal_selesai" class="{{ $label }}">Tanggal selesai</label>
        <input type="date" id="{{ $prefix }}_tanggal_selesai" name="tanggal_selesai" class="{{ $input }}">
    </div>
    <div class="sm:col-span-2">
        <label for="{{ $prefix }}_status" class="{{ $label }}">Status <span class="text-[#c6353b]">*</span></label>
        <select id="{{ $prefix }}_status" name="status" required class="{{ $input }}">
            @foreach (\App\Models\Kelas::STATUS as $s)
                <option value="{{ $s }}">{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="sm:col-span-2">
        <label for="{{ $prefix }}_catatan" class="{{ $label }}">Catatan</label>
        <textarea id="{{ $prefix }}_catatan" name="catatan" rows="2" class="{{ $input }}"></textarea>
    </div>
</div>
