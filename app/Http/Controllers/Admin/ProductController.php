<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::with('category')->latest()->paginate(15),
            'categories' => Category::active()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0'],
            'photo' => ['nullable', 'image', 'max:4096'],
            'is_available' => ['required', 'boolean'],
            'is_featured' => ['required', 'boolean'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        Validator::make(['slug' => $data['slug']], [
            'slug' => ['required', 'string', Rule::unique('products', 'slug')],
        ], [
            'slug.unique' => 'Slug produk sudah digunakan.',
        ])->validate();
        $data['photo'] = $request->hasFile('photo')
            ? $request->file('photo')->store('products', 'public')
            : null;

        Product::create($data);

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0'],
            'photo' => ['nullable', 'image', 'max:4096'],
            'is_available' => ['required', 'boolean'],
            'is_featured' => ['required', 'boolean'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        Validator::make(['slug' => $data['slug']], [
            'slug' => ['required', 'string', Rule::unique('products', 'slug')->ignore($product->id)],
        ], [
            'slug.unique' => 'Slug produk sudah digunakan.',
        ])->validate();

        if ($request->hasFile('photo')) {
            if ($product->photo) {
                Storage::disk('public')->delete($product->photo);
            }
            $data['photo'] = $request->file('photo')->store('products', 'public');
        } else {
            unset($data['photo']);
        }

        $product->update($data);

        return back()->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->orderItems()->exists()) {
            return back()->withErrors(['delete' => 'Produk tidak dapat dihapus karena memiliki histori pesanan.']);
        }

        if ($product->photo) {
            Storage::disk('public')->delete($product->photo);
        }
        $product->delete();

        return back()->with('success', 'Produk dihapus.');
    }
}
