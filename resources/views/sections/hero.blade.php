<section id="hero" class="bg-eltama-warm relative overflow-hidden border-b border-cream-200 bg-cream-50">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-12 lg:gap-14 lg:px-8 lg:py-24">
        {{-- Teks Utama Hero (tanpa slogan sesuai permintaan) --}}
        <div class="animate-fade-up lg:col-span-5">
            <div class="inline-flex items-center gap-2 rounded-full border border-cream-300 bg-white/80 px-3.5 py-1.5 text-xs font-medium text-coffee-800 shadow-xs">
                <span class="h-2 w-2 rounded-full bg-terracotta-500"></span>
                <span>{{ $business['address'] }}</span>
            </div>

            <h1 class="mt-5 text-5xl font-bold tracking-tight text-coffee-950 sm:text-6xl lg:text-7xl">
                {{ $hero['title'] }}
            </h1>

            <div class="mt-4 h-1 w-14 rounded-full bg-terracotta-500"></div>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                <x-button href="{{ route('reservation') }}" size="lg">
                    {{ $hero['primary_cta'] }}
                </x-button>

                <x-button href="{{ route('menu') }}" variant="outline" size="lg">
                    {{ $hero['secondary_cta'] }}
                </x-button>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-cream-200/80 pt-6 text-xs font-medium text-coffee-700">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-terracotta-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                    {{ $business['hours'] }} {{ $business['hours_unit'] }} ({{ $business['hours_note'] }})
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-terracotta-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                        <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                    </svg>
                    {{ '@' . $business['instagram_handle'] }}
                </span>
            </div>
        </div>

        {{-- Visual Hero --}}
        <div class="animate-fade-up relative lg:col-span-7" style="animation-delay: 120ms;">
            <div class="relative overflow-hidden rounded-3xl border border-cream-300 bg-cream-100 shadow-xl shadow-coffee-950/10">
                <img
                    src="{{ asset($hero['image']) }}"
                    alt="{{ $hero['image_alt'] }}"
                    fetchpriority="high"
                    decoding="async"
                    width="800"
                    height="600"
                    class="aspect-[4/3] w-full object-cover"
                >
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-coffee-950/25 via-transparent to-transparent"></div>
            </div>

            {{-- Kartu Info Mengambang --}}
            <div class="mt-4 flex items-center justify-between gap-4 rounded-2xl border border-cream-200 bg-white/95 px-5 py-3.5 shadow-lg shadow-coffee-950/8 backdrop-blur-sm sm:absolute sm:right-5 sm:bottom-5 sm:left-5 sm:mt-0">
                <div>
                    <p class="text-[11px] font-semibold tracking-wider text-terracotta-600 uppercase">
                        {{ $business['category'] }}
                    </p>
                    <p class="text-sm font-bold text-coffee-950">
                        {{ $business['hours_note'] }} &middot; {{ $business['hours'] }} {{ $business['hours_unit'] }}
                    </p>
                </div>
                <a
                    href="{{ route('location') }}"
                    class="shrink-0 rounded-xl bg-cream-100 px-3.5 py-2 text-xs font-semibold text-coffee-900 transition hover:bg-terracotta-500 hover:text-cream-50"
                >
                    Lihat Lokasi &rarr;
                </a>
            </div>
        </div>
    </div>
</section>
