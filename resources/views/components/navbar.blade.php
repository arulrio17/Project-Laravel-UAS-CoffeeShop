@php
  // Daftar tautan navigasi: label => nama route
  $links = ['Beranda' => 'home', 'Menu' => 'menu', 'Cerita' => 'about', 'Kontak' => 'contact'];
  $user = auth()->user();
  $isCustomer = $user && $user->role === 'customer';
  $cartCount = $isCustomer ? array_sum(session('cart', [])) : 0;
@endphp

{{-- Header menempel di atas, sedikit transparan dengan blur agar konten terlihat samar di belakangnya --}}
<header class="sticky top-0 z-40 border-b border-line bg-ink/90 backdrop-blur">
  <div class="wrap flex h-16 items-center justify-between">
    {{-- Logo: Archivo ultra-tebal --}}
    <a href="{{ route('home') }}" class="text-xl font-black tracking-tight text-gild">Studio Sangrai</a>

    {{-- Navigasi desktop --}}
    <nav class="hidden items-center gap-6 md:flex" aria-label="Navigasi utama">
      @foreach ($links as $label => $name)
        <a href="{{ route($name) }}"
           @class([
             'text-sm font-semibold transition-colors hover:text-gild',
             'text-gild underline decoration-bronze underline-offset-8' => request()->routeIs($name),
             'text-parchment-dim' => ! request()->routeIs($name),
           ])>{{ $label }}</a>
      @endforeach

      @if ($isCustomer)
        <a href="{{ route('cart.index') }}" class="text-sm font-semibold text-parchment-dim hover:text-gild">
          Keranjang @if ($cartCount > 0)<span class="ml-1 rounded-full bg-ember px-2 py-0.5 text-xs font-bold text-parchment">{{ $cartCount }}</span>@endif
        </a>
      @endif

      {{-- Pojok kanan atas: tombol Masuk (tamu) atau menu akun (sudah login) --}}
      @guest
        <x-button :href="route('login')" size="sm">Masuk</x-button>
      @else
        <details class="relative">
          <summary class="inline-flex cursor-pointer list-none items-center gap-2 rounded-full border border-bronze px-4 py-2 text-xs font-bold text-gild hover:bg-surface-raised">
            {{ $user->username ?? $user->name }}
            <span class="rounded-full bg-ember px-2 py-0.5 text-[10px] uppercase tracking-wide text-parchment">{{ $user->isAdmin() ? 'Admin' : 'Customer' }}</span>
          </summary>
          <div class="absolute right-0 mt-2 w-52 rounded-xl border border-line bg-surface p-2 shadow-xl">
            @if ($user->isAdmin())
              <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold text-parchment hover:bg-surface-raised">Panel admin</a>
            @else
              <a href="{{ route('orders.index') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold text-parchment hover:bg-surface-raised">Pesanan saya</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-parchment hover:bg-surface-raised">Keluar</button>
            </form>
          </div>
        </details>
      @endguest
    </nav>

    {{-- Tombol hamburger (mobile) --}}
    <button id="nav-toggle" class="rounded border border-line p-2 md:hidden" aria-expanded="false" aria-controls="nav-panel" aria-label="Buka menu">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
  </div>

  {{-- Panel menu mobile, awalnya tersembunyi --}}
  <nav id="nav-panel" class="hidden border-t border-line bg-ink-soft md:hidden" aria-label="Navigasi seluler">
    <div class="wrap flex flex-col py-3">
      @foreach ($links as $label => $name)
        <a href="{{ route($name) }}" class="border-b border-line py-3 text-sm font-semibold text-parchment-dim hover:text-gild">{{ $label }}</a>
      @endforeach
      @guest
        <a href="{{ route('login') }}" class="border-b border-line py-3 text-sm font-bold text-gild">Masuk</a>
        <a href="{{ route('register') }}" class="py-3 text-sm font-semibold text-parchment-dim hover:text-gild">Daftar</a>
      @else
        @if ($user->isAdmin())
          <a href="{{ route('admin.dashboard') }}" class="border-b border-line py-3 text-sm font-semibold text-gild">Panel admin</a>
        @else
          <a href="{{ route('cart.index') }}" class="border-b border-line py-3 text-sm font-semibold text-parchment-dim hover:text-gild">Keranjang @if ($cartCount > 0)({{ $cartCount }})@endif</a>
          <a href="{{ route('orders.index') }}" class="border-b border-line py-3 text-sm font-semibold text-parchment-dim hover:text-gild">Pesanan saya</a>
        @endif
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-full py-3 text-left text-sm font-semibold text-parchment-dim hover:text-gild">Keluar ({{ $user->username ?? $user->name }})</button>
        </form>
      @endguest
    </div>
  </nav>
</header>
