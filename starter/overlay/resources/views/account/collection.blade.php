@extends('layouts.account')

@section('title', 'My collection')

@section('content')
    <p class="kicker"><span class="rule"></span> Your private space</p>
    <h1 class="account-heading">The art <em>you keep.</em></h1>
    <p class="account-description">Welcome, {{ auth()->user()->name }}. Make today's discoveries your own.</p>

    <section class="dash-stats" aria-label="Your account overview">
        <article class="dash-stat">
            <span>Saved works</span>
            <strong id="dashboard-saved">—</strong>
            <small>On this browser</small>
        </article>
        <article class="dash-stat">
            <span>Exhibition draft</span>
            <strong id="dashboard-draft">—</strong>
            <small>On this browser</small>
        </article>
        <article class="dash-stat">
            <span>Member since</span>
            <strong class="dash-date">{{ auth()->user()->created_at?->format('M Y') ?? '—' }}</strong>
            <small>Curator account</small>
        </article>
    </section>
    <p id="dashboard-storage-note" class="dash-note">Saved works and drafts are stored on this device, not yet synced to your account.</p>

    <section class="dash-actions" aria-label="Continue curating">
        <article class="dash-action">
            <img src="{{ asset('images/lilies.webp') }}" alt="Water Lilies by Claude Monet">
            <div>
                <h2>Find a new favourite.</h2>
                <p>Explore artworks, artists and movements in the archive.</p>
                <a class="button primary" href="{{ route('home') }}#archive">Explore archive <span aria-hidden="true">→</span></a>
            </div>
        </article>
        <article class="dash-action">
            <img src="{{ asset('images/bedroom.webp') }}" alt="The Bedroom by Vincent van Gogh">
            <div>
                <h2>Make it yours.</h2>
                <p>Arrange works in your personal exhibition draft.</p>
                <a class="button primary" href="{{ route('home') }}#atelier">Open atelier <span aria-hidden="true">→</span></a>
            </div>
        </article>
    </section>

    <section class="dash-account" aria-labelledby="account-details">
        <h2 id="account-details">Your account</h2>
        <dl>
            <div><dt>Name</dt><dd>{{ auth()->user()->name }}</dd></div>
            <div><dt>Email address</dt><dd>{{ auth()->user()->email }}</dd></div>
            <div><dt>Role</dt><dd>Curator</dd></div>
        </dl>
    </section>
@endsection
