@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<section class="wrap py-16">
  <div class="mx-auto max-w-md">
    <h1 class="text-5xl font-black tracking-tight text-gild">Daftar</h1>
    <p class="mt-4 font-serif text-xl italic leading-relaxed text-bronze">Buat akun customer untuk memesan dan melihat riwayat pesanan.</p>

    <form method="POST" action="{{ route('register.store') }}" class="mt-10 space-y-5 rounded-2xl border border-line bg-surface p-8">
      @csrf
      <x-field label="Nama lengkap" name="name" autocomplete="name" autofocus />
      <x-field label="Username" name="username" autocomplete="username" hint="3–30 karakter: huruf, angka, strip, atau garis bawah." />
      <x-field label="Email" name="email" type="email" autocomplete="email" />
      <x-field label="Password" name="password" type="password" autocomplete="new-password" hint="Minimal 8 karakter." />
      <x-field label="Ulangi password" name="password_confirmation" type="password" autocomplete="new-password" />
      <x-button type="submit" class="w-full">Buat akun</x-button>
    </form>

    <p class="mt-6 text-sm text-parchment-dim">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-gild underline underline-offset-4">Masuk</a></p>
  </div>
</section>
@endsection
