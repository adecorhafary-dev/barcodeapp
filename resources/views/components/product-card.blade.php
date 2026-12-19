@props(['product'])
@php
    $table = request()->query('table');
    $url = route('products.show', ['slug' => $product['slug'], ...($table ? ['table' => $table] : [])]);
@endphp

<article class="group overflow-hidden rounded-[2rem] bg-cream-50 shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-soft">
    <a href="{{ $url }}" class="relative block aspect-[4/3] overflow-hidden">
        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
        @if ($product['badge'])
            <span class="absolute left-4 top-4 rounded-full bg-cream-50/95 px-3 py-1 text-[10px] font-semibold uppercase tracking-wider text-coffee-700 shadow-card">{{ $product['badge'] }}</span>
        @endif
    </a>
    <div class="p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-coffee-500">{{ $product['category'] }}</p>
                <a href="{{ $url }}" class="mt-2 block font-serif text-xl font-semibold text-coffee-700">{{ $product['name'] }}</a>
            </div>
            <span class="whitespace-nowrap text-sm font-semibold text-coffee-700">Rp {{ number_format($product['price'], 0, ',', '.') }}</span>
        </div>
        <p class="mt-3 line-clamp-2 text-xs leading-5 text-muted">{{ $product['description'] }}</p>
        <a href="{{ $url }}" class="mt-5 flex w-full items-center justify-between rounded-full bg-cream-200 px-5 py-3 text-sm font-semibold text-coffee-700 transition group-hover:bg-coffee-500 group-hover:text-white">
            <span>Tambah</span>
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M12 5v14M5 12h14"/></svg>
        </a>
    </div>
</article>
