@php
    $fallbackMessage = "Halo eL Tama, saya ingin melakukan reservasi tempat:\n"
        . "- Nama: [Nama Anda]\n"
        . "- Tanggal: [Tanggal Kedatangan]\n"
        . "- Jam: [Jam Kedatangan]\n"
        . "- Jumlah Orang: [Jumlah Orang]";
    $fallbackWaUrl = "https://wa.me/{$business['whatsapp_number']}?text=" . rawurlencode($fallbackMessage);
@endphp

<section id="reservasi" class="bg-cream-50 py-16 sm:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="bg-eltama-espresso overflow-hidden rounded-3xl bg-coffee-950 text-cream-50 shadow-xl shadow-coffee-950/15" data-reveal>
            <div class="grid gap-10 p-6 sm:p-10 lg:grid-cols-12 lg:p-12">
                {{-- Kolom Ajakan --}}
                <div class="flex flex-col justify-between lg:col-span-5">
                    <div>
                        <span class="inline-block rounded-full bg-terracotta-500/20 px-3 py-1 text-xs font-semibold tracking-wider text-terracotta-100 uppercase">
                            Reservasi Meja
                        </span>
                        <h2 class="mt-4 text-2xl font-bold tracking-tight text-cream-50 sm:text-3xl">
                            {{ $reservation['title'] }}
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-cream-200/85">
                            {{ $reservation['subtitle'] }}
                        </p>
                    </div>

                    <div class="mt-8 space-y-3 rounded-2xl border border-coffee-800 bg-coffee-900/70 p-5 text-sm text-cream-200">
                        <div>
                            <p class="text-xs font-semibold tracking-wider text-terracotta-100 uppercase">Jam Layanan</p>
                            <p class="mt-1 font-medium text-cream-50">
                                {{ $business['hours_note'] }}, {{ $business['hours'] }} {{ $business['hours_unit'] }}
                            </p>
                        </div>
                        <div class="border-t border-coffee-800 pt-3">
                            <p class="text-xs font-semibold tracking-wider text-terracotta-100 uppercase">WhatsApp Resmi</p>
                            <p class="mt-1 font-medium text-cream-50">{{ $business['whatsapp_display'] }}</p>
                        </div>
                    </div>
                </div>

                {{-- Kolom Formulir Pesan Otomatis WhatsApp --}}
                <div class="lg:col-span-7">
                    <form
                        id="reservation-form"
                        data-whatsapp-number="{{ $business['whatsapp_number'] }}"
                        class="rounded-2xl bg-cream-50 p-6 text-coffee-950 shadow-sm sm:p-8"
                    >
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="res-name" class="block text-xs font-semibold tracking-wide text-coffee-800 uppercase">
                                    Nama
                                </label>
                                <input
                                    id="res-name"
                                    name="name"
                                    type="text"
                                    placeholder="Contoh: Andi Saputra"
                                    class="mt-1.5 w-full rounded-xl border border-cream-300 bg-white px-3.5 py-2.5 text-sm text-coffee-950 placeholder:text-coffee-600/55 focus:border-terracotta-500 focus:outline-none"
                                >
                            </div>

                            <div>
                                <label for="res-date" class="block text-xs font-semibold tracking-wide text-coffee-800 uppercase">
                                    Tanggal
                                </label>
                                <input
                                    id="res-date"
                                    name="date"
                                    type="date"
                                    class="mt-1.5 w-full rounded-xl border border-cream-300 bg-white px-3.5 py-2.5 text-sm text-coffee-950 focus:border-terracotta-500 focus:outline-none"
                                >
                            </div>

                            <div>
                                <label for="res-time" class="block text-xs font-semibold tracking-wide text-coffee-800 uppercase">
                                    Jam (09.00 - 23.00)
                                </label>
                                <input
                                    id="res-time"
                                    name="time"
                                    type="time"
                                    min="09:00"
                                    max="23:00"
                                    value="19:00"
                                    class="mt-1.5 w-full rounded-xl border border-cream-300 bg-white px-3.5 py-2.5 text-sm text-coffee-950 focus:border-terracotta-500 focus:outline-none"
                                >
                            </div>

                            <div class="sm:col-span-2">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <label for="res-guests" class="block text-xs font-semibold tracking-wide text-coffee-800 uppercase">
                                        Jumlah Orang
                                    </label>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ([2, 4, 6, 8] as $preset)
                                            <button
                                                type="button"
                                                data-guest-preset="{{ $preset }}"
                                                class="cursor-pointer rounded-lg border border-cream-300 bg-cream-100 px-2.5 py-1 text-[11px] font-semibold text-coffee-800 transition hover:border-terracotta-500 hover:bg-terracotta-50 hover:text-terracotta-700"
                                            >
                                                {{ $preset }} Orang
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                                <input
                                    id="res-guests"
                                    name="guests"
                                    type="number"
                                    min="1"
                                    max="50"
                                    placeholder="Contoh: 4"
                                    class="mt-1.5 w-full rounded-xl border border-cream-300 bg-white px-3.5 py-2.5 text-sm text-coffee-950 placeholder:text-coffee-600/55 focus:border-terracotta-500 focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="mt-5 rounded-xl border border-cream-200 bg-cream-100/90 p-3.5">
                            <p class="text-[11px] font-semibold tracking-wider text-coffee-700 uppercase">
                                Pratinjau Pesan WhatsApp
                            </p>
                            <pre id="reservation-preview" class="mt-1.5 font-sans text-xs leading-relaxed whitespace-pre-wrap text-coffee-900">{{ $fallbackMessage }}</pre>
                        </div>

                        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                            <x-button type="submit" size="lg" class="w-full sm:flex-1">
                                {{ $reservation['button_label'] }}
                            </x-button>

                            <a
                                href="{{ $fallbackWaUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="text-center text-xs font-semibold text-coffee-700 underline underline-offset-4 transition hover:text-terracotta-600 sm:px-2"
                            >
                                {{ $reservation['quick_whatsapp_label'] }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
