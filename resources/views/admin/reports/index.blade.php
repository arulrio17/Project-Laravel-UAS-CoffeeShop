@extends('layouts.admin')

@section('title', 'Laporan penjualan')

@section('content')
<h1 class="text-4xl font-black tracking-tight text-gild">Laporan penjualan</h1>
<p class="mt-2 font-serif text-lg italic text-bronze">{{ $from->translatedFormat('d M Y') }} – {{ $to->translatedFormat('d M Y') }}</p>

<form method="GET" class="mt-8 flex flex-wrap items-end gap-3">
  <div>
    <label for="dari" class="text-xs font-semibold text-bronze">Dari</label>
    <input id="dari" name="dari" type="date" value="{{ $from->toDateString() }}" class="mt-1 block rounded-lg border border-line bg-ink px-3 py-2 text-sm text-parchment focus:border-gild focus:outline-none [color-scheme:dark]">
  </div>
  <div>
    <label for="sampai" class="text-xs font-semibold text-bronze">Sampai</label>
    <input id="sampai" name="sampai" type="date" value="{{ $to->toDateString() }}" class="mt-1 block rounded-lg border border-line bg-ink px-3 py-2 text-sm text-parchment focus:border-gild focus:outline-none [color-scheme:dark]">
  </div>
  <x-button type="submit" size="sm">Tampilkan</x-button>
  <span class="pb-2 text-sm text-bronze">Cepat:</span>
  <a class="pb-2 text-sm font-semibold text-gild hover:underline" href="{{ route('admin.reports', ['dari' => now()->subDays(6)->toDateString(), 'sampai' => now()->toDateString()]) }}">7 hari</a>
  <a class="pb-2 text-sm font-semibold text-gild hover:underline" href="{{ route('admin.reports') }}">30 hari</a>
  <a class="pb-2 text-sm font-semibold text-gild hover:underline" href="{{ route('admin.reports', ['dari' => now()->startOfMonth()->toDateString(), 'sampai' => now()->toDateString()]) }}">Bulan ini</a>
</form>
@error('dari')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror
@error('sampai')<p class="mt-2 text-sm text-red-400">{{ $message }}</p>@enderror

<div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
  @foreach ([['Total penjualan', 'Rp '.number_format($revenue, 0, ',', '.')], ['Jumlah pesanan', $orderCount], ['Item terjual', $itemsSold], ['Rata-rata pesanan', 'Rp '.number_format($average, 0, ',', '.')]] as [$label, $value])
    <div class="rounded-xl border border-line bg-surface p-5">
      <p class="text-sm text-bronze">{{ $label }}</p>
      <p class="mt-2 text-xl font-black text-gild">{{ $value }}</p>
    </div>
  @endforeach
</div>

<h2 class="mt-10 text-xl font-extrabold text-parchment">Penjualan per hari</h2>
<div class="mt-4 overflow-x-auto rounded-xl border border-line bg-surface">
  <table class="w-full min-w-[32rem] text-left text-sm">
    <thead class="border-b border-line text-bronze"><tr><th class="px-5 py-3 font-semibold">Tanggal</th><th class="px-5 py-3 font-semibold">Pesanan</th><th class="px-5 py-3 font-semibold">Penjualan</th><th class="w-2/5 px-5 py-3"><span class="sr-only">Grafik</span></th></tr></thead>
    <tbody>
      @forelse ($daily as $row)
        <tr class="border-b border-line last:border-0">
          <td class="px-5 py-3 text-parchment">{{ \Illuminate\Support\Carbon::parse($row->day)->translatedFormat('D, d M') }}</td>
          <td class="px-5 py-3 text-parchment-dim">{{ $row->orders }}</td>
          <td class="px-5 py-3 font-bold text-gild">@rupiah($row->revenue)</td>
          <td class="px-5 py-3"><div class="h-2.5 rounded-full bg-ink" role="presentation"><div class="h-2.5 rounded-full bg-gild" style="width: {{ $maxDaily ? max(2, round($row->revenue / $maxDaily * 100)) : 0 }}%"></div></div></td>
        </tr>
      @empty
        <tr><td colspan="4" class="px-5 py-6 text-center text-parchment-dim">Tidak ada penjualan pada rentang ini.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-10 grid gap-8 lg:grid-cols-2">
  <div>
    <h2 class="text-xl font-extrabold text-parchment">Produk terlaris</h2>
    <div class="mt-4 overflow-x-auto rounded-xl border border-line bg-surface">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-line text-bronze"><tr><th class="px-5 py-3 font-semibold">Produk</th><th class="px-5 py-3 font-semibold">Terjual</th><th class="px-5 py-3 text-right font-semibold">Pendapatan</th></tr></thead>
        <tbody>
          @forelse ($topProducts as $row)
            <tr class="border-b border-line last:border-0">
              <td class="px-5 py-3 font-bold text-parchment">{{ $row->product_name }}</td>
              <td class="px-5 py-3 text-parchment-dim">{{ $row->qty }}</td>
              <td class="px-5 py-3 text-right text-gild">@rupiah($row->revenue)</td>
            </tr>
          @empty
            <tr><td colspan="3" class="px-5 py-6 text-center text-parchment-dim">Belum ada data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div>
    <h2 class="text-xl font-extrabold text-parchment">Pesanan terbaru <span class="text-sm font-normal text-bronze">(maks. 15)</span></h2>
    <div class="mt-4 overflow-x-auto rounded-xl border border-line bg-surface">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-line text-bronze"><tr><th class="px-5 py-3 font-semibold">No.</th><th class="px-5 py-3 font-semibold">Pelanggan</th><th class="px-5 py-3 text-right font-semibold">Total</th></tr></thead>
        <tbody>
          @forelse ($recentOrders as $order)
            <tr class="border-b border-line last:border-0">
              <td class="px-5 py-3 font-bold text-parchment">#{{ $order->id }}<span class="block text-xs font-normal text-bronze">{{ $order->created_at->translatedFormat('d M, H.i') }}</span></td>
              <td class="px-5 py-3 text-parchment-dim">{{ $order->customer_name }}<span class="block text-xs text-bronze">{{ $order->items_count }} jenis item</span></td>
              <td class="px-5 py-3 text-right text-gild">@rupiah($order->total)</td>
            </tr>
          @empty
            <tr><td colspan="3" class="px-5 py-6 text-center text-parchment-dim">Belum ada pesanan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
