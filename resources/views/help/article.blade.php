@php($content = $article->rendered())
<x-layouts.site :title="'SpotLight TMS '.$article->title.' — Help Center'" :description="$article->summary ? 'SpotLight TMS '.$article->title.' guide. '.$article->summary : null" accent="amber"
    :breadcrumbs="['Help Center' => route('help.index'), 'SpotLight TMS' => route('help.spotlight'), $article->title => route('help.show', $article)]"
    :article="['headline' => $article->title, 'description' => $article->summary, 'datePublished' => $article->created_at?->toAtomString(), 'dateModified' => $article->updated_at?->toAtomString()]">
    <div class="wrap doc">
        <aside class="doc-nav">
            <a class="back" href="{{ route('help.spotlight') }}">← SpotLight TMS</a>
            <nav aria-label="Modules">
                @foreach ($articles as $other)
                    <a href="{{ route('help.show', $other) }}" @if ($other->slug === $article->slug) aria-current="page" @endif>{{ $other->title }}</a>
                @endforeach
            </nav>
        </aside>
        <article class="prose">
            <p class="eyebrow">SpotLight TMS guide</p>
            <h1>{{ $article->title }}</h1>
            {!! $content['html'] !!}
            <p class="support">If you have any questions please <a href="{{ url('contact-us') }}">contact our support team</a>.</p>
        </article>
        @if (count($content['toc']) > 1)
            <aside class="toc" aria-label="On this page">
                <p class="eyebrow">On this page</p>
                @foreach ($content['toc'] as $entry)
                    <a href="#{{ $entry['id'] }}" class="level-{{ $entry['level'] }}">{{ $entry['label'] }}</a>
                @endforeach
            </aside>
        @endif
    </div>
</x-layouts.site>
