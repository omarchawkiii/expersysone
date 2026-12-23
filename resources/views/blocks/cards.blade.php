<section class="section" @if (filled($data['anchor'] ?? null)) id="{{ $data['anchor'] }}" @endif>
    <div class="wrap">
        <x-heading :data="$data" :first="$first" />
        <ul class="grid cols-{{ $data['columns'] ?? 3 }}">
            @foreach ($data['items'] ?? [] as $item)
                <li class="card" data-glow data-reveal style="--d: {{ ($loop->index % (int) ($data['columns'] ?? 3)) * 0.08 }}s">
                    <span class="chip"><x-glyph :name="$item['icon'] ?? 'layers'" /></span>
                    <h3>{{ $item['title'] }}</h3>
                    @if (filled($item['text'] ?? null))<p>{{ $item['text'] }}</p>@endif
                    @if (filled($item['url'] ?? null))<a class="more stretched" href="{{ $item['url'] }}">Read more <span aria-hidden="true">→</span></a>@endif
                </li>
            @endforeach
        </ul>
    </div>
</section>
