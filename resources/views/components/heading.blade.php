@props(['data', 'first' => false, 'center' => true])
@if (filled($data['title'] ?? null) || filled($data['intro'] ?? null))
    <header @class(['heading', 'center' => $center]) data-reveal>
        @if (filled($data['eyebrow'] ?? null))<p class="eyebrow">{{ $data['eyebrow'] }}</p>@endif
        @if (filled($data['title'] ?? null))<x-title :as="$first ? 'h1' : 'h2'" :text="$data['title']" />@endif
        @if (filled($data['intro'] ?? null))<p class="lead">{{ $data['intro'] }}</p>@endif
    </header>
@endif
