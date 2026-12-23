<section class="section">
    <div class="wrap">
        <div class="cta" data-reveal>
            <x-title :text="$data['title'] ?? ''" />
            @if (filled($data['text'] ?? null))<p class="lead">{{ $data['text'] }}</p>@endif
            @if (filled($data['button_label'] ?? null))<a class="btn" data-magnetic href="{{ $data['button_url'] ?? '#' }}">{{ $data['button_label'] }} <span aria-hidden="true">→</span></a>@endif
        </div>
    </div>
</section>
