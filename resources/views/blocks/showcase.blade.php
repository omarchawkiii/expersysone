<section class="section" id="ecosystem">
    <div class="wrap">
        <x-heading :data="$data" />
        <div class="showcase" data-tabs data-reveal>
            <div class="tabs" role="tablist" aria-label="Products">
                @foreach ($data['products'] ?? [] as $product)
                    <button type="button" role="tab" id="tab-{{ $loop->index }}" aria-controls="panel-{{ $loop->index }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" class="tab accent-{{ $product['accent'] ?? 'blue' }}">{{ $product['name'] }}</button>
                @endforeach
            </div>
            @foreach ($data['products'] ?? [] as $product)
                <div role="tabpanel" id="panel-{{ $loop->index }}" aria-labelledby="tab-{{ $loop->index }}" class="panel accent-{{ $product['accent'] ?? 'blue' }}" @if (! $loop->first) hidden @endif>
                    <div class="panel-copy">
                        <h3>{{ $product['name'] }}</h3>
                        <p>{{ $product['text'] ?? '' }}</p>
                        <div class="slide-list">
                            @foreach ($product['slides'] ?? [] as $slide)
                                <button type="button" class="slide-btn" data-slide="{{ $loop->index }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $slide['label'] }}<i></i></button>
                            @endforeach
                        </div>
                        @if (filled($product['url'] ?? null))<a class="more" href="{{ $product['url'] }}">Discover {{ $product['name'] }} <span aria-hidden="true">→</span></a>@endif
                    </div>
                    <div class="screen">
                        <div class="screen-bar" aria-hidden="true"><i></i><i></i><i></i></div>
                        <div class="slides">
                            @foreach ($product['slides'] ?? [] as $slide)
                                <figure @class(['slide', 'on' => $loop->first])><x-media :src="$slide['media'] ?? null" :alt="$product['name'].' — '.$slide['label']" data-zoom /></figure>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
