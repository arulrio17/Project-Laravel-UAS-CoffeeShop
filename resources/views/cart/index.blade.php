@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<section class="wrap py-16">
  <h1 class="text-5xl font-black tracking-tight text-gild sm:text-6xl">Keranjang</h1>

  @if (count($lines) === 0)
    <p class="mt-6 font-serif text-xl italic text-bronze">Keranjang masih kosong.</p>
    <div class="mt-8"><x-button :href="route('menu')">Lihat menu</x-button></div>
  @else
    <div class="mt-10 overflow-x-auto rounded-2xl border border-line bg-surface">
      <table class="w-full min-w-[34rem] text-left text-sm">
        <thead class="border-b border-line text-bronze">
          <tr><th class="px-5 py-3 font-semibold">Produk</th><th class="px-5 py-3 font-semibold">Harga</th><th class="px-5 py-3 font-semibold">Jumlah</th><th class="px-5 py-3 text-right font-semibold">Subtotal</th><th class="px-5 py-3"><span class="sr-only">Hapus</span></th></tr>
        </thead>
        <tbody>
          @foreach ($lines as $line)
            <tr class="border-b border-line last:border-0">
              <td class="px-5 py-4 font-bold text-parchment">{{ $line['product']->name }}</td>
              <td class="px-5 py-4 text-parchment-dim">@rupiah($line['product']->price)</td>
              <td class="px-5 py-4">
                <form method="POST" action="{{ route('cart.update', $line['product']) }}" class="flex items-center gap-2">
                  @csrf @method('PATCH')
                  <label class="sr-only" for="qty-{{ $line['product']->id }}">Jumlah {{ $line['product']->name }}</label>
                  <input id="qty-{{ $line['product']->id }}" name="qty" type="number" min="0" max="20" value="{{ $line['qty'] }}" class="w-16 rounded-lg border border-line bg-ink px-2 py-1.5 text-parchment focus:border-gild focus:outline-none">
                  <x-button type="submit" variant="ghost" size="sm">Ubah</x-button>
                </form>
              </td>
              <td class="px-5 py-4 text-right font-bold text-gild">@rupiah($line['subtotal'])</td>
              <td class="px-5 py-4 text-right">
                <form method="POST" action="{{ route('cart.remove', $line['product']) }}">
                  @csrf @method('DELETE')
                  <button type="submit" class="text-xs font-semibold text-red-400 hover:underline" aria-label="Hapus {{ $line['product']->name }}">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-8 flex flex-wrap items-center justify-between gap-6">
      <p class="text-2xl font-black text-gild">Total: @rupiah($total)</p>
      <div class="flex gap-3">
        <x-button :href="route('menu')" variant="ghost">Tambah menu</x-button>
        <form method="POST" action="{{ route('cart.checkout') }}">@csrf <x-button type="submit">Pesan sekarang</x-button></form>
      </div>
    </div>
    <p class="mt-4 text-xs text-bronze">Pembayaran dilakukan di kasir saat pesanan diambil.</p>
  @endif
</section>
@endsection
