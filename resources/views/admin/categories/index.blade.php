@extends('layouts.dashboard')
@section('title','Kategori — Admin')
@section('content')
<h1 class="section-title">Manajemen Kategori</h1>
<form action="{{ route('admin.categories.store') }}" method="POST" class="mt-8 grid gap-4 rounded-[2rem] bg-cream-50 p-6 shadow-card sm:grid-cols-2">
    @csrf
    <input name="name" required placeholder="Nama kategori" class="input-field">
    <select name="is_active" class="input-field"><option value="1">Aktif</option><option value="0">Nonaktif</option></select>
    <textarea name="description" placeholder="Deskripsi" class="input-field sm:col-span-2"></textarea>
    <button class="btn-primary sm:w-fit">Tambah Kategori</button>
</form>
<div class="mt-8 overflow-hidden rounded-[2rem] bg-cream-50 shadow-card"><div class="overflow-x-auto"><table class="w-full min-w-[680px] text-sm"><thead class="bg-cream-200/50 text-xs text-muted"><tr><th class="p-4 text-left">Nama</th><th class="p-4">Produk</th><th class="p-4">Status</th><th class="p-4">Aksi</th></tr></thead><tbody>
@foreach ($categories as $category)<tr class="border-t border-coffee-500/10"><td class="p-4 font-semibold text-coffee-700">{{ $category->name }}</td><td class="p-4 text-center">{{ $category->products_count }}</td><td class="p-4 text-center">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</td><td class="p-4"><details><summary class="cursor-pointer text-xs text-coffee-500">Edit / status</summary><form action="{{ route('admin.categories.update',$category) }}" method="POST" class="mt-3 grid gap-2">@csrf @method('PATCH')<input name="name" value="{{ $category->name }}" class="input-field"><textarea name="description" class="input-field">{{ $category->description }}</textarea><select name="is_active" class="input-field"><option value="1" @selected($category->is_active)>Aktif</option><option value="0" @selected(!$category->is_active)>Nonaktif</option></select><button class="btn-primary">Simpan</button></form><form action="{{ route('admin.categories.destroy',$category) }}" method="POST" class="mt-2" onsubmit="return confirm('Hapus kategori?')">@csrf @method('DELETE')<button class="text-xs text-red-700">Hapus kategori</button></form></details></td></tr>@endforeach
</tbody></table></div>{{ $categories->links() }}</div>
@endsection
