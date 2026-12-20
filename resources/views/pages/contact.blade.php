@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<section class="wrap grid gap-12 py-16 md:grid-cols-2">
  <div>
    <h1 class="text-5xl font-black tracking-tight text-gild sm:text-6xl">Kontak</h1>
    <p class="mt-4 font-serif text-xl italic leading-relaxed text-bronze">Pesan meja untuk rombongan, tanya biji, atau sekadar menyapa.</p>

    <dl class="mt-10 space-y-6">
      <div><dt class="text-sm font-bold text-parchment">Alamat</dt><dd class="mt-1 text-parchment-dim">{{ $address }}</dd></div>
      <div><dt class="text-sm font-bold text-parchment">Telepon / WhatsApp</dt><dd class="mt-1 text-parchment-dim">{{ $phone }}</dd></div>
      <div>
        <dt class="text-sm font-bold text-parchment">Jam buka</dt>
        <dd class="mt-1 space-y-1 text-parchment-dim">
          @foreach ($hours as $day => $time)
            <div class="flex max-w-xs justify-between"><span>{{ $day }}</span><span>{{ $time }}</span></div>
          @endforeach
        </dd>
      </div>
    </dl>
  </div>

  {{-- Form tampilan saja: dikirim ke JS (tanpa back-end) --}}
  <form id="contact-form" class="space-y-5 rounded-2xl border border-line bg-surface p-8" novalidate>
    @foreach ([['nama', 'Nama', 'text'], ['email', 'Email', 'email']] as [$id, $label, $type])
      <div>
        <label for="{{ $id }}" class="text-sm font-semibold text-parchment">{{ $label }}</label>
        <input id="{{ $id }}" name="{{ $id }}" type="{{ $type }}" required
               class="mt-2 w-full rounded-lg border border-line bg-ink px-4 py-3 text-parchment placeholder:text-bronze-dim focus:border-gild focus:outline-none">
      </div>
    @endforeach
    <div>
      <label for="pesan" class="text-sm font-semibold text-parchment">Pesan</label>
      <textarea id="pesan" name="pesan" rows="4" required
                class="mt-2 w-full rounded-lg border border-line bg-ink px-4 py-3 text-parchment focus:border-gild focus:outline-none"></textarea>
    </div>
    <x-button type="submit">Kirim pesan</x-button>
    {{-- Pesan konfirmasi, tampil setelah submit (diatur JS) --}}
    <p id="contact-notice" class="hidden rounded-lg border border-ember bg-ember/10 px-4 py-3 text-sm text-parchment" role="status">Pesan terkirim. Kami membalas dalam satu hari kerja.</p>
  </form>
</section>
@endsection
