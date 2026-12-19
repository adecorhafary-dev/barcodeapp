@extends('layouts.app')

@section('title', 'Status Pesanan — Kedai Siiteng')

@section('content')
@php $tableParams = $table ? ['table' => $table] : []; @endphp
<section class="container-site py-12 sm:py-16">
    <div class="mx-auto max-w-3xl">
        <div class="text-center">
            <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-coffee-500 text-white shadow-card">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <p class="section-kicker mt-5">Pesanan diterima</p>
            <h1 class="section-title mt-3 text-4xl sm:text-5xl">Terima kasih sudah memesan</h1>
            <p class="mt-4 text-sm text-muted">Pesananmu sedang disiapkan oleh dapur Kedai Siiteng.</p>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl bg-cream-50 p-5 text-center shadow-card"><p class="text-xs text-muted">Nomor Transaksi</p><p class="mt-2 font-semibold text-coffee-700">{{ $order->order_number }}</p></div>
            <div class="rounded-2xl bg-cream-50 p-5 text-center shadow-card"><p class="text-xs text-muted">Nomor Meja</p><p class="mt-2 font-semibold text-coffee-700">{{ $table }}</p></div>
            <div class="rounded-2xl bg-cream-50 p-5 text-center shadow-card"><p class="text-xs text-muted">Status Pembayaran</p><p class="mt-2 font-semibold text-coffee-500">{{ $order->payment_status->value === 'paid' ? 'Sudah Dibayar' : 'Menunggu Pembayaran' }}</p></div>
        </div>

        <div class="mt-8 rounded-[2rem] bg-cream-50 p-6 shadow-card sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="font-serif text-2xl font-semibold text-coffee-700">Status Pesanan</h2>
                <span class="rounded-full bg-cream-200 px-4 py-2 text-xs font-semibold text-coffee-700">Estimasi 15–20 menit</span>
            </div>
            <div class="mt-8 space-y-0">
                @foreach ([['Pesanan diterima', '14:32', true], ['Pembayaran terverifikasi', 'Menunggu', $order->payment_status->value === 'paid'], ['Sedang disiapkan', 'Menunggu', $order->status->value === 'processing'], ['Siap disajikan', 'Menunggu', $order->status->value === 'ready']] as $index => $step)
                    <div class="relative flex gap-5 pb-8 last:pb-0">
                        @if ($index < 3)<div class="absolute left-[15px] top-8 h-full w-px {{ $step[2] ? 'bg-coffee-500' : 'bg-coffee-500/15' }}"></div>@endif
                        <div class="z-10 grid h-8 w-8 shrink-0 place-items-center rounded-full {{ $step[2] ? 'bg-coffee-500 text-white' : 'border border-coffee-500/20 bg-cream-50 text-muted' }}">
                            @if ($step[2])<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M5 12l4 4L19 6"/></svg>@else<span class="h-2 w-2 rounded-full bg-coffee-500/30"></span>@endif
                        </div>
                        <div class="flex flex-1 justify-between gap-4"><div><p class="text-sm font-semibold text-coffee-700">{{ $step[0] }}</p><p class="mt-1 text-xs text-muted">{{ $step[2] ? 'Pesanan telah diperbarui' : 'Menunggu proses berikutnya' }}</p></div><span class="text-xs text-muted">{{ $step[1] }}</span></div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-8 rounded-[2rem] bg-cream-50 p-6 shadow-card">
            <h2 class="font-serif text-2xl font-semibold text-coffee-700">Detail Pesanan</h2>
            <div class="mt-6 space-y-4">
                @foreach ($products as $index => $product)
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3"><span class="grid h-8 w-8 place-items-center rounded-full bg-cream-200 text-xs font-semibold text-coffee-700">{{ $index === 0 ? 1 : 2 }}</span><span class="text-sm text-coffee-700">{{ $product['name'] }}</span></div>
                        <span class="text-sm font-semibold text-coffee-700">Rp {{ number_format($product['price'] * ($index === 0 ? 1 : 2), 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-6 border-t border-coffee-500/10 pt-5 flex justify-between font-semibold text-coffee-700"><span>Total Pembayaran</span><span>Rp 100.000</span></div>
        </div>

        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
            <a href="{{ route('menu', $tableParams) }}" class="btn-primary">Pesan Lagi</a>
            <a href="{{ route('home', $tableParams) }}" class="btn-secondary">Kembali ke Beranda</a>
        </div>
    </div>
</section>
@endsection
