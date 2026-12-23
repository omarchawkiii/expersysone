<section class="section section-tight">
    <div class="wrap">
        @if (filled($data['title'] ?? null))<p class="eyebrow center" data-reveal>{{ $data['title'] }}</p>@endif
    </div>
    <div class="marquee">
        <div class="marquee-track">
            @foreach ([false, true] as $copy)
                <ul @if ($copy) aria-hidden="true" @endif>
                    @foreach (array_merge($data['logos'] ?? [], $data['logos'] ?? []) as $logo)
                        <li><img src="{{ \App\Support\Media::url($logo['image'] ?? null) }}" alt="{{ $copy ? '' : ($logo['name'] ?? '') }}" loading="lazy"></li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    </div>
</section>
