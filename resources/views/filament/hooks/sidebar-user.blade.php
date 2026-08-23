@php
    $user = auth()->user();
    $name = $user?->name ?: 'Bynnas Admin';
    $email = $user?->email ?: '';
    $initials = collect(preg_split('/\s+/', trim($name)))
        ->filter()
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

@if ($user)
    <div class="bynnas-sidebar-user">
        <span class="bynnas-sidebar-user__avatar">{{ $initials ?: 'BA' }}</span>
        <span class="bynnas-sidebar-user__meta">
            <strong>{{ $name }}</strong>
            <em>{{ $email }}</em>
        </span>
    </div>
@endif
