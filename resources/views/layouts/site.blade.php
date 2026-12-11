<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="@yield('description', 'Travel planning and support from Merene Tour and Travel in Nairobi.')">
  <link rel="canonical" href="{{ rtrim((string) config('app.url'), '/').request()->getPathInfo() }}">
  <title>@yield('title') | Merene Tour and Travel</title>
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
      --soft: #f3f6f9;
      --sans: "Poppins", Arial, sans-serif;
      --square-grid: linear-gradient(rgba(16, 43, 70, .06) 1px, transparent 1px), linear-gradient(90deg, rgba(16, 43, 70, .06) 1px, transparent 1px);
    }
    *, *::before, *::after { box-sizing: border-box; }
    html { scroll-behavior: smooth; scroll-padding-top: 110px; }
    body { margin: 0; padding-top: 124px; background-color: #fff; background-image: var(--square-grid); background-size: 32px 32px; color: var(--ink); font: 16px/1.65 var(--sans); -webkit-font-smoothing: antialiased; }
    a { color: inherit; }
    img { display: block; max-width: 100%; }
    .container { width: min(1160px, calc(100% - 48px)); margin-inline: auto; }
    .site-header { position: fixed; z-index: 20; top: 12px; right: 0; left: 0; width: min(1280px, calc(100% - 24px)); margin-inline: auto; border: 1px solid rgba(16, 43, 70, .09); border-radius: 18px; background: rgba(255, 255, 255, .96); box-shadow: 0 12px 36px rgba(16, 43, 70, .14); backdrop-filter: blur(14px); }
    .header-inner { display: flex; min-height: 82px; align-items: center; justify-content: space-between; gap: 20px; }
    .brand { display: inline-flex; min-width: max-content; align-items: center; gap: 11px; color: var(--navy); text-decoration: none; }
    .brand img { width: 100px; height: 100px; object-fit: contain; }
    .brand-name { display: grid; gap: 1px; font-size: .94rem; font-weight: 700; line-height: 1.2; }
    .brand-name small { color: var(--muted); font-size: .67rem; font-weight: 500; letter-spacing: .06em; text-transform: uppercase; }
    .primary-nav { display: flex; align-items: center; gap: clamp(12px, 1.6vw, 22px); }
    .primary-nav a { color: #354454; font-size: .78rem; font-weight: 600; text-decoration: none; }
    .primary-nav a:hover, .primary-nav a[aria-current="page"] { color: #94733b; }
    .menu-toggle { display: none; width: 46px; height: 46px; align-items: center; justify-content: center; border: 1px solid var(--line); border-radius: 8px; background: #fff; color: var(--navy); cursor: pointer; }
    .icon { width: 24px; height: 24px; fill: none; stroke: currentColor; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.65; }
    .page-hero { padding: 60px 0 42px; background: #fbfaf7 var(--square-grid); background-size: 32px 32px; }
    .eyebrow { margin: 0 0 14px; color: #94733b; font-size: .73rem; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
    h1, h2, h3, p { margin-top: 0; }
    h1, h2, h3 { color: var(--navy); }
    h1 { margin-bottom: 13px; font-size: clamp(2.35rem, 5vw, 4rem); font-weight: 600; letter-spacing: -.04em; line-height: 1.12; }
    h2 { margin-bottom: 12px; font-size: clamp(1.45rem, 3vw, 2rem); font-weight: 600; line-height: 1.25; }
    .page-intro { max-width: 760px; margin-bottom: 0; color: var(--muted); font-size: 1.04rem; }
    .page-content { padding: 42px 0 88px; }
    .page-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px; }
    .content-card { padding: clamp(22px, 4vw, 32px); border: 1px solid var(--line); border-radius: 16px; background: rgba(255, 255, 255, .95); box-shadow: 0 12px 35px rgba(16, 43, 70, .06); }
    .content-card p:last-child { margin-bottom: 0; }
    .action-link { display: inline-flex; margin-top: 16px; color: #8a6c38; font-size: .88rem; font-weight: 700; text-decoration: none; }
    .action-link:hover { text-decoration: underline; text-underline-offset: 4px; }
    .about-grid { display: grid; grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr); align-items: center; gap: clamp(32px, 6vw, 70px); }
    .about-photo { width: 100%; height: 460px; border-radius: 14px 120px 14px 14px; object-fit: cover; }
    .mission-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 13px; margin-top: 24px; }
    .mission-card { padding: 16px; border-left: 2px solid var(--gold); background: #f8f6f1; }
    .mission-card strong, .contact-item strong { display: block; margin-bottom: 4px; color: var(--navy); }
    .feature-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; margin-top: 40px; }
    .feature-card h3 { margin-bottom: 8px; font-size: 1rem; }
    .feature-card p { margin-bottom: 0; color: var(--muted); font-size: .9rem; }
    .destination-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
    .destination-card { overflow: hidden; border: 1px solid var(--line); border-radius: 15px; background: white; box-shadow: 0 10px 28px rgba(16, 43, 70, .06); }
    .destination-card img { width: 100%; height: 230px; object-fit: cover; }
    .destination-copy { padding: 20px; }
    .country-flag { display: inline-block; width: 24px; height: 18px; flex: 0 0 auto; border: 1px solid rgba(16, 43, 70, .12); border-radius: 2px; object-fit: contain; vertical-align: middle; }
    .destination-copy .country-flag { width: 24px; height: 18px; }
    .selected-country-flag { display: inline-flex; align-items: center; gap: 8px; margin-top: 5px; color: var(--muted); font-size: .82rem; }
    .selected-country-flag[hidden] { display: none; }
    .destination-copy p { margin-bottom: 0; color: var(--muted); }
    .gallery-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
    .gallery-grid img { width: 100%; height: 240px; border-radius: 12px; object-fit: cover; }
    .contact-grid { display: grid; grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr); gap: 28px; align-items: start; }
    .contact-details { display: grid; gap: 16px; }
    .contact-item { padding: 18px; border: 1px solid var(--line); border-radius: 12px; background: rgba(255, 255, 255, .95); }
    .contact-item span, .contact-item a { color: var(--muted); }
    .contact-form { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; padding: clamp(22px, 4vw, 32px); border: 1px solid var(--line); border-radius: 16px; background: white; box-shadow: 0 12px 35px rgba(16, 43, 70, .06); }
    .field { display: grid; align-content: start; gap: 6px; }
    .field[hidden] { display: none; }
    .field-full { grid-column: 1 / -1; }
    .field label { color: var(--navy); font-size: .83rem; font-weight: 600; }
    .field input, .field select, .field textarea { width: 100%; min-height: 46px; padding: 10px 12px; border: 1px solid #dfe4e8; border-radius: 7px; background: #fff; color: var(--ink); font: inherit; font-size: .88rem; }
    .field textarea { min-height: 130px; resize: vertical; }
    .field-error { color: #8e2c20; font-size: .8rem; }
    .form-note { color: var(--muted); font-size: .78rem; }
    .submit-button { grid-column: 1 / -1; min-height: 50px; border: 0; border-radius: 8px; background: var(--gold); color: var(--navy); font: inherit; font-weight: 700; cursor: pointer; }
    .map-frame { width: 100%; min-height: 330px; margin-top: 20px; border: 0; border-radius: 13px; }
    .map-link { display: inline-flex; margin-top: 10px; color: #8a6c38; font-weight: 700; text-decoration: none; }
    .empty-state { padding: 24px; border: 1px solid var(--line); border-radius: 14px; background: rgba(255, 255, 255, .95); color: var(--muted); }
    .site-footer { padding: 28px 0; background: #0c2237; color: #dce5ed; font-size: .82rem; }
    .footer-inner { display: flex; align-items: center; justify-content: space-between; gap: 18px; }
    .footer-inner p { margin: 0; }
    .site-footer a { color: #fff; text-decoration: none; }
    :focus-visible { outline: 3px solid var(--gold); outline-offset: 4px; }
    @media (max-width: 1020px) {
      .header-inner { gap: 12px; }
      .brand img { width: 68px; height: 68px; }
      .primary-nav { gap: 10px; }
      .primary-nav a { font-size: .72rem; }
      .destination-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .feature-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 760px) {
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
      .primary-nav a { padding: 13px 4px; border-bottom: 1px solid #edf0f2; font-size: .9rem; }
      .page-hero { padding: 46px 0 32px; }
      .page-content { padding: 30px 0 68px; }
      .about-grid, .contact-grid { grid-template-columns: 1fr; }
      .about-photo { height: min(85vw, 430px); }
      .feature-grid, .destination-grid, .gallery-grid, .page-grid { grid-template-columns: 1fr; }
      .gallery-grid img { height: 250px; }
      .contact-form { grid-template-columns: 1fr; }
      .field-full, .submit-button { grid-column: 1; }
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
        <a href="{{ route('about') }}" @if ($page === 'about') aria-current="page" @endif>About Us</a>
        <a href="{{ route('services') }}" @if ($page === 'services') aria-current="page" @endif>Our Services</a>
        <a href="{{ route('destinations') }}" @if ($page === 'destinations') aria-current="page" @endif>Destinations</a>
        <a href="{{ route('gallery') }}" @if ($page === 'gallery') aria-current="page" @endif>Gallery</a>
        <a href="{{ route('blog.index') }}">Blog</a>
        <a href="{{ route('visa-assistance') }}" @if ($page === 'visa') aria-current="page" @endif>Visa Assistance</a>
        <a href="{{ route('contact') }}" @if ($page === 'contact') aria-current="page" @endif>Contact Us</a>
      </nav>
    </div>
  </header>
  <main>@yield('content')</main>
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
    menuButton.addEventListener("click", () => {
      const isOpen = menuButton.getAttribute("aria-expanded") !== "true";
      menuButton.setAttribute("aria-expanded", String(isOpen));
      menuButton.setAttribute("aria-label", isOpen ? "Close navigation menu" : "Open navigation menu");
      siteHeader.classList.toggle("menu-open", isOpen);
    });
    navigation.addEventListener("click", (event) => {
      if (event.target.closest("a")) {
        menuButton.setAttribute("aria-expanded", "false");
        menuButton.setAttribute("aria-label", "Open navigation menu");
        siteHeader.classList.remove("menu-open");
      }
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape") {
        menuButton.setAttribute("aria-expanded", "false");
        menuButton.setAttribute("aria-label", "Open navigation menu");
        siteHeader.classList.remove("menu-open");
      }
    });
  </script>
</body>
</html>
