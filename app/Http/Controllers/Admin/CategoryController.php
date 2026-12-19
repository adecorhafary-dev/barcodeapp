<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('products')->latest()->paginate(15),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['required', 'boolean'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        Validator::make(['slug' => $data['slug']], [
            'slug' => ['required', 'string', Rule::unique('categories', 'slug')],
        ], [
            'slug.unique' => 'Slug kategori sudah digunakan.',
        ])->validate();

        Category::create($data);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['required', 'boolean'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        Validator::make(['slug' => $data['slug']], [
            'slug' => ['required', 'string', Rule::unique('categories', 'slug')->ignore($category->id)],
        ], [
            'slug.unique' => 'Slug kategori sudah digunakan.',
        ])->validate();
        $category->update($data);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->withErrors(['delete' => 'Kategori tidak dapat dihapus karena masih memiliki produk.']);
        }

        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}
