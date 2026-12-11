@php
    $categories = collect($menu)->pluck('category')->unique()->values();
@endphp

<section id="menu" class="bg-cream-100/75 py-16 sm:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end" data-reveal>
            <x-section-heading
                eyebrow="Menu Favorit"
                title="Pilihan kopi dan minuman harian."
                subtitle="Harga ramah dalam Rupiah, diracik segar saat Anda memesan."
            />

            {{-- Filter Kategori Menu --}}
            <div class="flex flex-wrap gap-2" role="group" aria-label="Filter kategori menu">
                <button
                    type="button"
                    data-menu-filter="all"
                    aria-pressed="true"
                    class="cursor-pointer rounded-full border border-coffee-950 bg-coffee-950 px-4 py-1.5 text-xs font-semibold text-cream-50 transition"
                >
                    Semua
                </button>
                @foreach ($categories as $category)
                    <button
                        type="button"
                        data-menu-filter="{{ $category }}"
                        aria-pressed="false"
                        class="cursor-pointer rounded-full border border-cream-300 bg-white px-4 py-1.5 text-xs font-semibold text-coffee-800 transition hover:border-coffee-700"
                    >
                        {{ $category }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4" data-reveal>
            @foreach ($menu as $item)
                <x-menu-card :item="$item" />
            @endforeach
        </div>
    </div>
</section>
