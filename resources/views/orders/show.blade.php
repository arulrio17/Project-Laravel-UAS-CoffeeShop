@extends('layouts.app')

@section('title', 'Pesanan #'.$order->id)

@section('content')
<section class="wrap py-16">
  <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-gild hover:underline">← Semua pesanan</a>
  <h1 class="mt-4 text-5xl font-black tracking-tight text-gild sm:text-6xl">Pesanan #{{ $order->id }}</h1>
  <p class="mt-3 font-serif text-xl italic text-bronze">{{ $order->created_at->translatedFormat('l, d F Y · H.i') }}</p>

  <div class="mt-10 overflow-x-auto rounded-2xl border border-line bg-surface">
    <table class="w-full min-w-[28rem] text-left text-sm">
      <thead class="border-b border-line text-bronze">
        <tr><th class="px-5 py-3 font-semibold">Produk</th><th class="px-5 py-3 font-semibold">Harga</th><th class="px-5 py-3 font-semibold">Jumlah</th><th class="px-5 py-3 text-right font-semibold">Subtotal</th></tr>
      </thead>
      <tbody>
        @foreach ($order->items as $item)
          <tr class="border-b border-line last:border-0">
            <td class="px-5 py-4 font-bold text-parchment">{{ $item->product_name }}</td>
            <td class="px-5 py-4 text-parchment-dim">@rupiah($item->price)</td>
            <td class="px-5 py-4 text-parchment-dim">{{ $item->quantity }}</td>
            <td class="px-5 py-4 text-right font-bold text-gild">@rupiah($item->subtotal)</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <p class="mt-6 text-right text-2xl font-black text-gild">Total: @rupiah($order->total)</p>
</section>
@endsection
