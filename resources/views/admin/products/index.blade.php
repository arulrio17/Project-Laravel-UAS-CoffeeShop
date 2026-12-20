@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-4xl font-black tracking-tight text-gild">Produk</h1>
    <p class="mt-2 font-serif text-lg italic text-bronze">Menu yang tampil di halaman publik.</p>
  </div>
  <x-button :href="route('admin.products.create')">+ Tambah produk</x-button>
</div>

<form method="GET" class="mt-8 flex flex-wrap items-end gap-3">
  <div>
    <label for="q" class="text-xs font-semibold text-bronze">Cari nama</label>
    <input id="q" name="q" value="{{ request('q') }}" class="mt-1 block rounded-lg border border-line bg-ink px-3 py-2 text-sm text-parchment focus:border-gild focus:outline-none">
  </div>
  <div>
    <label for="kategori" class="text-xs font-semibold text-bronze">Kategori</label>
    <select id="kategori" name="kategori" class="mt-1 block rounded-lg border border-line bg-ink px-3 py-2 text-sm text-parchment focus:border-gild focus:outline-none">
      <option value="">Semua</option>
      @foreach ($categories as $category)
        <option value="{{ $category->id }}" @selected(request('kategori') == $category->id)>{{ $category->name }}</option>
      @endforeach
    </select>
  </div>
  <x-button type="submit" variant="ghost" size="sm">Terapkan</x-button>
  @if (request()->hasAny(['q', 'kategori']))<a href="{{ route('admin.products.index') }}" class="pb-2 text-sm text-parchment-dim hover:text-gild">Reset</a>@endif
</form>

<div class="mt-6 overflow-x-auto rounded-xl border border-line bg-surface">
  <table class="w-full min-w-[36rem] text-left text-sm">
    <thead class="border-b border-line text-bronze"><tr><th class="px-5 py-3 font-semibold">Nama</th><th class="px-5 py-3 font-semibold">Kategori</th><th class="px-5 py-3 font-semibold">Harga</th><th class="px-5 py-3 font-semibold">Status</th><th class="px-5 py-3 text-right font-semibold">Aksi</th></tr></thead>
    <tbody>
      @forelse ($products as $product)
        <tr class="border-b border-line last:border-0">
          <td class="px-5 py-3">
            <span class="font-bold text-parchment">{{ $product->name }}</span>
            @if ($product->tag)<span class="ml-2 rounded-full bg-ember px-2 py-0.5 text-xs font-bold text-parchment">{{ $product->tag }}</span>@endif
            @if ($product->is_featured)<span class="ml-1 text-xs text-gild" title="Sorotan beranda">★</span>@endif
          </td>
          <td class="px-5 py-3 text-parchment-dim">{{ $product->category->name }}</td>
          <td class="px-5 py-3 text-parchment-dim">@rupiah($product->price)</td>
          <td class="px-5 py-3">
            @if ($product->is_available)<span class="text-parchment">Tersedia</span>@else<span class="text-bronze">Disembunyikan</span>@endif
          </td>
          <td class="px-5 py-3">
            <div class="flex justify-end gap-4">
              <a href="{{ route('admin.products.edit', $product) }}" class="font-semibold text-gild hover:underline">Ubah</a>
              <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk {{ e($product->name) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="font-semibold text-red-400 hover:underline">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="px-5 py-6 text-center text-parchment-dim">Tidak ada produk.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
<x-pager :paginator="$products" />
@endsection
