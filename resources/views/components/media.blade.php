@props(['src', 'alt' => '', 'eager' => false])
@php($url = \App\Support\Media::url($src))
@if (\App\Support\Media::isVideo($src))
    <video {{ $attributes }} src="{{ $url }}" autoplay muted loop playsinline preload="{{ $eager ? 'auto' : 'metadata' }}" aria-label="{{ $alt }}"></video>
@elseif ($url)
    <img {{ $attributes }} src="{{ $url }}" alt="{{ $alt }}" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async">
@endif
