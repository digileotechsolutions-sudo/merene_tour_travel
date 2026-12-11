<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Travel tips, destination notes and updates from Merene Tour and Travel in Nairobi.">
  <link rel="canonical" href="{{ rtrim((string) config('app.url'), '/').request()->getPathInfo() }}">
  <title>Travel Blog | Merene Tour and Travel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      color-scheme: light;
      --navy: #102b46;
      --gold: #c9a45c;
      --ink: #202a35;
      --muted: #647180;
      --line: #e5e9ed;
      --sans: "Poppins", Arial, sans-serif;
      --square-grid: linear-gradient(rgba(16, 43, 70, .06) 1px, transparent 1px), linear-gradient(90deg, rgba(16, 43, 70, .06) 1px, transparent 1px);
    }
    *, *::before, *::after { box-sizing: border-box; }
    html { scroll-behavior: smooth; scroll-padding-top: 110px; }
    body { margin: 0; padding-top: 124px; background-color: #fff; background-image: var(--square-grid); background-size: 32px 32px; color: var(--ink); font: 16px/1.65 var(--sans); -webkit-font-smoothing: antialiased; }
    a { color: inherit; }
    .container { width: min(1160px, calc(100% - 48px)); margin-inline: auto; }
    .site-header { position: fixed; z-index: 20; top: 12px; right: 0; left: 0; width: min(1280px, calc(100% - 24px)); margin-inline: auto; border: 1px solid rgba(16, 43, 70, .09); border-radius: 18px; background: rgba(255, 255, 255, .96); box-shadow: 0 12px 36px rgba(16, 43, 70, .14); backdrop-filter: blur(14px); }
    .header-inner { display: flex; min-height: 82px; align-items: center; justify-content: space-between; gap: 24px; }
    .brand { display: inline-flex; min-width: max-content; align-items: center; gap: 11px; color: var(--navy); text-decoration: none; }
    .brand img { width: 100px; height: 100px; object-fit: contain; }
    .brand-name { display: grid; gap: 1px; font-size: .94rem; font-weight: 700; line-height: 1.2; }
    .brand-name small { color: var(--muted); font-size: .67rem; font-weight: 500; letter-spacing: .06em; text-transform: uppercase; }
    .primary-nav { display: flex; align-items: center; gap: clamp(14px, 2vw, 26px); }
    .primary-nav a { color: #354454; font-size: .82rem; font-weight: 600; text-decoration: none; }
    .primary-nav a:hover, .primary-nav a[aria-current="page"] { color: #94733b; }
    .menu-toggle { display: none; width: 46px; height: 46px; align-items: center; justify-content: center; border: 1px solid var(--line); border-radius: 8px; background: #fff; color: var(--navy); cursor: pointer; }
    .icon { width: 24px; height: 24px; fill: none; stroke: currentColor; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.65; }
    .blog-hero { padding: 66px 0 44px; }
    .eyebrow { margin: 0 0 14px; color: #94733b; font-size: .73rem; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
    h1, h2, p { margin-top: 0; }
    h1, h2 { color: var(--navy); }
    h1 { max-width: 800px; margin-bottom: 14px; font-size: clamp(2.4rem, 5vw, 4.2rem); font-weight: 600; letter-spacing: -.04em; line-height: 1.1; }
    .blog-intro { max-width: 680px; margin-bottom: 0; color: var(--muted); font-size: 1.05rem; }
    .blog-content { padding: 20px 0 100px; }
    .posts-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px; }
    .post-card, .empty-state { padding: clamp(22px, 4vw, 34px); border: 1px solid var(--line); border-radius: 16px; background: rgba(255, 255, 255, .94); box-shadow: 0 12px 35px rgba(16, 43, 70, .06); }
    .post-card h2 { margin-bottom: 12px; font-size: clamp(1.25rem, 2.4vw, 1.6rem); font-weight: 600; line-height: 1.3; }
    .post-body { margin: 0; color: var(--muted); white-space: pre-wrap; overflow-wrap: anywhere; }
    .empty-state { max-width: 720px; color: var(--muted); }
    .empty-state strong { display: block; margin-bottom: 6px; color: var(--navy); font-size: 1.1rem; }
    .back-home { display: inline-flex; margin-top: 28px; color: #8a6c38; font-size: .9rem; font-weight: 700; text-decoration: none; }
    .back-home:hover { text-decoration: underline; text-underline-offset: 4px; }
    .site-footer { padding: 28px 0; background: #0c2237; color: #dce5ed; font-size: .82rem; }
    .footer-inner { display: flex; align-items: center; justify-content: space-between; gap: 18px; }
    .site-footer p { margin: 0; }
    .site-footer a { color: #fff; text-decoration: none; }
    :focus-visible { outline: 3px solid var(--gold); outline-offset: 4px; }
    @media (max-width: 1020px) {
      .header-inner { gap: 15px; }
      .brand img { width: 68px; height: 68px; }
      .primary-nav { gap: 13px; }
      .primary-nav a { font-size: .77rem; }
    }
    @media (max-width: 760px) {
      html { scroll-padding-top: 94px; }
      body { padding-top: 86px; }
      .container { width: min(100% - 36px, 560px); }
      .site-header { top: 8px; width: calc(100% - 16px); border-radius: 14px; backdrop-filter: none; }
      .header-inner { min-height: 70px; }
      .brand img { width: 60px; height: 60px; }
      .menu-toggle { display: inline-flex; }
      .site-header::before { position: fixed; z-index: 0; inset: 78px -8px 0; visibility: hidden; background: rgba(11, 28, 44, .42); content: ""; opacity: 0; transition: opacity .22s ease, visibility .22s ease; }
      .site-header.menu-open::before { visibility: visible; opacity: 1; }
      .header-inner { position: relative; z-index: 1; }
      .primary-nav { position: fixed; z-index: 2; top: 78px; right: 8px; bottom: 0; display: flex; width: min(340px, 88vw); align-items: stretch; flex-direction: column; gap: 0; padding: 10px 18px; border-radius: 14px 0 0 14px; background: #fff; box-shadow: -15px 20px 35px rgba(8, 24, 40, .15); transform: translateX(calc(100% + 16px)); transition: transform .24s ease; }
      .site-header.menu-open .primary-nav { transform: translateX(0); }
      .primary-nav a { padding: 15px 4px; border-bottom: 1px solid #edf0f2; font-size: .92rem; }
      .blog-hero { padding: 48px 0 30px; }
      .blog-content { padding: 12px 0 72px; }
      .posts-grid { grid-template-columns: 1fr; gap: 15px; }
      .footer-inner { align-items: flex-start; flex-direction: column; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
    }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="{{ route('home') }}" aria-label="Merene Tour and Travel home">
        <img src="{{ asset('MERENE LOGO.jpeg') }}" alt="" width="68" height="68">
        <span class="brand-name">Merene Tour and Travel<small>Your journey starts here</small></span>
      </a>
      <button class="menu-toggle" type="button" aria-label="Open navigation menu" aria-controls="primary-nav" aria-expanded="false">
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
      <nav class="primary-nav" id="primary-nav" aria-label="Main navigation">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About Us</a>
        <a href="{{ route('services') }}">Our Services</a>
        <a href="{{ route('destinations') }}">Destinations</a>
        <a href="{{ route('gallery') }}">Gallery</a>
        <a href="{{ route('blog.index') }}" aria-current="page">Blog</a>
        <a href="{{ route('visa-assistance') }}">Visa Assistance</a>
        <a href="{{ route('contact') }}">Contact Us</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="blog-hero">
      <div class="container">
        <p class="eyebrow">Travel notes from Nairobi</p>
        <h1>Travel insights and stories</h1>
        <p class="blog-intro">Helpful travel guidance and updates from the Merene Tour and Travel team.</p>
      </div>
    </section>
    <section class="blog-content" aria-label="Blog posts">
      <div class="container">
        @if ($posts->isNotEmpty())
          <div class="posts-grid">
            @foreach ($posts as $post)
              <article class="post-card">
                <h2>{{ $post->title }}</h2>
                <p class="post-body">{{ $post->body }}</p>
              </article>
            @endforeach
          </div>
        @else
          <div class="empty-state">
            <strong>No articles have been published yet.</strong>
            <p>New travel notes from our team will appear here.</p>
          </div>
        @endif
        <a class="back-home" href="{{ route('home') }}">← Back to the homepage</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <p>&copy; {{ date('Y') }} Merene Tour and Travel</p>
      <div><a href="{{ route('contact') }}">Contact our Nairobi team</a> · <a href="{{ route('login') }}">Admin Login</a></div>
    </div>
  </footer>

  <script>
    const menuButton = document.querySelector(".menu-toggle");
    const navigation = document.querySelector("#primary-nav");
    const siteHeader = document.querySelector(".site-header");

    function setMenuOpen(isOpen) {
      menuButton.setAttribute("aria-expanded", String(isOpen));
      menuButton.setAttribute("aria-label", isOpen ? "Close navigation menu" : "Open navigation menu");
      navigation.classList.toggle("is-open", isOpen);
      siteHeader.classList.toggle("menu-open", isOpen);
    }

    menuButton.addEventListener("click", () => {
      setMenuOpen(menuButton.getAttribute("aria-expanded") !== "true");
    });
    navigation.addEventListener("click", (event) => {
      if (event.target.closest("a")) setMenuOpen(false);
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape") setMenuOpen(false);
    });
  </script>
</body>
</html>
