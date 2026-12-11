@props([
    'href' => null,
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 rounded-xl font-semibold transition duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracotta-500 cursor-pointer';

    $variantClasses = match ($variant) {
        'secondary' => 'bg-coffee-900 text-cream-50 hover:bg-coffee-800 active:bg-coffee-950 shadow-sm',
        'outline' => 'border border-coffee-700/35 bg-transparent text-coffee-900 hover:border-coffee-800 hover:bg-cream-100',
        'outline-light' => 'border border-cream-200/40 bg-transparent text-cream-50 hover:bg-cream-50/10',
        'whatsapp' => 'bg-[#1F8A4C] text-white hover:bg-[#19743F] shadow-sm',
        default => 'bg-terracotta-500 text-cream-50 hover:bg-terracotta-600 active:bg-terracotta-700 shadow-sm',
    };

    $sizeClasses = match ($size) {
        'sm' => 'px-4 py-2 text-sm',
        'lg' => 'px-6 py-3.5 text-base',
        default => 'px-5 py-2.5 text-sm',
    };

    $classes = trim("$baseClasses $variantClasses $sizeClasses");
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
