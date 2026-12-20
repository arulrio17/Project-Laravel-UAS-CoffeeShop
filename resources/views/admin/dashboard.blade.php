@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-4xl font-black tracking-tight text-gild">Dashboard</h1>
<p class="mt-2 font-serif text-lg italic text-bronze">Ringkasan kedai hari ini, {{ now()->translatedFormat('l, d F Y') }}.</p>

<div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
  @foreach ([
    ['Penjualan hari ini', 'Rp '.number_format($revenueToday, 0, ',', '.')],
    ['Pesanan hari ini', $ordersToday],
    ['Penjualan bulan ini', 'Rp '.number_format($revenueMonth, 0, ',', '.')],
    ['Total produk', $products],
    ['Total customer', $customers],
  ] as [$label, $value])
    <div class="rounded-xl border border-line bg-surface p-5">
      <p class="text-sm text-bronze">{{ $label }}</p>
      <p class="mt-2 text-2xl font-black text-gild">{{ $value }}</p>
    </div>
  @endforeach
</div>

<div class="mt-10 flex items-end justify-between">
  <h2 class="text-xl font-extrabold text-parchment">Pesanan terbaru</h2>
  <a href="{{ route('admin.reports') }}" class="text-sm font-semibold text-gild hover:underline">Laporan lengkap →</a>
</div>
<div class="mt-4 overflow-x-auto rounded-xl border border-line bg-surface">
  <table class="w-full min-w-[30rem] text-left text-sm">
    <thead class="border-b border-line text-bronze"><tr><th class="px-5 py-3 font-semibold">No.</th><th class="px-5 py-3 font-semibold">Pelanggan</th><th class="px-5 py-3 font-semibold">Waktu</th><th class="px-5 py-3 text-right font-semibold">Total</th></tr></thead>
    <tbody>
      @forelse ($recentOrders as $order)
        <tr class="border-b border-line last:border-0">
          <td class="px-5 py-3 font-bold text-parchment">#{{ $order->id }}</td>
          <td class="px-5 py-3 text-parchment-dim">{{ $order->customer_name }}</td>
          <td class="px-5 py-3 text-parchment-dim">{{ $order->created_at->translatedFormat('d M, H.i') }}</td>
          <td class="px-5 py-3 text-right font-bold text-gild">@rupiah($order->total)</td>
        </tr>
      @empty
        <tr><td colspan="4" class="px-5 py-6 text-center text-parchment-dim">Belum ada pesanan.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
