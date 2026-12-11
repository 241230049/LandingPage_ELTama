@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'align' => 'left',
])

@php
    $alignClasses = $align === 'center' ? 'mx-auto text-center' : 'text-left';
@endphp

<div {{ $attributes->merge(['class' => "max-w-2xl $alignClasses"]) }}>
    @if ($eyebrow)
        <p class="text-xs font-semibold tracking-widest text-terracotta-600 uppercase">
            {{ $eyebrow }}
        </p>
    @endif

    <h2 class="mt-2 text-2xl font-bold tracking-tight text-coffee-950 sm:text-3xl">
        {{ $title }}
    </h2>

    @if ($subtitle)
        <p class="mt-3 text-base leading-relaxed text-coffee-700">
            {{ $subtitle }}
        </p>
    @endif
</div>
