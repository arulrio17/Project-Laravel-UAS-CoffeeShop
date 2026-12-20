{{-- Pesan sukses/gagal dari redirect (session 'status' dan 'error') --}}
@props(['class' => 'wrap pt-6'])

@if (session('status') || session('error'))
  <div class="{{ $class }}">
    @if (session('status'))
      <p class="rounded-lg border border-gild/40 bg-surface px-4 py-3 text-sm text-parchment" role="status">{{ session('status') }}</p>
    @endif
    @if (session('error'))
      <p class="rounded-lg border border-red-400/60 bg-red-400/10 px-4 py-3 text-sm text-parchment" role="alert">{{ session('error') }}</p>
    @endif
  </div>
@endif
