@extends('layouts.admin')

@section('title', 'Tambah produk')

@section('content')
<a href="{{ route('admin.products.index') }}" class="text-sm font-semibold text-gild hover:underline">← Produk</a>
<h1 class="mt-3 text-4xl font-black tracking-tight text-gild">Tambah produk</h1>

<form method="POST" action="{{ route('admin.products.store') }}" class="mt-8 max-w-xl space-y-5 rounded-xl border border-line bg-surface p-6">
  @include('admin.products._form')
</form>
@endsection
