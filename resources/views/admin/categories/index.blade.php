@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
<h1 class="text-4xl font-black tracking-tight text-gild">Kategori</h1>
<p class="mt-2 font-serif text-lg italic text-bronze">Kategori menjadi tombol filter di halaman menu.</p>

<form method="POST" action="{{ route('admin.categories.store') }}" class="mt-8 flex flex-wrap items-start gap-3 rounded-xl border border-line bg-surface p-5">
  @csrf
  <div class="min-w-[14rem] flex-1">
    <x-field label="Tambah kategori baru" name="name" placeholder="mis. Makanan ringan" maxlength="60" />
  </div>
  <x-button type="submit" class="mt-8">Tambah</x-button>
</form>

<div class="mt-8 overflow-x-auto rounded-xl border border-line bg-surface">
  <table class="w-full min-w-[28rem] text-left text-sm">
    <thead class="border-b border-line text-bronze"><tr><th class="px-5 py-3 font-semibold">Nama</th><th class="px-5 py-3 font-semibold">Slug</th><th class="px-5 py-3 font-semibold">Produk</th><th class="px-5 py-3 text-right font-semibold">Aksi</th></tr></thead>
    <tbody>
      @forelse ($categories as $category)
        <tr class="border-b border-line last:border-0">
          <td class="px-5 py-3 font-bold text-parchment">{{ $category->name }}</td>
          <td class="px-5 py-3 text-parchment-dim">{{ $category->slug }}</td>
          <td class="px-5 py-3 text-parchment-dim">{{ $category->products_count }}</td>
          <td class="px-5 py-3">
            <div class="flex justify-end gap-4">
              <a href="{{ route('admin.categories.edit', $category) }}" class="font-semibold text-gild hover:underline">Ubah</a>
              <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori {{ e($category->name) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="font-semibold text-red-400 hover:underline">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="4" class="px-5 py-6 text-center text-parchment-dim">Belum ada kategori.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
