<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('products')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:60', 'unique:categories,name']]);

        Category::create(['name' => $data['name'], 'slug' => $this->slugFor($data['name'])]);

        return redirect()->route('admin.categories.index')->with('status', 'Kategori ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', ['category' => $category]);
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('categories', 'name')->ignore($category)],
        ]);

        $category->update(['name' => $data['name'], 'slug' => $this->slugFor($data['name'], $category->id)]);

        return redirect()->route('admin.categories.index')->with('status', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori masih memiliki produk. Pindahkan atau hapus produknya dulu.');
        }

        $category->delete();

        return back()->with('status', 'Kategori dihapus.');
    }

    /** Slug dipakai sebagai kunci filter di halaman menu, jadi harus unik. */
    private function slugFor(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);

        $taken = Category::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists();
        if ($slug === '' || $taken) {
            throw ValidationException::withMessages(['name' => 'Nama ini terlalu mirip dengan kategori lain. Gunakan nama berbeda.']);
        }

        return $slug;
    }
}
