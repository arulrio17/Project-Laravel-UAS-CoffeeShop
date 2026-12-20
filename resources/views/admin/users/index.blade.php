@extends('layouts.admin')

@section('title', 'Akun')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-4xl font-black tracking-tight text-gild">Akun</h1>
    <p class="mt-2 font-serif text-lg italic text-bronze">Kelola admin dan customer.</p>
  </div>
  <x-button :href="route('admin.users.create')">+ Tambah akun</x-button>
</div>

<form method="GET" class="mt-8 flex flex-wrap items-end gap-3">
  <div>
    <label for="q" class="text-xs font-semibold text-bronze">Cari nama / username / email</label>
    <input id="q" name="q" value="{{ request('q') }}" class="mt-1 block rounded-lg border border-line bg-ink px-3 py-2 text-sm text-parchment focus:border-gild focus:outline-none">
  </div>
  <div>
    <label for="peran" class="text-xs font-semibold text-bronze">Peran</label>
    <select id="peran" name="peran" class="mt-1 block rounded-lg border border-line bg-ink px-3 py-2 text-sm text-parchment focus:border-gild focus:outline-none">
      <option value="">Semua</option>
      <option value="admin" @selected(request('peran') === 'admin')>Admin</option>
      <option value="customer" @selected(request('peran') === 'customer')>Customer</option>
    </select>
  </div>
  <x-button type="submit" variant="ghost" size="sm">Terapkan</x-button>
  @if (request()->hasAny(['q', 'peran']))<a href="{{ route('admin.users.index') }}" class="pb-2 text-sm text-parchment-dim hover:text-gild">Reset</a>@endif
</form>

<div class="mt-6 overflow-x-auto rounded-xl border border-line bg-surface">
  <table class="w-full min-w-[40rem] text-left text-sm">
    <thead class="border-b border-line text-bronze"><tr><th class="px-5 py-3 font-semibold">Nama</th><th class="px-5 py-3 font-semibold">Email</th><th class="px-5 py-3 font-semibold">Peran</th><th class="px-5 py-3 font-semibold">Status</th><th class="px-5 py-3 font-semibold">Pesanan</th><th class="px-5 py-3 text-right font-semibold">Aksi</th></tr></thead>
    <tbody>
      @foreach ($users as $user)
        <tr class="border-b border-line last:border-0">
          <td class="px-5 py-3"><span class="font-bold text-parchment">{{ $user->name }}</span>@if ($user->is(auth()->user()))<span class="ml-2 text-xs text-bronze">(Anda)</span>@endif<span class="block text-xs text-bronze">{{ $user->username ?? '—' }}</span></td>
          <td class="px-5 py-3 text-parchment-dim">{{ $user->email }}</td>
          <td class="px-5 py-3">
            <span @class(['rounded-full px-2.5 py-0.5 text-xs font-bold', 'bg-ember text-parchment' => $user->isAdmin(), 'border border-line text-parchment-dim' => ! $user->isAdmin()])>{{ $user->isAdmin() ? 'Admin' : 'Customer' }}</span>
          </td>
          <td class="px-5 py-3">@if ($user->is_active)<span class="text-parchment">Aktif</span>@else<span class="text-bronze">Nonaktif</span>@endif</td>
          <td class="px-5 py-3 text-parchment-dim">{{ $user->orders_count }}</td>
          <td class="px-5 py-3">
            <div class="flex justify-end gap-4">
              <a href="{{ route('admin.users.edit', $user) }}" class="font-semibold text-gild hover:underline">Ubah</a>
              @unless ($user->is(auth()->user()))
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ e($user->name) }}?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="font-semibold text-red-400 hover:underline">Hapus</button>
                </form>
              @endunless
            </div>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
<x-pager :paginator="$users" />
@error('role')<p class="mt-4 text-sm text-red-400" role="alert">{{ $message }}</p>@enderror
@endsection
