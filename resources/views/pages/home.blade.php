@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- ===== HERO: judul besar kiri, kutipan editorial kanan ===== --}}
<section class="wrap grid gap-12 py-16 lg:grid-cols-12 lg:py-24">
  <div class="lg:col-span-8">
    <h1 class="text-5xl font-black leading-[0.95] tracking-tight text-gild sm:text-7xl lg:text-8xl">
      Secangkir yang layak <span class="font-serif font-semibold italic text-parchment">dibaca ulang.</span>
    </h1>
    <p class="mt-8 max-w-xl font-serif text-xl leading-relaxed text-parchment-dim">
      Kami menyangrai biji kopi Nusantara setiap pagi di belakang kasir. Menunya pendek, mejanya panjang, dan tidak ada yang buru-buru.
    </p>
    <div class="mt-10 flex flex-wrap gap-3">
      <x-button :href="route('menu')">Lihat menu</x-button>
      <x-button :href="route('about')" variant="ghost">Baca cerita kami</x-button>
    </div>
  </div>

  {{-- Panel kutipan bergaya sampul majalah --}}
  <aside class="flex flex-col justify-end rounded-2xl border border-line bg-surface p-8 lg:col-span-4">
    <p class="font-serif text-2xl italic leading-snug text-gild">“{{ $quotes[0]['text'] }}”</p>
    <p class="mt-4 text-sm font-semibold text-bronze">{{ $quotes[0]['by'] }}</p>
  </aside>
</section>

{{-- ===== SOROTAN MENU ===== --}}
<section class="wrap rule py-16">
  <div class="flex flex-wrap items-end justify-between gap-6">
    <x-section-heading title="Yang paling sering dipesan" lead="Tiga cangkir yang selalu ada di meja pelanggan tetap." />
    <x-button :href="route('menu')" variant="ghost" size="sm">Semua menu</x-button>
  </div>
  <div class="mt-10 grid gap-5 md:grid-cols-3">
    {{-- Loop dummy data $featured, setiap item jadi komponen menu-card --}}
    @foreach ($featured as $item)
      <x-menu-card :name="$item->name" :price="$item->price" :category="$item->category->slug" :desc="$item->description" :tag="$item->tag" :product-id="$item->id" />
    @endforeach
  </div>
</section>

{{-- ===== CERITA SINGKAT + KUTIPAN KEDUA ===== --}}
<section class="wrap rule grid gap-10 py-16 md:grid-cols-2">
  <x-section-heading title="Dari tungku kecil di belakang" />
  <div>
    <p class="font-serif text-lg leading-relaxed text-parchment-dim">
      Studio Sangrai dimulai dari satu mesin sangrai bekas dan keyakinan bahwa kopi enak tidak perlu rumit. Kami membeli langsung dari petani di Gayo, Kintamani, dan Flores, lalu menyangrai dalam batch kecil supaya rasanya tetap hidup.
    </p>
    <blockquote class="mt-8 border-l-2 border-ember pl-5 font-serif text-xl italic text-gild">
      “{{ $quotes[1]['text'] }}”
      <footer class="mt-2 font-sans text-sm not-italic font-semibold text-bronze">{{ $quotes[1]['by'] }}</footer>
    </blockquote>
  </div>
</section>

{{-- ===== JAM BUKA ===== --}}
<section class="wrap pb-8">
  <div class="rounded-2xl border border-line bg-surface-raised p-8 md:flex md:items-center md:justify-between">
    <div>
      {{-- Titik ember menandakan status buka --}}
      <p class="flex items-center gap-2 text-sm font-bold text-parchment"><span class="h-2.5 w-2.5 rounded-full bg-ember" aria-hidden="true"></span>Buka hari ini</p>
      <p class="mt-2 font-serif text-2xl italic text-gild">Mampir kapan saja, kursi selalu ada.</p>
    </div>
    <dl class="mt-6 space-y-1 text-sm text-parchment-dim md:mt-0">
      @foreach ($hours as $day => $time)
        <div class="flex justify-between gap-8"><dt>{{ $day }}</dt><dd class="font-semibold text-parchment">{{ $time }}</dd></div>
      @endforeach
    </dl>
  </div>
</section>
@endsection
