@extends('layouts.dashboard')
@section('title', 'Dashboard Admin — Kedai Siiteng')
@section('content')
<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div><p class="section-kicker">Ringkasan bisnis</p><h1 class="section-title mt-2">Dashboard Admin</h1></div>
    <span class="text-xs text-muted">Diperbarui {{ now()->format('d M Y, H:i') }}</span>
</div>

<div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([['Total Penjualan','Rp '.number_format($stats['sales'],0,",","."),'text-coffee-500'],['Total Transaksi',$stats['transactions'],'text-green-600'],['Jumlah Pesanan',$stats['orders'],'text-blue-600'],['Jumlah Produk',$stats['products'],'text-amber-600']] as $stat)
        <div class="rounded-[2rem] bg-cream-50 p-6 shadow-card"><p class="text-xs text-muted">{{ $stat[0] }}</p><p class="mt-3 font-serif text-3xl font-semibold {{ $stat[2] }}">{{ $stat[1] }}</p></div>
    @endforeach
</div>

<div class="mt-8 grid gap-6 xl:grid-cols-[1.4fr_.6fr]">
    <section class="rounded-[2rem] bg-cream-50 p-6 shadow-card">
        <h2 class="font-serif text-xl font-semibold text-coffee-700">Penjualan 7 Hari Terakhir</h2>
        <div class="mt-8 flex h-52 items-end gap-3">
            @foreach ($daily as $day)
                @php $height = max(12, min(190, (float)$day->total / max(1, $daily->max('total')) * 190)); @endphp
                <div class="flex flex-1 flex-col items-center gap-2">
                    <div class="w-full rounded-t-xl bg-coffee-500" style="height: {{ $height }}px"></div>
                    <span class="text-[10px] text-muted">{{ \Carbon\Carbon::parse($day->date)->format('d/m') }}</span>
                </div>
            @endforeach
        </div>
    </section>
    <section class="rounded-[2rem] bg-cream-50 p-6 shadow-card">
        <h2 class="font-serif text-xl font-semibold text-coffee-700">Produk Terlaris</h2>
        <div class="mt-6 space-y-4">
            @forelse ($topProducts as $product)
                <div class="flex items-center justify-between gap-3"><div><p class="text-sm font-semibold text-coffee-700">{{ $product->product_name }}</p><p class="text-xs text-muted">{{ $product->quantity }} terjual</p></div><span class="text-sm font-semibold text-coffee-500">Rp {{ number_format($product->revenue,0,",",".") }}</span></div>
            @empty
                <p class="text-sm text-muted">Belum ada data penjualan.</p>
            @endforelse
        </div>
    </section>
</div>

<section class="mt-8 overflow-hidden rounded-[2rem] bg-cream-50 shadow-card">
    <div class="flex items-center justify-between border-b border-coffee-500/10 p-6"><h2 class="font-serif text-xl font-semibold text-coffee-700">Transaksi Terbaru</h2><a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-coffee-500">Lihat semua</a></div>
    <div class="overflow-x-auto"><table class="w-full min-w-[720px] text-left text-sm"><thead class="bg-cream-200/50 text-xs uppercase text-muted"><tr><th class="p-4">Pesanan</th><th class="p-4">Meja</th><th class="p-4">Total</th><th class="p-4">Pembayaran</th><th class="p-4">Status</th></tr></thead><tbody>
        @foreach ($recent as $order)<tr class="border-t border-coffee-500/10"><td class="p-4 font-semibold text-coffee-700">{{ $order->order_number }}</td><td class="p-4">{{ $order->table->table_number }}</td><td class="p-4">Rp {{ number_format($order->total,0,",",".") }}</td><td class="p-4">{{ $order->payment_status->value }}</td><td class="p-4">{{ $order->status->value }}</td></tr>@endforeach
    </tbody></table></div>
</section>
@endsection
