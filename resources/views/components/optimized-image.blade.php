{{--
    Renders an image with an automatic WebP source and CLS-safe dimensions.

    Usage:
        <x-optimized-image src="images/products/foo.jpg" alt="Foo" />
        <x-optimized-image src="images/products/foo.jpg" alt="Foo" context="product-grid" />

    The component keeps the original file as the <img> fallback and points
    <source> at the WebP sibling when one exists on disk. When no WebP
    sibling is available it degrades to a plain <img>, so the markup is
    always valid.

    With `context` parameter, generates responsive srcset/sizes for
    better Core Web Vitals (LCP, CLS).
--}}
@props([
    'src',
    'alt' => '',
    'class' => null,
    'width' => null,
    'height' => null,
    'loading' => 'lazy',
    'decoding' => 'async',
    'fetchpriority' => null,
    'sizes' => null,
    'context' => null,
    'fallback' => false,
])

@php
    $webp = \App\Support\ImageUrl::webpVariant($src);
    $fallbackUrl = \App\Support\ImageUrl::fallback($src);
    [$intrinsicWidth, $intrinsicHeight] = \App\Support\ImageUrl::dimensions($src);
    $renderWidth = $width ?: $intrinsicWidth;
    $renderHeight = $height ?: $intrinsicHeight;

    // Generate responsive srcset/sizes when context is provided
    $srcset = $context ? \App\Support\ImageUrl::srcset($src) : '';
    $sizesAttr = $context ? \App\Support\ImageUrl::sizes($context) : ($sizes ?? '');
@endphp

<picture {{ $attributes }}>
    @if ($webp)
        <source type="image/webp" srcset="{{ $srcset ?: $webp }}"@if ($sizesAttr) sizes="{{ $sizesAttr }}"@endif>
    @endif
    <img src="{{ $fallbackUrl }}" alt="{{ $alt }}"
        @if ($renderWidth) width="{{ $renderWidth }}" @endif
        @if ($renderHeight) height="{{ $renderHeight }}" @endif
        @if ($class) class="{{ $class }}" @endif
        @if ($sizesAttr) sizes="{{ $sizesAttr }}" @endif
        @if ($srcset) srcset="{{ $srcset }}" @endif
        @if ($fallback) data-image-fallback @endif
        loading="{{ $loading }}" decoding="{{ $decoding }}"
        @if ($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif>
</picture>
