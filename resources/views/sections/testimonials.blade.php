<section id="testimoni" class="bg-cream-100/75 py-16 sm:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end" data-reveal>
            <x-section-heading
                eyebrow="Testimoni"
                title="Cerita dari pengunjung."
            />

            <p class="inline-flex items-center gap-2 rounded-xl border border-terracotta-500/30 bg-terracotta-50 px-3.5 py-2 text-xs font-medium text-terracotta-700">
                Catatan pemilik: Teks di bawah adalah contoh dan dapat diganti di <code>config/eltama.php</code>.
            </p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3" data-reveal>
            @foreach ($testimonials as $testimonial)
                <article class="flex flex-col justify-between rounded-3xl border border-cream-300 bg-white p-6 shadow-xs transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:shadow-coffee-950/5 sm:p-7">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-serif text-3xl leading-none font-bold text-terracotta-500" aria-hidden="true">&ldquo;</span>

                            @if (!empty($testimonial['is_sample']))
                                <span class="inline-block rounded-full bg-terracotta-100 px-2.5 py-0.5 text-[11px] font-semibold text-terracotta-700">
                                    Contoh Testimoni — Ganti
                                </span>
                            @endif
                        </div>

                        <blockquote class="mt-3 text-sm leading-relaxed text-coffee-900">
                            {{ $testimonial['quote'] }}
                        </blockquote>
                    </div>

                    <div class="mt-6 flex items-center gap-3 border-t border-cream-200 pt-4">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-coffee-900 text-xs font-bold text-cream-50">
                            {{ mb_substr($testimonial['name'], 0, 1) }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-coffee-950">{{ $testimonial['name'] }}</p>
                            <p class="text-xs text-coffee-600">{{ $testimonial['role'] }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
