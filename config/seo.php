<?php

return [
    // Set SEO_NOINDEX=true on a test or staging copy so search engines ignore it.
    'noindex' => (bool) env('SEO_NOINDEX', false),

    // Addresses of the former WordPress site that moved, and where they live now.
    'redirects' => [
        '/contact' => '/contact-us',
        '/pricing-plans' => '/pricing',
        '/about-us__' => '/about-expersysone',
        '/about' => '/about-expersysone',
        '/home' => '/',
        '/landing' => '/',
        '/app-landing-home' => '/',
        '/help-center-old' => '/help-center',
        '/wp-sitemap.xml' => '/sitemap.xml',
        '/sitemap_index.xml' => '/sitemap.xml',
    ],
];
