@extends('layouts.app')

@section('title', 'Keranjang — Kedai Siiteng')

@section('content')
@php $tableParams = $table ? ['table' => $table] : []; @endphp
<section class="container-site py-12 sm:py-16">
    <div class="max-w-xl">
        <p class="section-kicker">Pesananmu</p>
        <h1 class="section-title mt-3 text-4xl sm:text-5xl">Keranjang</h1>
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-[1fr_380px]">
        <div class="space-y-4">
            @foreach ($products as $product)
                <div x-data="{ quantity: {{ $product['quantity'] }}, removed: false }" x-show="!removed" x-transition class="flex gap-4 rounded-[2rem] bg-cream-50 p-4 shadow-card sm:gap-6 sm:p-5">
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="h-28 w-28 rounded-2xl object-cover sm:h-32 sm:w-32">
                    <div class="flex min-w-0 flex-1 flex-col justify-between">
                        <div class="flex items-start justify-between gap-3">
                            <div><p class="text-[10px] font-semibold uppercase tracking-wider text-coffee-500">{{ $product['category'] }}</p><h2 class="mt-1 font-serif text-lg font-semibold text-coffee-700 sm:text-xl">{{ $product['name'] }}</h2></div>
                            <form action="{{ route('cart.destroy', $product['id']) }}" method="POST" @submit="removed = true">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-muted hover:text-coffee-700" aria-label="Hapus produk">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M18 6L6 18M6 6l12 12"/></svg>
                                </button>
                            </form>
                        </div>
                        <div class="mt-4 flex items-end justify-between gap-3">
                            <form action="{{ route('cart.update', $product['id']) }}" method="POST" class="flex items-center rounded-full bg-cream-200 p-1">
                                @csrf
                                @method('PATCH')
                                <button name="quantity" value="{{ max(1, $product['quantity'] - 1) }}" class="grid h-8 w-8 place-items-center rounded-full">−</button>
                                <span class="w-8 text-center text-xs font-semibold">{{ $product['quantity'] }}</span>
                                <button name="quantity" value="{{ min(99, $product['quantity'] + 1) }}" class="grid h-8 w-8 place-items-center rounded-full bg-coffee-500 text-white">+</button>
                            </form>
                            <span class="text-sm font-semibold text-coffee-700">Rp {{ number_format($product['subtotal'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <aside class="h-fit rounded-[2rem] bg-cream-50 p-6 shadow-card lg:sticky lg:top-28">
            <h2 class="font-serif text-2xl font-semibold text-coffee-700">Ringkasan Pesanan</h2>
            <div class="mt-6 flex items-center justify-between rounded-2xl bg-cream-200 px-4 py-3">
                <span class="text-sm text-muted">Nomor Meja</span>
                <strong class="text-sm text-coffee-700">{{ $table }}</strong>
            </div>
            <div class="mt-6 space-y-3 text-sm">
                <div class="flex justify-between text-muted"><span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
                <div class="h-px bg-coffee-500/10"></div>
                <div class="flex justify-between font-semibold text-coffee-700"><span>Total</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
            </div>
            <a href="{{ route('checkout', $tableParams) }}" class="btn-primary mt-7 w-full">Lanjut Checkout</a>
            <a href="{{ route('menu', $tableParams) }}" class="mt-4 block text-center text-xs font-semibold text-coffee-500 hover:text-coffee-700">Tambah menu lain</a>
        </aside>
    </div>
</section>
@endsection
