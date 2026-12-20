@extends('layouts.admin')

@section('title', 'Ubah akun')

@section('content')
<a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-gild hover:underline">← Akun</a>
<h1 class="mt-3 text-4xl font-black tracking-tight text-gild">Ubah akun</h1>

<form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-8 max-w-xl space-y-5 rounded-xl border border-line bg-surface p-6">
  @include('admin.users._form', ['method' => 'PUT'])
</form>
@endsection
