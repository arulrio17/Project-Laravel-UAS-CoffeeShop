@extends('layouts.admin')

@section('title', 'Ubah kategori')

@section('content')
<a href="{{ route('admin.categories.index') }}" class="text-sm font-semibold text-gild hover:underline">← Kategori</a>
<h1 class="mt-3 text-4xl font-black tracking-tight text-gild">Ubah kategori</h1>

<form method="POST" action="{{ route('admin.categories.update', $category) }}" class="mt-8 max-w-lg space-y-5 rounded-xl border border-line bg-surface p-6">
  @csrf @method('PUT')
  <x-field label="Nama kategori" name="name" :value="$category->name" maxlength="60" />
  <div class="flex gap-3">
    <x-button type="submit">Simpan</x-button>
    <x-button :href="route('admin.categories.index')" variant="ghost">Batal</x-button>
  </div>
</form>
@endsection
