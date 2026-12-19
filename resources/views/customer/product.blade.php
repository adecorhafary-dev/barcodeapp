@extends('layouts.app')

@section('title', $product['name'].' — Kedai Siiteng')

@section('content')
@php $tableParams = $table ? ['table' => $table] : []; @endphp
<section class="container-site py-10 sm:py-16">
    <a href="{{ route('menu', $tableParams) }}" class="inline-flex items-center gap-2 text-sm font-medium text-muted hover:text-coffee-700">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M19 12H5M11 18l-6-6 6-6"/></svg>
        Kembali ke menu
    </a>

    <div class="mt-8 grid gap-10 lg:grid-cols-2 lg:items-start">
        <div class="overflow-hidden rounded-[2.5rem] bg-cream-50 p-3 shadow-soft">
            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="h-[420px] w-full rounded-[2rem] object-cover sm:h-[560px]">
        </div>

        <form action="{{ route('cart.store') }}" method="POST" x-data="{ quantity: 1, note: '' }" class="lg:sticky lg:top-28">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product['id'] }}">
            <input type="hidden" name="quantity" :value="quantity">
            <p class="section-kicker">{{ $product['category'] }}</p>
            <h1 class="mt-4 font-serif text-4xl font-semibold text-coffee-700 sm:text-5xl">{{ $product['name'] }}</h1>
            <p class="mt-5 text-2xl font-semibold text-coffee-500">Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
            <p class="mt-6 text-sm leading-7 text-muted">{{ $product['description'] }} Dibuat fresh setelah pesanan diterima agar rasa dan teksturnya tetap terbaik.</p>

            <div class="mt-8 rounded-[2rem] bg-cream-50 p-6 shadow-card">
                <div class="flex items-center justify-between">
                    <div><p class="text-sm font-semibold text-coffee-700">Jumlah</p><p class="mt-1 text-xs text-muted">Pilih sesuai selera</p></div>
                    <div class="flex items-center gap-4 rounded-full bg-cream-200 p-2">
                        <button @click="quantity = Math.max(1, quantity - 1)" class="grid h-9 w-9 place-items-center rounded-full bg-cream-50 text-coffee-700" aria-label="Kurangi jumlah">−</button>
                        <span x-text="quantity" class="w-5 text-center text-sm font-semibold"></span>
                        <button @click="quantity++" class="grid h-9 w-9 place-items-center rounded-full bg-coffee-500 text-white" aria-label="Tambah jumlah">+</button>
                    </div>
                </div>
                <label class="mt-6 block">
                    <span class="text-sm font-semibold text-coffee-700">Catatan khusus</span>
                    <textarea name="note" x-model="note" class="input-field mt-3 min-h-28 resize-none" placeholder="Contoh: kurang manis, tanpa bawang..."></textarea>
                </label>
                <button type="submit" class="btn-primary mt-6 w-full">Tambah ke Keranjang <span x-text="'· '+quantity"></span></button>
            </form>
        </div>
    </div>
</section>
@endsection
