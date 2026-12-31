<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Discover art and arrange your own digital exhibition.">
    <title>AUREA — The art of curation</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header class="site-header">
    <div class="shell header-inner">
        <a class="wordmark" href="#top" aria-label="AUREA home">AUREA<span>.</span></a>
        <nav aria-label="Main navigation">
            <a href="#archive">The archive</a>
            <a href="#atelier">The atelier</a>
            <a href="#about">About</a>
        </nav>
        <div class="home-account-actions">
            <button type="button" id="collection-button" class="collection-button"><span>Saved</span> <span id="collection-count">0</span></button>
            @auth
                <a href="{{ route('dashboard') }}" class="button primary">My account <span aria-hidden="true">→</span></a>
            @else
                <a href="{{ route('login') }}" class="text-link">Sign in</a>
                <a href="{{ route('register') }}" class="button primary">Join AUREA <span aria-hidden="true">→</span></a>
            @endauth
        </div>
    </div>
</header>
<main id="top" data-api="{{ route('artworks.search') }}" data-images="{{ asset('images') }}/" data-account-scope="{{ auth()->check() ? 'user-'.auth()->id() : 'guest' }}">
    @if (session('status'))
        <p class="home-auth-status" role="status">{{ session('status') }}</p>
    @endif
    <section class="shell hero grid lg:grid-cols-2" aria-labelledby="hero-heading">
        <div class="hero-copy">
            <p class="kicker"><span class="rule"></span> A museum without walls</p>
            <h1 id="hero-heading">Art belongs<br>to the <em>curious.</em></h1>
            <p class="hero-description">Discover art across centuries. Collect the pieces that move you, and create an exhibition that is uniquely yours.</p>
            <div class="hero-actions flex flex-wrap items-center">
                <a href="#archive" class="button primary">Explore the archive <span aria-hidden="true">→</span></a>
                <a href="#atelier" class="text-link">Enter the atelier <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <figure class="hero-figure">
            <div class="hero-image">
                <img src="{{ asset('images/paris.webp') }}" alt="Paris Street; Rainy Day, a painting of a Parisian boulevard with figures carrying umbrellas" fetchpriority="high">
            </div>
            <figcaption><span><em>Paris Street; Rainy Day</em><small>Gustave Caillebotte, 1877</small></span><span class="figure-credit">Art Institute of Chicago<br>Public-domain collection</span></figcaption>
        </figure>
    </section>

    <section id="archive" class="archive">
        <div class="shell">
            <div class="section-heading">
                <div>
                    <p class="kicker"><span class="rule"></span> The archive</p>
                    <h2>Find something<br class="mobile-only"> <em>to keep.</em></h2>
                </div>
                <p>Look closely. Find a work that speaks to you, then add it to your collection or exhibition.</p>
            </div>
            <div class="archive-tools flex flex-wrap items-center justify-between">
                <div class="filters" role="group" aria-label="Filter artwork">
                    <button class="filter active" data-filter="all" aria-pressed="true">All works</button>
                    <button class="filter" data-filter="saved" aria-pressed="false">Saved</button>
                    <button class="filter" data-filter="impressionism" aria-pressed="false">Impressionism</button>
                    <button class="filter" data-filter="post-impressionism" aria-pressed="false">Post-impressionism</button>
                </div>
                <form id="search-form" role="search" class="search">
                    <label class="sr-only" for="search">Search artwork or artist</label>
                    <span aria-hidden="true">⌕</span><input id="search" name="q" type="search" placeholder="Search art or artist" maxlength="100" autocomplete="off">
                    <button type="submit">Search</button>
                </form>
            </div>
            <p id="archive-status" class="status" role="status" aria-live="polite"></p>
            <div id="art-grid" class="art-grid grid gap-6 sm:grid-cols-2 lg:grid-cols-3"></div>
            <noscript>Enable JavaScript to explore the interactive archive.</noscript>
        </div>
    </section>

    <section id="atelier" class="atelier">
        <div class="shell">
            <div class="section-heading">
                <div><p class="kicker"><span class="rule"></span> The atelier</p><h2>Become the <em>curator.</em></h2></div>
                <p>A first look at the exhibition builder. Arrange your favourites, choose a wall colour, and make the space your own.</p>
            </div>
            <div class="studio">
                <div class="studio-controls">
                    <label for="exhibition-title">Exhibition title</label>
                    <input id="exhibition-title" type="text" maxlength="80" placeholder="Untitled exhibition">
                    <label>Wall colour</label>
                    <div class="swatches" role="group" aria-label="Wall colour">
                        <button data-wall="ivory" style="--swatch:#d9cfbb" aria-label="Ivory" aria-pressed="true"></button>
                        <button data-wall="olive" style="--swatch:#555c45" aria-label="Olive" aria-pressed="false"></button>
                        <button data-wall="ink" style="--swatch:#34332e" aria-label="Ink" aria-pressed="false"></button>
                        <button data-wall="clay" style="--swatch:#a37460" aria-label="Clay" aria-pressed="false"></button>
                    </div>
                    <div class="studio-actions">
                        <button type="button" id="fullscreen" class="button secondary">Full screen <span aria-hidden="true">→</span></button>
                        <button type="button" id="reset-draft" class="text-link">Reset draft</button>
                    </div>
                    <p class="status" id="draft-status" role="status" aria-live="polite">Changes are saved on this device.</p>
                    <p class="note">Add works from the archive. Drag to reorder, or use the arrow controls.</p>
                </div>
                <div id="gallery" class="gallery" data-wall="ivory">
                    <div class="gallery-head"><p class="kicker">AUREA / Private exhibition</p><h3 id="gallery-title">The quiet moments</h3></div>
                    <div id="gallery-works" class="gallery-works"></div>
                    <p class="wall-credit">Works from the Art Institute of Chicago collection</p>
                </div>
            </div>
        </div>
    </section>
    <footer id="about" class="footer">
        <div class="shell footer-inner">
            <div><a class="wordmark" href="#top">AUREA<span>.</span></a><p>Art is not merely observed. It is curated.</p></div>
            <div><p>Artworks and metadata: <a href="https://www.artic.edu/" target="_blank" rel="noopener noreferrer">Art Institute of Chicago →</a></p><p>Preview images: public-domain reproductions via Wikimedia Commons.</p></div>
        </div>
    </footer>
</main>
<template id="art-card">
    <article class="art-card">
        <div class="art-media"><img alt="" loading="lazy"><span class="image-fallback">Image unavailable</span><button class="save-art" type="button" aria-pressed="false" aria-label="Save artwork">♡</button></div>
        <div class="art-info"><div><h3></h3><p class="art-meta"></p></div><button type="button" class="add-art" title="Add to exhibition" aria-label="Add to exhibition">+</button></div>
    </article>
</template>
</body>
</html>
