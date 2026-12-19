<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — Kedai Siiteng')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ sidebar: false }" class="min-h-screen bg-cream-100">
    <div class="flex min-h-screen">
        <aside class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full bg-coffee-700 text-cream-50 transition duration-300 lg:translate-x-0" :class="sidebar ? 'translate-x-0' : ''">
            <div class="flex h-20 items-center border-b border-white/10 px-6">
                <div class="grid h-10 w-10 place-items-center rounded-full bg-cream-50 text-coffee-700 font-serif text-xl">K</div>
                <div class="ml-3"><p class="font-serif text-lg">Kedai Siiteng</p><p class="text-[10px] uppercase tracking-[0.2em] text-cream-200">Dashboard</p></div>
            </div>
            <nav class="p-4">
                @php
                    $isAdmin = auth()->user()->role->value === 'admin';
                    $links = $isAdmin
                        ? [
                            ['Dashboard', 'admin.dashboard', 'M3 3h18v18H3z'],
                            ['Kategori', 'admin.categories.index', 'M4 6h16M4 12h16M4 18h16'],
                            ['Produk', 'admin.products.index', 'M5 3h14v18H5z'],
                            ['Meja', 'admin.tables.index', 'M3 10h18M5 10v10M19 10v10'],
                            ['Pesanan', 'admin.orders.index', 'M6 2h12v20H6z'],
                            ['Pembayaran', 'admin.payments.index', 'M3 5h18v14H3z'],
                            ['Akun', 'admin.accounts.index', 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0'],
                            ['Laporan', 'admin.reports.index', 'M4 19V5M4 19h16M8 15l3-4 3 2 5-6'],
                        ]
                        : [
                            ['Dashboard', 'cashier.dashboard', 'M3 3h18v18H3z'],
                        ];
                @endphp
                @foreach ($links as $link)
                    <a href="{{ route($link[1]) }}" class="mb-1 flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->routeIs($link[1]) ? 'bg-cream-50 text-coffee-700' : 'text-cream-200 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="{{ $link[2] }}"/></svg>
                        {{ $link[0] }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <div x-show="sidebar" x-cloak @click="sidebar=false" class="fixed inset-0 z-40 bg-coffee-900/60 lg:hidden"></div>

        <div class="flex-1 lg:ml-72">
            <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-coffee-500/10 bg-cream-50/90 px-4 backdrop-blur-xl sm:px-8">
                <button @click="sidebar=true" class="grid h-11 w-11 place-items-center rounded-xl border border-coffee-500/15 text-coffee-700 lg:hidden">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div><p class="text-xs text-muted">Selamat datang</p><p class="text-sm font-semibold text-coffee-700">{{ auth()->user()->name }}</p></div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="rounded-full border border-coffee-500/15 px-4 py-2 text-xs font-semibold text-coffee-700 hover:bg-cream-200">Logout</button>
                </form>
            </header>
            <main class="p-4 sm:p-8">
                @if (session('success'))<div class="mb-6 rounded-2xl bg-green-50 px-5 py-4 text-sm text-green-700">{{ session('success') }}</div>@endif
                @if ($errors->any())<div class="mb-6 rounded-2xl bg-red-50 px-5 py-4 text-sm text-red-700">{{ $errors->first() }}</div>@endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
