{{-- Judul bagian: judul Archivo tebal + kalimat pengantar serif italic opsional --}}
@props(['title', 'lead' => null])

<div {{ $attributes->merge(['class' => 'max-w-2xl']) }}>
  <h2 class="text-3xl font-extrabold leading-tight tracking-tight text-gild sm:text-4xl">{{ $title }}</h2>
  @if ($lead)
    {{-- Serif diberi line-height lebih longgar agar nyaman dibaca --}}
    <p class="mt-3 font-serif text-lg italic leading-relaxed text-bronze">{{ $lead }}</p>
  @endif
</div>
