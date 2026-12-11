@props(['item'])

@php
    $formattedPrice = 'Rp ' . number_format($item['price'], 0, ',', '.');
@endphp

<article
    data-menu-card
    data-category="{{ $item['category'] }}"
    class="group flex flex-col overflow-hidden rounded-2xl border border-cream-200 bg-white transition duration-300 hover:-translate-y-1 hover:border-terracotta-500/35 hover:shadow-lg hover:shadow-coffee-950/8"
>
    <div class="relative aspect-[4/3] overflow-hidden bg-cream-100">
        <img
            src="{{ asset($item['image']) }}"
            alt="{{ $item['name'] }}"
            loading="lazy"
            decoding="async"
            width="640"
            height="480"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
        >

        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-coffee-950/45 to-transparent"></div>

        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            <span class="rounded-full bg-cream-50/95 px-2.5 py-1 text-[11px] font-semibold tracking-wide text-coffee-900 shadow-xs backdrop-blur-xs">
                {{ $item['category'] }}
            </span>

            @if (!empty($item['is_favorite']))
                <span class="inline-flex items-center gap-1 rounded-full bg-terracotta-500 px-2.5 py-1 text-[11px] font-semibold text-cream-50 shadow-xs">
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2.5 14.9 8.4l6.5.9-4.7 4.6 1.1 6.5L12 17.3l-5.8 3.1 1.1-6.5L2.6 9.3l6.5-.9L12 2.5Z" />
                    </svg>
                    Favorit
                </span>
            @endif
        </div>

        <span class="absolute right-3 bottom-3 rounded-xl bg-cream-50/95 px-3 py-1 text-sm font-bold text-coffee-950 shadow-xs backdrop-blur-xs">
            {{ $formattedPrice }}
        </span>
    </div>

    <div class="flex flex-1 flex-col justify-between p-5">
        <div>
            <h3 class="text-base font-bold tracking-tight text-coffee-950 transition group-hover:text-terracotta-600">
                {{ $item['name'] }}
            </h3>

            <p class="mt-1.5 text-sm leading-relaxed text-coffee-700">
                {{ $item['description'] }}
            </p>
        </div>
    </div>
</article>
