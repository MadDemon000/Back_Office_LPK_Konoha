{{-- Notifikasi sukses, error validasi, dan status untuk membuka ulang modal --}}
@if (session('success'))
    <div id="alert-success" role="alert"
        class="flex items-center p-4 mb-5 text-sm text-emerald-800 border border-emerald-200 rounded-lg bg-emerald-50">
        <span class="font-medium">{{ session('success') }}</span>
        <button type="button" data-dismiss-target="#alert-success" aria-label="Tutup"
            class="ms-auto px-2 rounded-lg hover:bg-emerald-100">&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="p-4 mb-5 text-sm text-red-800 border border-red-200 rounded-lg bg-red-50" role="alert">
        <p class="font-semibold mb-1">Data belum bisa disimpan:</p>
        <ul class="list-disc ms-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>

    @if (old('_modal'))
        <div id="reopen-modal" class="hidden"
            data-state="{{ json_encode(['modal' => old('_modal'), 'action' => old('_action'), 'old' => (object) \Illuminate\Support\Arr::except(session()->getOldInput(), ['_token', '_method', '_modal', '_action'])]) }}">
        </div>
    @endif
@endif
