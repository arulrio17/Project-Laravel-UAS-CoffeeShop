<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>@yield('title', 'Admin') · Admin Studio Sangrai</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,400;0,600;1,400;1,600&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css'])
</head>
<body class="md:flex">
  @php
    $items = [
      ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
      ['Produk', 'admin.products.index', 'admin.products.*'],
      ['Kategori', 'admin.categories.index', 'admin.categories.*'],
      ['Laporan penjualan', 'admin.reports', 'admin.reports'],
      ['Akun', 'admin.users.index', 'admin.users.*'],
    ];
  @endphp

  <aside class="border-b border-line bg-ink-soft md:sticky md:top-0 md:h-screen md:w-60 md:shrink-0 md:overflow-y-auto md:border-b-0 md:border-r">
    <div class="px-5 pt-4 md:pt-6">
      <a href="{{ route('admin.dashboard') }}" class="text-lg font-black tracking-tight text-gild">Studio Sangrai</a>
      <p class="text-xs text-bronze">Panel admin · {{ auth()->user()->username }}</p>
    </div>
    <nav class="flex gap-1 overflow-x-auto px-3 py-3 md:flex-col md:py-6" aria-label="Navigasi admin">
      @foreach ($items as [$label, $route, $pattern])
        <a href="{{ route($route) }}" @class([
          'whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold transition-colors',
          'bg-surface-raised text-gild' => request()->routeIs($pattern),
          'text-parchment-dim hover:text-gild' => ! request()->routeIs($pattern),
        ])>{{ $label }}</a>
      @endforeach
      <a href="{{ route('home') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold text-parchment-dim hover:text-gild md:mt-6">Lihat situs ↗</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold text-parchment-dim hover:text-gild">Keluar</button>
      </form>
    </nav>
  </aside>

  <main class="min-w-0 flex-1">
    <div class="mx-auto w-full max-w-5xl px-5 py-8 sm:px-8">
      <x-flash class="mb-6" />
      @yield('content')
    </div>
  </main>
</body>
</html>
