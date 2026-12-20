{{-- Dipakai bersama oleh halaman tambah dan ubah akun --}}
@csrf
@isset($method) @method($method) @endisset

<x-field label="Nama lengkap" name="name" :value="$user->name" maxlength="100" />
<x-field label="Username" name="username" :value="$user->username" maxlength="30" hint="Huruf, angka, strip, atau garis bawah." />
<x-field label="Email" name="email" type="email" :value="$user->email" maxlength="150" />
<x-field :label="$user->exists ? 'Password baru' : 'Password'" name="password" type="password" :required="! $user->exists" autocomplete="new-password"
         :hint="$user->exists ? 'Kosongkan jika tidak ingin mengubah password.' : 'Minimal 8 karakter.'" />

<div>
  <label for="role" class="text-sm font-semibold text-parchment">Peran</label>
  <select id="role" name="role" required class="mt-2 w-full rounded-lg border border-line bg-ink px-4 py-3 text-parchment focus:border-gild focus:outline-none">
    <option value="customer" @selected(old('role', $user->role) === 'customer')>Customer</option>
    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
  </select>
  @error('role')<p class="mt-1 text-sm text-red-400" role="alert">{{ $message }}</p>@enderror
</div>

<label class="flex items-center gap-3 text-sm text-parchment">
  <input type="hidden" name="is_active" value="0">
  <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="h-4 w-4 accent-[#e6c69c]">
  Akun aktif (akun nonaktif tidak bisa login)
</label>

<div class="flex gap-3">
  <x-button type="submit">Simpan</x-button>
  <x-button :href="route('admin.users.index')" variant="ghost">Batal</x-button>
</div>
