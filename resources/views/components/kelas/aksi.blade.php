{{-- Tombol ikon edit / hapus / detail --}}
@props(['type', 'label', 'href' => null])

@php
    $color = [
        'detail' => 'text-blue-700 bg-blue-50 hover:bg-blue-700',
        'edit' => 'text-[#142344] bg-slate-100 hover:bg-[#142344]',
        'hapus' => 'text-[#c6353b] bg-red-50 hover:bg-[#c6353b]',
    ][$type];
    $path = [
        'detail' => 'M2.036 12.322a1 1 0 0 1 0-.644C3.423 7.51 7.36 4.5 12 4.5s8.573 3.007 9.963 7.178a1 1 0 0 1 0 .644C20.577 16.49 16.64 19.5 12 19.5s-8.573-3.007-9.964-7.178ZM15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
        'edit' => 'm16.862 4.487 1.688-1.688a1.875 1.875 0 1 1 2.652 2.652L8.25 18.4 4 19.5l1.1-4.25L16.862 4.487Z',
        'hapus' => 'M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4h6v3',
    ][$type];
    $class = "inline-flex p-2 rounded-lg transition-colors hover:text-white $color";
@endphp

@if ($href)
    <a href="{{ $href }}" title="{{ $label }}" aria-label="{{ $label }}" {{ $attributes->class($class) }}>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
        </svg>
    </a>
@else
    <button type="button" title="{{ $label }}" aria-label="{{ $label }}" {{ $attributes->class($class) }}>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
        </svg>
    </button>
@endif
