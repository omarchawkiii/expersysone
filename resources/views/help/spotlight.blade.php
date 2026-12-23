<x-layouts.site title="SpotLight TMS User Guides — Help Center" description="SpotLight TMS user guides: dashboard, playback control, scheduler, playlist builder, ingester, multiplex, library and KDM manager." accent="amber" :breadcrumbs="['Help Center' => route('help.index'), 'SpotLight TMS' => route('help.spotlight')]">
    <section class="section section-top">
        <div class="wrap">
            <a class="back" href="{{ route('help.index') }}">← Help Center</a>
            <header class="heading center"><p class="eyebrow rise">Help Center</p><h1 class="rise">SpotLight <em class="hl">TMS</em></h1></header>
            <input type="search" class="search" placeholder="Search a module…" aria-label="Search a module" data-filter>
            <ul class="grid cols-3">
                @foreach ($articles as $article)
                    <li class="card" data-glow data-reveal data-filter-item style="--d: {{ ($loop->index % 3) * 0.08 }}s">
                        <span class="chip"><x-glyph :name="$article->icon" /></span>
                        <h2>{{ $article->title }}</h2>
                        <p>{{ $article->summary }}</p>
                        <a class="more stretched" href="{{ route('help.show', $article) }}">Read guide <span aria-hidden="true">→</span></a>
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
