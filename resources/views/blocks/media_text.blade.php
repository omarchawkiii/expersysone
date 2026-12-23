<section class="section">
    <div @class(['wrap', 'split', 'reverse' => $data['reverse'] ?? false])>
        @if (filled($data['media'] ?? null))
            <div class="art" data-reveal>
                <div @class([\App\Support\Media::isIllustration($data['media']) ? 'art-holo' : 'art-frame']) data-tilt><x-media :src="$data['media']" :alt="str_replace('*', '', $data['title'] ?? '')" /></div>
            </div>
        @endif
        <div data-reveal style="--d: .1s">
            <x-title :text="$data['title'] ?? ''" />
            @if (filled($data['text'] ?? null))<p class="lead">{!! nl2br(e($data['text'])) !!}</p>@endif
            @if (! empty($data['items']))
                <ul class="checks">
                    @foreach ($data['items'] as $item)
                        <li data-reveal style="--d: {{ $loop->index * 0.07 }}s"><x-glyph name="check" />{{ $item['text'] }}</li>
                    @endforeach
                </ul>
            @endif
            @if (filled($data['button_label'] ?? null))<a class="btn" data-magnetic href="{{ $data['button_url'] ?? '#' }}">{{ $data['button_label'] }} <span aria-hidden="true">→</span></a>@endif
        </div>
    </div>
</section>
