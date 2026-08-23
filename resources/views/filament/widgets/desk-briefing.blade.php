<x-filament-widgets::widget>
<div class="bynnas-home">
    <section class="bynnas-home__welcome">
        <div class="bynnas-home__welcome-copy">
            <h2>{{ $greeting }}, {{ $name }}! <span aria-hidden="true">👋</span></h2>
            <p>Here's what's happening with your website today.</p>
        </div>
        <div class="bynnas-home__welcome-art" aria-hidden="true">
            <svg viewBox="0 0 280 180" fill="none">
                <ellipse cx="210" cy="158" rx="52" ry="10" fill="#c4b5fd" opacity=".35"/>
                <rect x="168" y="92" width="18" height="62" rx="4" fill="#34d399"/>
                <rect x="164" y="80" width="26" height="18" rx="8" fill="#22c55e"/>
                <circle cx="186" cy="72" r="16" fill="#4ade80"/>
                <circle cx="158" cy="78" r="12" fill="#86efac"/>
                <rect x="28" y="78" width="148" height="88" rx="10" fill="#1e293b"/>
                <rect x="36" y="86" width="132" height="64" rx="6" fill="#eef2ff"/>
                <rect x="48" y="118" width="18" height="22" rx="2" fill="#a78bfa"/>
                <rect x="72" y="108" width="18" height="32" rx="2" fill="#60a5fa"/>
                <rect x="96" y="98" width="18" height="42" rx="2" fill="#34d399"/>
                <path d="M128 128c8-16 16-28 28-36" stroke="#818cf8" stroke-width="3" stroke-linecap="round"/>
                <circle cx="156" cy="92" r="4" fill="#6366f1"/>
                <rect x="54" y="158" width="96" height="8" rx="2" fill="#0f172a"/>
                <rect x="86" y="166" width="32" height="6" rx="2" fill="#cbd5e1"/>
            </svg>
        </div>
    </section>

    <div class="bynnas-home__stats">
        @foreach ($stats as $stat)
            <a class="bynnas-stat bynnas-stat--{{ $stat['tone'] }}" href="{{ $stat['url'] }}">
                <div class="bynnas-stat__top">
                    <span class="bynnas-stat__icon">
                        @if ($stat['tone'] === 'purple')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                        @elseif ($stat['tone'] === 'green')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                        @elseif ($stat['tone'] === 'blue')
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        @else
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        @endif
                    </span>
                    <svg class="bynnas-stat__spark" viewBox="0 0 {{ $stat['spark']['width'] }} {{ $stat['spark']['height'] }}" preserveAspectRatio="none">
                        <polyline fill="none" stroke="{{ $stat['spark']['color'] }}" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" points="{{ $stat['spark']['points'] }}"></polyline>
                    </svg>
                </div>
                <span class="bynnas-stat__label">{{ $stat['label'] }}</span>
                <strong class="bynnas-stat__value">{{ $stat['value'] }}</strong>
                <span class="bynnas-stat__meta">Published</span>
            </a>
        @endforeach
    </div>

    <div class="bynnas-home__mid">
        <section class="bynnas-card bynnas-home__chart">
            <header class="bynnas-card__head">
                <h3>Overview</h3>
                <span class="bynnas-card__select">This Month</span>
            </header>
            <div class="bynnas-chart">
                <svg viewBox="0 0 {{ $chart['width'] }} {{ $chart['height'] }}" preserveAspectRatio="none">
                    @for ($i = 1; $i <= 3; $i++)
                        <line x1="0" y1="{{ $chart['height'] * $i / 4 }}" x2="{{ $chart['width'] }}" y2="{{ $chart['height'] * $i / 4 }}" stroke="#eef2f7" stroke-width="1.5"></line>
                    @endfor
                    <path d="{{ $chart['paths']['products'] }}" fill="none" stroke="#7c5cfc" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="{{ $chart['paths']['services'] }}" fill="none" stroke="#22c55e" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="{{ $chart['paths']['articles'] }}" fill="none" stroke="#3b82f6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <div class="bynnas-chart__labels">
                    @foreach ($chart['labels'] as $label)
                        <span>{{ $label }}</span>
                    @endforeach
                </div>
                <ul class="bynnas-chart__legend">
                    <li><i class="is-purple"></i> Products</li>
                    <li><i class="is-green"></i> Services</li>
                    <li><i class="is-blue"></i> Articles</li>
                </ul>
            </div>
        </section>

        <section class="bynnas-card bynnas-home__activity">
            <header class="bynnas-card__head">
                <h3>Recent Activity</h3>
            </header>
            <ul class="bynnas-activity">
                @forelse ($activity as $item)
                    <li>
                        <a href="{{ $item['url'] }}">
                            <span class="bynnas-activity__dot bynnas-activity__dot--{{ $item['tone'] }}">
                                @if ($item['tone'] === 'purple')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                                @elseif ($item['tone'] === 'green')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                                @elseif ($item['tone'] === 'blue')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                @else
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                @endif
                            </span>
                            <span>
                                <strong>{{ $item['title'] }}</strong>
                                <em>{{ $item['detail'] }}</em>
                            </span>
                            <time>{{ $item['when'] }}</time>
                        </a>
                    </li>
                @empty
                    <li class="bynnas-empty">No recent changes yet.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <div class="bynnas-home__bottom">
        <section class="bynnas-card bynnas-home__table">
            <header class="bynnas-card__head">
                <h3>Top Content</h3>
            </header>
            <div class="bynnas-table-wrap">
                <table class="bynnas-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topContent as $row)
                            <tr>
                                <td><a href="{{ $row['url'] }}">{{ $row['title'] }}</a></td>
                                <td>{{ $row['type'] }}</td>
                                <td>
                                    @if ($row['published'])
                                        <span class="bynnas-pill bynnas-pill--live">Published</span>
                                    @else
                                        <span class="bynnas-pill">Draft</span>
                                    @endif
                                </td>
                                <td>{{ $row['date']?->format('M j, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="bynnas-empty">No content yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bynnas-card bynnas-home__actions">
            <header class="bynnas-card__head">
                <h3>Quick Actions</h3>
            </header>
            <div class="bynnas-quick">
                @foreach ($actions as $action)
                    <a class="bynnas-quick__btn bynnas-quick__btn--{{ $action['tone'] }}" href="{{ $action['url'] }}">
                        <span>
                            @if ($action['icon'] === 'cube')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                            @elseif ($action['icon'] === 'wrench')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                            @elseif ($action['icon'] === 'article')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            @endif
                        </span>
                        {{ $action['label'] }}
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</div>
</x-filament-widgets::widget>
