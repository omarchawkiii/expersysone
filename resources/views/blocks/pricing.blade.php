<section class="section section-top">
    <div class="wrap">
        <x-heading :data="$data" :first="$first" />
        <div class="grid cols-3">
            @foreach ($data['plans'] ?? [] as $plan)
                <article class="card plan accent-{{ $plan['accent'] ?? 'blue' }}" data-glow data-reveal style="--d: {{ $loop->index * 0.1 }}s">
                    <h2>{{ $plan['name'] }}</h2>
                    <p>{{ $plan['description'] ?? '' }}</p>
                    <p class="eyebrow">Includes</p>
                    <ul class="checks">
                        @foreach ($plan['features'] ?? [] as $feature)
                            <li><x-glyph name="check" />{{ $feature['text'] }}</li>
                        @endforeach
                    </ul>
                    @if (filled($plan['highlights'] ?? null))
                        <p class="tags">@foreach (explode('|', $plan['highlights']) as $tag)<span>{{ trim($tag) }}</span>@endforeach</p>
                    @endif
                    <a class="btn" href="{{ $plan['button_url'] ?? '/contact-us' }}">{{ $plan['button_label'] ?? 'Inquire now' }}</a>
                </article>
            @endforeach
        </div>
    </div>
</section>
