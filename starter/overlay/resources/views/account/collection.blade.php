@extends('layouts.account')

@section('title', 'My collection')

@section('content')
    <p class="kicker"><span class="rule"></span> Your private space</p>
    <h1 class="account-heading">The art <em>you keep.</em></h1>
    <p class="account-description">Welcome, {{ auth()->user()->name }}. Your account is ready.</p>
    <div class="account-empty">
        <div>
            <h2>Start with a work you love.</h2>
            <p>Explore the archive and try arranging your first exhibition. The editor currently saves drafts on this device; account-wide collections arrive in the next stage.</p>
            <a class="button primary" href="{{ route('home') }}#archive">Explore the archive <span aria-hidden="true">→</span></a>
        </div>
        <figure><img src="{{ asset('images/lilies.webp') }}" alt="Water Lilies by Claude Monet"><figcaption>Claude Monet · Water Lilies, 1906</figcaption></figure>
    </div>
@endsection
