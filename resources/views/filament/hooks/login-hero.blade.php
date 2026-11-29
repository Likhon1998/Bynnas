@if (request()->routeIs('filament.admin.auth.login'))
    <aside class="bynnas-login-hero">
        <div class="bynnas-login-hero__glow" aria-hidden="true"></div>
        <div class="bynnas-login-hero__grid" aria-hidden="true"></div>
        <div class="bynnas-login-hero__inner">
            <img class="bynnas-login-hero__mark" src="{{ asset('images/bynnas-logo.png') }}?v=12" alt="Bynnas" width="72" height="72">
            <p class="bynnas-login-hero__brand">Bynnas</p>
            <h1>A calm desk for the live site.</h1>
            <p>Sign in to edit products, articles, and the words visitors see.</p>
            <ul>
                <li>Website copy</li>
                <li>Products &amp; services</li>
                <li>Blog &amp; reviews</li>
            </ul>
        </div>
    </aside>
@endif
