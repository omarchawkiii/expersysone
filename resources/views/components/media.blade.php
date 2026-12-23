@props(['src', 'alt' => '', 'eager' => false])
@php($url = \App\Support\Media::url($src))
@php($size = \App\Support\Media::dimensions($url))
@php($attributes = $size ? $attributes->merge(['width' => $size[0], 'height' => $size[1]]) : $attributes)
@php($attributes = $eager ? $attributes->merge(['fetchpriority' => 'high']) : $attributes)
@if (\App\Support\Media::isVideo($src))
    <video {{ $attributes }} src="{{ $url }}" autoplay muted loop playsinline preload="{{ $eager ? 'auto' : 'metadata' }}" aria-label="{{ $alt }}"></video>
@elseif ($light = \App\Support\Media::lightVariant($src))
    <img {{ $attributes->class('only-dark') }} src="{{ $url }}" alt="{{ $alt }}" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async">
    <img {{ $attributes->class('only-light') }} src="{{ $light }}" alt="{{ $alt }}" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async">
@elseif ($url)
    <img {{ $attributes }} src="{{ $url }}" alt="{{ $alt }}" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async">
@endif
