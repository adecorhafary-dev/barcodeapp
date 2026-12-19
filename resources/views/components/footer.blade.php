@php
    $table = app(\App\Services\TableSessionService::class)->current()?->table_number;
    $tableParams = $table ? ['table' => $table] : [];
@endphp
<footer class="mt-20 bg-coffee-700 text-cream-50">
    <div class="container-site grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
        <div class="sm:col-span-2">
            <div class="font-serif text-2xl font-semibold">Kedai Siiteng</div>
            <p class="mt-4 max-w-md text-sm leading-7 text-cream-200/80">Tempat hangat untuk menikmati kopi, hidangan rumahan, dan momen terbaik bersama orang terdekat.</p>
        </div>
        <div>
            <h2 class="text-sm font-semibold">Navigasi</h2>
            <div class="mt-4 grid gap-3 text-sm text-cream-200/80">
                <a href="{{ route('home', $tableParams) }}" class="hover:text-white">Beranda</a>
                <a href="{{ route('menu', $tableParams) }}" class="hover:text-white">Menu</a>
                <a href="{{ route('cart', $tableParams) }}" class="hover:text-white">Keranjang</a>
            </div>
        </div>
        <div>
            <h2 class="text-sm font-semibold">Jam Buka</h2>
            <p class="mt-4 text-sm leading-7 text-cream-200/80">Senin—Minggu<br>08.00—22.00 WIB</p>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="container-site flex flex-col gap-2 py-5 text-xs text-cream-200/60 sm:flex-row sm:items-center sm:justify-between">
            <span>© {{ date('Y') }} Kedai Siiteng.</span>
            <span>Dibuat untuk pengalaman makan yang lebih nyaman.</span>
        </div>
    </div>
</footer>
