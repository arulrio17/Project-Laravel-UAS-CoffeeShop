@extends('layouts.app')

@section('title', 'Menu')

@section('content')
<section class="wrap py-16">
  <h1 class="text-5xl font-black tracking-tight text-gild sm:text-6xl">Menu</h1>
  <p class="mt-4 max-w-xl font-serif text-xl italic leading-relaxed text-bronze">Pendek dengan sengaja. Setiap item kami cicipi sendiri sebelum masuk daftar.</p>

  {{-- Tombol filter. JS membaca data-filter dan aria-pressed --}}
  <div class="mt-10 flex flex-wrap gap-2" role="group" aria-label="Filter kategori menu">
    @foreach ($categories as $key => $label)
      <button type="button" data-filter="{{ $key }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
              class="rounded-full border border-line px-4 py-2 text-sm font-semibold text-parchment-dim transition-colors hover:border-bronze aria-pressed:border-gild aria-pressed:bg-gild aria-pressed:text-ink">
        {{ $label }}
      </button>
    @endforeach
  </div>

  {{-- Grid kartu menu dari dummy data $menu --}}
  <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($menu as $item)
      <x-menu-card :name="$item->name" :price="$item->price" :category="$item->category->slug" :desc="$item->description" :tag="$item->tag" :product-id="$item->id" />
    @endforeach
  </div>
</section>
@endsection
