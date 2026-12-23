@props(['title', 'description' => null, 'accent' => 'blue'])
@php
    $site = \App\Models\Setting::values();
    $logo = \App\Support\Media::url($site['logo'] ?? null);
    $products = [
        ['SpotLight TMS', '/spotlight-tms', 'amber', 'play', 'Theatre management'],
        ['Sentinel NOC', '/sentinel-noc', 'cyan', 'map', 'Network operations'],
        ['MediaCore CMS', '/mediacore-cms', 'violet', 'database', 'Content management'],
        ['Power Control PDU', '/power-control-pdu', 'green', 'power', 'Power management'],
    ];
    $links = [['About', 'about-expersysone'], ['Help Center', 'help-center'], ['Pricing', 'pricing'], ['Contact', 'contact-us']];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — ExpersysOne</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
        <meta property="og:description" content="{{ $description }}">
    @endif
    <meta property="og:title" content="{{ $title }} — ExpersysOne">
    <meta property="og:type" content="website">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#04060f">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Crect width='24' height='24' rx='6' fill='%23060a18'/%3E%3Cpath d='M9 7l8 5-8 5z' fill='%231e9bf0'/%3E%3C/svg%3E">
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="accent-{{ $accent }}">
    <a href="#main" class="skip">Skip to content</a>
    <div class="progress" aria-hidden="true"></div>
    <div class="ambient" aria-hidden="true"><span></span><span></span></div>

    <header class="nav" data-nav>
        <div class="wrap nav-inner">
            <a href="{{ route('home') }}" class="logo" aria-label="ExpersysOne — home">
                @if ($logo)<img src="{{ $logo }}" alt="ExpersysOne" width="230" height="30">@else ExpersysOne @endif
            </a>
            <button class="burger" type="button" aria-expanded="false" aria-controls="menu" aria-label="Menu" data-burger><i></i><i></i></button>
            <nav id="menu" class="menu" aria-label="Main">
                <a href="{{ route('home') }}" class="menu-link" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a>
                @foreach ($links as [$label, $slug])
                    {{-- The Products dropdown sits just before Contact. --}}
                    @if ($slug === 'contact-us')
                    <div class="drop">
                        <button type="button" class="drop-btn" aria-expanded="false">Products <span aria-hidden="true">▾</span></button>
                        <div class="drop-panel">
                            @foreach ($products as [$name, $url, $color, $icon, $hint])
                                <a href="{{ url($url) }}" class="accent-{{ $color }}" @if (request()->is(ltrim($url, '/'))) aria-current="page" @endif>
                                    <span class="chip"><x-glyph :name="$icon" /></span>
                                    <span><strong>{{ $name }}</strong><small>{{ $hint }}</small></span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    <a href="{{ url($slug) }}" class="menu-link" @if (request()->is($slug, $slug.'/*')) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
                <a href="{{ url('contact-us') }}" class="btn btn-sm">Inquire now</a>
            </nav>
        </div>
    </header>

    <main id="main">{{ $slot }}</main>

    <footer class="footer">
        <div class="wrap">
            <p class="footer-big" data-reveal>{{ $site['tagline'] ?? '' }}</p>
            <div class="footer-grid">
                <div>
                    @if ($logo)<img src="{{ $logo }}" alt="ExpersysOne" width="230" height="30" loading="lazy">@endif
                    <p>{{ $site['about'] ?? '' }}</p>
                </div>
                <div>
                    <h2>Products</h2>
                    @foreach ($products as [$name, $url])
                        <a href="{{ url($url) }}">{{ $name }}</a>
                    @endforeach
                </div>
                <div>
                    <h2>Company</h2>
                    @foreach ($links as [$label, $slug])
                        <a href="{{ url($slug) }}">{{ $label }}</a>
                    @endforeach
                </div>
                <div>
                    <h2>Contact Info</h2>
                    <p>{{ $site['address'] ?? '' }}</p>
                    <a href="mailto:{{ $site['email'] ?? '' }}">{{ $site['email'] ?? '' }}</a>
                    <a href="tel:{{ preg_replace('/[^+\d]/', '', $site['phone'] ?? '') }}">{{ $site['phone'] ?? '' }}</a>
                </div>
            </div>
            <p class="copy">© {{ date('Y') }} ExpersysOne. All rights reserved.</p>
        </div>
    </footer>

    <dialog class="lightbox" data-lightbox aria-label="Image preview">
        <form method="dialog"><button aria-label="Close">✕</button></form>
        <img src="" alt="">
    </dialog>
</body>
</html>
