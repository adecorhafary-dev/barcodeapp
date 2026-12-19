@extends('layouts.app')

@section('title', 'Checkout — Kedai Siiteng')

@section('content')
@php $tableParams = $table ? ['table' => $table] : []; @endphp
<section class="container-site py-12 sm:py-16">
    <div class="max-w-xl">
        <p class="section-kicker">Satu langkah lagi</p>
        <h1 class="section-title mt-3 text-4xl sm:text-5xl">Checkout</h1>
        <p class="mt-4 text-sm leading-7 text-muted">Periksa pesanan dan pilih metode pembayaran yang paling nyaman.</p>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" x-data="{ payment: 'qris' }" class="mt-10 grid gap-8 lg:grid-cols-[1fr_380px]">
        @csrf
        <input type="hidden" name="checkout_token" value="{{ Str::uuid() }}">
        <div class="space-y-6">
            <section class="rounded-[2rem] bg-cream-50 p-6 shadow-card">
                <h2 class="font-serif text-2xl font-semibold text-coffee-700">Pesananmu</h2>
                <div class="mt-6 space-y-5">
                    @foreach ($products as $product)
                        <div class="flex gap-4">
                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="h-20 w-20 rounded-2xl object-cover">
                            <div class="flex flex-1 items-center justify-between gap-3">
                                <div><h3 class="text-sm font-semibold text-coffee-700">{{ $product['name'] }}</h3><p class="mt-1 text-xs text-muted">{{ $product['quantity'] }} × Rp {{ number_format($product['price'], 0, ',', '.') }}</p></div>
                                <span class="text-sm font-semibold text-coffee-700">Rp {{ number_format($product['subtotal'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-[2rem] bg-cream-50 p-6 shadow-card">
                <h2 class="font-serif text-2xl font-semibold text-coffee-700">Metode Pembayaran</h2>
                <div class="mt-6 grid gap-3 sm:grid-cols-3">
                    @foreach ([['qris', 'QRIS', 'Scan QR dinamis'], ['card', 'Kartu', 'Debit / kredit']] as $method)
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="{{ $method[0] }}" x-model="payment" class="sr-only">
                            <div :class="payment === '{{ $method[0] }}' ? 'border-coffee-500 bg-cream-200' : 'border-coffee-500/10 bg-cream-50'" class="rounded-2xl border p-4 transition">
                                <div class="grid h-9 w-9 place-items-center rounded-full bg-coffee-500 text-xs font-semibold text-white">{{ substr($method[1], 0, 1) }}</div>
                                <p class="mt-3 text-sm font-semibold text-coffee-700">{{ $method[1] }}</p>
                                <p class="mt-1 text-[11px] text-muted">{{ $method[2] }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
            </section>
        </div>

        <aside class="h-fit rounded-[2rem] bg-coffee-700 p-6 text-cream-50 shadow-soft lg:sticky lg:top-28">
            <h2 class="font-serif text-2xl font-semibold">Ringkasan Pembayaran</h2>
            <div class="mt-6 rounded-2xl bg-white/10 px-4 py-3">
                <p class="text-xs text-cream-200">Nomor meja</p>
                <p class="mt-1 text-lg font-semibold">{{ $table }}</p>
            </div>
            <div class="mt-6 space-y-3 text-sm">
                <div class="flex justify-between text-cream-200"><span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
                <div class="h-px bg-white/15"></div>
                <div class="flex justify-between text-lg font-semibold"><span>Total</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
            </div>
            <button type="submit" class="mt-7 flex w-full items-center justify-center rounded-full bg-cream-50 px-6 py-3 text-sm font-semibold text-coffee-700 transition hover:bg-white">Bayar Sekarang</button>
            <p class="mt-4 text-center text-[10px] leading-5 text-cream-200/70">Demo UI — pembayaran dan transaksi belum diproses.</p>
        </aside>
    </form>
</section>
@endsection
