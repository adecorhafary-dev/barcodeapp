@extends('layouts.app')

@section('title', 'Pembayaran — Kedai Siiteng')

@section('content')
<section class="container-site py-12 sm:py-16">
    <div class="mx-auto max-w-3xl">
        <div class="text-center">
            <p class="section-kicker">Pembayaran Aman</p>
            <h1 class="section-title mt-3 text-4xl sm:text-5xl">Selesaikan Pembayaran</h1>
            <p class="mt-4 text-sm text-muted">Pembayaran diproses oleh Midtrans. Status pesanan diperbarui oleh server setelah webhook diverifikasi.</p>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2">
            <div class="rounded-[2rem] bg-cream-50 p-6 shadow-card">
                <p class="text-xs text-muted">Nomor Pesanan</p>
                <p class="mt-2 font-semibold text-coffee-700">{{ $order->order_number }}</p>
                <p class="mt-6 text-xs text-muted">Nomor Meja</p>
                <p class="mt-2 font-semibold text-coffee-700">{{ $order->table->table_number }}</p>
            </div>
            <div class="rounded-[2rem] bg-coffee-700 p-6 text-cream-50 shadow-soft">
                <p class="text-xs text-cream-200">Total Pembayaran</p>
                <p class="mt-2 font-serif text-3xl font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                <p class="mt-5 text-xs text-cream-200">Metode: {{ $payment->method->value === 'qris' ? 'QRIS' : 'Kartu' }}</p>
            </div>
        </div>

        <div class="mt-8 rounded-[2rem] bg-cream-50 p-6 shadow-card sm:p-8">
            <h2 class="font-serif text-2xl font-semibold text-coffee-700">Pembayaran QRIS / Kartu</h2>
            <p class="mt-3 text-sm leading-7 text-muted">Tekan tombol di bawah untuk membuka halaman Midtrans. Untuk QRIS, QR pembayaran dinamis akan ditampilkan oleh Midtrans dan berlaku selama waktu yang ditentukan.</p>

            @if ($snapToken)
                <button id="pay-button" type="button" class="btn-primary mt-7 w-full">Bayar Sekarang</button>
            @else
                <div class="mt-7 rounded-2xl bg-red-50 p-4 text-sm text-red-700">Token pembayaran belum tersedia. Silakan kembali dan buat pesanan baru.</div>
            @endif

            <form id="status-form" action="{{ route('payment.verify', ['orderNumber' => $order->order_number]) }}" method="POST" class="mt-4">
                @csrf
                <input type="hidden" name="checkout_token" value="{{ Str::uuid() }}">
                <button type="submit" class="btn-secondary w-full">Cek Status Pembayaran</button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-muted">Jangan menutup halaman sebelum proses pembayaran selesai. Status berhasil selalu diverifikasi dari server Midtrans.</p>
    </div>
</section>

@if ($snapToken)
<script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
<script>
document.getElementById('pay-button').addEventListener('click', function () {
    window.snap.pay(@js($snapToken), {
        onSuccess: function () { document.getElementById('status-form').submit(); },
        onPending: function () { document.getElementById('status-form').submit(); },
        onError: function () { document.getElementById('status-form').submit(); },
        onClose: function () {}
    });
});
</script>
@endif
@endsection
