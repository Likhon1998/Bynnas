@php
    $unpublished = \App\Models\Product::query()->where('is_published', false)->count()
        + \App\Models\Service::query()->where('is_published', false)->count()
        + \App\Models\BlogPost::query()->where('is_published', false)->count()
        + \App\Models\Testimonial::query()->where('is_published', false)->count();
    $alerts = max($unpublished, 0);
@endphp

<div class="bynnas-topbar-tools">
    <a class="bynnas-live-btn" href="{{ url('/') }}" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
            <polyline points="15 3 21 3 21 9"/>
            <line x1="10" y1="14" x2="21" y2="3"/>
        </svg>
        Live site
    </a>

    <button type="button" class="bynnas-bell" title="{{ $alerts }} unpublished {{ \Illuminate\Support\Str::plural('item', $alerts) }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
        @if ($alerts > 0)
            <span>{{ $alerts > 9 ? '9+' : $alerts }}</span>
        @endif
    </button>
</div>
