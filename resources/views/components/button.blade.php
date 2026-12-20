{{-- Tombol reusable. Props: href (jika ada jadi <a>), variant (solid|ghost), size (md|sm) --}}
@props(['href' => null, 'variant' => 'solid', 'size' => 'md'])

@php
  // Kelas dasar yang selalu dipakai
  $base = 'inline-flex items-center justify-center rounded-full font-bold transition-colors';
  // Ukuran tombol
  $sizes = ['md' => 'px-6 py-3 text-sm', 'sm' => 'px-4 py-2 text-xs'];
  // Variasi warna: solid = gild penuh, ghost = hanya garis bronze
  $variants = [
    'solid' => 'bg-gild text-ink hover:bg-gild-deep',
    'ghost' => 'border border-bronze text-gild hover:bg-surface-raised',
  ];
  $classes = "$base {$sizes[$size]} {$variants[$variant]}";
@endphp

@if ($href)
  <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
  <button {{ $attributes->merge(['class' => $classes, 'type' => 'button']) }}>{{ $slot }}</button>
@endif
