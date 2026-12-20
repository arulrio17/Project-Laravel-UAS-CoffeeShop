@extends('layouts.app')

@section('title', 'Pesanan saya')

@section('content')
<section class="wrap py-16">
  <h1 class="text-5xl font-black tracking-tight text-gild sm:text-6xl">Pesanan saya</h1>

  @if ($orders->isEmpty())
    <p class="mt-6 font-serif text-xl italic text-bronze">Belum ada pesanan.</p>
    <div class="mt-8"><x-button :href="route('menu')">Lihat menu</x-button></div>
  @else
    <div class="mt-10 overflow-x-auto rounded-2xl border border-line bg-surface">
      <table class="w-full min-w-[30rem] text-left text-sm">
        <thead class="border-b border-line text-bronze">
          <tr><th class="px-5 py-3 font-semibold">No.</th><th class="px-5 py-3 font-semibold">Tanggal</th><th class="px-5 py-3 font-semibold">Item</th><th class="px-5 py-3 text-right font-semibold">Total</th><th class="px-5 py-3"></th></tr>
        </thead>
        <tbody>
          @foreach ($orders as $order)
            <tr class="border-b border-line last:border-0">
              <td class="px-5 py-4 font-bold text-parchment">#{{ $order->id }}</td>
              <td class="px-5 py-4 text-parchment-dim">{{ $order->created_at->translatedFormat('d M Y, H.i') }}</td>
              <td class="px-5 py-4 text-parchment-dim">{{ $order->items_count }} jenis</td>
              <td class="px-5 py-4 text-right font-bold text-gild">@rupiah($order->total)</td>
              <td class="px-5 py-4 text-right"><a href="{{ route('orders.show', $order) }}" class="font-semibold text-gild hover:underline">Detail</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <x-pager :paginator="$orders" />
  @endif
</section>
@endsection
