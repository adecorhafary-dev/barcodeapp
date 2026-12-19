@extends('layouts.dashboard')
@section('title','Produk — Admin')
@section('content')
<h1 class="section-title">Manajemen Produk</h1>
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="mt-8 grid gap-4 rounded-[2rem] bg-cream-50 p-6 shadow-card sm:grid-cols-2">
@csrf
<input name="name" required placeholder="Nama produk" class="input-field">
<select name="category_id" required class="input-field"><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select>
<input name="price" type="number" min="0" required placeholder="Harga" class="input-field">
<input name="photo" type="file" accept="image/*" class="input-field">
<textarea name="description" placeholder="Deskripsi" class="input-field sm:col-span-2"></textarea>
<select name="is_available" class="input-field"><option value="1">Tersedia</option><option value="0">Tidak tersedia</option></select>
<select name="is_featured" class="input-field"><option value="0">Biasa</option><option value="1">Unggulan</option></select>
<button class="btn-primary sm:w-fit">Tambah Produk</button>
</form>
<div class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">@foreach($products as $product)<article class="rounded-[2rem] bg-cream-50 p-5 shadow-card"><img src="{{ $product->imageUrl() }}" class="h-40 w-full rounded-2xl object-cover"><div class="mt-4 flex justify-between"><div><p class="text-xs text-coffee-500">{{ $product->category->name }}</p><h2 class="mt-1 font-serif text-xl text-coffee-700">{{ $product->name }}</h2></div><strong class="text-sm text-coffee-700">Rp {{ number_format($product->price,0,",",".") }}</strong></div><p class="mt-3 text-xs text-muted">{{ $product->is_available ? 'Tersedia' : 'Tidak tersedia' }} · {{ $product->is_featured ? 'Unggulan' : 'Biasa' }}</p><details class="mt-4"><summary class="cursor-pointer text-xs text-coffee-500">Edit produk</summary><form action="{{ route('admin.products.update',$product) }}" method="POST" enctype="multipart/form-data" class="mt-3 grid gap-2">@csrf @method('PATCH')<input name="name" value="{{ $product->name }}" class="input-field"><select name="category_id" class="input-field">@foreach($categories as $category)<option value="{{ $category->id }}" @selected($product->category_id==$category->id)>{{ $category->name }}</option>@endforeach</select><input name="price" type="number" min="0" value="{{ $product->price }}" class="input-field"><textarea name="description" class="input-field">{{ $product->description }}</textarea><input name="photo" type="file" accept="image/*" class="input-field"><select name="is_available" class="input-field"><option value="1" @selected($product->is_available)>Tersedia</option><option value="0" @selected(!$product->is_available)>Tidak tersedia</option></select><select name="is_featured" class="input-field"><option value="1" @selected($product->is_featured)>Unggulan</option><option value="0" @selected(!$product->is_featured)>Biasa</option></select><button class="btn-primary">Simpan</button></form></details><form action="{{ route('admin.products.destroy',$product) }}" method="POST" class="mt-4" onsubmit="return confirm('Hapus produk?')">@csrf @method('DELETE')<button class="text-xs text-red-700">Hapus produk</button></form></article>@endforeach</div>{{ $products->links() }}
@endsection
