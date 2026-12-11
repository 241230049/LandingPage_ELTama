<section id="lokasi" class="bg-cream-100/75 py-16 sm:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-stretch gap-8 lg:grid-cols-12" data-reveal>
            {{-- Informasi Alamat & Jam Buka --}}
            <div class="flex flex-col justify-between rounded-3xl border border-cream-300 bg-white p-6 shadow-xs sm:p-8 lg:col-span-5">
                <div>
                    <x-section-heading
                        eyebrow="Lokasi &amp; Jam Buka"
                        title="Mampir ke eL Tama."
                    />

                    <dl class="mt-8 space-y-5 text-sm">
                        <div class="flex gap-3.5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-terracotta-50 text-terracotta-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                            </span>
                            <div>
                                <dt class="text-xs font-semibold tracking-wider text-terracotta-600 uppercase">
                                    Alamat
                                </dt>
                                <dd class="mt-1 text-base font-bold text-coffee-950">
                                    {{ $business['address'] }}
                                </dd>
                                <dd class="text-coffee-700">{{ $business['region'] }}</dd>
                                <dd class="mt-1 text-xs text-coffee-600">Koordinat: {{ $business['coordinates'] }}</dd>
                            </div>
                        </div>

                        <div class="flex gap-3.5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-terracotta-50 text-terracotta-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </span>
                            <div>
                                <dt class="text-xs font-semibold tracking-wider text-terracotta-600 uppercase">
                                    Jam Buka
                                </dt>
                                <dd class="mt-1 text-base font-bold text-coffee-950">
                                    {{ $business['hours'] }} {{ $business['hours_unit'] }}
                                </dd>
                                <dd class="text-coffee-700">{{ $business['hours_note'] }}</dd>
                            </div>
                        </div>

                        <div class="flex gap-3.5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-terracotta-50 text-terracotta-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                            </span>
                            <div>
                                <dt class="text-xs font-semibold tracking-wider text-terracotta-600 uppercase">
                                    Kontak &amp; Instagram
                                </dt>
                                <dd class="mt-1 text-coffee-900">
                                    WhatsApp: <span class="font-semibold">{{ $business['whatsapp_display'] }}</span>
                                </dd>
                                <dd class="mt-0.5 text-coffee-900">
                                    Instagram:
                                    <a
                                        href="{{ $business['instagram_url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="font-semibold text-terracotta-600 hover:underline"
                                    >
                                        {{ '@' . $business['instagram_handle'] }}
                                    </a>
                                </dd>
                            </div>
                        </div>
                    </dl>
                </div>

                <div class="mt-8 pt-2">
                    <x-button
                        href="{{ $business['maps_link'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        variant="secondary"
                        class="w-full"
                    >
                        Buka Petunjuk Arah di Google Maps
                    </x-button>
                </div>
            </div>

            {{-- Peta Google Maps --}}
            <div class="min-h-[380px] overflow-hidden rounded-3xl border border-cream-300 bg-cream-200 shadow-xs lg:col-span-7">
                <iframe
                    src="{{ $business['maps_embed_url'] }}"
                    title="Peta Lokasi {{ $business['name'] }} di {{ $business['address'] }}"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    class="h-full min-h-[380px] w-full border-0"
                    allowfullscreen
                ></iframe>
            </div>
        </div>
    </div>
</section>
