@php
    $table = app(\App\Services\TableSessionService::class)->current()?->table_number;
    $tableParams = $table ? ['table' => $table] : [];
@endphp

<header class="sticky top-0 z-50 border-b border-coffee-500/10 bg-cream-50/90 backdrop-blur-xl">
    <nav class="container-site flex h-20 items-center justify-between" aria-label="Navigasi utama">
        <a href="{{ route('home', $tableParams) }}" class="flex items-center gap-3">
            <span class="grid h-11 w-11 place-items-center rounded-full bg-coffee-500 text-xl text-white shadow-card">K</span>
            <span>
                <span class="block font-serif text-xl font-semibold leading-none text-coffee-700">Kedai Siiteng</span>
                <span class="mt-1 block text-[10px] uppercase tracking-[0.22em] text-muted">Coffee & Kitchen</span>
            </span>
        </a>

        <div class="hidden items-center gap-8 md:flex">
            @foreach ([['Beranda', 'home'], ['Menu', 'menu'], ['Keranjang', 'cart'], ['Pesanan', 'order.status']] as $item)
                <a href="{{ route($item[1], $tableParams) }}" class="{{ request()->routeIs($item[1]) ? 'text-coffee-500' : 'text-coffee-900 hover:text-coffee-500' }} text-sm font-medium transition">
                    {{ $item[0] }}
                </a>
            @endforeach
        </div>

        <div class="hidden items-center gap-3 md:flex">
            @if ($table)
                <div class="rounded-full bg-cream-200 px-4 py-2 text-xs font-semibold text-coffee-700">
                    Meja {{ $table }}
                </div>
            @endif
            <a href="{{ route('cart', $tableParams) }}" class="relative grid h-11 w-11 place-items-center rounded-full bg-coffee-500 text-white transition hover:bg-coffee-700" aria-label="Keranjang">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l2.4 11.4a2 2 0 002 1.6h7.7a2 2 0 001.9-1.4L21 7H6M10 21h.01M18 21h.01"/></svg>
                <span class="absolute -right-1 -top-1 grid h-5 w-5 place-items-center rounded-full bg-[#D9A441] text-[10px] font-bold text-coffee-900">2</span>
            </a>
        </div>

        <button @click="mobileMenu = !mobileMenu" class="grid h-11 w-11 place-items-center rounded-full border border-coffee-500/15 text-coffee-700 md:hidden" aria-label="Buka menu">
            <svg x-show="!mobileMenu" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            <svg x-show="mobileMenu" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </nav>

    <div x-show="mobileMenu" x-cloak x-transition class="border-t border-coffee-500/10 bg-cream-50 md:hidden">
        <div class="container-site py-5">
            @if ($table)
                <div class="mb-4 rounded-2xl bg-cream-200 px-4 py-3 text-sm font-semibold text-coffee-700">Nomor Meja {{ $table }}</div>
            @endif
            <div class="grid gap-2">
                @foreach ([['Beranda', 'home'], ['Menu', 'menu'], ['Keranjang', 'cart'], ['Pesanan', 'order.status']] as $item)
                    <a href="{{ route($item[1], $tableParams) }}" class="rounded-xl px-4 py-3 text-sm font-medium text-coffee-900 hover:bg-cream-200">{{ $item[0] }}</a>
                @endforeach
            </div>
        </div>
    </div>
</header>
