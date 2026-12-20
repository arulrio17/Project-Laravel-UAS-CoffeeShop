{{-- Footer: identitas, jam buka (dari dummy data), dan tautan cepat --}}
@props(['hours' => []])

<footer class="mt-24 border-t border-line bg-ink-soft">
  <div class="wrap grid gap-10 py-12 md:grid-cols-3">
    <div>
      <p class="text-xl font-black text-gild">Studio Sangrai</p>
      <p class="mt-3 max-w-xs font-serif italic leading-relaxed text-bronze">Biji disangrai di belakang meja kasir, diseduh di depan Anda.</p>
    </div>

    <div>
      <p class="text-sm font-bold text-parchment">Jam buka</p>
      <dl class="mt-3 space-y-1 text-sm text-parchment-dim">
        {{-- Looping jam buka: hari => jam --}}
        @forelse ($hours as $day => $time)
          <div class="flex justify-between gap-6"><dt>{{ $day }}</dt><dd>{{ $time }}</dd></div>
        @empty
          <p>Setiap hari, 08.00–22.00</p>
        @endforelse
      </dl>
    </div>

    <div>
      <p class="text-sm font-bold text-parchment">Jelajahi</p>
      <ul class="mt-3 space-y-1 text-sm text-parchment-dim">
        <li><a class="hover:text-gild" href="{{ route('menu') }}">Menu</a></li>
        <li><a class="hover:text-gild" href="{{ route('about') }}">Cerita kami</a></li>
        <li><a class="hover:text-gild" href="{{ route('contact') }}">Kontak</a></li>
      </ul>
    </div>
  </div>
  <div class="rule"><p class="wrap py-4 text-xs text-bronze">© {{ date('Y') }} Studio Sangrai. Dibuat sebagai proyek tim.</p></div>
</footer>
