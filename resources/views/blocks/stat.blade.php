<section class="section">
    <div class="wrap stat">
        <div class="gauge" data-reveal style="--value: {{ (float) ($data['value'] ?? 0) }}">
            <svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="52"/><circle cx="60" cy="60" r="52" pathLength="100"/></svg>
            <p><span data-count="{{ $data['value'] ?? 0 }}">{{ $data['value'] ?? 0 }}</span>{{ $data['suffix'] ?? '' }}</p>
        </div>
        <div data-reveal style="--d: .1s">
            @if (filled($data['eyebrow'] ?? null))<p class="eyebrow">{{ $data['eyebrow'] }}</p>@endif
            <x-title :text="$data['title'] ?? ''" />
            @if (filled($data['highlight'] ?? null))<p class="highlight">{{ $data['highlight'] }}</p>@endif
            @if (filled($data['text'] ?? null))<p class="lead">{!! nl2br(e($data['text'])) !!}</p>@endif
        </div>
    </div>
</section>
