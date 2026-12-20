@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<section class="wrap py-16">
  <div class="mx-auto max-w-md">
    <h1 class="text-5xl font-black tracking-tight text-gild">Masuk</h1>
    <p class="mt-4 font-serif text-xl italic leading-relaxed text-bronze">Pelanggan untuk memesan, admin untuk mengelola kedai.</p>

    <form method="POST" action="{{ route('login.store') }}" class="mt-10 space-y-5 rounded-2xl border border-line bg-surface p-8">
      @csrf
      <x-field label="Username atau email" name="login" autocomplete="username" autofocus />
      <x-field label="Password" name="password" type="password" autocomplete="current-password" />
      <label class="flex items-center gap-2 text-sm text-parchment-dim">
        <input type="checkbox" name="remember" value="1" class="h-4 w-4 accent-[#e6c69c]"> Ingat saya
      </label>
      <x-button type="submit" class="w-full">Masuk</x-button>
    </form>

    <p class="mt-6 text-sm text-parchment-dim">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-gild underline underline-offset-4">Daftar sebagai customer</a></p>
  </div>
</section>
@endsection
