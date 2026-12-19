@extends('layouts.app')

@section('title', 'Kedai Siiteng — Coffee & Kitchen')

@section('content')
@php
    $tableParams = $table ? ['table' => $table] : [];
@endphp

<section class="relative overflow-hidden">
    <div class="absolute -left-24 top-10 h-72 w-72 rounded-full bg-cream-200/70 blur-3xl"></div>
    <div class="container-site relative grid items-center gap-10 py-12 lg:grid-cols-[1.05fr_.95fr] lg:py-20">
        <div class="max-w-xl">
            @if ($table)
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-coffee-500/15 bg-cream-50 px-4 py-2 text-sm font-medium text-coffee-700 shadow-card">
                    <span class="h-2 w-2 rounded-full bg-[#D9A441]"></span>
                    Anda sedang memesan dari Meja {{ $table }}
                </div>
            @endif
            <p class="section-kicker">Coffee • Kitchen • Good Moments</p>
            <h1 class="mt-5 font-serif text-5xl font-semibold leading-[1.08] text-coffee-700 sm:text-6xl lg:text-7xl">Selamat Datang di <span class="italic text-coffee-500">Kedai Siiteng</span></h1>
            <p class="mt-6 max-w-lg text-sm leading-7 text-muted sm:text-base">Nikmati kopi pilihan, makanan hangat, dan suasana yang dibuat untuk cerita-cerita sederhana bersama orang terdekat.</p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('menu') }}" class="btn-primary">Lihat Menu <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                <a href="#favorit" class="btn-secondary">Menu Favorit</a>
            </div>
            <div class="mt-10 flex items-center gap-6 text-xs text-muted">
                <div><strong class="block text-lg text-coffee-700">4.9</strong>Rating pelanggan</div>
                <div class="h-8 w-px bg-coffee-500/15"></div>
                <div><strong class="block text-lg text-coffee-700">20+</strong>Pilihan menu</div>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full border border-coffee-500/20"></div>
            <div class="overflow-hidden rounded-[2.5rem] bg-coffee-700 p-3 shadow-soft">
                <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1200&q=90" alt="Interior hangat Kedai Siiteng" class="h-[430px] w-full rounded-[2rem] object-cover sm:h-[520px]">
            </div>
            <div class="absolute -bottom-6 left-4 rounded-3xl bg-cream-50 p-4 shadow-soft sm:left-8">
                <div class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-coffee-500 text-white">☕</span>
                    <div><p class="text-xs text-muted">Dibuat segar</p><p class="text-sm font-semibold text-coffee-700">Setiap pesanan</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="favorit" class="py-20">
    <div class="container-site">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div><p class="section-kicker">Paling dicintai</p><h2 class="section-title mt-3">Menu Favorit</h2></div>
            <a href="{{ route('menu', $tableParams) }}" class="text-sm font-semibold text-coffee-500 hover:text-coffee-700">Lihat seluruh menu →</a>
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </div>
</section>

<section class="py-14">
    <div class="container-site">
        <div class="text-center"><p class="section-kicker">Temukan rasa</p><h2 class="section-title mt-3">Pilihan untuk setiap suasana</h2></div>
        <div class="mt-10 grid gap-5 sm:grid-cols-3">
            @foreach ([['Makanan', 'Hangat & mengenyangkan', 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=700&q=85'], ['Minuman', 'Segar & menyegarkan', 'https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=700&q=85'], ['Cemilan', 'Manis untuk penutup', 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=700&q=85']] as $category)
                <a href="{{ route('menu', [...$tableParams, 'category' => $category[0]]) }}" class="group relative min-h-72 overflow-hidden rounded-[2rem]">
                    <img src="{{ $category[2] }}" alt="{{ $category[0] }}" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-coffee-900/90 via-coffee-900/20 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-7 text-white"><p class="text-xs uppercase tracking-[0.2em] text-cream-200">{{ $category[1] }}</p><h3 class="mt-2 font-serif text-3xl">{{ $category[0] }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20">
    <div class="container-site">
        <div class="grid gap-8 rounded-[2.5rem] bg-cream-50 p-8 shadow-card sm:grid-cols-3 sm:p-12">
            @foreach ([['01', 'Bahan Pilihan', 'Dipilih dengan teliti untuk rasa yang konsisten dan berkualitas.'], ['02', 'Pesan dari Meja', 'Cukup scan QR, pilih menu, dan pesan tanpa antre.'], ['03', 'Dibuat dengan Hangat', 'Setiap pesanan disiapkan fresh untuk pengalaman terbaik.']] as $feature)
                <div>
                    <span class="text-xs font-semibold tracking-[0.2em] text-coffee-500">{{ $feature[0] }}</span>
                    <h3 class="mt-4 font-serif text-xl font-semibold text-coffee-700">{{ $feature[1] }}</h3>
                    <p class="mt-3 text-sm leading-6 text-muted">{{ $feature[2] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="pb-8">
    <div class="container-site">
        <div class="relative overflow-hidden rounded-[2.5rem] bg-coffee-500 px-7 py-12 text-white sm:px-12">
            <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full border-[45px] border-white/10"></div>
            <div class="relative max-w-xl">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-cream-200">Promo minggu ini</p>
                <h2 class="mt-4 font-serif text-3xl font-semibold sm:text-4xl">Paket Hangat, Harga Lebih Nikmat</h2>
                <p class="mt-4 text-sm leading-7 text-cream-200">Dapatkan satu pilihan makanan dan kopi susu mulai dari Rp 49.000.</p>
                <a href="{{ route('menu', $tableParams) }}" class="mt-7 inline-flex rounded-full bg-cream-50 px-6 py-3 text-sm font-semibold text-coffee-700 transition hover:bg-white">Pesan Sekarang</a>
            </div>
        </div>
    </div>
</section>
@endsection
