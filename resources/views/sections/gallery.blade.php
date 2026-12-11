
<section id="galeri" class="bg-cream-50 py-16 sm:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end" data-reveal>
            <x-section-heading
                eyebrow="Galeri Suasana"
                title="Sudut hangat di eL Tama."
                subtitle="Sekilas suasana ruang seduh dan tempat duduk kami di Jalan Raya, Sengkubang, Kec. Mempawah Hilir."
            />

            <a
                href="{{ $business['instagram_url'] }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 text-sm font-semibold text-terracotta-600 transition hover:text-terracotta-700"
            >
                Lihat di Instagram {{ '@' . $business['instagram_handle'] }} &rarr;
            </a>
        </div>

        {{-- Editorial Gallery Layout --}}
        <div
            class="mt-10 grid grid-cols-1 gap-5 md:grid-cols-2 md:grid-rows-[280px_280px]"
            data-reveal
        >
            @foreach ($gallery as $index => $photo)

                @php
                    $isNature = $photo['title'] === "Nature's Corner";
                    $isBehind = $photo['title'] === "Behind Every Cup";
                @endphp

                <figure
                    @class([
                        'group relative overflow-hidden rounded-3xl border border-cream-200 bg-coffee-950 shadow-sm',

                        // Nature's Corner: besar di kiri
                        'h-[420px] md:col-start-1 md:row-start-1 md:row-span-2 md:h-full' => $isNature,

                        // Behind Every Cup: kanan atas
                        'h-[280px] md:col-start-2 md:row-start-1' => $isBehind,

                        // Foto lainnya: kanan bawah
                        'h-[280px] md:col-start-2 md:row-start-2' => !$isNature && !$isBehind,
                    ])
                >
                    <img
                        src="{{ asset($photo['image']) }}"
                        alt="{{ $photo['title'] }}"
                        loading="lazy"
                        decoding="async"
                        width="640"
                        height="480"
                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                    >

                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-coffee-950/85 via-coffee-950/20 to-transparent"></div>

                    <figcaption class="absolute inset-x-0 bottom-0 p-5 sm:p-6">
                        <h3 class="text-base font-bold text-cream-50 sm:text-lg">
                            {{ $photo['title'] }}
                        </h3>

                        <p class="mt-1 text-xs leading-relaxed text-cream-200/90 sm:text-sm">
                            {{ $photo['caption'] }}
                        </p>
                    </figcaption>
                </figure>

            @endforeach
        </div>

    </div>
</section>
