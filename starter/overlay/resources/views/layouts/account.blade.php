<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') — AUREA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="account-page" data-account-scope="user-{{ auth()->id() }}">
<header class="site-header">
    <div class="shell header-inner">
        <a class="wordmark" href="{{ route('home') }}" aria-label="AUREA home">AUREA<span>.</span></a>
        <nav aria-label="Main navigation">
            <a href="{{ route('home') }}#archive">The archive</a>
            <a href="{{ route('home') }}#atelier">The atelier</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="collection-button" type="submit">Sign out <span aria-hidden="true">→</span></button>
        </form>
    </div>
</header>
<main class="shell account-shell">
    @if (session('status'))
        <p class="account-status" role="status">{{ session('status') }}</p>
    @endif
    <div class="account-layout">
        <aside class="account-sidebar">
            <div class="account-profile">
                <div class="account-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::substr(auth()->user()->name, 0, 1) }}</div>
                <div class="account-profile-text"><p>{{ auth()->user()->name }}</p><span>{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Curator' }}</span></div>
            </div>
            <nav aria-label="Account navigation">
                <a class="account-nav-active" href="{{ route('dashboard') }}" aria-current="page">{{ auth()->user()->role === 'admin' ? 'Administration' : 'My collection' }}</a>
                @if (auth()->user()->role !== 'admin')
                    <a href="{{ route('home') }}#archive">Explore archive <span aria-hidden="true">→</span></a>
                    <a href="{{ route('home') }}#atelier">The atelier <span aria-hidden="true">→</span></a>
                @endif
                <a href="{{ route('home') }}">Public website <span aria-hidden="true">→</span></a>
            </nav>
        </aside>
        <section class="account-main">
            @yield('content')
        </section>
    </div>
</main>
</body>
</html>
