<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        @php
            $site = app(\App\Services\SiteContentService::class)->payload();
            $pageTitle = data_get($site, 'seo.title') ?: 'Bynnas — IT Solutions';
            $pageDescription = data_get($site, 'seo.description') ?: '';
            $manifestPath = public_path('build/manifest.json');
            $manifest = file_exists($manifestPath) ? json_decode(file_get_contents($manifestPath), true) : [];
            $entry = $manifest['resources/js/vrx/main.jsx']
                ?? collect($manifest)->first(fn ($item, $key) => str_ends_with((string) $key, 'resources/js/vrx/main.jsx')
                    || str_ends_with((string) ($item['src'] ?? ''), 'resources/js/vrx/main.jsx'));
        @endphp
        <title>{{ $pageTitle }}</title>
        {{-- Crisp HiDPI tab icon: SVG first for Chrome, then retina PNGs, ICO fallback --}}
        <link rel="icon" href="/favicon.ico?v=3" sizes="any">
        <link rel="icon" href="/favicon.svg?v=3" type="image/svg+xml">
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=3">
        <link rel="icon" type="image/png" sizes="64x64" href="/favicon-64x64.png?v=3">
        <link rel="icon" type="image/png" sizes="128x128" href="/favicon-128x128.png?v=3">
        <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=3">
        <link rel="manifest" href="/site.webmanifest">
        <meta name="theme-color" content="#020617">
        <meta property="og:site_name" content="Bynnas">
        <meta property="og:title" content="{{ $pageTitle }}">
        @if ($pageDescription)
            <meta name="description" content="{{ $pageDescription }}">
            <meta property="og:description" content="{{ $pageDescription }}">
        @endif
        <meta property="og:image" content="{{ url('/android-chrome-512x512.png') }}">
        <link rel="canonical" href="{{ url('/') }}">
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => 'Bynnas',
                'url' => url('/'),
                'logo' => url('/android-chrome-512x512.png'),
                'image' => url('/android-chrome-512x512.png'),
            ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
        </script>
        {{-- Start hero + logo before JS parses so LCP is not blocked by the React bundle --}}
        <link rel="preload" as="image" href="{{ asset('images/hero.jpg') }}?v=1" fetchpriority="high">
        <link rel="preload" as="image" href="{{ asset('images/bynnas-logo.png') }}?v=13" fetchpriority="high">
        <style>
            html, body, #root { margin: 0; min-height: 100%; background: #ffffff; color: #0f172a; font-family: 'Manrope', system-ui, sans-serif; }
            .boot { padding: 48px 24px; text-align: center; letter-spacing: .08em; font-weight: 700; font-family: 'Outfit', system-ui, sans-serif; }
            .boot img { display: block; width: 180px; height: auto; margin: 0 auto 14px; }
        </style>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
        <noscript>
            <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
        </noscript>
        @if ($entry)
            @foreach ($entry['css'] ?? [] as $css)
                <link rel="stylesheet" href="/build/{{ $css }}?v={{ filemtime(public_path('build/'.$css)) }}">
            @endforeach
            <link rel="modulepreload" href="/build/{{ $entry['file'] }}?v={{ filemtime(public_path('build/'.$entry['file'])) }}">
        @endif
    </head>
    <body>
        {{-- Boot stays outside #root so React never has to removeChild server HTML --}}
        <div id="boot" class="boot" aria-live="polite">
            <img src="{{ asset('images/bynnas-logo.png') }}?v=13" alt="Bynnas" width="64" height="64" style="width:64px;height:64px;margin:0 auto 14px" fetchpriority="high" decoding="async">
        </div>
        <div id="root"></div>
        <script>
            window.__BYNNAS_SITE__ = @json($site);
        </script>
        @if ($entry)
            <script type="module" src="/build/{{ $entry['file'] }}?v={{ filemtime(public_path('build/'.$entry['file'])) }}"></script>
        @else
            <p class="boot">Build missing. Run npm run build.</p>
        @endif
    </body>
</html>
