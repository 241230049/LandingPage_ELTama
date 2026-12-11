<section id="keunggulan" class="bg-cream-50 py-16 sm:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div data-reveal>
            <x-section-heading
                eyebrow="Keunggulan Tempat"
                title="Nyaman untuk singgah, ngobrol, dan bekerja."
                subtitle="Dirancang sederhana agar Anda bisa menikmati kopi dengan tenang dari pagi hingga malam."
            />
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-reveal>
            @foreach ($features as $feature)
                <div class="group relative overflow-hidden rounded-2xl border border-cream-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-terracotta-500/40 hover:shadow-md hover:shadow-coffee-950/5">
                    <div class="absolute inset-x-0 top-0 h-1 bg-transparent transition duration-300 group-hover:bg-terracotta-500"></div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-terracotta-50 text-terracotta-600 ring-1 ring-terracotta-100 transition duration-300 group-hover:bg-terracotta-500 group-hover:text-cream-50">
                        @switch($feature['icon'])
                            @case('coffee')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 10h11v4a5 5 0 0 1-5 5H10a5 5 0 0 1-5-5v-4Z" />
                                    <path d="M16 11h1.5a2.5 2.5 0 0 1 0 5H16" />
                                    <path d="M8 5.5c0-1 .8-1.5.8-2.5" />
                                    <path d="M12 5.5c0-1 .8-1.5.8-2.5" />
                                </svg>
                                @break
                            @case('sofa')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 9V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v3" />
                                    <path d="M2 11v5a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-5a2 2 0 0 0-4 0v2H6v-2a2 2 0 0 0-4 0Z" />
                                    <path d="M4 18v2" />
                                    <path d="M20 18v2" />
                                </svg>
                                @break
                            @case('wifi')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 20h.01" />
                                    <path d="M8.5 16.429a5 5 0 0 1 7 0" />
                                    <path d="M5 12.859a10 10 0 0 1 14 0" />
                                    <path d="M2 8.82a15 15 0 0 1 20 0" />
                                </svg>
                                @break
                            @default
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                        @endswitch
                    </div>

                    <h3 class="mt-5 text-base font-bold text-coffee-950">
                        {{ $feature['title'] }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-coffee-700">
                        {{ $feature['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
