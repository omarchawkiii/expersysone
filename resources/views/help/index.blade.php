<x-layouts.site title="Help Center" seo-title="Help Center — Guides and Support | ExpersysOne" description="Help Center for ExpersysOne cinema software: user guides for SpotLight TMS, plus a contact form for sales and technical support." :breadcrumbs="['Help Center' => route('help.index')]">
    <section class="section section-top">
        <div class="wrap">
            <header class="heading center"><p class="eyebrow rise">Support</p><h1 class="rise">Help <em class="hl">Center</em></h1></header>
            <ul class="grid cols-4">
                <li class="card accent-amber" data-glow data-reveal>
                    <span class="chip"><x-glyph name="play" /></span><h2>SpotLight TMS</h2><p>Guides for every module.</p>
                    <a class="more stretched" href="{{ route('help.spotlight') }}">Browse articles <span aria-hidden="true">→</span></a>
                </li>
                @foreach ([['Power Control PDU', 'power', 'green'], ['Sentinel NOC', 'map', 'cyan'], ['MediaCore CMS', 'database', 'violet']] as [$name, $icon, $color])
                    <li class="card soon accent-{{ $color }}" data-reveal style="--d: {{ $loop->iteration * 0.08 }}s">
                        <span class="chip"><x-glyph :name="$icon" /></span><h2>{{ $name }}</h2><p>Articles coming soon.</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
    <section class="section">
        <div class="wrap narrow">
            <header class="heading center" data-reveal><h2>Do You Have Any <em class="hl">Question?</em></h2></header>
            <x-contact-form />
        </div>
    </section>
</x-layouts.site>
