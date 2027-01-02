@extends('layouts.account')

@section('title', 'Administration')

@section('content')
    <p class="kicker"><span class="rule"></span> Administration</p>
    <h1 class="account-heading">The moderation <em>desk.</em></h1>
    <p class="account-description">Welcome, {{ auth()->user()->name }}. Review registered accounts and platform access.</p>

    <section class="dash-stats" aria-label="Account statistics">
        <article class="dash-stat"><span>Total accounts</span><strong>{{ number_format($totalUsers) }}</strong><small>Registered users</small></article>
        <article class="dash-stat"><span>Curators</span><strong>{{ number_format($curatorCount) }}</strong><small>Collection access</small></article>
        <article class="dash-stat"><span>Administrators</span><strong>{{ number_format($adminCount) }}</strong><small>Privileged access</small></article>
    </section>

    <section class="dash-account dash-directory" aria-labelledby="directory-heading">
        <div class="dash-section-head">
            <h2 id="directory-heading">Registered accounts</h2>
            <p>Newest first</p>
        </div>
        <div class="dash-users" role="list">
            @forelse ($users as $user)
                <article class="dash-user" role="listitem">
                    <div class="dash-user-name">
                        <span class="dash-user-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::substr($user->name, 0, 1) }}</span>
                        <div><strong>{{ $user->name }}</strong><p>{{ $user->email }}</p></div>
                    </div>
                    <span class="dash-role {{ $user->role === 'admin' ? 'dash-admin' : '' }}">{{ $user->role === 'admin' ? 'Administrator' : 'Curator' }}</span>
                    <time datetime="{{ $user->created_at?->toDateString() }}">{{ $user->created_at?->format('d M Y') ?? '—' }}</time>
                </article>
            @empty
                <p class="dash-note">No registered accounts.</p>
            @endforelse
        </div>
        @if ($users->hasPages())
            <nav class="dash-paging" aria-label="Account pages">
                @if ($users->previousPageUrl())<a href="{{ $users->previousPageUrl() }}">← Previous</a>@else<span>Previous</span>@endif
                <span>Page {{ $users->currentPage() }} of {{ $users->lastPage() }}</span>
                @if ($users->nextPageUrl())<a href="{{ $users->nextPageUrl() }}">Next →</a>@else<span>Next</span>@endif
            </nav>
        @endif
    </section>
    <p class="dash-note">This account directory is read-only. Exhibition moderation and user management are planned for a later increment.</p>
@endsection
