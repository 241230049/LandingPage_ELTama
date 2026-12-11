<section id="tentang" class="bg-cream-100/75 py-16 sm:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12" data-reveal>
            <div class="lg:col-span-7">
                <x-section-heading
                    :eyebrow="$about['eyebrow']"
                    :title="$about['title']"
                />

                <div class="mt-6 space-y-4 text-base leading-relaxed text-coffee-800">
                    @foreach ($about['paragraphs'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <x-button href="{{ route('menu') }}" variant="secondary" size="sm">
                        Jelajahi Menu Favorit
                    </x-button>
                    <x-button href="{{ route('reservation') }}" variant="outline" size="sm">
                        Atur Reservasi
                    </x-button>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="bg-eltama-espresso rounded-3xl bg-coffee-950 p-6 text-cream-50 shadow-lg shadow-coffee-950/10 sm:p-8">
                    <p class="text-xs font-semibold tracking-widest text-terracotta-100 uppercase">
                        Info Singkat
                    </p>

                    <dl class="mt-6 divide-y divide-coffee-800">
                        @foreach ($about['highlights'] as $index => $item)
                            <div class="flex items-start justify-between gap-4 py-4 first:pt-0 last:pb-0">
                                <div>
                                    <dt class="text-xs font-medium text-cream-200/75">
                                        {{ $item['label'] }}
                                    </dt>
                                    <dd class="mt-1 text-lg font-bold text-cream-50">
                                        {{ $item['value'] }}
                                    </dd>
                                </div>
                                <span class="rounded-lg bg-coffee-900 px-2.5 py-1 text-xs font-semibold text-terracotta-100">
                                    0{{ $index + 1 }}
                                </span>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </div>
</section>
