<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  {{-- Judul halaman: tiap view mengisi @section('title') --}}
  <title>@yield('title', 'Studio Sangrai') · Studio Sangrai</title>
  <meta name="description" content="@yield('description', 'Kedai kopi dengan sangrai sendiri, menu pendek, dan meja yang betah ditempati.')">

  {{-- Google Fonts: Archivo (UI) + Playfair Display (editorial, termasuk italic) --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,400;0,600;1,400;1,600&display=swap" rel="stylesheet">

  {{-- Vite memuat Tailwind (app.css) dan JS ringan (app.js) --}}
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col">

  {{-- Preloader layar penuh. Loader asli berwarna gelap, jadi ditaruh di panel parchment agar terbaca --}}
  <div id="preloader" class="fixed inset-0 z-[100] grid place-items-center bg-ink transition-opacity duration-500" role="status" aria-label="Memuat halaman">
    <div class="grid h-44 w-44 place-items-center rounded-2xl bg-parchment">
      <x-coffee-loader />
    </div>
  </div>

  {{-- Tautan lompat ke konten untuk pengguna keyboard --}}
  <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-gild focus:px-3 focus:py-2 focus:text-ink">Lewati ke konten</a>

  <x-navbar />

  {{-- Isi tiap halaman masuk di sini --}}
  <main id="konten" class="flex-1">
    <x-flash />
    @yield('content')
  </main>

  <x-footer :hours="config('studio.hours')" />
</body>
</html>
