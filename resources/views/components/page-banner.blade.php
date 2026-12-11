@props([
    'eyebrow',
    'title',
    'subtitle' => null,
    'current',
])

<section class="bg-eltama-espresso border-b border-coffee-800 bg-coffee-950 text-cream-50">
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-cream-200/75" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="transition hover:text-cream-50">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="font-semibold text-terracotta-100">{{ $current }}</span>
        </nav>

        <div class="mt-5 max-w-2xl animate-fade-up">
            <p class="text-xs font-semibold tracking-widest text-terracotta-100 uppercase">
                {{ $eyebrow }}
            </p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-cream-50 sm:text-4xl lg:text-5xl">
                {{ $title }}
            </h1>
            @if ($subtitle)
                <p class="mt-3 text-base leading-relaxed text-cream-200/85">
                    {{ $subtitle }}
                </p>
            @endif
        </div>
    </div>
</section>
