@props(['prefix', 'kelasList', 'gurus'])

@php
    $input = 'w-full rounded-lg border border-slate-300 bg-[#F1F4F9] px-4 py-3 text-sm text-[#142344] outline-none transition placeholder:text-gray-400 focus:border-[#C82036] focus:bg-white focus:ring-2 focus:ring-[#C82036]/10';
    $label = 'mb-2 block text-sm font-semibold text-[#142344]';
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="{{ $prefix }}_kelas_id" class="{{ $label }}">Kelas <span class="text-[#C82036]">*</span></label>
        <select id="{{ $prefix }}_kelas_id" name="kelas_id" required class="{{ $input }}">
            @foreach($kelasList as $k)
                <option value="{{ $k->kelas_id }}">{{ $k->nama_kelas }} ({{ $k->kelas_id }})</option>
            @endforeach
        </select>
    </div>

    <div class="sm:col-span-2">
        <label for="{{ $prefix }}_guru_id" class="{{ $label }}">Pengajar Sesi</label>
        <select id="{{ $prefix }}_guru_id" name="guru_id" class="{{ $input }}">
            <option value="">Ikuti wali kelas</option>
            @foreach($gurus as $g)
                <option value="{{ $g->guru_id }}">{{ $g->nama }} ({{ $g->kelas_keahlian }})</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="{{ $prefix }}_hari" class="{{ $label }}">Hari <span class="text-[#C82036]">*</span></label>
        <select id="{{ $prefix }}_hari" name="hari" required class="{{ $input }}">
            @foreach(\App\Models\Jadwal::HARI as $h)
                <option value="{{ $h }}">{{ $h }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="{{ $prefix }}_status" class="{{ $label }}">Status <span class="text-[#C82036]">*</span></label>
        <select id="{{ $prefix }}_status" name="status" required class="{{ $input }}">
            @foreach(\App\Models\Jadwal::STATUS as $s)
                <option value="{{ $s }}">{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="{{ $prefix }}_jam_mulai" class="{{ $label }}">Jam Mulai <span class="text-[#C82036]">*</span></label>
        <input type="time" id="{{ $prefix }}_jam_mulai" name="jam_mulai" required class="{{ $input }}">
    </div>

    <div>
        <label for="{{ $prefix }}_jam_selesai" class="{{ $label }}">Jam Selesai <span class="text-[#C82036]">*</span></label>
        <input type="time" id="{{ $prefix }}_jam_selesai" name="jam_selesai" required class="{{ $input }}">
    </div>

    <div>
        <label for="{{ $prefix }}_ruangan" class="{{ $label }}">Ruangan</label>
        <input type="text" id="{{ $prefix }}_ruangan" name="ruangan" maxlength="50" placeholder="Ruang Sakura 1 / Zoom"
            class="{{ $input }}">
    </div>

    <div>
        <label for="{{ $prefix }}_materi_fokus" class="{{ $label }}">Materi Fokus</label>
        <input type="text" id="{{ $prefix }}_materi_fokus" name="materi_fokus" maxlength="100"
            placeholder="Bunpou, Kanji, Choukai" class="{{ $input }}">
    </div>
</div>
