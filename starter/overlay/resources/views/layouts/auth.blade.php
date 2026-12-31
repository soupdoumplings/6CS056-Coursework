<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') — AUREA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <main class="auth-shell grid lg:grid-cols-2">
        <figure class="auth-visual">
            <img src="{{ asset('images/') }}/@yield('artwork', 'cassatt.webp')" alt="@yield('artworkAlt', 'The Child’s Bath by Mary Cassatt')" fetchpriority="high">
            <figcaption class="auth-art-caption">
                <p class="auth-art-title">@yield('artworkTitle', 'The Child’s Bath')</p>
                <p>@yield('artworkCredit', 'Mary Cassatt, 1893 · Art Institute of Chicago')</p>
            </figcaption>
        </figure>
        <div class="auth-panel">
            <header class="auth-header flex items-center justify-between">
                <a class="wordmark" href="{{ route('home') }}" aria-label="AUREA home">AUREA<span>.</span></a>
                <a class="text-link" href="{{ route('home') }}">Back to home <span aria-hidden="true">→</span></a>
            </header>
            <div class="auth-content">
                @yield('content')
            </div>
            <footer class="auth-footer">Discover. Curate. Exhibit.</footer>
        </div>
    </main>
</body>
</html>
