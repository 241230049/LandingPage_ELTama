@php
    $waDefaultText = rawurlencode('Halo eL Tama, saya ingin bertanya tentang reservasi tempat.');
    $waUrl = "https://wa.me/{$business['whatsapp_number']}?text={$waDefaultText}";
@endphp

<footer class="border-t border-coffee-800 bg-coffee-950 text-cream-100">
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 md:grid-cols-3">
            {{-- Kolom 1: Identitas Singkat --}}
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-terracotta-500 text-cream-50">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 10h11v4a5 5 0 0 1-5 5H10a5 5 0 0 1-5-5v-4Z" />
                            <path d="M16 11h1.5a2.5 2.5 0 0 1 0 5H16" />
                            <path d="M8 5.5c0-1 .8-1.5.8-2.5" />
                            <path d="M12 5.5c0-1 .8-1.5.8-2.5" />
                        </svg>
                    </span>
                    <span class="text-lg font-bold tracking-tight text-cream-50">
                        {{ $business['name'] }}
                    </span>
                </a>
                <p class="mt-4 max-w-xs text-sm leading-relaxed text-cream-200/80">
                    {{ $business['category'] }} di {{ $business['full_address'] }}.
                </p>
            </div>

            {{-- Kolom 2: Alamat & Jam Buka --}}
            <div>
                <h2 class="text-xs font-semibold tracking-wider text-terracotta-100 uppercase">
                    Kunjungi Kami
                </h2>
                <ul class="mt-4 space-y-2.5 text-sm text-cream-200/90">
                    <li>{{ $business['full_address'] }}</li>
                    <li>
                        {{ $business['hours_note'] }}:
                        <span class="font-medium text-cream-50">{{ $business['hours'] }} {{ $business['hours_unit'] }}</span>
                    </li>
                    <li>
                        <a
                            href="{{ $business['maps_link'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 font-medium text-terracotta-100 underline decoration-terracotta-500/60 underline-offset-4 transition hover:text-white"
                        >
                            Buka di Google Maps
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Kolom 3: Kontak & Media Sosial --}}
            <div>
                <h2 class="text-xs font-semibold tracking-wider text-terracotta-100 uppercase">
                    Kontak &amp; Media Sosial
                </h2>
                <ul class="mt-4 space-y-2.5 text-sm text-cream-200/90">
                    <li>
                        WhatsApp:
                        <a
                            href="{{ $waUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-medium text-cream-50 transition hover:text-terracotta-100"
                        >
                            {{ $business['whatsapp_display'] }}
                        </a>
                    </li>
                    <li>
                        Instagram:
                        <a
                            href="{{ $business['instagram_url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-medium text-cream-50 transition hover:text-terracotta-100"
                        >
                            {{ '@' . $business['instagram_handle'] }}
                        </a>
                    </li>
                    <li class="pt-1">
                        <a href="{{ route('reservation') }}" class="inline-flex items-center gap-1.5 font-medium text-terracotta-100 transition hover:text-white">
                            Halaman Reservasi
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col items-start justify-between gap-3 border-t border-coffee-800/80 pt-6 text-xs text-cream-200/70 sm:flex-row sm:items-center">
            <p>&copy; {{ date('Y') }} {{ $business['name'] }}. Seluruh hak cipta dilindungi.</p>
            <div class="flex flex-wrap gap-5">
                <a href="{{ route('home') }}" class="transition hover:text-cream-50">Beranda</a>
                <a href="{{ route('about') }}" class="transition hover:text-cream-50">Tentang Kami</a>
                <a href="{{ route('features') }}" class="transition hover:text-cream-50">Keunggulan</a>
                <a href="{{ route('menu') }}" class="transition hover:text-cream-50">Menu</a>
                <a href="{{ route('gallery') }}" class="transition hover:text-cream-50">Galeri</a>
                <a href="{{ route('reservation') }}" class="transition hover:text-cream-50">Reservasi</a>
                <a href="{{ route('location') }}" class="transition hover:text-cream-50">Lokasi</a>
            </div>
        </div>
    </div>
</footer>
