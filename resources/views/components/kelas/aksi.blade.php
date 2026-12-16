@props(['type', 'label', 'href' => null, 'text' => null])

@php
    $warna = [
        'detail' => 'bg-blue-100 text-blue-700 hover:bg-blue-200',
        'edit' => 'bg-[#142344] text-white hover:bg-[#C82036]',
        'hapus' => 'bg-[#FCEDEF] text-[#C82036] hover:bg-[#C82036] hover:text-white',
    ][$type];

    $teks = $text ?? ['detail' => 'Detail', 'edit' => 'Edit', 'hapus' => 'Hapus'][$type];
    $class = "inline-flex items-center rounded-lg px-3 py-2 text-xs font-semibold transition $warna";
@endphp

@if($href)
    <a href="{{ $href }}" title="{{ $label }}" aria-label="{{ $label }}" {{ $attributes->class($class) }}>{{ $teks }}</a>
@else
    <button type="button" title="{{ $label }}" aria-label="{{ $label }}" {{ $attributes->class($class) }}>{{ $teks }}</button>
@endif
