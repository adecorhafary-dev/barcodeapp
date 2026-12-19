@extends('layouts.app')

@section('title', 'Menu — Kedai Siiteng')

@section('content')
@php $tableParams = $table ? ['table' => $table] : []; @endphp
<section class="container-site py-12 sm:py-16">
    <div class="max-w-2xl">
        <p class="section-kicker">Pilihan Kedai</p>
        <h1 class="section-title mt-3 text-4xl sm:text-5xl">Temukan menu favoritmu</h1>
        <p class="mt-4 text-sm leading-7 text-muted">Dari kopi pilihan hingga hidangan hangat, semuanya dibuat untuk menemani momenmu.</p>
    </div>

    <div x-data="{ search: '', category: @js(request()->query('category', 'Semua')) }" class="mt-10">
        <div class="flex flex-col gap-4 rounded-[2rem] bg-cream-50 p-4 shadow-card sm:flex-row sm:items-center">
            <label class="relative flex-1">
                <span class="sr-only">Cari produk</span>
                <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" stroke-width="2"/><path stroke-linecap="round" stroke-width="2" d="M20 20l-4-4"/></svg>
                <input x-model="search" type="search" class="input-field pl-12" placeholder="Cari kopi, makanan, atau cemilan...">
            </label>
            <div class="flex gap-2 overflow-x-auto pb-1 sm:pb-0">
                <button @click="category = 'Semua'" :class="category === 'Semua' ? 'bg-coffee-500 text-white' : 'bg-cream-200 text-coffee-700'" class="whitespace-nowrap rounded-full px-5 py-3 text-xs font-semibold transition">Semua</button>
                @foreach ($categories as $category)
                    <button @click="category = '{{ $category->name }}'" :class="category === '{{ $category->name }}' ? 'bg-coffee-500 text-white' : 'bg-cream-200 text-coffee-700'" class="whitespace-nowrap rounded-full px-5 py-3 text-xs font-semibold transition">{{ $category->name }}</button>
                @endforeach
            </div>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($products as $product)
                <div x-show="(search === '' || @js(strtolower($product['name'])).includes(search.toLowerCase())) && (category === 'Semua' || category === @js($product['category']))" x-transition>
                    <x-product-card :product="$product" />
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
