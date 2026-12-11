@php
    $navLinks = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Tentang Kami', 'route' => 'about'],
        ['label' => 'Keunggulan', 'route' => 'features'],
        ['label' => 'Menu', 'route' => 'menu'],
        ['label' => 'Galeri', 'route' => 'gallery'],
        ['label' => 'Lokasi', 'route' => 'location'],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-cream-200/80 bg-cream-50/92 backdrop-blur-md">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
        {{-- Logo / Nama Brand --}}
        <a href="{{ route('home') }}" class="group flex items-center gap-2.5 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-terracotta-500">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-coffee-900 text-cream-50 transition duration-200 group-hover:bg-terracotta-500">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 10h11v4a5 5 0 0 1-5 5H10a5 5 0 0 1-5-5v-4Z" />
                    <path d="M16 11h1.5a2.5 2.5 0 0 1 0 5H16" />
                    <path d="M8 5.5c0-1 .8-1.5.8-2.5" />
                    <path d="M12 5.5c0-1 .8-1.5.8-2.5" />
                </svg>
            </span>
            <span class="text-lg font-bold tracking-tight text-coffee-950">
                {{ $business['name'] }}
            </span>
        </a>

        {{-- Navigasi Desktop --}}
        <nav class="hidden items-center gap-6 lg:flex" aria-label="Navigasi utama">
            @foreach ($navLinks as $link)
                @php($isActive = request()->routeIs($link['route']))
                <a
                    href="{{ route($link['route']) }}"
                    @class([
                        'relative py-1 text-sm font-medium transition duration-150',
                        'text-terracotta-600 font-semibold' => $isActive,
                        'text-coffee-800 hover:text-terracotta-600' => ! $isActive,
                    ])
                >
                    {{ $link['label'] }}
                    @if ($isActive)
                        <span class="absolute inset-x-0 -bottom-0.5 h-0.5 rounded-full bg-terracotta-500"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Tombol CTA Desktop & Tombol Menu Mobile --}}
        <div class="flex items-center gap-2.5">
            <x-button href="{{ route('reservation') }}" size="sm" class="hidden sm:inline-flex">
                Reservasi
            </x-button>

            <button
                type="button"
                id="mobile-menu-toggle"
                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-cream-300 bg-cream-100 text-coffee-900 transition hover:bg-cream-200 lg:hidden"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mobile-menu"
            >
                <svg id="mobile-menu-icon-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 7h16" />
                    <path d="M4 12h16" />
                    <path d="M4 17h16" />
                </svg>
                <svg id="mobile-menu-icon-close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Menu Dropdown Mobile --}}
    <div id="mobile-menu" class="hidden border-t border-cream-200 bg-cream-50 lg:hidden">
        <nav class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-4 sm:px-6" aria-label="Navigasi mobile">
            @foreach ($navLinks as $link)
                @php($isActive = request()->routeIs($link['route']))
                <a
                    href="{{ route($link['route']) }}"
                    data-mobile-link
                    @class([
                        'rounded-xl px-3 py-2.5 text-sm font-medium transition',
                        'bg-terracotta-50 text-terracotta-700 font-semibold' => $isActive,
                        'text-coffee-900 hover:bg-cream-100 hover:text-terracotta-600' => ! $isActive,
                    ])
                >
                    {{ $link['label'] }}
                </a>
            @endforeach

            <div class="mt-2 border-t border-cream-200 pt-3">
                <x-button href="{{ route('reservation') }}" data-mobile-link class="w-full">
                    Reservasi
                </x-button>
            </div>
        </nav>
    </div>
</header>
