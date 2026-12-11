@php
    $metaTitle = $pageTitle ?? $seo['title'];
    $metaDescription = $pageDescription ?? $seo['description'];
    $floatingWaText = rawurlencode('Halo eL Tama, saya ingin melakukan reservasi tempat.');
    $floatingWaUrl = "https://wa.me/{$business['whatsapp_number']}?text={$floatingWaText}";
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph / Media Sosial --}}
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $business['name'] }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ url($seo['og_image']) }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ url($seo['og_image']) }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-cream-50 text-coffee-950 selection:bg-terracotta-500 selection:text-cream-50">
    {{-- Header wajib dipisah dan dipanggil dengan @include --}}
    @include('partials.header')

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer wajib dipisah dan dipanggil dengan @include --}}
    @include('partials.footer')

    {{-- Tombol WhatsApp Melayang --}}
    <a
        href="{{ $floatingWaUrl }}"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Hubungi eL Tama via WhatsApp"
        class="fixed right-5 bottom-5 z-50 inline-flex items-center gap-2.5 rounded-full bg-[#1F8A4C] px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-coffee-950/20 transition duration-200 hover:-translate-y-0.5 hover:bg-[#19743F] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1F8A4C]"
    >
        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2Zm5.76 14.07c-.24.68-1.4 1.3-1.94 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.38-.14-.2-1.18-1.57-1.18-3 0-1.42.75-2.12 1.01-2.41.27-.29.58-.36.78-.36h.56c.18 0 .42-.07.66.5.24.58.82 2 .89 2.15.07.14.12.31.02.51-.1.2-.14.31-.29.48-.14.17-.31.38-.44.51-.14.14-.3.3-.13.59.17.29.76 1.26 1.64 2.04 1.13 1 2.08 1.31 2.38 1.46.29.14.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.66-.14.27.1 1.71.81 2 .95.29.15.49.22.56.34.07.12.07.7-.17 1.38Z" />
        </svg>
        <span class="hidden sm:inline">Chat WhatsApp</span>
    </a>
</body>
</html>
