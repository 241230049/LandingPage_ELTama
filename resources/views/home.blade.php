@extends('layouts.app')

@section('content')
    {{-- 1. Hero Beranda --}}
    @include('sections.hero')

    {{-- 2. Cuplikan Menu Favorit --}}
    <section class="bg-cream-100/75 py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end" data-reveal>
                <x-section-heading
                    eyebrow="Menu Favorit"
                    title="Pilihan kopi dan minuman harian."
                    subtitle="Harga ramah dalam Rupiah, disiapkan segar setiap hari."
                />

                <x-button href="{{ route('menu') }}" variant="outline" size="sm" class="self-start sm:self-auto">
                    Lihat Semua Menu &rarr;
                </x-button>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4" data-reveal>
                @foreach ($menu as $item)
                    <x-menu-card :item="$item" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Navigasi ke Halaman Terpisah --}}
    <section class="bg-cream-50 py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div data-reveal>
                <x-section-heading
                    eyebrow="Jelajahi eL Tama"
                    title="Semua informasi dalam halaman terpisah."
                    subtitle="Pilih halaman berikut untuk mengenal suasana, keunggulan tempat, galeri, hingga lokasi kami."
                />
            </div>

            @php
                $exploreCards = [
                    [
                        'eyebrow' => '01 · Cerita Kami',
                        'title' => 'Tentang Kami',
                        'desc' => 'Mengenal eL Tama dan keseharian kedai kami di Jalan Raya, Sengkubang, Kec. Mempawah Hilir.',
                        'route' => 'about',
                        'cta' => 'Buka Tentang Kami',
                    ],
                    [
                        'eyebrow' => '02 · Fasilitas',
                        'title' => 'Keunggulan Tempat',
                        'desc' => 'Ruang duduk nyaman, Wi-Fi, stopkontak, serta ulasan pengunjung.',
                        'route' => 'features',
                        'cta' => 'Lihat Keunggulan',
                    ],
                    [
                        'eyebrow' => '03 · Suasana',
                        'title' => 'Galeri Foto',
                        'desc' => 'Intip bar seduh minimalis dan sudut duduk hangat sebelum berkunjung.',
                        'route' => 'gallery',
                        'cta' => 'Buka Galeri',
                    ],
                    [
                        'eyebrow' => '04 · Kunjungan',
                        'title' => 'Lokasi & Jam Buka',
                        'desc' => 'Peta Google Maps, alamat lengkap, dan jam operasional 09.00 - 23.00 WIB.',
                        'route' => 'location',
                        'cta' => 'Lihat Peta Lokasi',
                    ],
                ];
            @endphp

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-reveal>
                @foreach ($exploreCards as $card)
                    <a
                        href="{{ route($card['route']) }}"
                        class="group flex flex-col justify-between rounded-2xl border border-cream-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-terracotta-500/40 hover:shadow-md hover:shadow-coffee-950/6"
                    >
                        <div>
                            <p class="text-xs font-semibold tracking-wider text-terracotta-600 uppercase">
                                {{ $card['eyebrow'] }}
                            </p>
                            <h3 class="mt-2 text-lg font-bold text-coffee-950 transition group-hover:text-terracotta-600">
                                {{ $card['title'] }}
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-coffee-700">
                                {{ $card['desc'] }}
                            </p>
                        </div>

                        <span class="mt-6 inline-flex items-center gap-1.5 text-xs font-semibold text-coffee-900 transition group-hover:text-terracotta-600">
                            {{ $card['cta'] }}
                            <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">&rarr;</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Ajakan Reservasi Cepat --}}
    <section class="bg-cream-100/75 py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="bg-eltama-espresso flex flex-col items-start justify-between gap-6 rounded-3xl bg-coffee-950 p-8 text-cream-50 shadow-lg shadow-coffee-950/15 sm:flex-row sm:items-center sm:p-10" data-reveal>
                <div class="max-w-xl">
                    <p class="text-xs font-semibold tracking-widest text-terracotta-100 uppercase">
                        Reservasi Meja
                    </p>
                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-cream-50 sm:text-3xl">
                        {{ $reservation['title'] }}
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-cream-200/85">
                        Atur tanggal, jam kedatangan, dan jumlah orang secara otomatis melalui WhatsApp.
                    </p>
                </div>

                <x-button href="{{ route('reservation') }}" size="lg" class="shrink-0">
                    Reservasi Sekarang
                </x-button>
            </div>
        </div>
    </section>
@endsection
