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
            $entry = $manifest['resources/js/vrx/main.jsx'] ?? null;
        @endphp
        <title>{{ $pageTitle }}</title>
        <link rel="icon" href="{{ asset('images/bynnas-logo.png') }}" type="image/png">
        <link rel="apple-touch-icon" href="{{ asset('images/bynnas-logo.png') }}">
        @if ($pageDescription)
            <meta name="description" content="{{ $pageDescription }}">
        @endif
        <style>
            html, body, #root { margin: 0; min-height: 100%; background: #ffffff; color: #111827; font-family: 'DM Sans', system-ui, sans-serif; }
            .boot { padding: 48px 24px; text-align: center; letter-spacing: .1em; font-weight: 700; }
            .boot img { display: block; width: 56px; height: 56px; margin: 0 auto 14px; }
        </style>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
        @if ($entry)
            @foreach ($entry['css'] ?? [] as $css)
                <link rel="stylesheet" href="/build/{{ $css }}">
            @endforeach
        @endif
    </head>
    <body>
        <div id="root">
            <p class="boot">
                <img src="{{ asset('images/bynnas-logo.png') }}" alt="Bynnas" width="56" height="56">
                {{ data_get($site, 'brand.name', 'BYNNAS') }}
            </p>
        </div>
        <script>
            window.__BYNNAS_SITE__ = @json($site);
        </script>
        @if ($entry)
            <script type="module" src="/build/{{ $entry['file'] }}"></script>
        @else
            <p class="boot">Build missing. Run npm run build.</p>
        @endif
    </body>
</html>
