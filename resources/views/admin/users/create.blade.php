@extends('layouts.admin')

@section('title', 'Tambah akun')

@section('content')
<a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-gild hover:underline">← Akun</a>
<h1 class="mt-3 text-4xl font-black tracking-tight text-gild">Tambah akun</h1>

<form method="POST" action="{{ route('admin.users.store') }}" class="mt-8 max-w-xl space-y-5 rounded-xl border border-line bg-surface p-6">
  @include('admin.users._form')
</form>
@endsection
