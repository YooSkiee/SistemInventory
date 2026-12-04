<?php

namespace App\Http\Controllers;

use App\Models\{Category, AuditLog};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::withCount('items');
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%")->orWhere('code', 'like', "%{$request->search}%");
        }
        $categories = $query->orderBy('id')->get();
        $tree = Category::whereNull('parent_id')->with('children')->get();

        return view('categories.index', compact('categories', 'tree'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:categories,code'],
            'parent_id' => ['nullable', 'exists:categories,id'],
        ]);

        $cat = Category::create($data);
        AuditLog::record('Tambah', 'Kategori', "Menambahkan kategori {$cat->name}", null, $cat->toArray());

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', Rule::unique('categories', 'code')->ignore($category->id)],
            'parent_id' => ['nullable', 'exists:categories,id'],
        ]);

        $old = $category->toArray();
        $category->update($data);
        AuditLog::record('Ubah', 'Kategori', "Mengubah kategori {$category->name}", $old, $category->fresh()->toArray());

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->items()->exists() || $category->children()->exists()) {
            return back()->with('error', 'Kategori masih digunakan oleh barang atau sub-kategori.');
        }

        $old = $category->toArray();
        $category->delete();
        AuditLog::record('Hapus', 'Kategori', "Menghapus kategori {$old['name']}", $old, null);

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}