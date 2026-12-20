{{-- Kartu satu item menu. data-category dipakai filter JS di halaman Menu.
     Jika productId diisi, customer yang login bisa menambahkan ke keranjang. --}}
@props(['name', 'price', 'category', 'desc', 'tag' => null, 'productId' => null])

<article data-category="{{ $category }}" class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
  <div>
    <div class="flex items-start justify-between gap-4">
      <h3 class="text-xl font-extrabold text-parchment">{{ $name }}</h3>
      @if ($tag)
        <span class="shrink-0 rounded-full bg-ember px-2.5 py-0.5 text-xs font-bold text-parchment">{{ $tag }}</span>
      @endif
    </div>
    <p class="mt-2 font-serif leading-relaxed text-parchment-dim">{{ $desc }}</p>
  </div>

  <div class="mt-6 flex items-center justify-between gap-3 border-t border-line pt-4">
    <p class="text-lg font-bold text-gild">@rupiah($price)</p>

    @if ($productId)
      @guest
        <x-button :href="route('login')" variant="ghost" size="sm">Masuk untuk memesan</x-button>
      @else
        @if (auth()->user()->role === 'customer')
          <form method="POST" action="{{ route('cart.add', $productId) }}">
            @csrf
            <x-button type="submit" size="sm">+ Keranjang</x-button>
          </form>
        @endif
      @endguest
    @endif
  </div>
</article>
