{{-- Dipakai bersama oleh halaman tambah dan ubah produk --}}
@csrf
@isset($method) @method($method) @endisset

<div>
  <label for="category_id" class="text-sm font-semibold text-parchment">Kategori</label>
  <select id="category_id" name="category_id" required class="mt-2 w-full rounded-lg border border-line bg-ink px-4 py-3 text-parchment focus:border-gild focus:outline-none">
    <option value="">Pilih kategori</option>
    @foreach ($categories as $category)
      <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>
    @endforeach
  </select>
  @error('category_id')<p class="mt-1 text-sm text-red-400" role="alert">{{ $message }}</p>@enderror
</div>

<x-field label="Nama produk" name="name" :value="$product->name" maxlength="100" />

<div>
  <label for="description" class="text-sm font-semibold text-parchment">Deskripsi</label>
  <textarea id="description" name="description" rows="3" maxlength="500" class="mt-2 w-full rounded-lg border border-line bg-ink px-4 py-3 text-parchment focus:border-gild focus:outline-none">{{ old('description', $product->description) }}</textarea>
  @error('description')<p class="mt-1 text-sm text-red-400" role="alert">{{ $message }}</p>@enderror
</div>

<div class="grid gap-5 sm:grid-cols-2">
  <x-field label="Harga (Rp)" name="price" type="number" :value="$product->price" min="0" max="10000000" step="1" inputmode="numeric" />
  <x-field label="Label (opsional)" name="tag" :value="$product->tag" :required="false" maxlength="30" hint="mis. Favorit, Baru" />
</div>

<div class="space-y-3">
  <label class="flex items-center gap-3 text-sm text-parchment">
    <input type="hidden" name="is_available" value="0">
    <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $product->is_available)) class="h-4 w-4 accent-[#e6c69c]">
    Tersedia (tampil di halaman menu dan bisa dipesan)
  </label>
  <label class="flex items-center gap-3 text-sm text-parchment">
    <input type="hidden" name="is_featured" value="0">
    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="h-4 w-4 accent-[#e6c69c]">
    Sorotan beranda (beranda menampilkan 3 produk sorotan pertama)
  </label>
</div>

<div class="flex gap-3">
  <x-button type="submit">Simpan</x-button>
  <x-button :href="route('admin.products.index')" variant="ghost">Batal</x-button>
</div>
