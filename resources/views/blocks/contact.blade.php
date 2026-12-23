@php($site = \App\Models\Setting::values())
<section @class(['section', 'section-top' => $first])>
    <div class="wrap">
        <x-heading :data="$data" :first="$first" />
        <div class="contact">
            <div data-reveal>
                <h3 class="eyebrow">Get In Touch With Us</h3>
                <ul class="infos">
                    <li><span class="chip"><x-glyph name="clock" /></span><div><strong>Working Hours</strong><p>{{ $site['hours_week'] ?? '' }}<br>{{ $site['hours_weekend'] ?? '' }}</p></div></li>
                    <li><span class="chip"><x-glyph name="mail" /></span><div><strong>Email</strong><p><a href="mailto:{{ $site['email'] ?? '' }}">{{ $site['email'] ?? '' }}</a></p></div></li>
                    <li><span class="chip"><x-glyph name="pin" /></span><div><strong>Address</strong><p>{{ $site['address'] ?? '' }}</p></div></li>
                    <li><span class="chip"><x-glyph name="phone" /></span><div><strong>Contact Phone</strong><p><a href="tel:{{ preg_replace('/[^+\d]/', '', $site['phone'] ?? '') }}">{{ $site['phone'] ?? '' }}</a></p></div></li>
                </ul>
            </div>
            <div data-reveal style="--d: .1s"><x-contact-form /></div>
        </div>
        @if (($data['show_map'] ?? false) && filled($site['map_url'] ?? null))
            <iframe class="map" src="{{ $site['map_url'] }}" title="ExpersysOne office location" loading="lazy" referrerpolicy="no-referrer-when-downgrade" data-reveal></iframe>
        @endif
    </div>
</section>
