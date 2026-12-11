<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#102b46">
  <meta name="description" content="Planning to travel abroad? Talk to the Nairobi team at Merene Tour and Travel for international travel planning, visa assistance, flights and accommodation.">
  <link rel="canonical" href="{{ rtrim((string) config('app.url'), '/').request()->getPathInfo() }}">
  <meta property="og:title" content="Merene Tour and Travel | Your journey starts here">
  <meta property="og:description" content="Your journey to the world starts here. Talk to our Nairobi team about your international travel plans.">
  <meta property="og:type" content="website">
  <title>Merene Tour and Travel | Plan Your International Journey</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://images.unsplash.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      color-scheme: light;
      --navy: #102b46;
      --navy-light: #183c5c;
      --gold: #c9a45c;
      --gold-light: #f3ead8;
      --ink: #202a35;
      --muted: #647180;
      --paper: #fff;
      --soft: #f3f6f9;
      --line: #e5e9ed;
      --sans: "Poppins", Arial, sans-serif;
      --square-grid: linear-gradient(rgba(16, 43, 70, .06) 1px, transparent 1px), linear-gradient(90deg, rgba(16, 43, 70, .06) 1px, transparent 1px);
      --shadow: 0 18px 50px rgba(16, 43, 70, .09);
      --radius: 22px;
    }

    *, *::before, *::after { box-sizing: border-box; }
    html { scroll-behavior: smooth; scroll-padding-top: 124px; }
    body {
      margin: 0;
      padding-top: 124px;
      background-color: var(--paper);
      background-image: var(--square-grid);
      background-size: 32px 32px;
      color: var(--ink);
      font: 16px/1.65 var(--sans);
      -webkit-font-smoothing: antialiased;
    }
    img { display: block; max-width: 100%; }
    a { color: inherit; }
    button, input, select, textarea { font: inherit; }
    button, a { -webkit-tap-highlight-color: transparent; }
    :focus-visible { outline: 3px solid var(--gold); outline-offset: 4px; }
    .container { width: min(1160px, calc(100% - 48px)); margin-inline: auto; }
    .section { padding: 104px 0; }
    .section-soft { background-color: var(--soft); background-image: var(--square-grid); background-size: 32px 32px; }
    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin: 0 0 16px;
      color: #94733b;
      font-size: .73rem;
      font-weight: 700;
      letter-spacing: .16em;
      line-height: 1.4;
      text-transform: uppercase;
    }
    .eyebrow::before { width: 25px; height: 1px; background: var(--gold); content: ""; }
    .section-heading { max-width: 690px; margin-bottom: 42px; }
    .section-heading.center { margin-inline: auto; text-align: center; }
    .section-heading.center .eyebrow { justify-content: center; }
    h1, h2, h3, p { margin-top: 0; }
    h1, h2, h3 { color: var(--navy); }
    h1, h2 { font-family: var(--sans); font-weight: 600; letter-spacing: -.035em; }
    h2 { margin-bottom: 16px; font-size: clamp(2.1rem, 4vw, 3.25rem); line-height: 1.15; }
    .section-heading > p:last-child { margin-bottom: 0; color: var(--muted); font-size: 1.05rem; }
    .button {
      display: inline-flex;
      min-height: 52px;
      align-items: center;
      justify-content: center;
      gap: 10px;
      padding: 13px 22px;
      border: 1px solid transparent;
      border-radius: 8px;
      background: var(--gold);
      color: var(--navy);
      font-size: .9rem;
      font-weight: 700;
      line-height: 1.25;
      text-align: center;
      text-decoration: none;
      transition: background .2s ease, color .2s ease, border-color .2s ease, transform .2s ease, box-shadow .2s ease;
      cursor: pointer;
    }
    .button:hover { transform: translateY(-2px); background: #d8b877; box-shadow: 0 9px 22px rgba(16, 43, 70, .12); }
    .button-navy { background: var(--navy); color: #fff; }
    .button-navy:hover { background: var(--navy-light); }
    .button-outline { border-color: rgba(16, 43, 70, .22); background: transparent; color: var(--navy); }
    .button-outline:hover { border-color: var(--navy); background: var(--navy); color: white; }
    .button-light { background: #fff; color: var(--navy); }
    .button-light:hover { background: var(--gold-light); }
    .arrow { width: 16px; height: 16px; flex: 0 0 auto; }
    .icon {
      width: 24px;
      height: 24px;
      fill: none;
      stroke: currentColor;
      stroke-linecap: round;
      stroke-linejoin: round;
      stroke-width: 1.65;
    }

    .site-header {
      position: fixed;
      z-index: 20;
      top: 12px;
      right: 0;
      left: 0;
      width: min(1280px, calc(100% - 24px));
      margin-inline: auto;
      border: 1px solid rgba(16, 43, 70, .09);
      border-radius: 18px;
      background: rgba(255, 255, 255, .96);
      box-shadow: 0 12px 36px rgba(16, 43, 70, .14);
      backdrop-filter: blur(14px);
    }
    .header-inner { display: flex; min-height: 82px; align-items: center; justify-content: space-between; gap: 28px; }
    .brand { display: inline-flex; min-width: max-content; align-items: center; gap: 11px; color: var(--navy); text-decoration: none; }
    .brand img { width: 54px; height: 54px; object-fit: contain; }
    .site-header .brand img { width: 100px; height: 100px; }
    .brand-name { display: grid; gap: 1px; font-size: .94rem; font-weight: 700; line-height: 1.2; }
    .brand-name small { color: var(--muted); font-size: .67rem; font-weight: 500; letter-spacing: .06em; text-transform: uppercase; }
    .primary-nav { display: flex; align-items: center; gap: clamp(15px, 2.1vw, 29px); }
    .primary-nav a { color: #354454; font-size: .81rem; font-weight: 600; text-decoration: none; transition: color .2s ease; }
    .primary-nav a:hover { color: #94733b; }
    .menu-toggle { display: none; width: 46px; height: 46px; align-items: center; justify-content: center; border: 1px solid var(--line); border-radius: 8px; background: #fff; color: var(--navy); cursor: pointer; }

    .hero { overflow: hidden; padding: 52px 0 68px; background-color: #fbfaf7; background-image: var(--square-grid); background-size: 32px 32px; }
    .hero-grid { display: grid; min-height: 560px; grid-template-columns: .92fr 1.08fr; align-items: center; gap: 50px; }
    .hero-copy { position: relative; z-index: 1; padding: 28px 0; }
    .hero-copy .eyebrow { margin-bottom: 20px; }
    .hero h1 { max-width: 600px; margin-bottom: 17px; font-size: clamp(3rem, 5.4vw, 5.05rem); line-height: 1.04; }
    .hero h1 span { color: #ad8747; }
    .hero-subtitle { margin-bottom: 18px; color: var(--navy); font-size: clamp(1.05rem, 2vw, 1.32rem); font-weight: 700; }
    .hero-description { max-width: 510px; margin-bottom: 28px; color: var(--muted); font-size: 1rem; }
    .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; }
    .hero-note { display: flex; align-items: center; gap: 9px; margin: 27px 0 0; color: var(--muted); font-size: .83rem; }
    .hero-note .icon { width: 18px; height: 18px; color: #967540; }
    .country-flag { display: inline-block; width: 24px; height: 18px; flex: 0 0 auto; border: 1px solid rgba(16, 43, 70, .12); border-radius: 2px; object-fit: contain; vertical-align: middle; }
    .selected-country-flag { display: inline-flex; align-items: center; gap: 8px; margin-top: 5px; color: var(--muted); font-size: .8rem; }
    .selected-country-flag[hidden] { display: none; }
    .hero-visual { position: relative; min-height: 510px; }
    .hero-carousel { position: absolute; inset: 0 0 0 24px; width: calc(100% - 24px); height: 100%; overflow: hidden; border-radius: 180px 18px 18px 18px; }
    .hero-photo { position: absolute; inset: 0; width: 100%; height: 100%; border-radius: inherit; object-fit: cover; object-position: 54% center; opacity: 1; transition: opacity .65s ease; }
    .hero-photo.is-changing { opacity: .16; }
    .hero-carousel-controls { position: absolute; z-index: 2; top: 14px; right: 14px; display: flex; align-items: center; gap: 7px; }
    .hero-carousel-controls button { display: grid; width: 38px; height: 38px; place-items: center; padding: 0; border: 1px solid rgba(255, 255, 255, .75); border-radius: 50%; background: rgba(255, 255, 255, .94); color: var(--navy); box-shadow: 0 5px 16px rgba(8, 24, 40, .18); cursor: pointer; }
    .hero-carousel-controls button:hover { background: var(--gold-light); }
    .hero-carousel-controls .icon { width: 18px; height: 18px; }
    .hero-carousel-status { min-width: 48px; padding: 7px 9px; border-radius: 18px; background: rgba(8, 24, 40, .76); color: #fff; font-size: .73rem; font-weight: 700; text-align: center; }
    .hero-stamp {
      position: absolute;
      z-index: 1;
      right: -14px;
      bottom: 29px;
      display: flex;
      width: 188px;
      min-height: 105px;
      flex-direction: column;
      justify-content: center;
      padding: 17px 20px;
      border: 1px solid rgba(201, 164, 92, .48);
      border-radius: 12px;
      background: #fff;
      box-shadow: var(--shadow);
    }
    .hero-stamp strong { color: var(--navy); font-family: var(--sans); font-size: 1.2rem; }
    .hero-stamp span { color: var(--muted); font-size: .78rem; }
    .hero-corner { position: absolute; z-index: 1; top: 31px; left: 0; width: 76px; height: 76px; border-top: 2px solid var(--gold); border-left: 2px solid var(--gold); border-radius: 18px 0 0; }
    .intro-strip { position: relative; z-index: 2; margin-top: -1px; }
    .intro-card { display: grid; grid-template-columns: 1fr auto; align-items: center; gap: 20px; padding: 25px 31px; border: 1px solid var(--line); border-radius: 14px; background: #fff; box-shadow: 0 13px 35px rgba(16, 43, 70, .055); }
    .intro-card p { margin: 0; color: var(--navy); font-family: var(--sans); font-size: clamp(1rem, 2vw, 1.3rem); }
    .intro-card span { color: var(--muted); font-size: .79rem; white-space: nowrap; }

    .services-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
    .service-card { min-height: 270px; padding: 26px 23px; border: 1px solid var(--line); border-radius: 14px; background: #fff; transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease; }
    .service-card:hover { transform: translateY(-5px); border-color: rgba(201, 164, 92, .7); box-shadow: var(--shadow); }
    .service-icon { display: grid; width: 52px; height: 52px; place-items: center; margin-bottom: 24px; border-radius: 12px; background: var(--gold-light); color: var(--navy); }
    .service-card h3 { margin-bottom: 10px; font-size: 1.05rem; line-height: 1.35; }
    .service-card p { min-height: 72px; margin-bottom: 16px; color: var(--muted); font-size: .87rem; }
    .text-link { display: inline-flex; align-items: center; gap: 7px; color: #8a6c38; font-size: .83rem; font-weight: 700; text-decoration: none; }
    .text-link:hover { color: var(--navy); }
    .text-link .arrow { transition: transform .2s ease; }
    .text-link:hover .arrow { transform: translateX(4px); }
    .jobs-note { display: flex; align-items: center; justify-content: space-between; gap: 20px; margin-top: 25px; padding: 20px 24px; border-radius: 12px; background: #e9eef2; }
    .jobs-note p { margin: 0; color: var(--navy); font-size: .91rem; }
    .jobs-note a { color: var(--navy); font-size: .84rem; font-weight: 700; text-decoration-thickness: 1px; text-underline-offset: 4px; white-space: nowrap; }

    .destination-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .destination-card { position: relative; display: block; min-height: 330px; overflow: hidden; border-radius: 15px; background: #34495c; color: #fff; text-decoration: none; isolation: isolate; }
    .destination-card img { position: absolute; z-index: -2; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
    .destination-card::after { position: absolute; z-index: -1; inset: 0; background: rgba(8, 24, 40, .2); content: ""; }
    .destination-card:hover img { transform: scale(1.06); }
    .destination-copy { position: absolute; right: 12px; bottom: 12px; left: 12px; padding: 15px; border-radius: 10px; background: rgba(8, 24, 40, .82); }
    .destination-country { display: block; margin-bottom: 4px; color: #f1d49a; font-size: .7rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
    .destination-copy .country-flag { position: static; z-index: auto; inset: auto; width: 24px; height: 18px; object-fit: contain; }
    .destination-copy h3 { margin-bottom: 5px; color: #fff; font-family: var(--sans); font-size: 1.65rem; }
    .destination-copy p { margin-bottom: 13px; color: rgba(255, 255, 255, .86); font-size: .83rem; }
    .destination-cta { display: inline-flex; align-items: center; gap: 8px; color: #fff; font-size: .79rem; font-weight: 700; }
    .destination-cta .arrow { width: 15px; height: 15px; }

    .about-grid { display: grid; grid-template-columns: 1fr 1fr; align-items: center; gap: clamp(42px, 8vw, 100px); }
    .about-visual { position: relative; min-height: 490px; }
    .about-photo { width: 88%; height: 470px; border-radius: 14px 120px 14px 14px; object-fit: cover; }
    .about-accent { position: absolute; z-index: -1; right: 0; bottom: 0; width: 66%; height: 70%; border: 1px solid var(--gold); border-radius: 14px 14px 14px 100px; }
    .about-caption { position: absolute; right: 0; bottom: 28px; width: 220px; padding: 17px 19px; border-radius: 10px; background: var(--navy); color: white; box-shadow: var(--shadow); }
    .about-caption strong { display: block; font-family: var(--sans); font-size: 1.1rem; }
    .about-caption span { color: #d8e1e9; font-size: .77rem; }
    .about-copy > p:not(.eyebrow) { color: var(--muted); }
    .mission-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 13px; margin: 25px 0 27px; }
    .mission-card { padding: 16px; border-left: 2px solid var(--gold); background: #f8f6f1; }
    .mission-card strong { display: block; margin-bottom: 3px; color: var(--navy); font-size: .83rem; }
    .mission-card span { color: var(--muted); font-size: .79rem; }

    .why-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 28px; }
    .why-item { padding: 5px 8px; }
    .why-icon { display: grid; width: 48px; height: 48px; place-items: center; margin-bottom: 19px; border: 1px solid #e6d6b7; border-radius: 50%; color: #92733e; }
    .why-item h3 { margin-bottom: 8px; font-size: .98rem; }
    .why-item p { margin-bottom: 0; color: var(--muted); font-size: .85rem; }

    .enquiry-section { background-color: #f8f7f3; background-image: var(--square-grid); background-size: 32px 32px; }
    .enquiry-grid { display: grid; grid-template-columns: .76fr 1.24fr; align-items: start; gap: 58px; }
    .enquiry-copy { position: sticky; top: 120px; }
    .enquiry-copy > p:not(.eyebrow) { color: var(--muted); }
    .enquiry-contact { display: grid; gap: 15px; margin-top: 28px; }
    .enquiry-contact a { display: flex; align-items: center; gap: 11px; color: var(--navy); font-size: .87rem; font-weight: 600; text-decoration: none; }
    .enquiry-contact .icon { width: 19px; height: 19px; color: #967540; }
    .enquiry-form { display: grid; grid-template-columns: 1fr 1fr; gap: 17px; padding: clamp(22px, 4vw, 36px); border: 1px solid var(--line); border-radius: 15px; background: white; box-shadow: 0 14px 42px rgba(16, 43, 70, .06); }
    .field { display: grid; gap: 6px; }
    .field[hidden] { display: none; }
    .field-full { grid-column: 1 / -1; }
    .field label { color: #304050; font-size: .78rem; font-weight: 700; }
    .field input, .field select, .field textarea { width: 100%; min-height: 47px; padding: 10px 12px; border: 1px solid #dfe4e8; border-radius: 7px; background: #fff; color: var(--ink); font-size: .87rem; }
    .field textarea { min-height: 108px; resize: vertical; }
    .field input::placeholder, .field textarea::placeholder { color: #929ba4; }
    .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--gold); outline: 2px solid rgba(201, 164, 92, .19); }
    .form-note { grid-column: 1 / -1; margin: -4px 0 0; color: var(--muted); font-size: .75rem; }
    .form-status { grid-column: 1 / -1; margin: 0; padding: 12px 14px; border-radius: 7px; font-size: .86rem; }
    .form-status[hidden] { display: none; }
    .form-status.success { background: #eaf5ee; color: #1d5a35; }
    .form-status.error { background: #fff0ee; color: #8e2c20; }
    .form-submit { grid-column: 1 / -1; justify-self: start; border: 0; }

    .cta-band { position: relative; overflow: hidden; padding: 77px 0; background: var(--navy); color: white; }
    .cta-band::before { position: absolute; inset: 0; background: url("https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1900&q=80") center 48% / cover; content: ""; opacity: .3; }
    .cta-content { position: relative; display: flex; align-items: center; justify-content: space-between; gap: 38px; }
    .cta-copy { max-width: 680px; }
    .cta-copy .eyebrow { color: #e1c98f; }
    .cta-copy h2 { margin-bottom: 12px; color: #fff; }
    .cta-copy p { margin-bottom: 0; color: rgba(255, 255, 255, .82); }
    .cta-actions { display: flex; flex: 0 0 auto; flex-wrap: wrap; gap: 10px; }
    .cta-actions .button-outline { border-color: rgba(255, 255, 255, .55); color: #fff; }
    .cta-actions .button-outline:hover { border-color: white; background: white; color: var(--navy); }

    .contact-grid { display: grid; grid-template-columns: .8fr 1.2fr; gap: 42px; }
    .contact-details { display: grid; align-content: start; gap: 19px; }
    .contact-item { display: grid; grid-template-columns: 43px 1fr; align-items: start; gap: 12px; }
    .contact-item .service-icon { width: 42px; height: 42px; margin: 0; border-radius: 10px; }
    .contact-item strong { display: block; margin: 0 0 2px; color: var(--navy); font-size: .84rem; }
    .contact-item a, .contact-item span { color: var(--muted); font-size: .84rem; text-decoration: none; }
    .contact-item a:hover { color: #8a6c38; }
    .map-frame { width: 100%; min-height: 350px; border: 0; border-radius: 13px; background: var(--soft); }
    .map-link { display: inline-flex; margin-top: 12px; color: #8a6c38; font-size: .84rem; font-weight: 700; text-decoration: none; }
    .published-content:empty { display: none; }
    #gallery { display: none; }
    #gallery.has-photos { display: block; }
    .photo-gallery { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
    .photo-gallery img { width: 100%; height: 230px; border-radius: 11px; object-fit: cover; }
    #blog article { margin: 16px 0; padding: 22px; border: 1px solid var(--line); border-radius: 12px; background: white; }
    #blog h3 { margin-bottom: 8px; }

    .site-footer { padding: 60px 0 20px; background: #0c2237; color: #dce5ed; }
    .footer-grid { display: grid; grid-template-columns: 1.35fr .8fr 1fr 1fr; gap: 42px; padding-bottom: 42px; }
    .footer-brand { align-items: center; margin-bottom: 15px; color: #fff; }
    .footer-brand .brand-name small { color: #b7c5d1; }
    .footer-intro { max-width: 290px; color: #b7c5d1; font-size: .83rem; }
    .footer-whatsapp { color: #f1d49a; }
    .footer-column h3 { margin-bottom: 16px; color: #fff; font-family: var(--sans); font-size: .84rem; letter-spacing: .02em; }
    .footer-links { display: grid; gap: 10px; }
    .footer-links a { width: fit-content; color: #b7c5d1; font-size: .81rem; text-decoration: none; }
    .footer-links a:hover { color: #f1d49a; }
    .footer-bottom { display: flex; justify-content: space-between; gap: 20px; padding-top: 18px; border-top: 1px solid rgba(255, 255, 255, .13); color: #aebdca; font-size: .73rem; }
    .footer-bottom p { margin: 0; }
    .admin-link { color: #aebdca; text-decoration: none; }
    .admin-link:hover { color: #f1d49a; }

    @media (max-width: 1020px) {
      .primary-nav { gap: 13px; }
      .primary-nav a { font-size: .77rem; }
      .header-inner { gap: 15px; }
      .brand-name { font-size: .86rem; }
      .brand img { width: 47px; height: 47px; }
      .site-header .brand img { width: 68px; height: 68px; }
      .services-grid { grid-template-columns: repeat(2, 1fr); }
      .service-card { min-height: 245px; }
      .why-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 760px) {
      html { scroll-padding-top: 94px; }
      body { padding-top: 86px; }
      .container { width: min(100% - 36px, 560px); }
      .section { padding: 76px 0; }
      .site-header { top: 8px; width: calc(100% - 16px); border-radius: 14px; backdrop-filter: none; }
      .header-inner { min-height: 70px; }
      .brand img { width: 46px; height: 46px; }
      .site-header .brand img { width: 60px; height: 60px; }
      .menu-toggle { display: inline-flex; }
      .site-header::before {
        position: fixed;
        z-index: 0;
        inset: 78px -8px 0;
        visibility: hidden;
        background: rgba(11, 28, 44, .42);
        content: "";
        opacity: 0;
        transition: opacity .22s ease, visibility .22s ease;
      }
      .site-header.menu-open::before { visibility: visible; opacity: 1; }
      .header-inner { position: relative; z-index: 1; }
      .primary-nav {
        position: fixed;
        z-index: 2;
        top: 78px;
        bottom: 0;
        right: 8px;
        left: auto;
        display: flex;
        width: min(340px, 88vw);
        align-items: stretch;
        gap: 0;
        padding: 18px 22px;
        border-left: 1px solid var(--line);
        background: white;
        box-shadow: -15px 20px 35px rgba(16, 43, 70, .1);
        transform: translateX(105%);
        visibility: hidden;
        transition: transform .25s ease, visibility .25s ease;
      }
      .primary-nav.is-open { visibility: visible; transform: translateX(0); flex-direction: column; }
      .primary-nav a { padding: 12px 2px; border-bottom: 1px solid #eff1f3; font-size: .91rem; }
      .primary-nav a:last-child { border-bottom: 0; }
      .hero { padding: 30px 0 40px; }
      .hero-grid { min-height: auto; grid-template-columns: 1fr; gap: 27px; }
      .hero-copy { padding: 15px 0 0; }
      .hero h1 { max-width: 520px; font-size: clamp(2.9rem, 12vw, 4.3rem); }
      .hero-description { max-width: 560px; }
      .hero-visual { min-height: clamp(310px, 78vw, 440px); margin-right: 8px; }
      .hero-carousel { inset-inline-start: 14px; width: calc(100% - 14px); border-top-left-radius: 125px; }
      .hero-corner { top: 20px; width: 58px; height: 58px; }
      .hero-stamp { right: -8px; bottom: 17px; width: 164px; min-height: 87px; padding: 13px 15px; }
      .hero-stamp strong { font-size: 1.05rem; }
      .intro-card { grid-template-columns: 1fr; gap: 7px; padding: 20px; }
      .intro-card span { white-space: normal; }
      .section-heading { margin-bottom: 30px; }
      .destination-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
      .destination-card { min-height: 300px; }
      .destination-copy { right: 16px; bottom: 16px; left: 16px; }
      .destination-copy h3 { font-size: 1.4rem; }
      .destination-copy p { font-size: .78rem; }
      .about-grid { grid-template-columns: 1fr; gap: 32px; }
      .about-visual { min-height: clamp(350px, 90vw, 470px); }
      .about-photo { height: min(85vw, 430px); max-height: 430px; }
      .enquiry-grid { grid-template-columns: 1fr; gap: 30px; }
      .enquiry-copy { position: static; }
      .cta-content { align-items: flex-start; flex-direction: column; gap: 23px; }
      .contact-grid { grid-template-columns: 1fr; gap: 28px; }
      .map-frame { min-height: 300px; }
      .footer-grid { grid-template-columns: repeat(2, 1fr); gap: 30px 24px; }
    }
    @media (max-width: 480px) {
      .container { width: calc(100% - 32px); }
      .hero-actions { align-items: stretch; flex-direction: column; }
      .hero-actions .button { width: 100%; }
      .services-grid, .destination-grid, .why-grid { grid-template-columns: 1fr; }
      .service-card { min-height: 0; }
      .service-card p { min-height: 0; }
      .destination-card { min-height: 320px; }
      .jobs-note { align-items: flex-start; flex-direction: column; }
      .mission-grid { grid-template-columns: 1fr; }
      .enquiry-form { grid-template-columns: 1fr; gap: 14px; padding: 21px 17px; }
      .field-full, .form-note, .form-status, .form-submit { grid-column: 1; }
      .form-submit { width: 100%; }
      .cta-actions { width: 100%; align-items: stretch; flex-direction: column; }
      .cta-actions .button { width: 100%; }
      .photo-gallery { grid-template-columns: repeat(2, 1fr); }
      .photo-gallery img { height: 170px; }
      .footer-grid { grid-template-columns: 1fr 1fr; gap: 27px 16px; }
      .footer-grid > :first-child { grid-column: 1 / -1; }
      .footer-bottom { align-items: flex-start; flex-direction: column; gap: 8px; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; }
    }
  </style>
</head>
<body id="top">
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
        <a href="{{ route('blog.index') }}">Blog</a>
        <a href="{{ route('visa-assistance') }}">Visa Assistance</a>
        <a href="{{ route('contact') }}">Contact Us</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero" aria-labelledby="hero-title">
      <div class="container hero-grid">
        <div class="hero-copy">
          <p class="eyebrow">Explore the world with Merene</p>
          <h1 id="hero-title">Planning to Travel <span>Abroad?</span></h1>
          <p class="hero-subtitle">Talk to our Nairobi team.</p>
          <p class="hero-description">Your international journey starts with the right guidance. Talk to our Nairobi team and let us help you make your travel plans a reality.</p>
          <div class="hero-actions">
            <a class="button" href="{{ route('contact') }}">Plan Your Trip <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
            <a class="button button-outline" href="https://wa.me/254798804305?text=Hello%20Merene%20Tour%20and%20Travel%2C%20I%27d%20like%20to%20talk%20about%20travel." target="_blank" rel="noopener noreferrer">Talk to Our Team</a>
          </div>
          <p class="hero-note"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><img class="country-flag" src="{{ asset('flags/ke.png') }}" alt="" aria-hidden="true">Personal travel guidance from Nairobi, Kenya</p>
        </div>
        <div class="hero-visual">
          <span class="hero-corner" aria-hidden="true"></span>
          @if ($galleryAssets->isNotEmpty())
            <div class="hero-carousel" data-hero-carousel role="region" aria-roledescription="carousel" aria-label="Merene travel photos">
              <img class="hero-photo" src="{{ $galleryAssets->first()['src'] }}" alt="{{ $galleryAssets->first()['alt'] }}" width="1200" height="1450" fetchpriority="high">
              @if ($galleryAssets->count() > 1)
                <div class="hero-carousel-controls">
                  <button type="button" data-carousel-previous aria-label="Previous photo">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                  </button>
                  <button type="button" data-carousel-toggle aria-label="Pause slideshow">
                    <svg class="icon" data-pause-icon viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14M16 5v14"/></svg>
                    <svg class="icon" data-play-icon viewBox="0 0 24 24" aria-hidden="true" hidden><path d="m8 5 11 7-11 7V5Z"/></svg>
                  </button>
                  <button type="button" data-carousel-next aria-label="Next photo">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                  </button>
                  <span class="hero-carousel-status" data-carousel-status aria-live="off">1 / {{ $galleryAssets->count() }}</span>
                </div>
              @endif
            </div>
          @else
            <img class="hero-photo" src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=82" alt="Airplane wing above the clouds on an international journey" width="1200" height="1450" fetchpriority="high">
          @endif
          <div class="hero-stamp"><strong>Go further.</strong><span>We'll help you plan the way.</span></div>
        </div>
      </div>
    </section>

    <div class="container intro-strip">
      <div class="intro-card">
        <p>Your journey to the world starts here. Let us help you plan your next international adventure with confidence.</p>
        <span><img class="country-flag" src="{{ asset('flags/ke.png') }}" alt="" aria-hidden="true"> Nairobi, Kenya&nbsp; · &nbsp;Here to help you plan</span>
      </div>
    </div>

    <section class="section" id="services" aria-labelledby="services-title">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow">Thoughtful travel support</p>
          <h2 id="services-title">Travel Solutions Designed Around You</h2>
          <p>From planning your journey to preparing for departure, we're here to make international travel easier.</p>
        </div>
        <div class="services-grid">
          <article class="service-card">
            <div class="service-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m2 16 20-8-7 14-4-7-9 1Z"/><path d="m11 15 5-5"/></svg></div>
            <h3>International Flight Booking</h3>
            <p>Explore flight options and plan the journey that works for you.</p>
            <a class="text-link" href="{{ route('services.show', ['service' => 'flight-booking']) }}">Learn More <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
          </article>
          <article class="service-card" id="visa-assistance">
            <div class="service-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h4"/><circle cx="15.5" cy="15.5" r="2.5"/></svg></div>
            <h3>Visa Assistance</h3>
            <p>Get guidance on visa application steps and documentation requirements.</p>
            <a class="text-link" href="{{ route('visa-assistance') }}">Learn More <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
          </article>
          <article class="service-card">
            <div class="service-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6M9 10h.01M15 10h.01"/></svg></div>
            <h3>Hotel Reservations</h3>
            <p>Find accommodation options to suit your destination and travel plans.</p>
            <a class="text-link" href="{{ route('services.show', ['service' => 'hotel-reservations']) }}">Learn More <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
          </article>
          <article class="service-card">
            <div class="service-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v3m0 12v3M3 12h3m12 0h3"/><circle cx="12" cy="12" r="7"/><path d="m10 10 5 2-5 2v-4Z"/></svg></div>
            <h3>Travel Consultation</h3>
            <p>Talk through your plans with our team and get personalised guidance.</p>
            <a class="text-link" href="{{ route('services.show', ['service' => 'travel-consultation']) }}">Learn More <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
          </article>
        </div>
        <aside class="jobs-note">
          <p>Looking into overseas work as well? Ask our team about current job enquiries and application requirements.</p>
          <a href="https://wa.me/254798804305?text=Hello%20Merene%2C%20I%27d%20like%20to%20ask%20about%20overseas%20job%20enquiries." target="_blank" rel="noopener noreferrer">Ask on WhatsApp ↗</a>
        </aside>
      </div>
    </section>

    <section class="section section-soft" id="destinations" aria-labelledby="destinations-title">
      <div class="container">
        <div class="section-heading center">
          <p class="eyebrow">A world of possibilities</p>
          <h2 id="destinations-title">Where Would You Like to Go?</h2>
          <p>Discover exciting international destinations and start planning your next adventure.</p>
        </div>
        <div class="destination-grid">
          <a class="destination-card" href="{{ route('destinations.show', ['destination' => 'dubai']) }}" aria-label="Plan a trip to Dubai, United Arab Emirates">
            <img src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=850&q=78" alt="Dubai skyline at dusk" width="850" height="1100" loading="lazy">
            <div class="destination-copy"><span class="destination-country"><img class="country-flag" src="{{ asset('flags/ae.png') }}" alt="" aria-hidden="true"> United Arab Emirates</span><h3>Dubai</h3><p>Discover city life, culture and desert horizons.</p><span class="destination-cta">Explore Destination <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div>
          </a>
          <a class="destination-card" href="{{ route('destinations.show', ['destination' => 'united-kingdom']) }}" aria-label="Plan a trip to the United Kingdom">
            <img src="https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=850&q=78" alt="London cityscape and the River Thames" width="850" height="1100" loading="lazy">
            <div class="destination-copy"><span class="destination-country"><img class="country-flag" src="{{ asset('flags/gb.png') }}" alt="" aria-hidden="true"> United Kingdom</span><h3>United Kingdom</h3><p>Explore historic landmarks and lively cities.</p><span class="destination-cta">Explore Destination <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div>
          </a>
          <a class="destination-card" href="{{ route('destinations.show', ['destination' => 'canada']) }}" aria-label="Plan a trip to Canada">
            <img src="https://images.unsplash.com/photo-1517935706615-2717063c2225?auto=format&fit=crop&w=850&q=78" alt="Toronto skyline across Lake Ontario" width="850" height="1100" loading="lazy">
            <div class="destination-copy"><span class="destination-country"><img class="country-flag" src="{{ asset('flags/ca.png') }}" alt="" aria-hidden="true"> Canada</span><h3>Canada</h3><p>Make room for vibrant cities and open spaces.</p><span class="destination-cta">Explore Destination <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div>
          </a>
          <a class="destination-card" href="{{ route('destinations.show', ['destination' => 'united-states']) }}" aria-label="Plan a trip to the United States">
            <img src="https://images.unsplash.com/photo-1485738422979-f5c462d49f74?auto=format&fit=crop&w=850&q=78" alt="The Statue of Liberty in New York Harbor" width="850" height="1100" loading="lazy">
            <div class="destination-copy"><span class="destination-country"><img class="country-flag" src="{{ asset('flags/us.png') }}" alt="" aria-hidden="true"> United States</span><h3>United States</h3><p>Find your next experience across a vast country.</p><span class="destination-cta">Explore Destination <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div>
          </a>
          <a class="destination-card" href="{{ route('destinations.show', ['destination' => 'france']) }}" aria-label="Plan a trip to France">
            <img src="https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&w=850&q=78" alt="Paris rooftops and the Eiffel Tower" width="850" height="1100" loading="lazy">
            <div class="destination-copy"><span class="destination-country"><img class="country-flag" src="{{ asset('flags/fr.png') }}" alt="" aria-hidden="true"> France</span><h3>France</h3><p>Take in celebrated sights, art and cuisine.</p><span class="destination-cta">Explore Destination <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div>
          </a>
          <a class="destination-card" href="{{ route('destinations.show', ['destination' => 'australia']) }}" aria-label="Plan a trip to Australia">
            <img src="https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?auto=format&fit=crop&w=850&q=78" alt="Sydney Harbour and the Sydney Opera House" width="850" height="1100" loading="lazy">
            <div class="destination-copy"><span class="destination-country"><img class="country-flag" src="{{ asset('flags/au.png') }}" alt="" aria-hidden="true"> Australia</span><h3>Australia</h3><p>Discover coastal cities and far-reaching landscapes.</p><span class="destination-cta">Explore Destination <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div>
          </a>
          <a class="destination-card" href="{{ route('destinations.show', ['destination' => 'rome']) }}" aria-label="Plan a trip to Rome, Italy">
            <img src="https://images.unsplash.com/photo-1552832230-c0197dd311b5?auto=format&fit=crop&w=850&q=78" alt="The Colosseum in Rome" width="850" height="1100" loading="lazy">
            <div class="destination-copy"><span class="destination-country"><img class="country-flag" src="{{ asset('flags/it.png') }}" alt="" aria-hidden="true"> Italy</span><h3>Rome</h3><p>Explore ancient landmarks, lively piazzas and Italian cuisine.</p><span class="destination-cta">Explore Destination <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div>
          </a>
          <a class="destination-card" href="{{ route('destinations.show', ['destination' => 'turkey']) }}" aria-label="Plan a trip to Turkey">
            <img src="https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?auto=format&fit=crop&w=850&q=78" alt="Istanbul skyline in Turkey" width="850" height="1100" loading="lazy">
            <div class="destination-copy"><span class="destination-country"><img class="country-flag" src="{{ asset('flags/tr.png') }}" alt="" aria-hidden="true"> Turkey</span><h3>Turkey</h3><p>Discover Istanbul, historic sites and the coastlines of Turkey.</p><span class="destination-cta">Explore Destination <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div>
          </a>
          <a class="destination-card" href="{{ route('destinations.show', ['destination' => 'saudi-arabia']) }}" aria-label="Plan a trip to Saudi Arabia">
            <img src="https://images.unsplash.com/photo-1586724237569-f3d0c1dee8c6?auto=format&fit=crop&w=850&q=78" alt="Architecture in Saudi Arabia" width="850" height="1100" loading="lazy">
            <div class="destination-copy"><span class="destination-country"><img class="country-flag" src="{{ asset('flags/sa.png') }}" alt="" aria-hidden="true"> Saudi Arabia</span><h3>Saudi Arabia</h3><p>Explore Saudi Arabia’s heritage, modern cities and cultural landmarks.</p><span class="destination-cta">Explore Destination <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div>
          </a>
        </div>
      </div>
    </section>

    <section class="section" id="about" aria-labelledby="about-title">
      <div class="container about-grid">
        <div class="about-visual">
          <img class="about-photo" src="{{ asset('about-us.jpeg') }}" alt="Merene team assisting a traveler at the airport in Nairobi" width="768" height="1024" loading="lazy">
          <span class="about-accent" aria-hidden="true"></span>
          <div class="about-caption"><strong>A little guidance goes a long way.</strong><span>Let's make your travel plans clearer.</span></div>
        </div>
        <div class="about-copy">
          <p class="eyebrow">A team by your side</p>
          <h2 id="about-title">Your Trusted Travel Partner in Nairobi</h2>
          <p>Merene Tour and Travel is a customer-focused travel agency in Nairobi, helping travellers plan international journeys with clear, personal guidance.</p>
          <p>Whether you're exploring flight options, preparing visa documents or looking for a place to stay, our team is here to help you understand your next steps.</p>
          <div class="mission-grid">
            <div class="mission-card"><strong>Our mission</strong><span>Make planning international travel feel more supported and straightforward.</span></div>
            <div class="mission-card"><strong>Our vision</strong><span>Help more travellers approach their journeys with confidence.</span></div>
          </div>
          <a class="button button-navy" href="{{ route('about') }}">Get to Know Us <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        </div>
      </div>
    </section>

    <section class="section section-soft" aria-labelledby="why-title">
      <div class="container">
        <div class="section-heading center">
          <p class="eyebrow">Support at every step</p>
          <h2 id="why-title">Why Travel With Merene?</h2>
          <p>Practical, personal support to help you move from an idea to a plan.</p>
        </div>
        <div class="why-grid">
          <article class="why-item"><div class="why-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5.5a3 3 0 0 1 0 5.8M18 14a5 5 0 0 1 3 4.6v1"/></svg></div><h3>Personalised Assistance</h3><p>Discuss your plans with a team ready to listen and help you explore options.</p></article>
          <article class="why-item"><div class="why-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4 6v5c0 5 3.5 8 8 10 4.5-2 8-5 8-10V6l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg></div><h3>Professional Travel Guidance</h3><p>Get clear information to help you make informed travel-planning decisions.</p></article>
          <article class="why-item"><div class="why-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v12H8l-4 4V5Z"/><path d="M8 9h8M8 13h5"/></svg></div><h3>Transparent Communication</h3><p>Ask questions and understand the steps involved in planning your journey.</p></article>
          <article class="why-item"><div class="why-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-8-4.4-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6.6-8 11-8 11Z"/></svg></div><h3>Dedicated Customer Support</h3><p>Reach out to our Nairobi team when you need a hand with your plans.</p></article>
        </div>
      </div>
    </section>

    <section class="section enquiry-section" id="enquiry" aria-labelledby="enquiry-title">
      <div class="container enquiry-grid">
        <div class="enquiry-copy">
          <p class="eyebrow">Start with a conversation</p>
          <h2 id="enquiry-title">Let's Plan Your Next Journey</h2>
          <p>Tell us a little about your plans. Our Nairobi team will get back to you by email to arrange a time to talk.</p>
          <div class="enquiry-contact">
            <a href="tel:+254798804305"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 3h3l1.5 5-2 1.5a14 14 0 0 0 5.5 5.5l1.5-2 5 1.5v3c0 1.1-.9 2-2 2C10 19.5 4.5 14 4.5 5c0-1.1.9-2 2-2Z"/></svg>0798 804 305</a>
            <a href="mailto:merenetravels@gmail.com"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>merenetravels@gmail.com</a>
          </div>
        </div>
        <form class="enquiry-form" id="travel-enquiry" action="/consultations" method="post">
          @csrf
          <div class="field"><label for="full-name">Full Name</label><input id="full-name" name="name" autocomplete="name" maxlength="100" placeholder="Your name" required></div>
          <div class="field"><label for="email">Email Address</label><input id="email" type="email" name="email" autocomplete="email" maxlength="254" placeholder="you@example.com" required></div>
          <div class="field"><label for="phone">Phone Number</label><input id="phone" type="tel" autocomplete="tel" maxlength="40" placeholder="+254 7XX XXX XXX" required></div>
          <div class="field"><label for="destination">Destination</label>
            <select id="destination" name="country" required>
              <option value="">Choose a destination</option>
              <option value="United Arab Emirates" data-flag="ae">United Arab Emirates</option><option value="United Kingdom" data-flag="gb">United Kingdom</option><option value="Canada" data-flag="ca">Canada</option><option value="United States" data-flag="us">United States</option><option value="France" data-flag="fr">France</option><option value="Australia" data-flag="au">Australia</option><option value="Germany" data-flag="de">Germany</option><option value="Italy" data-flag="it">Italy</option><option value="Poland" data-flag="pl">Poland</option><option value="Romania" data-flag="ro">Romania</option><option value="Saudi Arabia" data-flag="sa">Saudi Arabia</option><option value="Turkey" data-flag="tr">Turkey</option><option value="Qatar" data-flag="qa">Qatar</option><option value="Other country">Other country</option><option value="Undecided">Undecided</option>
            </select>
            <div class="selected-country-flag" id="destination-flag" data-flag-base="{{ asset('flags') }}/" hidden><img class="country-flag" alt="" aria-hidden="true"><span></span></div>
          </div>
          <div class="field" id="other-country-field" hidden><label for="other-country">Which country?</label><input id="other-country" name="otherCountry" maxlength="100" placeholder="Enter a country" disabled></div>
          <div class="field"><label for="departure-date">Departure Date</label><input id="departure-date" type="date"></div>
          <div class="field"><label for="travellers">Number of Travellers</label><input id="travellers" type="number" min="1" max="30" value="1" required></div>
          <div class="field field-full"><label for="assistance">Type of Assistance Required</label>
            <select id="assistance" required>
              <option value="">Choose the support you need</option><option>International flight booking</option><option>Visa assistance</option><option>Hotel reservations</option><option>Travel consultation</option><option>Multiple services</option><option>Other travel enquiry</option>
            </select>
          </div>
          <div class="field field-full"><label for="message">Additional Message</label><textarea id="message" maxlength="400" placeholder="Share any details that will help us understand your plans."></textarea></div>
          <input type="hidden" name="help" value="Travel enquiry details submitted from Merene homepage.">
          <p class="form-note">Your details will be used to respond to this travel enquiry.</p>
          <p class="form-status" id="form-status" role="status" aria-live="polite" hidden></p>
          <button class="button form-submit" type="submit">Send Travel Enquiry <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        </form>
      </div>
    </section>

    <section class="cta-band" aria-labelledby="cta-title">
      <div class="container cta-content">
        <div class="cta-copy">
          <p class="eyebrow">Your next chapter awaits</p>
          <h2 id="cta-title">Your Next Journey Starts With a Conversation.</h2>
          <p>Thinking about travelling abroad? Our Nairobi team is ready to help you take the next step.</p>
        </div>
        <div class="cta-actions">
          <a class="button" href="{{ route('contact') }}">Start Planning</a>
          <a class="button button-outline" href="{{ route('contact') }}">Contact Us</a>
        </div>
      </div>
    </section>

    <div class="published-content">
      @if ($poster)
        <section class="section" id="poster">
          <div class="container">
            <div class="section-heading">
              <p class="eyebrow">Merene update</p>
              <h2>{{ $poster->title }}</h2>
            </div>
            <img src="{{ route('media.show', $poster->id) }}" alt="{{ $poster->title }}" loading="lazy">
            <p style="white-space:pre-wrap">{{ $poster->body }}</p>
          </div>
        </section>
      @endif
      @if ($posts->isNotEmpty())
        <section class="section section-soft" id="blog">
          <div class="container">
            <div class="section-heading"><p class="eyebrow">Travel notes</p><h2>Merene Blog</h2></div>
            @foreach ($posts as $post)
              <article><h3>{{ $post->title }}</h3><p style="white-space:pre-wrap">{{ $post->body }}</p></article>
            @endforeach
            <a class="text-link" href="{{ route('blog.index') }}">Read all blog posts</a>
          </div>
        </section>
      @endif
    </div>

    <section class="section" id="contact" aria-labelledby="contact-title">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow">We're here in Nairobi</p>
          <h2 id="contact-title">Let's Talk About Your Plans</h2>
          <p>Get in touch with our team or visit us in the heart of Nairobi.</p>
        </div>
        <div class="contact-grid">
          <div class="contact-details">
            <div class="contact-item"><div class="service-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></div><div><strong>Visit our Nairobi office</strong><span>Laxmi Plaza, Biashara Street, 3rd Floor, Office 4</span></div></div>
            <div class="contact-item"><div class="service-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div><div><strong>Office hours</strong><span>Monday–Saturday, 8:00 a.m.–7:00 p.m.</span></div></div>
            <div class="contact-item"><div class="service-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 3h3l1.5 5-2 1.5a14 14 0 0 0 5.5 5.5l1.5-2 5 1.5v3c0 1.1-.9 2-2 2C10 19.5 4.5 14 4.5 5c0-1.1.9-2 2-2Z"/></svg></div><div><strong>Call us</strong><a href="tel:+254798804305">0798 804 305</a></div></div>
            <div class="contact-item"><div class="service-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg></div><div><strong>Email us</strong><a href="mailto:merenetravels@gmail.com">merenetravels@gmail.com</a></div></div>
            <div class="contact-item"><div class="service-icon"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20l1.1-4.7A8.5 8.5 0 1 1 20.5 11.5Z"/><path d="M8.5 8.5c.6 2.4 2.3 4.1 4.7 4.8"/></svg></div><div><strong>WhatsApp</strong><a href="https://wa.me/254798804305" target="_blank" rel="noopener noreferrer">Message our team</a></div></div>
          </div>
          <div>
            <iframe class="map-frame" title="Map showing Merene Tour and Travel at Laxmi Plaza, Biashara Street, Nairobi" src="https://maps.google.com/maps?q=Laxmi%20Plaza%2C%20Biashara%20Street%2C%20Nairobi%2C%20Kenya&amp;z=16&amp;output=embed" width="700" height="350" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <a class="map-link" href="https://www.google.com/maps/dir/?api=1&amp;destination=Laxmi%20Plaza%2C%20Biashara%20Street%2C%20Nairobi%2C%20Kenya" target="_blank" rel="noopener noreferrer">Get directions to our office ↗</a>
          </div>
        </div>
      </div>
    </section>

    <section class="section section-soft @if ($galleryAssets->isNotEmpty() || $gallery->isNotEmpty()) has-photos @endif" id="gallery" aria-labelledby="gallery-title">
      <div class="container">
        <div class="section-heading"><p class="eyebrow">Travel moments</p><h2 id="gallery-title">A Little Inspiration for the Road</h2></div>
        <div class="photo-gallery">
          @foreach ($galleryAssets as $photo)
            <img src="{{ $photo['src'] }}" alt="{{ $photo['alt'] }}" loading="lazy">
          @endforeach
          @foreach ($gallery as $photo)
            <img src="{{ route('media.show', $photo->id) }}" alt="{{ $photo->title }}" loading="lazy">
          @endforeach
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <a class="brand footer-brand" href="{{ route('home') }}" aria-label="Merene Tour and Travel home">
            <img src="{{ asset('MERENE LOGO.jpeg') }}" alt="" width="54" height="54">
            <span class="brand-name">Merene Tour and Travel<small>Your journey starts here</small></span>
          </a>
          <p class="footer-intro">Your journey to the world starts here. Talk to our Nairobi team about your international travel plans.</p>
          <a class="text-link footer-whatsapp" href="https://wa.me/254798804305" target="_blank" rel="noopener noreferrer">Chat with us on WhatsApp ↗</a>
        </div>
        <div class="footer-column"><h3>Explore</h3><nav class="footer-links" aria-label="Footer navigation"><a href="{{ route('about') }}">About Us</a><a href="{{ route('services') }}">Our Services</a><a href="{{ route('destinations') }}">Destinations</a><a href="{{ route('gallery') }}">Gallery</a><a href="{{ route('blog.index') }}">Blog</a><a href="{{ route('contact') }}">Contact Us</a></nav></div>
        <div class="footer-column"><h3>Our Services</h3><nav class="footer-links" aria-label="Footer services"><a href="{{ route('services.show', ['service' => 'flight-booking']) }}">Flight Booking</a><a href="{{ route('visa-assistance') }}">Visa Assistance</a><a href="{{ route('services.show', ['service' => 'hotel-reservations']) }}">Hotel Reservations</a><a href="{{ route('services.show', ['service' => 'travel-consultation']) }}">Travel Consultation</a></nav></div>
        <div class="footer-column"><h3>Contact</h3><div class="footer-links"><a href="tel:+254798804305">0798 804 305</a><a href="mailto:merenetravels@gmail.com">merenetravels@gmail.com</a><a href="{{ route('contact') }}"><img class="country-flag" src="{{ asset('flags/ke.png') }}" alt="" aria-hidden="true"> Nairobi, Kenya</a><a href="mailto:merenetravels@gmail.com?subject=Privacy%20Policy%20request">Privacy Policy — request a copy</a><a href="mailto:merenetravels@gmail.com?subject=Terms%20and%20Conditions%20request">Terms &amp; Conditions — request a copy</a></div></div>
      </div>
      <div class="footer-bottom"><p>© <span id="copyright-year">2026</span> Merene Tour and Travel. All rights reserved.</p><a class="admin-link" href="{{ route('login') }}">Admin Login</a></div>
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
    siteHeader.addEventListener("click", (event) => {
      if (event.target === siteHeader && menuButton.getAttribute("aria-expanded") === "true") setMenuOpen(false);
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape") setMenuOpen(false);
    });
    window.addEventListener("resize", () => {
      if (window.matchMedia("(min-width: 761px)").matches) setMenuOpen(false);
    });

    const heroCarousel = document.querySelector("[data-hero-carousel]");
    if (heroCarousel) {
      const heroPhotos = @json($galleryAssets->values());
      const heroImage = heroCarousel.querySelector(".hero-photo");
      const previousButton = heroCarousel.querySelector("[data-carousel-previous]");
      const nextButton = heroCarousel.querySelector("[data-carousel-next]");
      const toggleButton = heroCarousel.querySelector("[data-carousel-toggle]");
      const status = heroCarousel.querySelector("[data-carousel-status]");
      const pauseIcon = toggleButton.querySelector("[data-pause-icon]");
      const playIcon = toggleButton.querySelector("[data-play-icon]");
      let activePhoto = 0;
      let paused = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      let timer = null;
      let changing = false;

      function updateControls() {
        toggleButton.setAttribute("aria-label", paused ? "Play slideshow" : "Pause slideshow");
        pauseIcon.hidden = paused;
        playIcon.hidden = !paused;
      }

      function scheduleNextPhoto() {
        window.clearTimeout(timer);
        if (!paused && !document.hidden && !changing) {
          timer = window.setTimeout(() => showPhoto(activePhoto + 1), 5500);
        }
      }

      async function showPhoto(index) {
        if (changing || heroPhotos.length < 2) return;

        window.clearTimeout(timer);
        changing = true;
        const nextIndex = (index + heroPhotos.length) % heroPhotos.length;
        const nextPhoto = heroPhotos[nextIndex];
        const preloadedPhoto = new Image();
        preloadedPhoto.src = nextPhoto.src;

        try {
          await preloadedPhoto.decode();
        } catch (error) {
          console.error("Could not load a Merene gallery photo.", error);
          changing = false;
          scheduleNextPhoto();
          return;
        }

        heroImage.classList.add("is-changing");
        window.setTimeout(() => {
          heroImage.src = nextPhoto.src;
          heroImage.alt = nextPhoto.alt;
          activePhoto = nextIndex;
          status.textContent = `${activePhoto + 1} / ${heroPhotos.length}`;
          window.requestAnimationFrame(() => {
            heroImage.classList.remove("is-changing");
            changing = false;
            scheduleNextPhoto();
          });
        }, 220);
      }

      previousButton.addEventListener("click", () => showPhoto(activePhoto - 1));
      nextButton.addEventListener("click", () => showPhoto(activePhoto + 1));
      toggleButton.addEventListener("click", () => {
        paused = !paused;
        updateControls();
        scheduleNextPhoto();
      });
      document.addEventListener("visibilitychange", scheduleNextPhoto);
      updateControls();
      scheduleNextPhoto();
    }

    const destinationSelect = document.querySelector("#destination");
    const otherCountryField = document.querySelector("#other-country-field");
    const otherCountryInput = document.querySelector("#other-country");
    const destinationFlag = document.querySelector("#destination-flag");
    const destinationFlagImage = destinationFlag.querySelector("img");
    const destinationFlagName = destinationFlag.querySelector("span");
    function updateDestinationFlag() {
      const selectedOption = destinationSelect.options[destinationSelect.selectedIndex];
      const flagCode = selectedOption.dataset.flag;
      if (!flagCode) {
        destinationFlag.hidden = true;
        return;
      }

      destinationFlagImage.src = destinationFlag.dataset.flagBase + flagCode + ".png";
      destinationFlagName.textContent = selectedOption.value;
      destinationFlag.hidden = false;
    }

    destinationSelect.addEventListener("change", () => {
      const needsCountry = destinationSelect.value === "Other country";
      otherCountryField.hidden = !needsCountry;
      otherCountryInput.disabled = !needsCountry;
      otherCountryInput.required = needsCountry;
      updateDestinationFlag();
    });
    updateDestinationFlag();

    const departureDate = document.querySelector("#departure-date");
    const localToday = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    departureDate.min = localToday;

    const enquiryForm = document.querySelector("#travel-enquiry");
    const formStatus = document.querySelector("#form-status");
    const submitButton = enquiryForm.querySelector('button[type="submit"]');
    enquiryForm.addEventListener("submit", async (event) => {
      event.preventDefault();
      const details = [
        `Phone: ${document.querySelector("#phone").value.trim()}`,
        `Departure date: ${departureDate.value || "Not specified"}`,
        `Travellers: ${document.querySelector("#travellers").value}`,
        `Assistance: ${document.querySelector("#assistance").value}`,
        `Additional message: ${document.querySelector("#message").value.trim() || "None"}`
      ].join("\n");
      if (details.length > 600) {
        formStatus.textContent = "Please shorten your additional message and try again.";
        formStatus.className = "form-status error";
        formStatus.hidden = false;
        return;
      }
      enquiryForm.elements.namedItem("help").value = details;
      formStatus.hidden = true;
      submitButton.disabled = true;
      submitButton.textContent = "Sending your enquiry…";
      try {
        const response = await fetch(enquiryForm.action, {
          method: "POST",
          body: new URLSearchParams(new FormData(enquiryForm)),
          headers: { "Accept": "text/html" }
        });
        if (!response.ok || !response.url.endsWith("/consultation-received.html")) {
          const errorMessage = (await response.text()).trim();
          throw new Error(errorMessage || "We couldn't send your enquiry. Please try again or contact us directly.");
        }
        formStatus.textContent = "Thank you — your enquiry has been received. Our team will reply by email to arrange a time.";
        formStatus.className = "form-status success";
        formStatus.hidden = false;
        enquiryForm.reset();
        otherCountryField.hidden = true;
        otherCountryInput.disabled = true;
        departureDate.min = localToday;
      } catch (error) {
        formStatus.textContent = error.message || "We couldn't send your enquiry. Please try again or contact us directly.";
        formStatus.className = "form-status error";
        formStatus.hidden = false;
      } finally {
        submitButton.disabled = false;
        submitButton.innerHTML = 'Send Travel Enquiry <svg class="arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
      }
    });

    const photoGallery = document.querySelector("#gallery");
    if (photoGallery.querySelector("img")) photoGallery.classList.add("has-photos");
    document.querySelector("#copyright-year").textContent = String(new Date().getFullYear());
  </script>
</body>
</html>
