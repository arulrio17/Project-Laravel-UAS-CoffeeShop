@extends('layouts.app')

@section('title', 'Cerita')

@section('content')
<section class="wrap py-16">
  <h1 class="max-w-3xl text-5xl font-black leading-[0.98] tracking-tight text-gild sm:text-6xl">
    Kami percaya kopi yang baik <span class="font-serif font-semibold italic text-parchment">tidak perlu berteriak.</span>
  </h1>

  <div class="mt-14 grid gap-12 md:grid-cols-12">
    {{-- Kolom narasi serif --}}
    <div class="space-y-6 font-serif text-lg leading-relaxed text-parchment-dim md:col-span-7">
      <p>Tahun pertama, kami hanya punya empat kursi dan satu mesin sangrai kapasitas dua kilo. Pelanggan datang karena aroma, lalu kembali karena obrolan.</p>
      <p>Sekarang dapurnya lebih besar, tetapi aturannya sama: sangrai dalam batch kecil, seduh sesuai pesanan, dan sebutkan asal biji di setiap cangkir.</p>
    </div>

    {{-- Kolom prinsip --}}
    <ul class="space-y-4 md:col-span-5">
      @foreach ([
        ['Beli langsung', 'Biji datang dari kelompok tani yang kami kunjungi sendiri.'],
        ['Sangrai pagi hari', 'Biji yang Anda minum paling lama seminggu dari tungku.'],
        ['Menu pendek', 'Delapan item yang kami kuasai lebih baik daripada tiga puluh yang biasa saja.'],
      ] as [$title, $text])
        <li class="rounded-xl border border-line bg-surface p-5">
          <p class="font-extrabold text-gild">{{ $title }}</p>
          <p class="mt-1 text-sm leading-relaxed text-parchment-dim">{{ $text }}</p>
        </li>
      @endforeach
    </ul>
  </div>
</section>
@endsection
