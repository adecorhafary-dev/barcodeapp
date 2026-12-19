@extends('layouts.app')

@section('title', 'Status Pembayaran — Kedai Siiteng')

@section('content')
<section class="container-site py-16">
    <div class="mx-auto max-w-2xl text-center">
        @if ($state === 'success')
            <div class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-coffee-500 text-white shadow-soft">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <p class="section-kicker mt-6">Pembayaran Berhasil</p>
            <h1 class="section-title mt-3">Pesanan siap diproses</h1>
            <p class="mt-4 text-sm leading-7 text-muted">Pembayaran telah diverifikasi oleh server. Pesanan telah diteruskan ke dapur dan kasir.</p>
        @elseif ($state === 'expired')
            <p class="section-kicker mt-6">Pembayaran Kedaluwarsa</p>
            <h1 class="section-title mt-3">Waktu pembayaran habis</h1>
            <p class="mt-4 text-sm leading-7 text-muted">Pesanan tidak diproses. Silakan buat pesanan baru dari menu.</p>
        @elseif ($state === 'failed')
            <p class="section-kicker mt-6">Pembayaran Gagal</p>
            <h1 class="section-title mt-3">Pembayaran tidak dapat diproses</h1>
            <p class="mt-4 text-sm leading-7 text-muted">Pesanan dibatalkan oleh gateway. Tidak ada pesanan yang diteruskan ke dapur.</p>
        @else
            <p class="section-kicker mt-6">Menunggu Pembayaran</p>
            <h1 class="section-title mt-3">Status belum final</h1>
            <p class="mt-4 text-sm leading-7 text-muted">Pesanan belum masuk antrean dapur sampai pembayaran terverifikasi.</p>
        @endif

        <div class="mt-8 rounded-[2rem] bg-cream-50 p-6 text-left shadow-card">
            <div class="flex justify-between gap-4 text-sm"><span class="text-muted">Nomor Pesanan</span><strong class="text-coffee-700">{{ $order->order_number }}</strong></div>
            <div class="mt-4 flex justify-between gap-4 text-sm"><span class="text-muted">Nomor Meja</span><strong class="text-coffee-700">{{ $order->table->table_number }}</strong></div>
            <div class="mt-4 flex justify-between gap-4 text-sm"><span class="text-muted">Status Pembayaran</span><strong class="text-coffee-700">{{ $order->payment_status->value }}</strong></div>
            <div class="mt-4 flex justify-between gap-4 text-sm"><span class="text-muted">Status Pesanan</span><strong class="text-coffee-700">{{ $order->status->value }}</strong></div>
        </div>

        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
            <a href="{{ route('order.status.show', ['orderNumber' => $order->order_number]) }}" class="btn-primary">Lihat Status Pesanan</a>
            <a href="{{ route('menu') }}" class="btn-secondary">Kembali ke Menu</a>
        </div>
    </div>
</section>
@endsection
