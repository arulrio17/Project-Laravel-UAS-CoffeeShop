{{-- Navigasi halaman sederhana (Sebelumnya / Berikutnya) --}}
@props(['paginator'])

@if ($paginator->hasPages())
  <nav class="mt-6 flex items-center justify-between text-sm" aria-label="Halaman">
    @if ($paginator->onFirstPage())
      <span class="text-bronze-dim">← Sebelumnya</span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" class="font-semibold text-gild hover:underline">← Sebelumnya</a>
    @endif
    <span class="text-parchment-dim">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" class="font-semibold text-gild hover:underline">Berikutnya →</a>
    @else
      <span class="text-bronze-dim">Berikutnya →</span>
    @endif
  </nav>
@endif
