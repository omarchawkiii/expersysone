<section class="hero">
    <canvas class="beam" data-beam aria-hidden="true"></canvas>
    <div class="floor" aria-hidden="true"></div>
    <div class="wrap hero-inner">
        <div class="hero-copy">
            @if (filled($data['eyebrow'] ?? null))<p class="eyebrow rise">{{ $data['eyebrow'] }}</p>@endif
            <x-title as="h1" class="rise" style="--d: .08s" :text="$data['title'] ?? ''" />
            @if (filled($data['text'] ?? null))<p class="lead rise" style="--d: .18s">{!! nl2br(e($data['text'])) !!}</p>@endif
            <div class="actions rise" style="--d: .28s">
                @if (filled($data['primary_label'] ?? null))
                    <a class="btn" data-magnetic href="{{ $data['primary_url'] ?? '#' }}">{{ $data['primary_label'] }} <span aria-hidden="true">→</span></a>
                @endif
                @if (filled($data['secondary_label'] ?? null))
                    <a class="btn btn-ghost" data-magnetic href="{{ $data['secondary_url'] ?? '#' }}">{{ $data['secondary_label'] }}</a>
                @endif
            </div>
        </div>
        @if (filled($data['media'] ?? null))
            @if (\App\Support\Media::isIllustration($data['media']))
                <div class="hero-art rise" style="--d: .35s">
                    <x-media :src="$data['media']" :alt="str_replace('*', '', $data['title'] ?? '')" eager />
                </div>
            @else
            <div class="hero-screen rise" style="--d: .35s">
                <div class="screen" data-tilt>
                    <div class="screen-bar" aria-hidden="true"><i></i><i></i><i></i></div>
                    <x-media :src="$data['media']" :alt="str_replace('*', '', $data['title'] ?? '')" eager />
                </div>
            </div>
            @endif
        @endif
    </div>
</section>
