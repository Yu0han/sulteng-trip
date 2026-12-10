@props(['src' => null, 'alt' => '', 'tone' => 'sky'])
@php
    $tones = [
        'sky' => 'bg-[#CFE2F7] text-[#4A6A93]',
        'pantai' => 'bg-[#9EC3EC] text-[#24476F]',
        'alam' => 'bg-[#BFDCC9] text-[#2F5A3E]',
        'budaya' => 'bg-[#EADCC0] text-[#6B5528]',
    ];
@endphp
@if ($src)
    <img src="{{ str_starts_with($src, 'http') ? $src : asset('storage/'.$src) }}" alt="{{ $alt }}" loading="lazy" {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <div role="img" aria-label="{{ $alt }}" {{ $attributes->merge(['class' => 'flex items-center justify-center '.($tones[$tone] ?? $tones['sky'])]) }}>
        <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" class="opacity-60"><path d="M3 18l5-7 4 5 3-3 6 5"/><circle cx="16" cy="8" r="2"/></svg>
    </div>
@endif
