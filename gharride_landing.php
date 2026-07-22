<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- SEO Meta Tags -->
  <title>GharRide — Rent Homes & Vehicles Directly from Owners</title>
  <meta name="description" content="GharRide connects you directly with property and vehicle owners. No brokers, no commission. Find your perfect PG, apartment, bike or car rental today." />
  <meta name="keywords" content="property rental, vehicle rental, PG rental, apartment rental, bike rental, car rental, no broker, GharRide, home rental India" />
  <meta name="author" content="GharRide" />
  <meta name="robots" content="index, follow" />

  <!-- Open Graph / Social -->
  <meta property="og:type" content="website" />
  <meta property="og:title" content="GharRide — Rent Homes & Vehicles Directly from Owners" />
  <meta property="og:description" content="No brokers. No commission. Connect directly with owners for properties and vehicles." />
  <meta property="og:image" content="http://localhost:8080/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta property="og:url" content="http://localhost:8080/GharRide" />
  <meta name="twitter:image" content="http://localhost:8080/GharRide/frontend/assets/images/gharride_logo.png" />
  <meta name="twitter:card" content="summary_large_image" />

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="/GharRide/frontend/assets/images/gharride_logo.png" />

  <!-- Canonical -->
  <link rel="canonical" href="https://gharride.com" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />

  <!-- Font Awesome 4.7 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />

  <!-- Shared UI (modals + utilities) -->
  <link rel="stylesheet" href="frontend/assets/css/gharride-core.css" />

  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

  <style>
    /* ── DESIGN TOKENS ───────────────────────────────────────── */
    :root {
      --ink:       #1a1a2e;
      --ink-soft:  #3d3d56;
      --cream:     #faf8f3;
      --warm:      #f5f0e8;
      --gold:      #c9a84c;
      --gold-lt:   #e8c96d;
      --terracotta:#c0622f;
      --sky:       #3a7bd5;
      --sky-lt:    #eef3fc;
      --white:     #ffffff;
      --border:    rgba(0,0,0,0.08);
      --shadow-sm: 0 2px 12px rgba(0,0,0,0.07);
      --shadow-md: 0 8px 32px rgba(0,0,0,0.12);
      --shadow-lg: 0 24px 64px rgba(0,0,0,0.18);
      --radius:    16px;
      --radius-sm: 8px;
      --ff-head:   'Cormorant Garamond', Georgia, serif;
      --ff-body:   'DM Sans', sans-serif;
      --transition: 0.35s cubic-bezier(0.4,0,0.2,1);
    }

    /* ── RESET ──────────────────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: var(--ff-body);
      background: var(--cream);
      color: var(--ink);
      overflow-x: hidden;
      line-height: 1.6;
    }
    img { display: block; max-width: 100%; }
    a { text-decoration: none; color: inherit; }

    /* ── SCROLLBAR ──────────────────────────────────────────── */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: var(--cream); }
    ::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 3px; }

    /* ══════════════════════════════════════════════════════════
       NAVBAR
    ══════════════════════════════════════════════════════════ */
    .navbar {
      position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 5%;
      height: 72px;
      background: rgba(250,248,243,0.92);
      backdrop-filter: blur(14px);
      border-bottom: 1px solid var(--border);
      transition: box-shadow var(--transition);
    }
    .navbar.scrolled { box-shadow: var(--shadow-sm); }

    .nav-logo {
      display: flex;
      align-items: center;
      gap: 0.65rem;
      font-family: var(--ff-head);
      font-size: 1.75rem;
      font-weight: 700;
      letter-spacing: -0.5px;
      color: var(--ink);
      line-height: 1;
      white-space: nowrap;
    }
    .nav-logo img {
      width: auto;
      height: 1.4em;
      object-fit: contain;
      flex-shrink: 0;
    }
    .logo-text {
      display: inline-flex;
      align-items: center;
      gap: 0.15rem;
    }
    .nav-logo span { color: var(--gold); }

    .nav-links { display: flex; align-items: center; gap: 2rem; }
    .nav-links a {
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--ink-soft);
      transition: color var(--transition);
      letter-spacing: 0.02em;
    }
    .nav-links a:hover { color: var(--gold); }

    .nav-cta {
      display: flex; gap: 0.75rem; align-items: center;
    }
    .btn-outline {
      padding: 0.5rem 1.25rem;
      border: 1.5px solid var(--ink);
      border-radius: 50px;
      font-size: 0.85rem;
      font-weight: 500;
      color: var(--ink);
      transition: all var(--transition);
      font-family: var(--ff-body);
      cursor: pointer;
      background: transparent;
    }
    .btn-outline:hover { background: var(--ink); color: var(--white); }

    .btn-join {
      border-color: var(--gold);
      color: var(--gold);
    }
    .btn-join:hover { background: var(--gold); color: var(--white); }

    .btn-primary {
      padding: 0.5rem 1.4rem;
      border: none;
      border-radius: 50px;
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--white);
      background: var(--gold);
      transition: all var(--transition);
      font-family: var(--ff-body);
      cursor: pointer;
    }
    .btn-primary:hover { background: var(--terracotta); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(201,168,76,0.4); }

    /* ══════════════════════════════════════════════════════════
       HERO
    ══════════════════════════════════════════════════════════ */
    .hero {
      min-height: 100vh;
      position: relative;
      display: flex; align-items: center;
      padding: 100px 5% 60px;
      overflow: hidden;
    }

    .hero-bg {
      position: absolute; inset: 0; z-index: 0;
    }
    .hero-bg img {
      width: 100%; height: 100%;
      object-fit: cover;
      object-position: center 30%;
      transition: opacity 0.8s ease, transform 0.8s ease;
    }
    .hero-overlay {
      position: absolute; inset: 0;
      background: linear-gradient(105deg, rgba(26,26,46,0.82) 0%, rgba(26,26,46,0.45) 55%, rgba(26,26,46,0.15) 100%);
    }

    .hero-content {
      position: relative; z-index: 2;
      max-width: 720px;
    }

    .hero-eyebrow {
      display: inline-flex; align-items: center; gap: 0.5rem;
      font-size: 0.8rem;
      font-weight: 600;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--gold-lt);
      margin-bottom: 1.25rem;
      opacity: 0;
      animation: fadeInUp 0.7s 0.2s forwards;
    }
    .hero-eyebrow::before {
      content: '';
      width: 28px; height: 2px;
      background: var(--gold-lt);
      display: block;
    }

    .hero-title {
      font-family: var(--ff-head);
      font-size: clamp(2.8rem, 6vw, 5.2rem);
      font-weight: 700;
      color: var(--white);
      line-height: 1.05;
      letter-spacing: -1px;
      margin-bottom: 1.25rem;
      opacity: 0;
      animation: fadeInUp 0.7s 0.35s forwards;
    }
    .hero-title em {
      font-style: italic;
      color: var(--gold-lt);
    }

    .hero-sub {
      font-size: 1.05rem;
      font-weight: 300;
      color: rgba(255,255,255,0.78);
      max-width: 480px;
      margin-bottom: 2.5rem;
      opacity: 0;
      animation: fadeInUp 0.7s 0.5s forwards;
    }

    /* Toggle */
    .mode-toggle {
      display: inline-flex;
      background: rgba(255,255,255,0.12);
      backdrop-filter: blur(8px);
      border: 1px solid rgba(255,255,255,0.25);
      border-radius: 50px;
      padding: 4px;
      margin-bottom: 1.75rem;
      opacity: 0;
      animation: fadeInUp 0.7s 0.45s forwards;
    }
    .toggle-btn {
      padding: 0.5rem 1.5rem;
      border-radius: 50px;
      border: none;
      font-family: var(--ff-body);
      font-size: 0.875rem;
      font-weight: 500;
      color: rgba(255,255,255,0.7);
      background: transparent;
      cursor: pointer;
      transition: all var(--transition);
      display: flex; align-items: center; gap: 0.4rem;
    }
    .toggle-btn.active {
      background: var(--white);
      color: var(--ink);
      box-shadow: 0 2px 10px rgba(0,0,0,0.15);
    }
    .toggle-btn i { font-size: 0.85rem; }

    /* Search Bar */
    .search-bar {
      background: var(--white);
      border-radius: var(--radius);
      display: flex;
      align-items: stretch;
      overflow: hidden;
      box-shadow: var(--shadow-lg);
      max-width: 660px;
      opacity: 0;
      animation: fadeInUp 0.7s 0.65s forwards;
    }
    .search-field {
      flex: 1;
      display: flex; align-items: center;
      padding: 0 1.25rem;
      border-right: 1px solid var(--border);
      gap: 0.75rem;
      min-width: 0;
    }
    .search-field i { color: var(--gold); font-size: 1rem; flex-shrink: 0; }
    .search-field input {
      border: none; outline: none;
      font-family: var(--ff-body);
      font-size: 0.9rem;
      color: var(--ink);
      background: transparent;
      width: 100%;
      padding: 1.1rem 0;
    }
    .search-field input::placeholder { color: #aaa; }
    .search-divider { width: 1px; background: var(--border); align-self: stretch; }

    .search-select-wrap {
      display: flex; align-items: center;
      padding: 0 1.25rem;
      border-right: 1px solid var(--border);
      gap: 0.5rem;
    }
    .search-select-wrap i { color: var(--gold); font-size: 1rem; }
    .search-select-wrap select {
      border: none; outline: none;
      font-family: var(--ff-body);
      font-size: 0.9rem;
      color: var(--ink);
      background: transparent;
      cursor: pointer;
      padding: 1.1rem 0;
    }

    .search-btn {
      padding: 0 2rem;
      background: var(--gold);
      border: none;
      color: var(--white);
      font-family: var(--ff-body);
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      transition: background var(--transition);
      letter-spacing: 0.03em;
      white-space: nowrap;
    }
    .search-btn:hover { background: var(--terracotta); }

    /* Stats strip */
    .hero-stats {
      display: flex; gap: 2rem;
      margin-top: 2.25rem;
      opacity: 0;
      animation: fadeInUp 0.7s 0.8s forwards;
    }
    .stat-item { color: rgba(255,255,255,0.9); }
    .stat-number {
      font-family: var(--ff-head);
      font-size: 1.6rem;
      font-weight: 700;
      color: var(--white);
      line-height: 1;
    }
    .stat-label {
      font-size: 0.75rem;
      letter-spacing: 0.05em;
      color: rgba(255,255,255,0.6);
      text-transform: uppercase;
      margin-top: 2px;
    }
    .stat-sep { width: 1px; background: rgba(255,255,255,0.2); align-self: stretch; }

    /* Scroll cue */
    .scroll-cue {
      position: absolute; bottom: 2rem; left: 50%;
      transform: translateX(-50%);
      z-index: 2;
      display: flex; flex-direction: column; align-items: center;
      gap: 6px;
      color: rgba(255,255,255,0.5);
      font-size: 0.7rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      animation: bounce 2s infinite;
    }
    .scroll-cue i { font-size: 1rem; }

    /* ══════════════════════════════════════════════════════════
       TRUST BAR
    ══════════════════════════════════════════════════════════ */
    .trust-bar {
      background: var(--ink);
      padding: 1rem 5%;
      display: flex; align-items: center; justify-content: center;
      gap: 3rem;
      overflow: hidden;
    }
    .trust-item {
      display: flex; align-items: center; gap: 0.6rem;
      color: rgba(255,255,255,0.65);
      font-size: 0.82rem;
      font-weight: 500;
      white-space: nowrap;
    }
    .trust-item i { color: var(--gold); font-size: 1rem; }

    /* ══════════════════════════════════════════════════════════
       SECTION UTILITIES
    ══════════════════════════════════════════════════════════ */
    .section { padding: 5rem 5%; }
    .section-label {
      font-size: 0.75rem;
      font-weight: 600;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 0.5rem;
    }
    .section-title {
      font-family: var(--ff-head);
      font-size: clamp(2rem, 4vw, 3.2rem);
      font-weight: 700;
      color: var(--ink);
      line-height: 1.1;
      letter-spacing: -0.5px;
    }
    .section-title em { font-style: italic; color: var(--terracotta); }
    .section-sub {
      margin-top: 0.75rem;
      font-size: 1rem;
      color: var(--ink-soft);
      max-width: 520px;
      font-weight: 300;
    }

    /* ══════════════════════════════════════════════════════════
       FEATURED LISTINGS
    ══════════════════════════════════════════════════════════ */
    .listings-section { background: var(--cream); }

    .listings-header {
      display: flex; align-items: flex-end;
      justify-content: space-between;
      margin-bottom: 2.5rem;
      flex-wrap: wrap; gap: 1rem;
    }

    .listings-tabs {
      display: flex; gap: 0.5rem;
      margin-top: 1.25rem;
    }
    .tab-pill {
      padding: 0.45rem 1.1rem;
      border-radius: 50px;
      font-size: 0.82rem;
      font-weight: 500;
      border: 1.5px solid var(--border);
      color: var(--ink-soft);
      background: transparent;
      cursor: pointer;
      transition: all var(--transition);
      font-family: var(--ff-body);
    }
    .tab-pill.active, .tab-pill:hover {
      background: var(--ink);
      color: var(--white);
      border-color: var(--ink);
    }

    .view-all {
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--gold);
      display: flex; align-items: center; gap: 0.4rem;
      transition: gap var(--transition);
      white-space: nowrap;
    }
    .view-all:hover { gap: 0.7rem; }

    /* Cards Grid */
    .cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 1.5rem;
    }

    .listing-card {
      background: var(--white);
      border-radius: var(--radius);
      overflow: hidden;
      border: 1px solid var(--border);
      transition: transform var(--transition), box-shadow var(--transition);
      cursor: pointer;
    }
    .listing-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-lg);
    }

    .card-img-wrap {
      position: relative; overflow: hidden;
      aspect-ratio: 16/10;
    }
    .card-img-wrap img {
      width: 100%; height: 100%;
      object-fit: cover;
      transition: transform 0.6s ease;
    }
    .listing-card:hover .card-img-wrap img { transform: scale(1.06); }

    .card-badge {
      position: absolute; top: 12px; left: 12px;
      padding: 0.3rem 0.75rem;
      border-radius: 50px;
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 0.06em;
      text-transform: uppercase;
    }
    .badge-prop { background: var(--gold); color: var(--white); }
    .badge-veh  { background: var(--sky); color: var(--white); }
    .badge-new  { background: var(--terracotta); color: var(--white); }

    .card-fav {
      position: absolute; top: 12px; right: 12px;
      width: 34px; height: 34px;
      border-radius: 50%;
      background: rgba(255,255,255,0.9);
      display: flex; align-items: center; justify-content: center;
      transition: all var(--transition);
      border: none; cursor: pointer;
    }
    .card-fav i { color: var(--ink-soft); font-size: 0.85rem; transition: color var(--transition); }
    .card-fav:hover i { color: #e74c3c; }

    .card-body { padding: 1.25rem; }

    .card-location {
      font-size: 0.75rem;
      color: var(--ink-soft);
      display: flex; align-items: center; gap: 0.35rem;
      margin-bottom: 0.4rem;
    }
    .card-location i { color: var(--gold); }

    .card-title {
      font-family: var(--ff-head);
      font-size: 1.2rem;
      font-weight: 600;
      color: var(--ink);
      margin-bottom: 0.75rem;
      line-height: 1.25;
    }

    .card-meta {
      display: flex; gap: 1rem;
      margin-bottom: 1rem;
    }
    .meta-tag {
      font-size: 0.76rem;
      color: var(--ink-soft);
      display: flex; align-items: center; gap: 0.3rem;
    }
    .meta-tag i { color: var(--gold); font-size: 0.78rem; }

    .card-footer {
      display: flex; align-items: center; justify-content: space-between;
      padding-top: 1rem;
      border-top: 1px solid var(--border);
    }
    .card-price {
      font-family: var(--ff-head);
      font-size: 1.35rem;
      font-weight: 700;
      color: var(--ink);
    }
    .card-price sup {
      font-size: 0.75rem;
      font-family: var(--ff-body);
      font-weight: 500;
      vertical-align: super;
    }
    .card-price sub {
      font-size: 0.7rem;
      font-family: var(--ff-body);
      font-weight: 400;
      color: var(--ink-soft);
    }
    .card-rating {
      display: flex; align-items: center; gap: 0.3rem;
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--ink-soft);
    }
    .card-rating i { color: var(--gold); }

    /* vehicle panel */
    #vehicles-panel { display: none; }

    /* ══════════════════════════════════════════════════════════
       HOW IT WORKS
    ══════════════════════════════════════════════════════════ */
    .how-section { background: var(--warm); }
    .how-section .section { padding: 5rem 5%; }

    .steps-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.5rem;
      margin-top: 3rem;
      position: relative;
    }
    .steps-grid::before {
      content: '';
      position: absolute;
      top: 44px;
      left: calc(12.5% + 40px);
      right: calc(12.5% + 40px);
      height: 1.5px;
      background: repeating-linear-gradient(90deg, var(--gold) 0, var(--gold) 10px, transparent 10px, transparent 20px);
    }

    .step-card {
      text-align: center;
      padding: 2rem 1.5rem;
      position: relative;
      background: var(--white);
      border-radius: var(--radius);
      border: 1px solid var(--border);
      transition: box-shadow var(--transition);
    }
    .step-card:hover { box-shadow: var(--shadow-md); }

    .step-num {
      width: 56px; height: 56px;
      border-radius: 50%;
      background: var(--gold);
      color: var(--white);
      font-family: var(--ff-head);
      font-size: 1.4rem;
      font-weight: 700;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 1.25rem;
      position: relative; z-index: 1;
    }
    .step-icon {
      font-size: 1.1rem;
      color: var(--ink);
      margin-bottom: 1rem;
    }
    .step-title {
      font-family: var(--ff-head);
      font-size: 1.15rem;
      font-weight: 600;
      margin-bottom: 0.6rem;
      color: var(--ink);
    }
    .step-desc { font-size: 0.875rem; color: var(--ink-soft); line-height: 1.6; }

    /* ══════════════════════════════════════════════════════════
       SHOWCASE (SPLIT SECTION)
    ══════════════════════════════════════════════════════════ */
    .showcase-section {
      display: grid;
      grid-template-columns: 1fr 1fr;
      min-height: 520px;
    }
    .showcase-pane {
      position: relative;
      overflow: hidden;
      display: flex; align-items: flex-end;
      padding: 3rem;
    }
    .showcase-pane img {
      position: absolute; inset: 0;
      width: 100%; height: 100%;
      object-fit: cover;
      transition: transform 0.7s ease;
    }
    .showcase-pane:hover img { transform: scale(1.04); }
    .showcase-overlay {
      position: absolute; inset: 0;
      background: linear-gradient(0deg, rgba(26,26,46,0.82) 0%, rgba(26,26,46,0.15) 60%);
    }
    .showcase-body { position: relative; z-index: 2; }
    .showcase-tag {
      display: inline-block;
      padding: 0.3rem 0.8rem;
      border-radius: 50px;
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 0.75rem;
    }
    .tag-prop { background: var(--gold); color: var(--white); }
    .tag-veh  { background: var(--sky); color: var(--white); }
    .showcase-title {
      font-family: var(--ff-head);
      font-size: clamp(1.6rem, 3vw, 2.4rem);
      font-weight: 700;
      color: var(--white);
      line-height: 1.1;
      margin-bottom: 0.75rem;
    }
    .showcase-desc {
      font-size: 0.9rem;
      color: rgba(255,255,255,0.75);
      margin-bottom: 1.25rem;
      max-width: 340px;
    }
    .btn-ghost {
      display: inline-flex; align-items: center; gap: 0.5rem;
      padding: 0.6rem 1.4rem;
      border-radius: 50px;
      border: 1.5px solid rgba(255,255,255,0.6);
      color: var(--white);
      font-size: 0.85rem;
      font-weight: 500;
      font-family: var(--ff-body);
      cursor: pointer;
      background: transparent;
      transition: all var(--transition);
    }
    .btn-ghost:hover { background: var(--white); color: var(--ink); border-color: var(--white); }

    /* ══════════════════════════════════════════════════════════
       TESTIMONIALS
    ══════════════════════════════════════════════════════════ */
    .testi-section { background: var(--cream); }
    .testi-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.5rem;
      margin-top: 3rem;
    }
    .testi-card {
      background: var(--white);
      border-radius: var(--radius);
      padding: 2rem;
      border: 1px solid var(--border);
      transition: box-shadow var(--transition);
    }
    .testi-card:hover { box-shadow: var(--shadow-md); }

    .testi-stars { color: var(--gold); margin-bottom: 1rem; font-size: 0.85rem; }
    .testi-text {
      font-family: var(--ff-head);
      font-size: 1.1rem;
      font-style: italic;
      color: var(--ink);
      line-height: 1.5;
      margin-bottom: 1.5rem;
    }
    .testi-author { display: flex; align-items: center; gap: 0.75rem; }
    .testi-avatar {
      width: 42px; height: 42px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--gold);
    }
    .testi-name { font-weight: 600; font-size: 0.9rem; color: var(--ink); }
    .testi-role { font-size: 0.75rem; color: var(--ink-soft); }

    /* ══════════════════════════════════════════════════════════
       CTA BANNER
    ══════════════════════════════════════════════════════════ */
    .cta-section {
      background: var(--ink);
      padding: 5rem 5%;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .cta-section::before {
      content: '';
      position: absolute;
      top: -80px; right: -80px;
      width: 400px; height: 400px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(201,168,76,0.12) 0%, transparent 70%);
    }
    .cta-title {
      font-family: var(--ff-head);
      font-size: clamp(2rem, 5vw, 3.8rem);
      font-weight: 700;
      color: var(--white);
      line-height: 1.08;
      margin-bottom: 1rem;
    }
    .cta-title em { font-style: italic; color: var(--gold-lt); }
    .cta-sub {
      font-size: 1rem;
      color: rgba(255,255,255,0.6);
      max-width: 480px;
      margin: 0 auto 2.5rem;
    }
    .cta-btns { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
    .btn-gold {
      padding: 0.85rem 2.2rem;
      border: none;
      border-radius: 50px;
      background: var(--gold);
      color: var(--white);
      font-family: var(--ff-body);
      font-size: 0.95rem;
      font-weight: 600;
      cursor: pointer;
      transition: all var(--transition);
    }
    .btn-gold:hover { background: var(--gold-lt); color: var(--ink); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(201,168,76,0.4); }
    .btn-white-outline {
      padding: 0.85rem 2.2rem;
      border: 1.5px solid rgba(255,255,255,0.35);
      border-radius: 50px;
      background: transparent;
      color: var(--white);
      font-family: var(--ff-body);
      font-size: 0.95rem;
      font-weight: 500;
      cursor: pointer;
      transition: all var(--transition);
    }
    .btn-white-outline:hover { background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.7); }

    /* ══════════════════════════════════════════════════════════
       FOOTER
    ══════════════════════════════════════════════════════════ */
    footer {
      background: #0f0f1e;
      color: rgba(255,255,255,0.55);
      padding: 4rem 5% 2rem;
    }
    .footer-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 3rem;
      padding-bottom: 3rem;
      border-bottom: 1px solid rgba(255,255,255,0.08);
      margin-bottom: 2rem;
    }
    .footer-brand { }
    .footer-logo {
      font-family: var(--ff-head);
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--white);
      margin-bottom: 1rem;
    }
    .footer-logo span { color: var(--gold); }
    .footer-tagline { font-size: 0.875rem; line-height: 1.7; max-width: 280px; }
    .footer-socials { display: flex; gap: 0.75rem; margin-top: 1.5rem; }
    .social-icon {
      width: 36px; height: 36px;
      border-radius: 50%;
      border: 1px solid rgba(255,255,255,0.15);
      display: flex; align-items: center; justify-content: center;
      color: rgba(255,255,255,0.55);
      font-size: 0.8rem;
      transition: all var(--transition);
      cursor: pointer;
    }
    .social-icon:hover { border-color: var(--gold); color: var(--gold); }
    .footer-col h4 {
      font-size: 0.8rem;
      font-weight: 600;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--white);
      margin-bottom: 1.25rem;
    }
    .footer-col ul { list-style: none; }
    .footer-col li { margin-bottom: 0.65rem; }
    .footer-col a {
      font-size: 0.875rem;
      color: rgba(255,255,255,0.5);
      transition: color var(--transition);
    }
    .footer-col a:hover { color: var(--gold); }
    .footer-bottom {
      display: flex; align-items: center; justify-content: space-between;
      font-size: 0.8rem;
      flex-wrap: wrap; gap: 1rem;
    }
    .footer-bottom-links { display: flex; gap: 1.5rem; }
    .footer-bottom-links a { color: rgba(255,255,255,0.4); }
    .footer-bottom-links a:hover { color: var(--gold); }

    /* ══════════════════════════════════════════════════════════
       ANIMATIONS
    ══════════════════════════════════════════════════════════ */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(28px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes bounce {
      0%, 100% { transform: translateX(-50%) translateY(0); }
      50%       { transform: translateX(-50%) translateY(8px); }
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to   { opacity: 1; }
    }

    .reveal {
      opacity: 0;
      transform: translateY(32px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .reveal.visible {
      opacity: 1;
      transform: none;
    }
    .reveal-delay-1 { transition-delay: 0.1s; }
    .reveal-delay-2 { transition-delay: 0.2s; }
    .reveal-delay-3 { transition-delay: 0.3s; }
    .reveal-delay-4 { transition-delay: 0.4s; }

    /* ══════════════════════════════════════════════════════════
       RESPONSIVE
    ══════════════════════════════════════════════════════════ */
    @media (max-width: 1024px) {
      .steps-grid::before { display: none; }
      .showcase-section { grid-template-columns: 1fr; }
      .footer-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 768px) {
      .nav-links { display: none; }
      .hero-stats { gap: 1.25rem; }
      .trust-bar { gap: 1.5rem; flex-wrap: wrap; justify-content: flex-start; padding: 1rem 5%; }
      .search-bar { flex-direction: column; border-radius: var(--radius-sm); }
      .search-field, .search-select-wrap { border-right: none; border-bottom: 1px solid var(--border); }
      .search-btn { padding: 1rem; }
      .footer-grid { grid-template-columns: 1fr; }
      .listings-header { flex-direction: column; align-items: flex-start; }
    }
  </style>
</head>

<body>

<!-- ══ NAVBAR ══════════════════════════════════════════════════ -->
<nav class="navbar" id="mainNav" role="navigation" aria-label="Main Navigation">
  <a href="/GharRide" class="nav-logo" aria-label="GharRide">
    <img src="/GharRide/frontend/assets/images/gharride_logo.png" alt="GharRide" />
    <span class="logo-text">Ghar<span>Ride</span></span>
  </a>

  <div class="nav-links">
    <a href="#listings">Properties</a>
    <a href="#listings">Vehicles</a>
    <a href="#how">How it Works</a>
    <a href="#about">About</a>
  </div>

  <div class="nav-cta">
    <a class="btn-outline btn-join" href="frontend/pricing.php">Join</a>
    <a class="btn-outline" href="frontend/login.php">Log In</a>
    <a class="btn-primary" href="frontend/signup.php">
      <i class="fa fa-user-plus"></i>&nbsp; Sign Up
    </a>
  </div>
</nav>

<!-- ══ HERO ════════════════════════════════════════════════════ -->
<header class="hero" role="banner">
  <div class="hero-bg">
    <img id="heroBgImg"
      src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1800&auto=format&fit=crop&q=80"
      alt="Beautiful home interior"
      fetchpriority="high" />
  </div>
  <div class="hero-overlay"></div>

  <div class="hero-content">
    <p class="hero-eyebrow">Zero Brokers · Zero Commission</p>

    <h1 class="hero-title" id="heroTitle">
      Find Your Perfect<br><em>Home or Ride</em>
    </h1>

    <p class="hero-sub" id="heroSub">
      Connect directly with owners. Rent verified properties, bikes &amp; cars without any middlemen.
    </p>

    <!-- Mode Toggle -->
    <div class="mode-toggle" role="tablist" aria-label="Rental type">
      <button class="toggle-btn active" id="toggleProp" role="tab" aria-selected="true"
        onclick="switchMode('property')">
        <i class="fa fa-home"></i> Properties
      </button>
      <button class="toggle-btn" id="toggleVeh" role="tab" aria-selected="false"
        onclick="switchMode('vehicle')">
        <i class="fa fa-car"></i> Vehicles
      </button>
    </div>

    <!-- Search -->
    <div class="search-bar" role="search" aria-label="Listing search">
      <div class="search-field">
        <i class="fa fa-map-marker" aria-hidden="true"></i>
        <input type="text" id="locationInput" placeholder="Enter city or locality…" aria-label="Location" />
      </div>
      <div class="search-select-wrap" id="searchFilter1">
        <i class="fa fa-building" aria-hidden="true"></i>
        <select id="filterSelect1" aria-label="Property type">
          <option value="">Any Type</option>
          <option>1 BHK</option>
          <option>2 BHK</option>
          <option>3 BHK</option>
          <option>PG / Hostel</option>
          <option>Studio</option>
        </select>
      </div>
      <div class="search-select-wrap" id="searchFilter2">
        <i class="fa fa-rupee" aria-hidden="true"></i>
        <select id="filterSelect2" aria-label="Budget range">
          <option value="">Any Budget</option>
          <option>Under ₹5,000</option>
          <option>₹5,000 – ₹10,000</option>
          <option>₹10,000 – ₹20,000</option>
          <option>₹20,000+</option>
        </select>
      </div>
      <button class="search-btn" aria-label="Search listings">
        <i class="fa fa-search"></i>&nbsp; Search
      </button>
    </div>

    <!-- Stats -->
    <div class="hero-stats" aria-label="Platform statistics">
      <div class="stat-item">
        <div class="stat-number">12K+</div>
        <div class="stat-label">Properties</div>
      </div>
      <div class="stat-sep"></div>
      <div class="stat-item">
        <div class="stat-number">8K+</div>
        <div class="stat-label">Vehicles</div>
      </div>
      <div class="stat-sep"></div>
      <div class="stat-item">
        <div class="stat-number">30K+</div>
        <div class="stat-label">Happy Renters</div>
      </div>
      <div class="stat-sep"></div>
      <div class="stat-item">
        <div class="stat-number">0</div>
        <div class="stat-label">Broker Fees</div>
      </div>
    </div>
  </div>

  <div class="scroll-cue" aria-hidden="true">
    <span>Scroll</span>
    <i class="fa fa-chevron-down"></i>
  </div>
</header>

<!-- ══ TRUST BAR ═══════════════════════════════════════════════ -->
<div class="trust-bar" aria-label="Trust indicators">
  <div class="trust-item"><i class="fa fa-shield" aria-hidden="true"></i> KYC Verified Listings</div>
  <div class="trust-item"><i class="fa fa-lock" aria-hidden="true"></i> Secure Escrow Payments</div>
  <div class="trust-item"><i class="fa fa-star" aria-hidden="true"></i> 4.8★ Avg. Rating</div>
  <div class="trust-item"><i class="fa fa-headphones" aria-hidden="true"></i> 24/7 Support</div>
  <div class="trust-item"><i class="fa fa-check-circle" aria-hidden="true"></i> No Hidden Charges</div>
</div>

<!-- ══ FEATURED LISTINGS ════════════════════════════════════════ -->
<section class="section listings-section" id="listings" aria-labelledby="listingsHeading">
  <div class="listings-header">
    <div>
      <p class="section-label">Featured Listings</p>
      <h2 class="section-title" id="listingsHeading">
        Discover <em>Verified</em> Spaces
      </h2>
      <div class="listings-tabs" role="tablist" aria-label="Listing category filter">
        <button class="tab-pill active" onclick="filterCards('all',this)" role="tab">All</button>
        <button class="tab-pill" onclick="filterCards('prop',this)" role="tab" id="propTabMain">Properties</button>
        <button class="tab-pill" onclick="filterCards('veh',this)" role="tab">Vehicles</button>
        <button class="tab-pill" onclick="filterCards('new',this)" role="tab">New</button>
      </div>
    </div>
    <a href="#" class="view-all" aria-label="View all listings">
      View All Listings <i class="fa fa-arrow-right" aria-hidden="true"></i>
    </a>
  </div>

  <div class="cards-grid" id="cardsGrid">

    <!-- Property Card 1 -->
    <article class="listing-card reveal" data-cat="prop" aria-label="2 BHK Apartment in Banjara Hills">
      <div class="card-img-wrap">
        <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&auto=format&fit=crop&q=75"
          alt="Modern 2BHK apartment living room" loading="lazy" />
        <span class="card-badge badge-prop">Property</span>
        <button class="card-fav" aria-label="Save to favourites"><i class="fa fa-heart-o"></i></button>
      </div>
      <div class="card-body">
        <p class="card-location"><i class="fa fa-map-marker"></i> Banjara Hills, Hyderabad</p>
        <h3 class="card-title">Spacious 2 BHK Apartment</h3>
        <div class="card-meta">
          <span class="meta-tag"><i class="fa fa-bed"></i> 2 BHK</span>
          <span class="meta-tag"><i class="fa fa-bath"></i> 2 Bath</span>
          <span class="meta-tag"><i class="fa fa-wifi"></i> WiFi</span>
        </div>
        <div class="card-footer">
          <div class="card-price"><sup>₹</sup>14,500<sub>/mo</sub></div>
          <div class="card-rating"><i class="fa fa-star"></i> 4.8 <span>(32)</span></div>
        </div>
      </div>
    </article>

    <!-- Vehicle Card 1 -->
    <article class="listing-card reveal reveal-delay-1" data-cat="veh" aria-label="Royal Enfield Meteor 350">
      <div class="card-img-wrap">
        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&auto=format&fit=crop&q=75"
          alt="Royal Enfield motorcycle parked on road" loading="lazy" />
        <span class="card-badge badge-veh">Vehicle</span>
        <button class="card-fav" aria-label="Save to favourites"><i class="fa fa-heart-o"></i></button>
      </div>
      <div class="card-body">
        <p class="card-location"><i class="fa fa-map-marker"></i> Jubilee Hills, Hyderabad</p>
        <h3 class="card-title">Royal Enfield Meteor 350</h3>
        <div class="card-meta">
          <span class="meta-tag"><i class="fa fa-tachometer"></i> 350cc</span>
          <span class="meta-tag"><i class="fa fa-road"></i> 12K km</span>
          <span class="meta-tag"><i class="fa fa-gas-pump fa-fw"></i> Petrol</span>
        </div>
        <div class="card-footer">
          <div class="card-price"><sup>₹</sup>699<sub>/day</sub></div>
          <div class="card-rating"><i class="fa fa-star"></i> 4.9 <span>(18)</span></div>
        </div>
      </div>
    </article>

    <!-- Property Card 2 -->
    <article class="listing-card reveal reveal-delay-2" data-cat="prop new" aria-label="Studio PG in Gachibowli">
      <div class="card-img-wrap">
        <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=600&auto=format&fit=crop&q=75"
          alt="Clean studio PG room with modern furnishing" loading="lazy" />
        <span class="card-badge badge-new">New</span>
        <button class="card-fav" aria-label="Save to favourites"><i class="fa fa-heart-o"></i></button>
      </div>
      <div class="card-body">
        <p class="card-location"><i class="fa fa-map-marker"></i> Gachibowli, Hyderabad</p>
        <h3 class="card-title">Furnished Studio PG</h3>
        <div class="card-meta">
          <span class="meta-tag"><i class="fa fa-cutlery"></i> Meals Incl.</span>
          <span class="meta-tag"><i class="fa fa-wifi"></i> WiFi</span>
          <span class="meta-tag"><i class="fa fa-snowflake-o"></i> AC</span>
        </div>
        <div class="card-footer">
          <div class="card-price"><sup>₹</sup>7,200<sub>/mo</sub></div>
          <div class="card-rating"><i class="fa fa-star"></i> 4.6 <span>(54)</span></div>
        </div>
      </div>
    </article>

    <!-- Vehicle Card 2 -->
    <article class="listing-card reveal reveal-delay-1" data-cat="veh" aria-label="Hyundai i20 Car Rental">
      <div class="card-img-wrap">
        <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=600&auto=format&fit=crop&q=75"
          alt="Hyundai i20 car parked" loading="lazy" />
        <span class="card-badge badge-veh">Vehicle</span>
        <button class="card-fav" aria-label="Save to favourites"><i class="fa fa-heart-o"></i></button>
      </div>
      <div class="card-body">
        <p class="card-location"><i class="fa fa-map-marker"></i> Kondapur, Hyderabad</p>
        <h3 class="card-title">Hyundai i20 — 2023</h3>
        <div class="card-meta">
          <span class="meta-tag"><i class="fa fa-cogs"></i> Automatic</span>
          <span class="meta-tag"><i class="fa fa-users"></i> 5 Seats</span>
          <span class="meta-tag"><i class="fa fa-leaf"></i> Petrol</span>
        </div>
        <div class="card-footer">
          <div class="card-price"><sup>₹</sup>1,499<sub>/day</sub></div>
          <div class="card-rating"><i class="fa fa-star"></i> 4.7 <span>(41)</span></div>
        </div>
      </div>
    </article>

    <!-- Property Card 3 -->
    <article class="listing-card reveal reveal-delay-2" data-cat="prop" aria-label="3 BHK Villa in Kokapet">
      <div class="card-img-wrap">
        <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=600&auto=format&fit=crop&q=75"
          alt="Luxury 3BHK villa exterior" loading="lazy" />
        <span class="card-badge badge-prop">Property</span>
        <button class="card-fav" aria-label="Save to favourites"><i class="fa fa-heart-o"></i></button>
      </div>
      <div class="card-body">
        <p class="card-location"><i class="fa fa-map-marker"></i> Kokapet, Hyderabad</p>
        <h3 class="card-title">Premium 3 BHK Villa</h3>
        <div class="card-meta">
          <span class="meta-tag"><i class="fa fa-bed"></i> 3 BHK</span>
          <span class="meta-tag"><i class="fa fa-car"></i> Parking</span>
          <span class="meta-tag"><i class="fa fa-swimming-pool"></i> Pool</span>
        </div>
        <div class="card-footer">
          <div class="card-price"><sup>₹</sup>38,000<sub>/mo</sub></div>
          <div class="card-rating"><i class="fa fa-star"></i> 5.0 <span>(9)</span></div>
        </div>
      </div>
    </article>

    <!-- Vehicle Card 3 -->
    <article class="listing-card reveal reveal-delay-3" data-cat="veh new" aria-label="Ather 450X Electric Scooter">
      <div class="card-img-wrap">
        <img src="https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=600&auto=format&fit=crop&q=75"
          alt="Electric scooter parked in city" loading="lazy" />
        <span class="card-badge badge-new">New</span>
        <button class="card-fav" aria-label="Save to favourites"><i class="fa fa-heart-o"></i></button>
      </div>
      <div class="card-body">
        <p class="card-location"><i class="fa fa-map-marker"></i> Madhapur, Hyderabad</p>
        <h3 class="card-title">Ather 450X Electric</h3>
        <div class="card-meta">
          <span class="meta-tag"><i class="fa fa-bolt"></i> Electric</span>
          <span class="meta-tag"><i class="fa fa-battery-full"></i> 85km range</span>
          <span class="meta-tag"><i class="fa fa-leaf"></i> Zero Emission</span>
        </div>
        <div class="card-footer">
          <div class="card-price"><sup>₹</sup>449<sub>/day</sub></div>
          <div class="card-rating"><i class="fa fa-star"></i> 4.9 <span>(27)</span></div>
        </div>
      </div>
    </article>

  </div>
</section>

<!-- ══ HOW IT WORKS ═════════════════════════════════════════════ -->
<section id="how" aria-labelledby="howHeading">
  <div class="section how-section">
    <div style="text-align:center; max-width:560px; margin: 0 auto 0.5rem;">
      <p class="section-label">Simple Process</p>
      <h2 class="section-title" id="howHeading">Renting Made <em>Effortless</em></h2>
      <p class="section-sub" style="margin: 0.75rem auto 0;">From search to keys in hand — GharRide makes the entire process smooth and transparent.</p>
    </div>

    <div class="steps-grid" role="list">
      <div class="step-card reveal" role="listitem">
        <div class="step-num">01</div>
        <i class="fa fa-search step-icon" aria-hidden="true"></i>
        <h3 class="step-title">Search & Filter</h3>
        <p class="step-desc">Use smart filters by BHK, price, fuel type, or location to find exactly what you need in seconds.</p>
      </div>
      <div class="step-card reveal reveal-delay-1" role="listitem">
        <div class="step-num">02</div>
        <i class="fa fa-id-card step-icon" aria-hidden="true"></i>
        <h3 class="step-title">Upload KYC</h3>
        <p class="step-desc">Securely submit your Aadhaar & driving licence. One-time verification, trusted by all owners.</p>
      </div>
      <div class="step-card reveal reveal-delay-2" role="listitem">
        <div class="step-num">03</div>
        <i class="fa fa-handshake-o step-icon" aria-hidden="true"></i>
        <h3 class="step-title">Connect Directly</h3>
        <p class="step-desc">Chat directly with owners. No agent, no broker. Negotiate terms and schedule a visit on your terms.</p>
      </div>
      <div class="step-card reveal reveal-delay-3" role="listitem">
        <div class="step-num">04</div>
        <i class="fa fa-check-circle step-icon" aria-hidden="true"></i>
        <h3 class="step-title">Book & Move In</h3>
        <p class="step-desc">Confirm with our secure escrow payment. Deposit is held safely until your agreement is signed.</p>
      </div>
    </div>
  </div>
</section>

<!-- ══ SHOWCASE SPLIT ═══════════════════════════════════════════ -->
<section class="showcase-section" aria-label="Properties and Vehicles showcase">
  <div class="showcase-pane">
    <img src="https://images.unsplash.com/photo-1554995207-c18c203602cb?w=900&auto=format&fit=crop&q=80"
      alt="Beautiful home interior kitchen" loading="lazy" />
    <div class="showcase-overlay"></div>
    <div class="showcase-body">
      <span class="showcase-tag tag-prop">Properties</span>
      <h3 class="showcase-title">Homes that feel<br>like yours</h3>
      <p class="showcase-desc">Browse 12,000+ verified PGs, apartments, and villas across India's top cities.</p>
      <button class="btn-ghost"><i class="fa fa-home"></i> Browse Properties</button>
    </div>
  </div>
  <div class="showcase-pane">
    <img src="https://images.unsplash.com/photo-1502877338535-766e1452684a?w=900&auto=format&fit=crop&q=80"
      alt="Modern car driving on highway" loading="lazy" />
    <div class="showcase-overlay"></div>
    <div class="showcase-body">
      <span class="showcase-tag tag-veh">Vehicles</span>
      <h3 class="showcase-title">Rides ready<br>for every journey</h3>
      <p class="showcase-desc">From daily commute bikes to weekend cars — rent direct from trusted owners near you.</p>
      <button class="btn-ghost"><i class="fa fa-car"></i> Browse Vehicles</button>
    </div>
  </div>
</section>

<!-- ══ TESTIMONIALS ═════════════════════════════════════════════ -->
<section class="section testi-section" aria-labelledby="testiHeading">
  <div style="text-align:center; max-width:520px; margin: 0 auto 0.5rem;">
    <p class="section-label">What People Say</p>
    <h2 class="section-title" id="testiHeading">Loved by <em>Thousands</em></h2>
  </div>

  <div class="testi-grid">
    <div class="testi-card reveal">
      <div class="testi-stars">★★★★★</div>
      <p class="testi-text">"Found my dream 2BHK in Gachibowli within two days — zero broker fees, directly from the owner. GharRide is a game changer."</p>
      <div class="testi-author">
        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&auto=format&fit=crop&q=75"
          alt="Rahul Sharma profile photo" class="testi-avatar" loading="lazy" />
        <div>
          <div class="testi-name">Rahul Sharma</div>
          <div class="testi-role">Software Engineer, Hyderabad</div>
        </div>
      </div>
    </div>

    <div class="testi-card reveal reveal-delay-1">
      <div class="testi-stars">★★★★★</div>
      <p class="testi-text">"Rented an Ather scooter for a whole month. The process was so smooth — upload ID, pay, pick up. No middleman nonsense!"</p>
      <div class="testi-author">
        <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=80&h=80&auto=format&fit=crop&q=75"
          alt="Priya Nair profile photo" class="testi-avatar" loading="lazy" />
        <div>
          <div class="testi-name">Priya Nair</div>
          <div class="testi-role">Graphic Designer, Bengaluru</div>
        </div>
      </div>
    </div>

    <div class="testi-card reveal reveal-delay-2">
      <div class="testi-stars">★★★★☆</div>
      <p class="testi-text">"As a property owner, I listed my PG in under 10 minutes. Started getting verified leads the same day. Highly recommended!"</p>
      <div class="testi-author">
        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=80&h=80&auto=format&fit=crop&q=75"
          alt="Arjun Reddy profile photo" class="testi-avatar" loading="lazy" />
        <div>
          <div class="testi-name">Arjun Reddy</div>
          <div class="testi-role">Property Owner, Pune</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ CTA SECTION ══════════════════════════════════════════════ -->
<section class="cta-section" aria-labelledby="ctaHeading">
  <p class="section-label" style="color:var(--gold);">Get Started Today</p>
  <h2 class="cta-title" id="ctaHeading">
    Own a property<br>or vehicle? <em>List it free.</em>
  </h2>
  <p class="cta-sub">
    Join thousands of owners earning directly from renters. No commission, no waiting. Your listing goes live in minutes.
  </p>
  <div class="cta-btns">
    <button class="btn-gold"><i class="fa fa-plus"></i>&nbsp; Post Your Listing Free</button>
    <button class="btn-white-outline"><i class="fa fa-play-circle"></i>&nbsp; Watch How It Works</button>
  </div>
</section>

<!-- ══ FOOTER ═══════════════════════════════════════════════════ -->
<footer role="contentinfo">
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="footer-logo">Ghar<span>Ride</span></div>
      <p class="footer-tagline">India's first zero-broker platform for renting homes and vehicles directly from owners. Safe, transparent, and simple.</p>
      <div class="footer-socials" aria-label="Social media links">
        <a href="#" class="social-icon" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
        <a href="#" class="social-icon" aria-label="Twitter"><i class="fa fa-twitter"></i></a>
        <a href="#" class="social-icon" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
        <a href="#" class="social-icon" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a>
      </div>
    </div>

    <div class="footer-col">
      <h4>Properties</h4>
      <ul>
        <li><a href="#">1 BHK Apartments</a></li>
        <li><a href="#">2 BHK Apartments</a></li>
        <li><a href="#">PG / Hostel</a></li>
        <li><a href="#">Villas & Bungalows</a></li>
        <li><a href="#">Studio Flats</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Vehicles</h4>
      <ul>
        <li><a href="#">Bikes & Scooters</a></li>
        <li><a href="#">Hatchback Cars</a></li>
        <li><a href="#">SUVs</a></li>
        <li><a href="#">Electric Vehicles</a></li>
        <li><a href="#">Long-term Rentals</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Company</h4>
      <ul>
        <li><a href="#">About GharRide</a></li>
        <li><a href="#">List Your Property</a></li>
        <li><a href="#">List Your Vehicle</a></li>
        <li><a href="#">Careers</a></li>
        <li><a href="#">Contact Us</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <span>© 2026 GharRide. All rights reserved.</span>
    <div class="footer-bottom-links">
      <a href="#">Privacy Policy</a>
      <a href="#">Terms of Service</a>
      <a href="#">Cookie Policy</a>
    </div>
  </div>
</footer>

<!-- ══ SCRIPTS ══════════════════════════════════════════════════ -->
<script src="frontend/assets/js/gharride-ui.js"></script>
<script>
  /* ── Navbar scroll shadow ── */
  window.addEventListener('scroll', () => {
    document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 10);
  });

  /* ── Mode Toggle (Property / Vehicle) ── */
  const heroImages = {
    property: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1800&auto=format&fit=crop&q=80',
    vehicle:  'https://images.unsplash.com/photo-1489824904134-891ab64532f1?w=1800&auto=format&fit=crop&q=80'
  };
  const heroTitles = {
    property: 'Find Your Perfect<br><em>Home or PG</em>',
    vehicle:  'Ride Anywhere<br><em>Bikes &amp; Cars</em>'
  };
  const heroSubs = {
    property: 'Connect directly with property owners. Verified flats, PGs &amp; apartments with zero brokerage.',
    vehicle:  'Rent verified bikes and cars directly from owners. Transparent pricing, no hidden charges.'
  };
  const filter1Options = {
    property: [['','Any Type'],['1-BHK','1 BHK'],['2-BHK','2 BHK'],['3-BHK','3 BHK'],['pg','PG / Hostel'],['studio','Studio']],
    vehicle:  [['','Any Type'],['bike','Bike'],['scooter','Scooter'],['hatchback','Hatchback'],['suv','SUV'],['electric','Electric']]
  };

  function switchMode(mode) {
    const bg   = document.getElementById('heroBgImg');
    const tBtn = document.getElementById('toggle' + (mode === 'property' ? 'Prop' : 'Veh'));
    const oBtn = document.getElementById('toggle' + (mode === 'property' ? 'Veh' : 'Prop'));

    bg.style.opacity = '0';
    bg.style.transform = 'scale(1.03)';
    setTimeout(() => {
      bg.src = heroImages[mode];
      bg.style.opacity = '1';
      bg.style.transform = 'scale(1)';
    }, 300);

    document.getElementById('heroTitle').innerHTML = heroTitles[mode];
    document.getElementById('heroSub').textContent  = heroSubs[mode];

    tBtn.classList.add('active');   tBtn.setAttribute('aria-selected','true');
    oBtn.classList.remove('active'); oBtn.setAttribute('aria-selected','false');

    const sel = document.getElementById('filterSelect1');
    sel.innerHTML = filter1Options[mode].map(([v,l]) => `<option value="${v}">${l}</option>`).join('');
    document.getElementById('searchFilter1').querySelector('i').className =
      mode === 'property' ? 'fa fa-building' : 'fa fa-motorcycle';
  }

  /* ── Card filter ── */
  function filterCards(cat, btn) {
    document.querySelectorAll('.tab-pill').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.listing-card').forEach(card => {
      const cats = card.dataset.cat || '';
      card.style.display = (cat === 'all' || cats.includes(cat)) ? '' : 'none';
    });
  }

  /* ── Scroll reveal ── */
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); } });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  /* ── Favourite button toggle ── */
  document.querySelectorAll('.card-fav').forEach(btn => {
    btn.addEventListener('click', e => {
      e.stopPropagation();
      const icon = btn.querySelector('i');
      icon.classList.toggle('fa-heart-o');
      icon.classList.toggle('fa-heart');
      if (icon.classList.contains('fa-heart')) icon.style.color = '#e74c3c';
      else icon.style.color = '';
    });
  });

</script>

</body>
</html>
