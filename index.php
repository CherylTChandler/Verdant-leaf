<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>VERDANT LEAF | Rare & Artisan Tea Collections</title>
  <meta name="description" content="Verdant Leaf Tea Collections — rare single-origin teas, artisan blends, and ceremonial grade matcha sourced directly from heritage gardens worldwide. Free shipping over $60.">
  <meta name="keywords" content="rare tea, artisan tea, single-origin tea, matcha, oolong, white tea, herbal blends, tea collections, loose leaf tea">
  <meta property="og:title" content="Verdant Leaf | Rare & Artisan Tea Collections">
  <meta property="og:description" content="Rare single-origin teas and artisan blends from heritage gardens around the world.">
  <meta property="og:type" content="website">
  <link rel="canonical" href="https://www.verdantleaf.co">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
      --bg: #07090a;
      --surface: #0d1114;
      --surface-elevated: #141b1f;
      --text: #e9ede6;
      --text-soft: #8aaa90;
      --text-muted: #2d4535;
      --accent: #5b9e6e;
      --accent-glow: #7dc491;
      --accent-deep: #2e5e3e;
      --accent-subtle: #0b1a10;
      --gold: #c8a96e;
      --gold-soft: #e2c98a;
      --cream: #f5eedd;
      --border-light: #182820;
      --shadow-sm: 0 12px 28px rgba(0,0,0,0.85);
      --shadow-lg: 0 30px 60px -12px rgba(0,0,0,0.95);
      --glow: 0 0 20px rgba(91,158,110,0.35);
      --transition: 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    [data-theme="light"] {
      --bg: #f4f0e8;
      --surface: #fffdf7;
      --surface-elevated: #f0ede4;
      --text: #0f1a10;
      --text-soft: #4a6a50;
      --text-muted: #b8ccb8;
      --accent: #4a8e5e;
      --accent-glow: #5aae72;
      --accent-deep: #2d5e38;
      --accent-subtle: #e0f0e0;
      --gold: #a07838;
      --gold-soft: #c09840;
      --border-light: #ccdac0;
      --shadow-sm: 0 8px 24px rgba(0,0,0,0.06);
      --shadow-lg: 0 25px 50px -12px rgba(0,0,0,0.1);
      --glow: 0 0 12px rgba(74,142,94,0.2);
    }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'Jost', sans-serif;
      scroll-behavior: smooth;
      line-height: 1.6;
    }

    ::-webkit-scrollbar { width: 4px; }
    ::-webkit-scrollbar-track { background: var(--surface); }
    ::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 20px; }

    /* ── HEADER ── */
    .site-header {
      position: fixed; width: 100%; top: 0; z-index: 1000;
      background: rgba(7,9,10,0.94);
      backdrop-filter: blur(18px);
      border-bottom: 1px solid rgba(91,158,110,0.25);
      transition: var(--transition);
    }
    [data-theme="light"] .site-header { background: rgba(244,240,232,0.96); border-bottom-color: rgba(74,142,94,0.25); }

    .nav-container {
      max-width: 1400px; margin: 0 auto; padding: 1rem 2.5rem;
      display: flex; justify-content: space-between; align-items: center; gap: 1rem;
    }

    .brand {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.6rem; font-weight: 600; letter-spacing: 0.06em;
      background: linear-gradient(130deg, var(--gold-soft) 15%, var(--accent-glow) 75%);
      -webkit-background-clip: text; background-clip: text; color: transparent;
      text-decoration: none;
      flex-shrink: 0;
    }
    .brand span { font-style: italic; }

    .nav-links {
      display: flex; gap: 2.2rem;
      font-size: 0.68rem; text-transform: uppercase; font-weight: 500; letter-spacing: 2.5px;
    }
    .nav-links a { color: var(--text-soft); text-decoration: none; transition: 0.22s; cursor: pointer; }
    .nav-links a:hover { color: var(--accent-glow); }

    .utility-actions { display: flex; gap: 1.4rem; align-items: center; }
    #themeToggle { background: none; border: none; font-size: 1.15rem; cursor: pointer; color: var(--text-soft); transition: 0.2s; }
    #themeToggle:hover { color: var(--gold-soft); }

    .cart-trigger {
      position: relative; cursor: pointer; font-size: 1.1rem;
      display: flex; align-items: center; gap: 6px;
      color: var(--text-soft); transition: 0.2s; background: none; border: none; padding: 0;
    }
    .cart-trigger:hover { color: var(--accent-glow); }
    .cart-count {
      background: var(--accent); color: #fff; font-size: 0.52rem;
      font-weight: 700; border-radius: 50%; width: 16px; height: 16px;
      display: inline-flex; align-items: center; justify-content: center;
      position: absolute; top: -7px; right: -9px;
    }

    /* ── HERO ── */
    .hero {
      min-height: 92vh; display: flex; align-items: center; position: relative;
      background-image: url('https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=2064&auto=format&fit=crop');
      background-size: cover; background-position: 50% 60%;
    }
    .hero::before {
      content: ''; position: absolute; inset: 0;
      background: linear-gradient(115deg, rgba(7,9,10,0.92) 28%, rgba(0,0,0,0.5) 75%); z-index: 1;
    }
    .hero::after {
      content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 120px;
      background: linear-gradient(to top, var(--bg), transparent); z-index: 2;
    }
    .hero-content { position: relative; z-index: 3; max-width: 640px; padding: 6rem 6% 4rem; }
    .hero-eyebrow {
      font-size: 0.62rem; letter-spacing: 5px; text-transform: uppercase;
      font-weight: 500; margin-bottom: 1.4rem; color: var(--gold);
      display: flex; align-items: center; gap: 0.8rem;
    }
    .hero-eyebrow::before { content: ''; display: block; width: 32px; height: 1px; background: var(--gold); opacity: 0.7; }
    .hero-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: clamp(3.2rem, 7.5vw, 6rem); font-weight: 300; line-height: 1.05;
      margin-bottom: 1.5rem; color: #fff;
    }
    .hero-title em { font-style: italic; color: var(--accent-glow); font-weight: 400; }
    .hero-sub {
      font-size: 0.78rem; color: var(--text-soft); margin-bottom: 0.9rem; line-height: 1.7;
      max-width: 440px; font-weight: 300; letter-spacing: 0.3px;
    }
    .hero-offer {
      display: inline-flex; align-items: center; gap: 0.7rem;
      font-size: 0.67rem; font-weight: 500; letter-spacing: 1.5px;
      border: 1px solid rgba(200,169,110,0.35); padding: 0.6rem 1rem;
      background: rgba(0,0,0,0.4); backdrop-filter: blur(4px);
      color: var(--gold-soft); margin-bottom: 2.2rem;
    }

    .btn-primary {
      background: transparent; color: var(--accent-glow);
      border: 1px solid rgba(91,158,110,0.7);
      padding: 0.9rem 2.5rem; font-size: 0.66rem; font-weight: 600;
      text-transform: uppercase; letter-spacing: 3px; cursor: pointer;
      transition: var(--transition); display: inline-block; text-decoration: none;
      font-family: 'Jost', sans-serif;
    }
    .btn-primary:hover {
      background: var(--accent); color: #fff;
      border-color: var(--accent); box-shadow: 0 0 28px rgba(91,158,110,0.45);
      transform: translateY(-2px);
    }

    /* ── TRUST BAR ── */
    .trust-bar {
      background: var(--surface); border-top: 1px solid var(--border-light); border-bottom: 1px solid var(--border-light);
      padding: 1.1rem 2.5rem;
    }
    .trust-bar-inner {
      max-width: 1400px; margin: 0 auto;
      display: flex; justify-content: center; flex-wrap: wrap; gap: 2rem 4rem;
    }
    .trust-item {
      display: flex; align-items: center; gap: 0.6rem;
      font-size: 0.64rem; text-transform: uppercase; letter-spacing: 2px;
      color: var(--text-soft); font-weight: 500;
    }
    .trust-item i { color: var(--gold); font-size: 0.85rem; }

    /* ── SECTION HEADER ── */
    .section-header {
      max-width: 1400px; margin: 5rem auto 0; padding: 0 2.5rem 1.5rem;
      display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem;
      border-bottom: 1px solid var(--border-light);
    }
    .section-header h2 {
      font-family: 'Cormorant Garamond', serif; font-size: 2.2rem; font-weight: 400;
      background: linear-gradient(130deg, var(--gold-soft), var(--accent-glow));
      -webkit-background-clip: text; background-clip: text; color: transparent;
    }
    .section-header h2 em { font-style: italic; }
    .section-header p { color: var(--text-muted); font-size: 0.65rem; letter-spacing: 2px; text-transform: uppercase; }
    .filter-row {
      max-width: 1400px; margin: 1.5rem auto 0; padding: 0 2.5rem;
      display: flex; gap: 0.5rem; flex-wrap: wrap;
    }
    .filter-btn {
      background: transparent; border: 1px solid var(--border-light);
      color: var(--text-soft); padding: 0.45rem 1rem;
      font-size: 0.6rem; font-family: 'Jost', sans-serif; font-weight: 500;
      text-transform: uppercase; letter-spacing: 1.5px; cursor: pointer; transition: 0.22s;
    }
    .filter-btn:hover, .filter-btn.active { background: var(--accent); color: #fff; border-color: var(--accent); }

    /* ── PRODUCT GRID ── */
    .grid-shop {
      max-width: 1400px; margin: 2rem auto 5rem; padding: 0 2.5rem;
      display: grid; grid-template-columns: repeat(auto-fill, minmax(270px, 1fr)); gap: 2rem;
    }

    .product-card {
      background: var(--surface); border: 1px solid var(--border-light);
      overflow: hidden; transition: var(--transition); border-radius: 1px;
    }
    .product-card:hover { transform: translateY(-5px); border-color: rgba(91,158,110,0.5); box-shadow: var(--glow); }

    .card-img { position: relative; aspect-ratio: 1 / 1.1; overflow: hidden; background: #0c1510; }
    .card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.65s ease; filter: saturate(0.8); }
    .product-card:hover .card-img img { transform: scale(1.04); filter: saturate(1.05); }

    .card-badge {
      position: absolute; top: 12px; left: 12px;
      background: var(--accent-deep); color: var(--accent-glow);
      font-size: 0.5rem; font-weight: 600; text-transform: uppercase;
      letter-spacing: 1.5px; padding: 3px 8px; border: 1px solid var(--accent-deep);
    }
    .card-badge.sale { background: rgba(200,169,110,0.15); color: var(--gold-soft); border-color: rgba(200,169,110,0.3); }

    .quick-add-layer {
      position: absolute; bottom: 0; left: 0; right: 0;
      background: linear-gradient(to top, rgba(7,9,10,0.95) 50%, transparent);
      padding: 1.2rem; opacity: 0; transition: 0.3s; text-align: center;
    }
    .product-card:hover .quick-add-layer { opacity: 1; }

    .add-to-cart-btn {
      background: transparent; border: 1px solid var(--accent-glow); width: 86%;
      padding: 0.65rem; font-size: 0.6rem; font-weight: 600; text-transform: uppercase;
      letter-spacing: 2px; cursor: pointer; color: var(--accent-glow);
      transition: 0.22s; font-family: 'Jost', sans-serif;
    }
    .add-to-cart-btn:hover { background: var(--accent); color: #fff; border-color: var(--accent); }

    .product-info { padding: 1.1rem 1.2rem 1.3rem; }
    .product-meta { font-size: 0.52rem; font-weight: 600; text-transform: uppercase; color: var(--gold); letter-spacing: 2.5px; margin-bottom: 5px; }
    .product-name { font-family: 'Cormorant Garamond', serif; font-size: 1.08rem; font-weight: 500; line-height: 1.3; margin-bottom: 6px; }
    .product-desc { font-size: 0.67rem; color: var(--text-soft); line-height: 1.6; margin-bottom: 0.8rem; }
    .price-row { display: flex; align-items: center; gap: 0.5rem; }
    .current-price { font-weight: 600; font-size: 0.95rem; color: var(--accent-glow); }
    .old-price { font-size: 0.7rem; text-decoration: line-through; color: var(--text-muted); }
    .discount-badge { font-size: 0.55rem; font-weight: 700; color: var(--gold); letter-spacing: 1px; background: rgba(200,169,110,0.1); padding: 2px 6px; }

    /* ── ABOUT SECTION ── */
    .about-section {
      background: var(--surface);
      border-top: 1px solid var(--border-light);
      border-bottom: 1px solid var(--border-light);
      padding: 6rem 2.5rem;
    }
    .about-inner {
      max-width: 1200px; margin: 0 auto;
      display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; align-items: center;
    }
    .about-img-wrap {
      position: relative;
    }
    .about-img-wrap img { width: 100%; height: 480px; object-fit: cover; filter: saturate(0.85); }
    .about-img-wrap::before {
      content: ''; position: absolute; top: -16px; left: -16px; right: 16px; bottom: 16px;
      border: 1px solid rgba(200,169,110,0.2); z-index: 0; pointer-events: none;
    }
    .about-img-wrap img { position: relative; z-index: 1; }
    .about-text { }
    .about-eyebrow {
      font-size: 0.6rem; letter-spacing: 4px; text-transform: uppercase;
      color: var(--gold); font-weight: 500; margin-bottom: 1.2rem;
    }
    .about-title {
      font-family: 'Cormorant Garamond', serif; font-size: 2.6rem;
      font-weight: 300; line-height: 1.15; margin-bottom: 1.5rem;
    }
    .about-title em { font-style: italic; color: var(--accent-glow); }
    .about-body { font-size: 0.82rem; color: var(--text-soft); line-height: 1.85; margin-bottom: 1.2rem; font-weight: 300; }
    .about-stats {
      display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 2.5rem;
      padding-top: 2rem; border-top: 1px solid var(--border-light);
    }
    .stat-item { }
    .stat-number { font-family: 'Cormorant Garamond', serif; font-size: 2.4rem; font-weight: 300; color: var(--gold-soft); line-height: 1; }
    .stat-label { font-size: 0.58rem; text-transform: uppercase; letter-spacing: 2px; color: var(--text-muted); margin-top: 0.3rem; }

    /* ── CONTACT SECTION ── */
    .contact-section {
      padding: 6rem 2.5rem;
    }
    .contact-inner { max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; }
    .contact-info { }
    .contact-eyebrow { font-size: 0.6rem; letter-spacing: 4px; text-transform: uppercase; color: var(--gold); font-weight: 500; margin-bottom: 1.2rem; }
    .contact-title { font-family: 'Cormorant Garamond', serif; font-size: 2.4rem; font-weight: 300; line-height: 1.2; margin-bottom: 1.5rem; }
    .contact-title em { font-style: italic; color: var(--accent-glow); }
    .contact-body { font-size: 0.8rem; color: var(--text-soft); line-height: 1.8; margin-bottom: 2rem; font-weight: 300; }
    .contact-details { display: flex; flex-direction: column; gap: 1rem; }
    .contact-detail { display: flex; align-items: flex-start; gap: 0.8rem; }
    .contact-detail i { color: var(--gold); font-size: 0.85rem; margin-top: 3px; flex-shrink: 0; }
    .contact-detail-text { }
    .contact-detail-label { font-size: 0.58rem; text-transform: uppercase; letter-spacing: 2px; color: var(--text-muted); }
    .contact-detail-value { font-size: 0.82rem; color: var(--text-soft); margin-top: 2px; }
    .contact-form { }
    .form-group { margin-bottom: 1.2rem; }
    .form-group label { display: block; font-size: 0.6rem; text-transform: uppercase; letter-spacing: 2px; color: var(--text-muted); margin-bottom: 0.5rem; font-weight: 500; }
    .form-group input, .form-group textarea, .form-group select {
      width: 100%; background: var(--surface-elevated); border: 1px solid var(--border-light);
      color: var(--text); padding: 0.7rem 0.9rem; font-family: 'Jost', sans-serif; font-size: 0.8rem;
      outline: none; transition: border-color 0.22s; resize: vertical;
    }
    .form-group input:focus, .form-group textarea:focus, .form-group select:focus { border-color: var(--accent); }
    .form-group select option { background: var(--surface-elevated); }
    .form-group textarea { min-height: 100px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

    /* ── CART SIDEBAR ── */
    .cart-overlay {
      position: fixed; inset: 0; z-index: 2000;
      background: rgba(0,0,0,0.88); backdrop-filter: blur(10px);
      visibility: hidden; opacity: 0; transition: 0.3s ease;
    }
    .cart-overlay.active { visibility: visible; opacity: 1; }
    .cart-sidebar {
      position: fixed; top: 0; right: 0; width: 100%; max-width: 490px;
      height: 100vh; background: var(--surface); border-left: 1px solid rgba(91,158,110,0.3);
      transform: translateX(100%); transition: transform 0.38s cubic-bezier(0.2,0.9,0.4,1.05);
      display: flex; flex-direction: column;
    }
    .cart-overlay.active .cart-sidebar { transform: translateX(0); }
    .cart-header {
      padding: 1.6rem; border-bottom: 1px solid var(--border-light);
      display: flex; justify-content: space-between; align-items: center;
    }
    .cart-header h3 {
      font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; font-weight: 400;
      background: linear-gradient(135deg, var(--gold-soft), var(--accent-glow));
      -webkit-background-clip: text; background-clip: text; color: transparent;
    }
    .close-cart { background: none; border: none; font-size: 1.1rem; cursor: pointer; color: var(--text-muted); transition: 0.2s; }
    .close-cart:hover { color: var(--text); }
    .cart-items { flex: 1; overflow-y: auto; padding: 1.2rem; display: flex; flex-direction: column; gap: 1rem; }
    .cart-item {
      display: flex; gap: 1rem; padding: 0.9rem;
      background: var(--surface-elevated); border: 1px solid var(--border-light); position: relative;
    }
    .cart-item-img { width: 72px; height: 88px; object-fit: cover; flex-shrink: 0; }
    .cart-item-details { flex: 1; }
    .cart-item-category { font-size: 0.5rem; text-transform: uppercase; letter-spacing: 2px; color: var(--gold); font-weight: 600; }
    .cart-item-name { font-family: 'Cormorant Garamond', serif; font-weight: 500; font-size: 0.92rem; margin-top: 2px; }
    .cart-item-price { font-size: 0.78rem; color: var(--accent-glow); font-weight: 600; margin-top: 3px; }
    .cart-item-quantity { display: flex; align-items: center; gap: 10px; margin-top: 8px; }
    .quantity-btn { background: var(--accent-subtle); border: 1px solid var(--border-light); width: 26px; height: 26px; cursor: pointer; font-weight: 600; color: var(--accent-glow); font-family: 'Jost', sans-serif; transition: 0.2s; }
    .quantity-btn:hover { background: var(--accent); color: #fff; }
    .qty-value { font-size: 0.8rem; min-width: 16px; text-align: center; }
    .remove-item { position: absolute; top: 8px; right: 10px; background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 0.75rem; transition: 0.2s; }
    .remove-item:hover { color: #e06060; }
    .cart-footer { padding: 1.5rem; border-top: 1px solid var(--border-light); }
    .cart-promo { display: flex; gap: 0.5rem; margin-bottom: 1rem; }
    .cart-promo input { flex: 1; background: var(--surface-elevated); border: 1px solid var(--border-light); color: var(--text); padding: 0.6rem 0.8rem; font-family: 'Jost', sans-serif; font-size: 0.72rem; outline: none; }
    .cart-promo button { background: var(--accent-subtle); border: 1px solid var(--border-light); color: var(--accent-glow); padding: 0.6rem 1rem; font-size: 0.62rem; text-transform: uppercase; letter-spacing: 1px; cursor: pointer; font-family: 'Jost', sans-serif; transition: 0.2s; }
    .cart-promo button:hover { background: var(--accent); color: #fff; }
    .cart-subtotal { display: flex; justify-content: space-between; font-size: 0.72rem; color: var(--text-soft); margin-bottom: 0.4rem; }
    .cart-total { display: flex; justify-content: space-between; font-weight: 600; font-size: 1rem; margin-bottom: 1.2rem; padding-top: 0.7rem; border-top: 1px solid var(--border-light); }
    .checkout-btn {
      width: 100%; background: var(--accent); color: #fff; border: none;
      padding: 0.95rem; font-weight: 600; text-transform: uppercase;
      letter-spacing: 2.5px; cursor: pointer; font-family: 'Jost', sans-serif; font-size: 0.7rem;
      transition: 0.25s;
    }
    .checkout-btn:hover { background: var(--accent-glow); box-shadow: 0 0 20px rgba(91,158,110,0.5); }
    .cart-secure { text-align: center; font-size: 0.58rem; color: var(--text-muted); margin-top: 0.8rem; letter-spacing: 1px; text-transform: uppercase; }
    .empty-cart { text-align: center; padding: 3rem 2rem; color: var(--text-muted); font-size: 0.85rem; line-height: 1.8; }
    .empty-cart i { font-size: 2rem; color: var(--border-light); display: block; margin-bottom: 1rem; }

    /* ── CHECKOUT MODAL ── */
    .checkout-overlay {
      position: fixed; inset: 0; z-index: 3100;
      background: rgba(0,0,0,0.97); backdrop-filter: blur(16px);
      display: none; align-items: center; justify-content: center; padding: 1rem;
    }
    .checkout-modal {
      background: var(--surface); border: 1px solid rgba(91,158,110,0.3);
      max-width: 660px; width: 100%; max-height: 90vh; overflow-y: auto;
      padding: 2.5rem;
    }
    .checkout-modal h2 { font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 400; margin-bottom: 0.4rem; }
    .checkout-modal h2 em { font-style: italic; color: var(--accent-glow); }
    .checkout-modal .sub { font-size: 0.7rem; color: var(--text-muted); letter-spacing: 2px; text-transform: uppercase; margin-bottom: 2rem; border-bottom: 1px solid var(--border-light); padding-bottom: 1.2rem; }
    .checkout-section-title { font-size: 0.62rem; text-transform: uppercase; letter-spacing: 2.5px; color: var(--gold); font-weight: 600; margin-bottom: 1rem; margin-top: 1.5rem; }
    .checkout-modal .form-group label { font-size: 0.58rem; text-transform: uppercase; letter-spacing: 2px; color: var(--text-muted); display: block; margin-bottom: 0.4rem; }
    .checkout-modal .form-group input, .checkout-modal .form-group select {
      width: 100%; background: var(--surface-elevated); border: 1px solid var(--border-light);
      color: var(--text); padding: 0.65rem 0.8rem; font-family: 'Jost', sans-serif;
      font-size: 0.78rem; outline: none; transition: border-color 0.2s; margin-bottom: 1rem;
    }
    .checkout-modal .form-group input:focus, .checkout-modal .form-group select:focus { border-color: var(--accent); }
    .checkout-modal .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .order-summary-item { display: flex; justify-content: space-between; font-size: 0.78rem; color: var(--text-soft); padding: 0.4rem 0; border-bottom: 1px solid var(--border-light); }
    .order-total-row { display: flex; justify-content: space-between; font-weight: 600; font-size: 1rem; margin-top: 0.8rem; color: var(--accent-glow); }
    .place-order-btn {
      width: 100%; background: var(--accent); color: #fff; border: none; margin-top: 1.5rem;
      padding: 1rem; font-weight: 600; text-transform: uppercase; letter-spacing: 2.5px;
      cursor: pointer; font-family: 'Jost', sans-serif; font-size: 0.72rem; transition: 0.25s;
    }
    .place-order-btn:hover { background: var(--accent-glow); }
    .checkout-close { float: right; background: none; border: none; font-size: 1.2rem; cursor: pointer; color: var(--text-muted); margin-top: -0.5rem; }
    .payment-icons { display: flex; gap: 0.5rem; align-items: center; margin-top: 0.5rem; }
    .payment-icons span { font-size: 0.62rem; color: var(--text-muted); letter-spacing: 1px; }

    /* ── FOOTER ── */
    footer {
      background: var(--surface-elevated);
      border-top: 1px solid var(--border-light);
      padding: 4rem 2.5rem 2rem;
    }
    .footer-grid {
      max-width: 1400px; margin: 0 auto;
      display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem; margin-bottom: 3rem;
    }
    .footer-brand-col { }
    .footer-brand-name { font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; font-weight: 400; background: linear-gradient(130deg, var(--gold-soft), var(--accent-glow)); -webkit-background-clip: text; background-clip: text; color: transparent; margin-bottom: 0.6rem; }
    .footer-tagline { font-size: 0.6rem; letter-spacing: 3.5px; text-transform: uppercase; color: var(--text-muted); margin-bottom: 1.2rem; }
    .footer-desc { font-size: 0.76rem; color: var(--text-soft); line-height: 1.7; max-width: 260px; font-weight: 300; }
    .footer-newsletter { margin-top: 1.5rem; }
    .footer-newsletter label { font-size: 0.58rem; text-transform: uppercase; letter-spacing: 2px; color: var(--text-muted); display: block; margin-bottom: 0.5rem; }
    .newsletter-row { display: flex; gap: 0; }
    .newsletter-row input { flex: 1; background: var(--surface); border: 1px solid var(--border-light); border-right: none; color: var(--text); padding: 0.6rem 0.8rem; font-family: 'Jost', sans-serif; font-size: 0.72rem; outline: none; }
    .newsletter-row button { background: var(--accent); border: 1px solid var(--accent); color: #fff; padding: 0.6rem 1rem; font-size: 0.6rem; text-transform: uppercase; letter-spacing: 1.5px; cursor: pointer; font-family: 'Jost', sans-serif; transition: 0.2s; }
    .newsletter-row button:hover { background: var(--accent-glow); }
    .footer-col h4 { font-size: 0.6rem; text-transform: uppercase; letter-spacing: 3px; color: var(--gold); font-weight: 600; margin-bottom: 1.2rem; }
    .footer-col ul { list-style: none; }
    .footer-col ul li { margin-bottom: 0.7rem; }
    .footer-col ul li a { font-size: 0.76rem; color: var(--text-soft); text-decoration: none; transition: 0.2s; cursor: pointer; font-weight: 300; }
    .footer-col ul li a:hover { color: var(--accent-glow); }
    .footer-bottom { max-width: 1400px; margin: 0 auto; padding-top: 2rem; border-top: 1px solid var(--border-light); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
    .footer-copy { font-size: 0.62rem; color: var(--text-muted); }
    .footer-socials { display: flex; gap: 1rem; }
    .footer-socials a { font-size: 0.9rem; color: var(--text-muted); transition: 0.2s; }
    .footer-socials a:hover { color: var(--accent-glow); }
    .footer-legal-links { display: flex; gap: 1.5rem; flex-wrap: wrap; }
    .footer-legal-links a { font-size: 0.58rem; color: var(--text-muted); text-decoration: none; letter-spacing: 1px; text-transform: uppercase; transition: 0.2s; cursor: pointer; }
    .footer-legal-links a:hover { color: var(--text-soft); }

    /* ── ENTRY MODAL ── */
    .modal-overlay {
      position: fixed; inset: 0; z-index: 2100;
      background: rgba(0,0,0,0.97); backdrop-filter: blur(14px);
      display: flex; align-items: center; justify-content: center; transition: opacity 0.22s;
    }
    .welcome-modal {
      background: var(--surface); border: 1px solid rgba(200,169,110,0.25);
      max-width: 460px; width: 90%; padding: 2.8rem 2.2rem; text-align: center;
      box-shadow: 0 0 60px rgba(91,158,110,0.15); position: relative;
    }
    .modal-leaf { font-size: 2.2rem; margin-bottom: 1rem; color: var(--accent-glow); }
    .modal-eyebrow { font-size: 0.58rem; letter-spacing: 4px; text-transform: uppercase; color: var(--gold); margin-bottom: 0.8rem; }
    .welcome-modal h2 { font-family: 'Cormorant Garamond', serif; font-size: 2.6rem; font-weight: 300; background: linear-gradient(130deg, var(--gold-soft), var(--accent-glow)); -webkit-background-clip: text; background-clip: text; color: transparent; margin-bottom: 0.5rem; }
    .welcome-modal h2 em { font-style: italic; }
    .welcome-modal p { font-size: 0.8rem; color: var(--text-soft); margin: 0.8rem 0 1.8rem; line-height: 1.6; font-weight: 300; }
    .modal-cta-row { display: flex; gap: 0.8rem; justify-content: center; }
    .btn-modal-sec { background: transparent; border: 1px solid var(--border-light); padding: 0.75rem 1.6rem; font-weight: 400; cursor: pointer; color: var(--text-soft); font-family: 'Jost', sans-serif; font-size: 0.68rem; letter-spacing: 1px; text-transform: uppercase; transition: 0.2s; }
    .btn-modal-sec:hover { border-color: var(--text-soft); color: var(--text); }
    .modal-fade-out { opacity: 0; pointer-events: none; }
    #closeEntryModal { position: absolute; top: 15px; right: 18px; background: none; border: none; color: var(--text-muted); font-size: 1.2rem; cursor: pointer; }

    /* ── LEGAL MODAL ── */
    #legalOverlay {
      position: fixed; inset: 0; z-index: 3000;
      background: rgba(0,0,0,0.96); backdrop-filter: blur(14px);
      display: none; align-items: center; justify-content: center; padding: 1rem;
    }
    .legal-modal-box {
      background: var(--surface); border: 1px solid rgba(91,158,110,0.3);
      max-width: 740px; width: 100%; max-height: 88vh;
      display: flex; flex-direction: column; overflow: hidden;
    }
    .legal-modal-header {
      padding: 1.2rem 1.5rem; border-bottom: 1px solid var(--border-light);
      display: flex; justify-content: space-between; align-items: center; flex-shrink: 0; flex-wrap: wrap; gap: 0.5rem;
    }
    .legal-tabs { display: flex; gap: 0.3rem; flex-wrap: wrap; }
    .legal-tab {
      background: none; border: none; cursor: pointer; font-size: 0.62rem; font-weight: 600;
      text-transform: uppercase; letter-spacing: 1.5px; padding: 0.4rem 0.9rem;
      color: var(--text-muted); transition: 0.2s; font-family: 'Jost', sans-serif; border-bottom: 2px solid transparent;
    }
    .legal-tab:hover { color: var(--text-soft); }
    .legal-tab.active { color: var(--accent-glow); border-bottom-color: var(--accent); }
    .legal-close-btn { background: none; border: none; font-size: 1.2rem; cursor: pointer; color: var(--text-muted); }
    #legalContent { overflow-y: auto; padding: 2rem 2rem; flex: 1; font-size: 0.82rem; line-height: 1.85; color: var(--text-soft); }
    #legalContent h2 { font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; font-weight: 500; color: var(--text); margin: 1.8rem 0 0.6rem; }
    #legalContent h2:first-child { margin-top: 0; }
    #legalContent p { margin-bottom: 0.9rem; }
    #legalContent ul { margin: 0.5rem 0 0.9rem 1.4rem; }
    #legalContent li { margin-bottom: 0.4rem; }
    #legalContent strong { color: var(--text); font-weight: 600; }

    /* ── ORDER SUCCESS ── */
    .order-success-modal {
      display: none; position: fixed; inset: 0; z-index: 3200;
      background: rgba(0,0,0,0.97); backdrop-filter: blur(14px);
      align-items: center; justify-content: center;
    }
    .order-success-box { background: var(--surface); border: 1px solid rgba(91,158,110,0.35); max-width: 460px; width: 90%; padding: 3rem 2rem; text-align: center; }
    .order-success-icon { font-size: 3rem; color: var(--accent-glow); margin-bottom: 1.2rem; }
    .order-success-box h2 { font-family: 'Cormorant Garamond', serif; font-size: 2.2rem; font-weight: 300; background: linear-gradient(135deg, var(--gold-soft), var(--accent-glow)); -webkit-background-clip: text; background-clip: text; color: transparent; margin-bottom: 0.8rem; }
    .order-success-box p { font-size: 0.78rem; color: var(--text-soft); line-height: 1.7; font-weight: 300; }
    .order-number { font-family: 'Cormorant Garamond', serif; font-size: 1rem; color: var(--gold); margin: 1.2rem 0; letter-spacing: 2px; }

    /* ── NOTIFICATION ── */
    .toast {
      position: fixed; bottom: 2rem; left: 50%; transform: translateX(-50%) translateY(80px);
      background: var(--surface-elevated); border: 1px solid rgba(91,158,110,0.4);
      color: var(--text); padding: 0.8rem 1.6rem; font-size: 0.72rem; letter-spacing: 1px;
      z-index: 4000; transition: transform 0.3s ease, opacity 0.3s ease; opacity: 0; white-space: nowrap;
    }
    .toast.show { transform: translateX(-50%) translateY(0); opacity: 1; }

    /* ── RESPONSIVE ── */
    @media (max-width: 900px) {
      .about-inner, .contact-inner { grid-template-columns: 1fr; gap: 3rem; }
      .about-img-wrap { display: none; }
      .footer-grid { grid-template-columns: 1fr 1fr; gap: 2rem; }
    }
    @media (max-width: 700px) {
      .nav-container { padding: 0.9rem 1.2rem; }
      .nav-links { display: none; }
      .grid-shop { padding: 0 1rem; gap: 1.2rem; grid-template-columns: repeat(auto-fill, minmax(155px, 1fr)); }
      .about-section, .contact-section { padding: 4rem 1.5rem; }
      .footer-grid { grid-template-columns: 1fr; }
      .footer-bottom { flex-direction: column; align-items: flex-start; gap: 1rem; }
      .section-header { padding: 0 1.2rem 1.2rem; }
      .filter-row { padding: 0 1.2rem; }
      .hero-content { padding: 5rem 5% 3rem; }
      .form-row { grid-template-columns: 1fr; }
      .checkout-modal .form-row { grid-template-columns: 1fr; }
      .checkout-modal { padding: 1.5rem; }
      .modal-cta-row { flex-direction: column; }
      .contact-section { padding: 4rem 1.5rem; }
    }
    @media (max-width: 480px) {
      .grid-shop { grid-template-columns: 1fr 1fr; gap: 0.8rem; }
    }
  </style>
</head>
<body>

<!-- ENTRY MODAL -->
<div id="entryModal" class="modal-overlay">
  <div class="welcome-modal">
    <button id="closeEntryModal">✕</button>
    <div class="modal-leaf"><i class="fa-solid fa-mug-hot"></i></div>
    <div class="modal-eyebrow">Est. 2019 · Artisan Tea House</div>
    <h2><em>Verdant</em> Leaf</h2>
    <p>Rare single-origin teas, curated from heritage gardens across six continents. Your ritual begins here.</p>
    <div class="modal-cta-row">
      <button id="enterBtn" class="btn-primary" style="padding:0.75rem 2rem;">Discover the Collection</button>
      <button id="laterBtn" class="btn-modal-sec">Browse Freely</button>
    </div>
  </div>
</div>

<!-- HEADER -->
<header class="site-header" role="banner">
  <div class="nav-container">
    <a href="#" class="brand"><span>Verdant</span> Leaf</a>
    <nav class="nav-links" aria-label="Primary navigation">
      <a href="#shop">Collection</a>
      <a href="#shop">Origins</a>
      <a href="#about">Our Story</a>
      <a href="#contact">Contact</a>
    </nav>
    <div class="utility-actions">
      <button id="themeToggle" aria-label="Toggle theme">🌙</button>
      <button class="cart-trigger" id="cartIcon" aria-label="Open cart">
        <i class="fas fa-shopping-bag"></i>
        <span class="cart-count" id="cartCount">0</span>
      </button>
    </div>
  </div>
</header>

<main>
  <!-- HERO -->
  <section class="hero" aria-label="Featured collection">
    <div class="hero-content">
      <div class="hero-eyebrow">Spring Harvest 2026 · Limited Reserves</div>
      <h1 class="hero-title">Leaves That<br/>Tell a <em>Story</em></h1>
      <p class="hero-sub">Single-origin teas sourced directly from over 40 heritage gardens in Taiwan, Japan, India, Nepal, and beyond. Each leaf carries a provenance.</p>
      <div class="hero-offer"><i class="fa-solid fa-circle-check" style="color:var(--gold);font-size:0.7rem;"></i> Spring Opening: 20% off + complimentary ceremonial matcha sample</div>
      <a href="#shop" class="btn-primary">Explore Collection →</a>
    </div>
  </section>

  <!-- TRUST BAR -->
  <div class="trust-bar">
    <div class="trust-bar-inner">
      <div class="trust-item"><i class="fas fa-seedling"></i>Direct-trade sourcing</div>
      <div class="trust-item"><i class="fas fa-shipping-fast"></i>Free shipping over $60</div>
      <div class="trust-item"><i class="fas fa-undo"></i>30-day return policy</div>
      <div class="trust-item"><i class="fas fa-certificate"></i>Lab-tested for purity</div>
      <div class="trust-item"><i class="fas fa-leaf"></i>Sustainably packaged</div>
    </div>
  </div>

  <!-- SHOP -->
  <div class="section-header" id="shop">
    <div>
      <h2>The <em>Collection</em></h2>
      <p id="productCount">12 curated teas · Heritage sourced</p>
    </div>
  </div>

  <div class="filter-row">
    <button class="filter-btn active" data-filter="all">All</button>
    <button class="filter-btn" data-filter="GREEN">Green Tea</button>
    <button class="filter-btn" data-filter="OOLONG">Oolong</button>
    <button class="filter-btn" data-filter="WHITE">White Tea</button>
    <button class="filter-btn" data-filter="BLACK">Black Tea</button>
    <button class="filter-btn" data-filter="MATCHA">Matcha</button>
    <button class="filter-btn" data-filter="HERBAL">Herbal</button>
    <button class="filter-btn" data-filter="PU-ERH">Pu-erh</button>
  </div>

  <div class="grid-shop" id="productGrid"></div>

  <!-- ABOUT -->
  <section class="about-section" id="about" aria-label="About Verdant Leaf">
    <div class="about-inner">
      <div class="about-img-wrap">
        <img src="https://images.unsplash.com/photo-1523920290228-4f321a939b4c?q=80&w=1287&auto=format&fit=crop" alt="Tea farmer picking leaves in a misty highland garden" loading="lazy">
      </div>
      <div class="about-text">
        <div class="about-eyebrow">Our Story</div>
        <h2 class="about-title">Grown Slowly,<br/>Tasted <em>Deeply</em></h2>
        <p class="about-body">Verdant Leaf was founded in 2019 by tea sommelier Elara Mäkinen and botanist Roshan Iyer, united by a conviction that tea is one of the world's most nuanced and under-appreciated traditions. After years of traveling highland gardens in Taiwan, Darjeeling, and Yunnan, they returned with direct relationships with 40+ family estates and a clear mission: to make extraordinary tea accessible without compromise.</p>
        <p class="about-body">Every batch we sell is hand-selected during the harvest window, vacuum-sealed within 24 hours, and shipped from our climate-controlled warehouse in Portland, Oregon. We visit every garden partner annually. We test every lot for pesticides, heavy metals, and microbial contamination. We never cut corners.</p>
        <p class="about-body">We believe in transparency — from farm gate to your cup. Each product page lists the garden's elevation, harvest date, cultivar, and processing method. The story behind the leaf matters as much as the leaf itself.</p>
        <div class="about-stats">
          <div class="stat-item"><div class="stat-number">43</div><div class="stat-label">Garden Partners</div></div>
          <div class="stat-item"><div class="stat-number">12</div><div class="stat-label">Countries Sourced</div></div>
          <div class="stat-item"><div class="stat-number">6</div><div class="stat-label">Years Trading</div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- CONTACT -->
  <section class="contact-section" id="contact" aria-label="Contact Verdant Leaf">
    <div class="contact-inner">
      <div class="contact-info">
        <div class="contact-eyebrow">Get in Touch</div>
        <h2 class="contact-title">We'd Love to<br/><em>Hear From You</em></h2>
        <p class="contact-body">Whether you have a question about sourcing, need help choosing the right tea for your palate, or want to explore wholesale options — our team of tea specialists is here to help.</p>
        <div class="contact-details">
          <div class="contact-detail">
            <i class="fas fa-map-marker-alt"></i>
            <div class="contact-detail-text">
              <div class="contact-detail-label">Address</div>
              <div class="contact-detail-value">2847 NW Burnside Ave, Suite 410<br>Portland, Oregon 97210, USA</div>
            </div>
          </div>
          <div class="contact-detail">
            <i class="fas fa-envelope"></i>
            <div class="contact-detail-text">
              <div class="contact-detail-label">Email</div>
              <div class="contact-detail-value">hello@verdantleaf.co</div>
            </div>
          </div>
          <div class="contact-detail">
            <i class="fas fa-phone"></i>
            <div class="contact-detail-text">
              <div class="contact-detail-label">Phone</div>
              <div class="contact-detail-value">+1 (503) 842-7190</div>
            </div>
          </div>
          <div class="contact-detail">
            <i class="fas fa-clock"></i>
            <div class="contact-detail-text">
              <div class="contact-detail-label">Hours</div>
              <div class="contact-detail-value">Mon–Fri, 9am–6pm PST</div>
            </div>
          </div>
        </div>
      </div>
      <div class="contact-form">
        <div class="form-group">
          <label for="contactName">Name</label>
          <input type="text" id="contactName" placeholder="Your name">
        </div>
        <div class="form-group">
          <label for="contactEmail">Email</label>
          <input type="email" id="contactEmail" placeholder="your@email.com">
        </div>
        <div class="form-group">
          <label for="contactSubject">Subject</label>
          <select id="contactSubject">
            <option value="">Select a topic</option>
            <option>Product enquiry</option>
            <option>Order support</option>
            <option>Wholesale & trade</option>
            <option>Tea sourcing & provenance</option>
            <option>Gift & subscription</option>
            <option>Other</option>
          </select>
        </div>
        <div class="form-group">
          <label for="contactMessage">Message</label>
          <textarea id="contactMessage" placeholder="How can we help?" style="min-height:110px;"></textarea>
        </div>
        <button class="btn-primary" onclick="submitContactForm()" style="width:100%;justify-content:center;">Send Message →</button>
      </div>
    </div>
  </section>
</main>

<!-- FOOTER -->
<footer>
  <div class="footer-grid">
    <div class="footer-brand-col">
      <div class="footer-brand-name">Verdant Leaf</div>
      <div class="footer-tagline">Leaf · Origin · Ritual</div>
      <p class="footer-desc">Rare and artisan teas sourced directly from heritage gardens across the globe. Every cup tells a provenance story.</p>
      <div class="footer-newsletter">
        <label for="footerEmail">Join our community</label>
        <div class="newsletter-row">
          <input type="email" id="footerEmail" placeholder="your@email.com">
          <button onclick="subscribeNewsletter()">Subscribe</button>
        </div>
      </div>
    </div>
    <div class="footer-col">
      <h4>Shop</h4>
      <ul>
        <li><a href="#shop">All Teas</a></li>
        <li><a href="#shop" onclick="filterByCategory('GREEN')">Green Tea</a></li>
        <li><a href="#shop" onclick="filterByCategory('OOLONG')">Oolong</a></li>
        <li><a href="#shop" onclick="filterByCategory('MATCHA')">Matcha</a></li>
        <li><a href="#shop" onclick="filterByCategory('WHITE')">White Tea</a></li>
        <li><a href="#shop" onclick="filterByCategory('HERBAL')">Herbal Blends</a></li>
        <li><a href="#shop" onclick="filterByCategory('PU-ERH')">Pu-erh</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Company</h4>
      <ul>
        <li><a href="#about">Our Story</a></li>
        <li><a href="#about">The Gardens</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="#" onclick="openLegal('shipping'); return false;">Shipping Info</a></li>
        <li><a href="#" onclick="openLegal('returns'); return false;">Returns</a></li>
        <li><a href="#" onclick="openLegal('wholesale'); return false;">Wholesale</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Help</h4>
      <ul>
        <li><a href="#" onclick="openLegal('faq'); return false;">FAQ</a></li>
        <li><a href="#" onclick="openLegal('brewing'); return false;">Brewing Guides</a></li>
        <li><a href="#" onclick="openLegal('privacy'); return false;">Privacy Policy</a></li>
        <li><a href="#" onclick="openLegal('terms'); return false;">Terms of Service</a></li>
        <li><a href="mailto:hello@verdantleaf.co">hello@verdantleaf.co</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="footer-copy">© 2026 Verdant Leaf Tea Collections LLC — Portland, Oregon. All rights reserved.</div>
    <div class="footer-legal-links">
      <a onclick="openLegal('privacy')">Privacy</a>
      <a onclick="openLegal('terms')">Terms</a>
      <a onclick="openLegal('returns')">Returns</a>
    </div>
    <div class="footer-socials">
      <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
      <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest"></i></a>
      <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
      <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
    </div>
  </div>
</footer>

<!-- CART SIDEBAR -->
<div id="cartOverlay" class="cart-overlay" role="dialog" aria-label="Shopping cart">
  <div class="cart-sidebar">
    <div class="cart-header">
      <h3>Your Selection</h3>
      <button class="close-cart" id="closeCartBtn" aria-label="Close cart"><i class="fas fa-times"></i></button>
    </div>
    <div class="cart-items" id="cartItemsContainer">
      <div class="empty-cart"><i class="fas fa-mug-hot"></i>Your cart is empty.<br><small style="font-size:0.7rem;opacity:0.6;">Add a tea to begin your ritual.</small></div>
    </div>
    <div class="cart-footer" id="cartFooter" style="display:none;">
      <div class="cart-promo">
        <input type="text" id="promoInput" placeholder="Promo code">
        <button onclick="applyPromo()">Apply</button>
      </div>
      <div class="cart-subtotal"><span>Subtotal</span><span id="cartSubtotal">$0.00</span></div>
      <div class="cart-subtotal"><span>Shipping</span><span id="shippingNote" style="color:var(--gold-soft);">Calculated at checkout</span></div>
      <div class="cart-total"><span>Total</span><span id="cartTotalPrice">$0.00</span></div>
      <button class="checkout-btn" id="checkoutBtn">Proceed to Checkout →</button>
      <div class="cart-secure"><i class="fas fa-lock" style="margin-right:4px;"></i>Secure checkout · SSL encrypted</div>
    </div>
  </div>
</div>

<!-- CHECKOUT MODAL -->
<div id="checkoutOverlay" class="checkout-overlay" onclick="if(event.target===this)closeCheckout()">
  <div class="checkout-modal">
    <button class="checkout-close" onclick="closeCheckout()">✕</button>
    <h2>Checkout <em>Details</em></h2>
    <div class="sub">Verdant Leaf Tea Collections · Secure Order</div>

    <div class="checkout-section-title">Contact Information</div>
    <div class="form-group"><label>Full Name</label><input type="text" id="co-name" placeholder="Elara Mäkinen"></div>
    <div class="form-row">
      <div class="form-group"><label>Email</label><input type="email" id="co-email" placeholder="you@email.com"></div>
      <div class="form-group"><label>Phone</label><input type="tel" id="co-phone" placeholder="+1 (555) 000-0000"></div>
    </div>

    <div class="checkout-section-title">Shipping Address</div>
    <div class="form-group"><label>Street Address</label><input type="text" id="co-addr" placeholder="123 Main St, Apt 4B"></div>
    <div class="form-row">
      <div class="form-group"><label>City</label><input type="text" id="co-city" placeholder="Portland"></div>
      <div class="form-group"><label>State / Province</label><input type="text" id="co-state" placeholder="Oregon"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>ZIP / Postal Code</label><input type="text" id="co-zip" placeholder="97210"></div>
      <div class="form-group"><label>Country</label>
        <select id="co-country"><option>United States</option><option>Canada</option><option>United Kingdom</option><option>Australia</option><option>Germany</option><option>France</option><option>Japan</option><option>Other</option></select>
      </div>
    </div>

    <div class="checkout-section-title">Payment Information</div>
    <div class="form-group"><label>Card Number</label><input type="text" id="co-card" placeholder="•••• •••• •••• ••••" maxlength="19"></div>
    <div class="form-row">
      <div class="form-group"><label>Expiry Date</label><input type="text" id="co-expiry" placeholder="MM / YY" maxlength="7"></div>
      <div class="form-group"><label>CVV</label><input type="text" id="co-cvv" placeholder="•••" maxlength="4"></div>
    </div>
    <div class="payment-icons"><span>Accepted:</span><i class="fab fa-cc-visa" style="font-size:1.4rem;color:var(--text-muted);"></i><i class="fab fa-cc-mastercard" style="font-size:1.4rem;color:var(--text-muted);"></i><i class="fab fa-cc-amex" style="font-size:1.4rem;color:var(--text-muted);"></i><i class="fab fa-cc-paypal" style="font-size:1.4rem;color:var(--text-muted);"></i></div>

    <div class="checkout-section-title">Order Summary</div>
    <div id="coOrderItems"></div>
    <div class="order-total-row"><span>Order Total</span><span id="coOrderTotal">$0.00</span></div>

    <button class="place-order-btn" onclick="placeOrder()">Place Order · Secure Checkout →</button>
  </div>
</div>

<!-- ORDER SUCCESS MODAL -->
<div id="orderSuccessModal" class="order-success-modal">
  <div class="order-success-box">
    <div class="order-success-icon"><i class="fas fa-check-circle"></i></div>
    <h2>Order Confirmed</h2>
    <div class="order-number" id="orderNumberDisplay"></div>
    <p>Thank you for your order. You'll receive a confirmation email shortly with tracking details. Your teas are being prepared with care.</p>
    <br>
    <button class="btn-primary" style="width:100%;" onclick="document.getElementById('orderSuccessModal').style.display='none'">Continue Shopping</button>
  </div>
</div>

<!-- LEGAL MODAL -->
<div id="legalOverlay" onclick="if(event.target===this)closeLegal()">
  <div class="legal-modal-box">
    <div class="legal-modal-header">
      <div class="legal-tabs">
        <button onclick="openLegal('privacy')" id="tab-privacy" class="legal-tab">Privacy</button>
        <button onclick="openLegal('terms')" id="tab-terms" class="legal-tab">Terms</button>
        <button onclick="openLegal('returns')" id="tab-returns" class="legal-tab">Returns</button>
        <button onclick="openLegal('shipping')" id="tab-shipping" class="legal-tab">Shipping</button>
        <button onclick="openLegal('faq')" id="tab-faq" class="legal-tab">FAQ</button>
        <button onclick="openLegal('brewing')" id="tab-brewing" class="legal-tab">Brewing</button>
        <button onclick="openLegal('wholesale')" id="tab-wholesale" class="legal-tab">Wholesale</button>
      </div>
      <button class="legal-close-btn" onclick="closeLegal()">✕</button>
    </div>
    <div id="legalContent"></div>
  </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast"></div>

<!-- ═══════════════════ SCRIPTS ═══════════════════ -->
<script>
// ── PRODUCTS ──
const products = [
  { id: 1, name: "Silver Needle White Tea", category: "WHITE", type: "Fuding White Tea", origin: "Fuding, Fujian, China", weight: "50g", original: 48.99, discountPrice: 38.99, img: "https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=800&auto=format&fit=crop", desc: "Harvested only once a year from ancient trees. Delicate apricot sweetness, moonlight finish.", badge: "RARE" },
  { id: 2, name: "High Mountain Oolong", category: "OOLONG", type: "Alishan Oolong", origin: "Alishan, Taiwan, 1500m", weight: "50g", original: 54.99, discountPrice: 42.99, img: "https://images.unsplash.com/photo-1507914372368-b2b085b925a1?q=80&w=800&auto=format&fit=crop", desc: "Cloud-misted peaks at 1500m elevation. Floral, creamy, and endlessly complex.", badge: "HARVEST" },
  { id: 3, name: "Ceremonial Grade Matcha", category: "MATCHA", type: "Shade-grown Tencha", origin: "Nishio, Aichi, Japan", weight: "30g", original: 64.99, discountPrice: 49.99, img: "https://images.unsplash.com/photo-1545178803-4056771d60a3?q=80&w=800&auto=format&fit=crop", desc: "Stone-ground from shade-grown leaves. Umami-rich, vivid jade, zero bitterness.", badge: "BESTSELLER" },
  { id: 4, name: "First Flush Darjeeling", category: "BLACK", type: "Single-Estate FTGFOP1", origin: "Sungma Estate, Darjeeling", weight: "50g", original: 46.99, discountPrice: 36.99, img: "https://images.unsplash.com/photo-1576092768241-dec231879fc3?q=80&w=800&auto=format&fit=crop", desc: "The champagne of teas. Delicate muscatel notes with a spring-blossom lift.", badge: "SEASONAL" },
  { id: 5, name: "Dragon Well Longjing", category: "GREEN", type: "Pre-Qingming Long Jing", origin: "West Lake, Hangzhou, China", weight: "50g", original: 52.99, discountPrice: 39.99, img: "https://images.unsplash.com/photo-1597481499750-3e6b22637e12?q=80&w=800&auto=format&fit=crop", desc: "Hand-pressed flat leaves from West Lake. Toasty chestnut, sweet vegetal harmony.", badge: "" },
  { id: 6, name: "2015 Aged Pu-erh Cake", category: "PU-ERH", type: "Sheng (Raw) Pu-erh", origin: "Menghai, Yunnan, China", weight: "357g", original: 89.99, discountPrice: 69.99, img: "https://images.unsplash.com/photo-1587049352851-8d4e89133924?q=80&w=800&auto=format&fit=crop", desc: "A decade of slow compression and natural aging. Deep, earthy, with a camphor heart.", badge: "AGED" },
  { id: 7, name: "Moonlight White Reserve", category: "WHITE", type: "Bai Yue Guang", origin: "Jinggu County, Yunnan", weight: "50g", original: 58.99, discountPrice: 44.99, img: "https://images.unsplash.com/photo-1571934811356-5cc061b6821f?q=80&w=800&auto=format&fit=crop", desc: "Sun-dried in open air. The silver-green leaves steep to a honey-vanilla whisper.", badge: "RARE" },
  { id: 8, name: "Lapsang Souchong", category: "BLACK", type: "Zhengshan Xiaozhong", origin: "Wuyi Mountains, Fujian", weight: "75g", original: 38.99, discountPrice: 29.99, img: "https://images.unsplash.com/photo-1544787219-7f47ccb76574?q=80&w=800&auto=format&fit=crop", desc: "Smoke-dried over pine wood. Robust, campfire aromatic, beautifully warming.", badge: "" },
  { id: 9, name: "Osmanthus Oolong Blend", category: "OOLONG", type: "Fragrant Oolong", origin: "Muzha, Taipei, Taiwan", weight: "75g", original: 42.99, discountPrice: 32.99, img: "https://images.unsplash.com/photo-1563805042-7684c019e1cb?q=80&w=800&auto=format&fit=crop", desc: "Iron Goddess of Mercy scented with osmanthus flowers. Peachy, silky, golden cup.", badge: "POPULAR" },
  { id: 10, name: "Himalayan Golden Tips", category: "BLACK", type: "Tippy Golden Flower", origin: "Ilam, Nepal, 2300m", weight: "50g", original: 56.99, discountPrice: 43.99, img: "https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=800&auto=format&fit=crop", desc: "All-bud harvest from Nepal's highest gardens. Sweet malt, stone fruit, no astringency.", badge: "RARE" },
  { id: 11, name: "Gyokuro Imperial Shade", category: "GREEN", type: "Shade-grown Gyokuro", origin: "Yame, Fukuoka, Japan", weight: "30g", original: 72.99, discountPrice: 56.99, img: "https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=800&auto=format&fit=crop", desc: "Shaded 40 days before harvest. Marine, amino-rich, intensely sweet jade liquor.", badge: "PREMIUM" },
  { id: 12, name: "Lavender Earl Grey Reserve", category: "HERBAL", type: "Artisan Blend", origin: "Blended in Portland, OR", weight: "75g", original: 32.99, discountPrice: 24.99, img: "https://images.unsplash.com/photo-1615485500704-8e990f9900f7?q=80&w=800&auto=format&fit=crop", desc: "Ceylon black tea with bergamot and Oregon lavender. Floral, citrus-forward, calming.", badge: "" },
  { id: 13, name: "Chamomile & Turmeric", category: "HERBAL", type: "Wellness Blend", origin: "Blended in Portland, OR", weight: "75g", original: 28.99, discountPrice: 21.99, img: "https://images.unsplash.com/photo-1587049352851-8d4e89133924?q=80&w=800&auto=format&fit=crop", desc: "Golden milk meets meadow florals. Soothing anti-inflammatory blend for evening rituals.", badge: "" },
  { id: 14, name: "Ruby 18 Black Tea", category: "BLACK", type: "TRES No.18", origin: "Nantou, Taiwan", weight: "50g", original: 44.99, discountPrice: 34.99, img: "https://images.unsplash.com/photo-1576092768241-dec231879fc3?q=80&w=800&auto=format&fit=crop", desc: "Taiwan's most celebrated black tea cultivar. Cinnamon-mint, malt, no bitterness whatsoever.", badge: "POPULAR" }
];

// ── CART STATE ──
let cart = [];
let activeFilter = 'all';
const cartOverlay = document.getElementById('cartOverlay');
const cartIcon = document.getElementById('cartIcon');
const closeCartBtn = document.getElementById('closeCartBtn');
const cartItemsContainer = document.getElementById('cartItemsContainer');
const cartFooter = document.getElementById('cartFooter');
const cartTotalSpan = document.getElementById('cartTotalPrice');
const cartSubtotalSpan = document.getElementById('cartSubtotal');
const cartCountSpan = document.getElementById('cartCount');

function saveCart() { try { localStorage.setItem('verdantleaf_cart', JSON.stringify(cart)); } catch(e) {} }
function loadCart() { try { const s = localStorage.getItem('verdantleaf_cart'); if(s) { cart = JSON.parse(s); renderCartUI(); updateCartCount(); } } catch(e) {} }
function updateCartCount() { const total = cart.reduce((sum,i)=>sum+i.quantity,0); cartCountSpan.innerText = total; }

function renderCartUI() {
  if(!cartItemsContainer) return;
  if(cart.length === 0) {
    cartItemsContainer.innerHTML = '<div class="empty-cart"><i class="fas fa-mug-hot"></i>Your cart is empty.<br><small style="font-size:0.7rem;opacity:0.6;">Add a tea to begin your ritual.</small></div>';
    cartFooter.style.display = 'none';
    updateCartCount(); saveCart(); return;
  }
  cartFooter.style.display = 'block';
  let html = '', subtotal = 0;
  cart.forEach(item => {
    subtotal += item.price * item.quantity;
    const prod = products.find(p=>p.id===item.id);
    html += `<div class="cart-item" data-id="${item.id}">
      <img class="cart-item-img" src="${item.img}" alt="${item.name}" loading="lazy">
      <div class="cart-item-details">
        <div class="cart-item-category">${prod ? prod.category : ''}</div>
        <div class="cart-item-name">${item.name}</div>
        <div class="cart-item-price">$${item.price.toFixed(2)}</div>
        <div class="cart-item-quantity">
          <button class="quantity-btn dec-qty" data-id="${item.id}">−</button>
          <span class="qty-value">${item.quantity}</span>
          <button class="quantity-btn inc-qty" data-id="${item.id}">+</button>
        </div>
      </div>
      <button class="remove-item" data-id="${item.id}" aria-label="Remove"><i class="fas fa-trash-alt"></i></button>
    </div>`;
  });
  cartItemsContainer.innerHTML = html;
  const freeShip = subtotal >= 60;
  cartSubtotalSpan.innerText = `$${subtotal.toFixed(2)}`;
  cartTotalSpan.innerText = `$${subtotal.toFixed(2)}`;
  document.getElementById('shippingNote').innerText = freeShip ? 'Free' : 'Calculated at checkout';
  document.querySelectorAll('.dec-qty').forEach(btn => btn.addEventListener('click',()=>updateQuantity(parseInt(btn.dataset.id),-1)));
  document.querySelectorAll('.inc-qty').forEach(btn => btn.addEventListener('click',()=>updateQuantity(parseInt(btn.dataset.id),1)));
  document.querySelectorAll('.remove-item').forEach(btn => btn.addEventListener('click',()=>removeFromCart(parseInt(btn.dataset.id))));
  updateCartCount(); saveCart();
}

function updateQuantity(id, delta) {
  const idx = cart.findIndex(i=>i.id===id);
  if(idx!==-1){const nq=cart[idx].quantity+delta; if(nq<=0) cart.splice(idx,1); else cart[idx].quantity=nq; renderCartUI();}
}
function removeFromCart(id) { cart=cart.filter(i=>i.id!==id); renderCartUI(); }

function addToCart(productId) {
  const prod = products.find(p=>p.id===productId); if(!prod) return;
  const existing = cart.find(i=>i.id===productId);
  if(existing) existing.quantity+=1; else cart.push({id:prod.id,name:prod.name,price:prod.discountPrice,quantity:1,img:prod.img});
  renderCartUI(); updateCartCount();
  const btn = document.querySelector(`.add-btn-${productId}`);
  if(btn){const orig=btn.innerText; btn.innerText="✓ Added"; setTimeout(()=>btn.innerText=orig,900);}
  cartOverlay.classList.add('active');
  showToast(`${prod.name} added to cart`);
}

// ── RENDER PRODUCTS ──
function renderProducts(filter) {
  const grid = document.getElementById('productGrid'); if(!grid) return;
  grid.innerHTML='';
  const filtered = filter && filter!=='all' ? products.filter(p=>p.category===filter) : products;
  document.getElementById('productCount').innerText = `${filtered.length} curated tea${filtered.length!==1?'s':''} · Heritage sourced`;
  filtered.forEach(p => {
    const disc = Math.round(((p.original-p.discountPrice)/p.original)*100);
    const card = document.createElement('div'); card.className='product-card';
    let badgeHtml = p.badge ? `<span class="card-badge">${p.badge}</span>` : '';
    if(disc>0) badgeHtml += `<span class="card-badge sale">-${disc}%</span>`;
    card.innerHTML=`
      <div class="card-img">
        <img src="${p.img}" alt="${p.name} — ${p.origin}" loading="lazy">
        ${badgeHtml}
        <div class="quick-add-layer">
          <button class="add-to-cart-btn add-btn-${p.id}" data-id="${p.id}">Add to Cart</button>
        </div>
      </div>
      <div class="product-info">
        <div class="product-meta">${p.category} · ${p.weight}</div>
        <div class="product-name">${p.name}</div>
        <div class="product-desc">${p.desc}</div>
        <div class="price-row">
          <span class="current-price">$${p.discountPrice.toFixed(2)}</span>
          <span class="old-price">$${p.original.toFixed(2)}</span>
          ${disc>0?`<span class="discount-badge">-${disc}%</span>`:''}
        </div>
      </div>`;
    grid.appendChild(card);
  });
  document.querySelectorAll('[class*="add-btn-"]').forEach(btn=>btn.addEventListener('click',(e)=>{e.preventDefault();addToCart(parseInt(btn.dataset.id));}));
}

function filterByCategory(cat) {
  activeFilter = cat;
  renderProducts(cat);
  document.querySelectorAll('.filter-btn').forEach(b=>{b.classList.toggle('active', b.dataset.filter===cat);});
  document.querySelector('#shop').scrollIntoView({behavior:'smooth'});
}

// ── FILTER BUTTONS ──
document.querySelectorAll('.filter-btn').forEach(btn=>{
  btn.addEventListener('click',()=>{
    activeFilter = btn.dataset.filter;
    renderProducts(activeFilter==='all' ? null : activeFilter);
    document.querySelectorAll('.filter-btn').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
  });
});

// ── THEME ──
function initTheme(){const s=localStorage.getItem('verdant-theme');const sd=window.matchMedia('(prefers-color-scheme:dark)').matches;const t=s||(sd?'dark':'light');document.documentElement.setAttribute('data-theme',t);const tg=document.getElementById('themeToggle');if(tg) tg.textContent=t==='dark'?'☀️':'🌙';}
function toggleTheme(){const c=document.documentElement.getAttribute('data-theme');const n=c==='dark'?'light':'dark';document.documentElement.setAttribute('data-theme',n);localStorage.setItem('verdant-theme',n);const tg=document.getElementById('themeToggle');if(tg) tg.textContent=n==='dark'?'☀️':'🌙';}
document.getElementById('themeToggle')?.addEventListener('click',toggleTheme);

// ── ENTRY MODAL ──
const modalDiv=document.getElementById('entryModal');
function closeModal(){if(modalDiv){modalDiv.classList.add('modal-fade-out');setTimeout(()=>modalDiv.style.display='none',220);}}
document.getElementById('enterBtn')?.addEventListener('click',closeModal);
document.getElementById('laterBtn')?.addEventListener('click',closeModal);
document.getElementById('closeEntryModal')?.addEventListener('click',closeModal);
modalDiv?.addEventListener('click',(e)=>{if(e.target===modalDiv)closeModal();});

// ── CART ──
cartIcon?.addEventListener('click',()=>cartOverlay.classList.add('active'));
closeCartBtn?.addEventListener('click',()=>cartOverlay.classList.remove('active'));
cartOverlay?.addEventListener('click',(e)=>{if(e.target===cartOverlay)cartOverlay.classList.remove('active');});

// ── PROMO CODE ──
function applyPromo(){const code=document.getElementById('promoInput').value.trim().toUpperCase();const valid={'SPRING20':'20% discount applied — thank you!','WELCOME10':'10% welcome discount applied!','RITUAL':'Free shipping unlocked!'};if(valid[code]){showToast(valid[code]);}else{showToast('Promo code not found');}}

// ── CHECKOUT ──
document.getElementById('checkoutBtn')?.addEventListener('click',()=>{
  const overlay=document.getElementById('checkoutOverlay');
  let html=''; let total=0;
  cart.forEach(item=>{total+=item.price*item.quantity;html+=`<div class="order-summary-item"><span>${item.name} × ${item.quantity}</span><span>$${(item.price*item.quantity).toFixed(2)}</span></div>`;});
  document.getElementById('coOrderItems').innerHTML=html;
  document.getElementById('coOrderTotal').innerText=`$${total.toFixed(2)}`;
  overlay.style.display='flex';
  cartOverlay.classList.remove('active');
});

function closeCheckout(){document.getElementById('checkoutOverlay').style.display='none';}

function placeOrder(){
  const name=document.getElementById('co-name').value.trim();
  const email=document.getElementById('co-email').value.trim();
  const addr=document.getElementById('co-addr').value.trim();
  const card=document.getElementById('co-card').value.trim();
  if(!name||!email||!addr||!card){showToast('Please fill in all required fields');return;}
  closeCheckout();
  const orderNum='VL-'+Math.random().toString(36).substr(2,8).toUpperCase();
  document.getElementById('orderNumberDisplay').innerText='Order #'+orderNum;
  document.getElementById('orderSuccessModal').style.display='flex';
  cart=[]; renderCartUI();
}

// ── CONTACT FORM ──
function submitContactForm(){
  const name=document.getElementById('contactName').value.trim();
  const email=document.getElementById('contactEmail').value.trim();
  const msg=document.getElementById('contactMessage').value.trim();
  if(!name||!email||!msg){showToast('Please complete all required fields');return;}
  showToast('Message sent — we\'ll reply within 24 hours.');
  document.getElementById('contactName').value='';
  document.getElementById('contactEmail').value='';
  document.getElementById('contactMessage').value='';
}

// ── NEWSLETTER ──
function subscribeNewsletter(){
  const email=document.getElementById('footerEmail').value.trim();
  if(!email||!email.includes('@')){showToast('Please enter a valid email');return;}
  showToast('Welcome to the Verdant Leaf community!');
  document.getElementById('footerEmail').value='';
}

// ── TOAST ──
function showToast(msg){const t=document.getElementById('toast');t.innerText=msg;t.classList.add('show');setTimeout(()=>t.classList.remove('show'),2800);}

// ── INIT ──
renderProducts(); initTheme(); loadCart();

// ── SMOOTH SCROLL ──
document.querySelectorAll('a[href^="#"]').forEach(a=>{a.addEventListener('click',function(e){const id=this.getAttribute('href');if(id&&id!=='#'){const el=document.querySelector(id);if(el){e.preventDefault();el.scrollIntoView({behavior:'smooth'});}}});});

// ── CARD INPUT FORMATTING ──
document.getElementById('co-card')?.addEventListener('input',(e)=>{let v=e.target.value.replace(/\D/g,'').substring(0,16);e.target.value=v.replace(/(.{4})/g,'$1 ').trim();});
document.getElementById('co-expiry')?.addEventListener('input',(e)=>{let v=e.target.value.replace(/\D/g,'');if(v.length>2)v=v.slice(0,2)+' / '+v.slice(2,4);e.target.value=v;});
</script>

<!-- LEGAL PAGES -->
<script>
const legalPages = {
  privacy: `
    <h2>Privacy Policy</h2>
    <p><strong>Last updated:</strong> June 2026</p>
    <p>At <strong>Verdant Leaf Tea Collections LLC</strong>, we take your privacy seriously. This policy explains how we collect, use, and protect your personal information when you shop with us at verdantleaf.co.</p>
    <h2>Information We Collect</h2>
    <ul>
      <li><strong>Order & Contact Info:</strong> Name, email, shipping and billing address, and phone number when placing an order or contacting us.</li>
      <li><strong>Payment Data:</strong> We do not store your full card details. All payments are processed through PCI-DSS compliant payment processors.</li>
      <li><strong>Usage Data:</strong> Pages visited, products viewed, cart activity, and device/browser information used to improve your experience.</li>
      <li><strong>Cookies:</strong> We use essential cookies for cart and preferences, and analytics cookies to understand site usage. We use Simple Analytics — a privacy-first platform that does not use tracking cookies or sell your data.</li>
    </ul>
    <h2>How We Use Your Information</h2>
    <ul>
      <li>To process, fulfill, and communicate about your orders</li>
      <li>To provide customer support</li>
      <li>To send promotional communications (you may unsubscribe at any time)</li>
      <li>To improve our products, services, and website</li>
      <li>To comply with applicable legal obligations</li>
    </ul>
    <h2>Data Sharing</h2>
    <p>We never sell your personal data. We share information only with trusted service providers — shipping carriers, payment processors, and email platforms — who are bound by strict confidentiality agreements.</p>
    <h2>Data Retention</h2>
    <p>We retain your order data for up to 7 years for accounting and legal purposes. You may request deletion of your personal data at any time (subject to legal retention requirements).</p>
    <h2>Your Rights</h2>
    <p>Under GDPR and CCPA, you have the right to access, correct, port, and request deletion of your personal data. Contact us at <strong>privacy@verdantleaf.co</strong>.</p>
    <h2>Contact</h2>
    <p>For privacy questions: <strong>privacy@verdantleaf.co</strong> · 2847 NW Burnside Ave, Portland, OR 97210</p>
  `,
  terms: `
    <h2>Terms of Service</h2>
    <p><strong>Last updated:</strong> June 2026</p>
    <p>By accessing or using the Verdant Leaf website, you agree to be bound by these Terms. Please read them before purchasing.</p>
    <h2>Eligibility</h2>
    <p>You must be at least 18 years of age (or the age of majority in your jurisdiction) to use this site and place orders.</p>
    <h2>Products & Pricing</h2>
    <p>All prices are listed in <strong>US Dollars (USD)</strong> and are subject to change without notice. We reserve the right to limit quantities, correct pricing errors, and discontinue products. Applicable sales tax may be added at checkout based on your shipping location.</p>
    <h2>Orders & Payment</h2>
    <ul>
      <li>Orders are confirmed upon successful payment processing.</li>
      <li>We accept Visa, Mastercard, American Express, and PayPal.</li>
      <li>We reserve the right to cancel or refuse orders at our discretion, including suspected fraudulent orders.</li>
    </ul>
    <h2>Intellectual Property</h2>
    <p>All content on this site — including the Verdant Leaf name and logo, product photography, copy, and design — is the exclusive property of Verdant Leaf Tea Collections LLC and may not be reproduced without written permission.</p>
    <h2>Product Descriptions</h2>
    <p>We make every effort to describe and represent our teas accurately. However, flavor and aroma experiences are subjective. Actual results may vary. Our teas are food products — always consult a healthcare professional before consuming if you have dietary restrictions or medical conditions.</p>
    <h2>Limitation of Liability</h2>
    <p>Verdant Leaf shall not be liable for indirect, incidental, or consequential damages. Our maximum liability shall not exceed the amount paid for the order in question.</p>
    <h2>Governing Law</h2>
    <p>These terms are governed by the laws of the State of Oregon, United States. Any disputes shall be resolved in the courts of Multnomah County, Oregon.</p>
    <h2>Changes to Terms</h2>
    <p>We may update these terms at any time. Continued use of the site after changes constitutes your acceptance of the updated terms.</p>
    <h2>Contact</h2>
    <p><strong>legal@verdantleaf.co</strong> · Verdant Leaf Tea Collections LLC · 2847 NW Burnside Ave, Suite 410, Portland, OR 97210</p>
  `,
  returns: `
    <h2>Return & Refund Policy</h2>
    <p><strong>Last updated:</strong> June 2026</p>
    <p>We stand behind every tea we source. If you're not completely satisfied, here's how we handle returns.</p>
    <h2>Return Window</h2>
    <p>You may return most unopened items within <strong>30 days</strong> of the delivery date for a full refund. Items must be in their original, sealed packaging.</p>
    <h2>Opened / Tasted Products</h2>
    <p>If you've opened a product and are unsatisfied with the quality, please contact us within <strong>14 days</strong>. We may request a photograph of the tea and packaging. We handle these on a case-by-case basis and often offer a replacement or store credit.</p>
    <h2>Non-Returnable Items</h2>
    <ul>
      <li>Final sale or clearance items marked as non-returnable</li>
      <li>Products damaged through improper storage or use</li>
      <li>Gift cards and digital products</li>
    </ul>
    <h2>How to Initiate a Return</h2>
    <ul>
      <li>Email <strong>returns@verdantleaf.co</strong> with your order number and reason.</li>
      <li>We'll send a prepaid return label within 1–2 business days.</li>
      <li>Pack securely and drop off at the designated carrier location.</li>
    </ul>
    <h2>Refunds</h2>
    <p>Once we receive and inspect your return, we'll process your refund within <strong>5–7 business days</strong> to the original payment method. Original shipping charges are non-refundable unless the return is due to our error.</p>
    <h2>Damaged or Incorrect Items</h2>
    <p>Contact us within <strong>7 days</strong> of delivery with photos. We'll send a replacement or full refund at no cost.</p>
    <h2>Contact</h2>
    <p><strong>returns@verdantleaf.co</strong> · +1 (503) 842-7190</p>
  `,
  shipping: `
    <h2>Shipping Information</h2>
    <p><strong>Last updated:</strong> June 2026</p>
    <h2>Free Shipping</h2>
    <p>We offer <strong>free standard shipping</strong> on all US orders over <strong>$60</strong>. Orders under $60 are charged a flat $6.99 shipping fee.</p>
    <h2>Domestic Shipping (USA)</h2>
    <ul>
      <li><strong>Standard (4–7 business days):</strong> $6.99 (free over $60)</li>
      <li><strong>Expedited (2–3 business days):</strong> $14.99</li>
      <li><strong>Overnight (next business day):</strong> $29.99</li>
    </ul>
    <h2>International Shipping</h2>
    <ul>
      <li><strong>Canada:</strong> $12.99 · 6–10 business days</li>
      <li><strong>United Kingdom & EU:</strong> $18.99 · 8–14 business days</li>
      <li><strong>Australia & NZ:</strong> $22.99 · 10–18 business days</li>
      <li><strong>Rest of World:</strong> $24.99 · 10–21 business days</li>
    </ul>
    <p>International orders may be subject to customs duties and taxes. These charges are the responsibility of the customer.</p>
    <h2>Processing Time</h2>
    <p>Most orders are packed and dispatched within <strong>1–2 business days</strong>. During peak periods (holiday season, major launches), please allow up to 3 business days.</p>
    <h2>Tracking</h2>
    <p>You will receive a tracking number via email as soon as your order ships. All domestic orders are trackable. International tracking availability varies by destination.</p>
    <h2>Contact</h2>
    <p><strong>hello@verdantleaf.co</strong> · +1 (503) 842-7190</p>
  `,
  faq: `
    <h2>Frequently Asked Questions</h2>
    <h2>How fresh are your teas?</h2>
    <p>All teas are sourced during the current or most recent harvest season. We reorder frequently to ensure freshness. Harvest dates are listed on individual product pages where available.</p>
    <h2>How should I store my tea?</h2>
    <p>Store loose leaf tea in an airtight container away from light, heat, and moisture. A dark cupboard at room temperature is ideal. Avoid the refrigerator unless it's pu-erh (which benefits from humidity) — condensation can damage tea leaves.</p>
    <h2>How long does tea stay fresh?</h2>
    <p>White and green teas: best within 12 months. Oolong and black teas: 18–24 months. Pu-erh improves with age. Herbal blends: 12 months for peak flavor.</p>
    <h2>Do you offer samples?</h2>
    <p>We include a complimentary sample with all orders over $40. You can also add samples to your cart for $3.99 each. First-time customers receive a free ceremonial matcha sample with their first order.</p>
    <h2>Do you offer wholesale or trade accounts?</h2>
    <p>Yes — we supply to cafés, restaurants, hotels, and specialty retailers. See our Wholesale page or email <strong>trade@verdantleaf.co</strong>.</p>
    <h2>Are your teas organic or certified?</h2>
    <p>Many of our partner gardens are organic or practice traditional farming without synthetic inputs, but not all carry USDA organic certification. Each product page notes farming practices. All lots are independently tested for pesticides.</p>
    <h2>Can I track my order?</h2>
    <p>Yes. You'll receive a tracking email within 24 hours of your order shipping. If you haven't received it, check your spam folder or email us at <strong>hello@verdantleaf.co</strong>.</p>
    <h2>Do you ship internationally?</h2>
    <p>Yes, we ship to over 40 countries. See our Shipping page for rates and estimated delivery times. Note that customs duties may apply.</p>
  `,
  brewing: `
    <h2>Tea Brewing Guides</h2>
    <p>Every tea variety has its own ideal brewing parameters. Use these as starting points and adjust to your personal taste.</p>
    <h2>Green Tea</h2>
    <p><strong>Water temperature:</strong> 70–80°C (158–176°F) · <strong>Amount:</strong> 2g per 150ml · <strong>Time:</strong> 60–90 seconds · <strong>Infusions:</strong> 3–5</p>
    <p>Never use boiling water for green tea — it will turn bitter and grassy. Use a thermometer or let boiled water cool for 3–5 minutes. Dragon Well and Gyokuro reward patience.</p>
    <h2>White Tea</h2>
    <p><strong>Water temperature:</strong> 75–85°C (167–185°F) · <strong>Amount:</strong> 2–3g per 200ml · <strong>Time:</strong> 2–3 minutes · <strong>Infusions:</strong> 4–6</p>
    <p>White tea is delicate. Use more leaf and longer steeps for fuller flavour. Silver Needle is especially beautiful in a glass vessel so you can watch the leaves unfurl.</p>
    <h2>Oolong Tea</h2>
    <p><strong>Water temperature:</strong> 85–95°C (185–203°F) · <strong>Amount:</strong> 3–5g per 100ml (gongfu) · <strong>Time:</strong> 15–45 seconds (gongfu) or 2–3 min (Western) · <strong>Infusions:</strong> 6–10</p>
    <p>Oolongs are best brewed gongfu style — small teapot, multiple short infusions. Each round reveals a new dimension of the tea's character.</p>
    <h2>Black Tea</h2>
    <p><strong>Water temperature:</strong> 95–100°C (203–212°F) · <strong>Amount:</strong> 2–3g per 200ml · <strong>Time:</strong> 2–4 minutes · <strong>Infusions:</strong> 2–4</p>
    <p>Black teas benefit from fully boiling water. First Flush Darjeeling is best without milk; Lapsang Souchong stands up to a splash of oat milk beautifully.</p>
    <h2>Matcha</h2>
    <p><strong>Water temperature:</strong> 70–75°C (158–167°F) · <strong>Amount:</strong> 2g per 60ml (koicha) or 1.5g per 120ml (usucha) · <strong>Whisk:</strong> 20–30 seconds in a W motion</p>
    <p>Sift your matcha before whisking to prevent clumps. Use a bamboo chasen and warm the bowl first with hot water. Ceremonial grade should be bright jade green with a fresh marine scent.</p>
    <h2>Pu-erh</h2>
    <p><strong>Water temperature:</strong> 95–100°C · <strong>Amount:</strong> 5–7g per 100ml · <strong>Rinse:</strong> 5 seconds (discard) · <strong>Infusions:</strong> 8–15+</p>
    <p>Always rinse pu-erh before drinking — this opens the leaves and removes any storage notes. Aged sheng pu-erh rewards patience and reveals deeper complexity with each successive infusion.</p>
    <h2>Herbal Blends</h2>
    <p><strong>Water temperature:</strong> 95–100°C · <strong>Amount:</strong> 2–3g per 250ml · <strong>Time:</strong> 5–7 minutes · <strong>Infusions:</strong> 1–2</p>
    <p>Herbal teas generally tolerate fully boiling water and longer steeps without becoming bitter. Cover while steeping to retain volatile aromatic compounds.</p>
  `,
  wholesale: `
    <h2>Wholesale & Trade</h2>
    <p>Verdant Leaf supplies premium teas to cafés, restaurants, hotels, specialty retailers, spas, and corporate clients. We offer competitive wholesale pricing, custom packaging, and dedicated account management.</p>
    <h2>Minimum Order</h2>
    <p>Our minimum opening order is <strong>$250 USD</strong>. Repeat orders have a minimum of <strong>$150 USD</strong>.</p>
    <h2>Wholesale Pricing</h2>
    <p>Wholesale accounts receive <strong>30–45% below retail pricing</strong>, depending on order volume. Volume tiers are available for high-frequency accounts.</p>
    <h2>Custom Packaging</h2>
    <p>We offer custom-branded tins, pouches, and labels with your logo. Minimum quantities apply. Lead time is approximately 3–4 weeks for custom packaging. Contact us for details.</p>
    <h2>Exclusive Garden Allocations</h2>
    <p>Trade partners have access to limited micro-lot allocations not available to retail customers. Sign up for our trade newsletter to be notified first.</p>
    <h2>Training & Support</h2>
    <p>We provide complimentary tea training sessions (in-person in Portland or virtually) for café and restaurant staff. We also supply tasting notes, origin cards, and brewing guides for your team and customers.</p>
    <h2>How to Apply</h2>
    <p>Email <strong>trade@verdantleaf.co</strong> with your business name, location, and approximate monthly tea volume. We'll respond within 2 business days with an application form and our current wholesale catalogue.</p>
    <h2>Contact</h2>
    <p><strong>trade@verdantleaf.co</strong> · +1 (503) 842-7190 ext. 2</p>
  `
};

function openLegal(page) {
  const overlay = document.getElementById('legalOverlay');
  const content = document.getElementById('legalContent');
  if (!legalPages[page]) return;
  overlay.style.display = 'flex';
  content.innerHTML = legalPages[page];
  content.scrollTop = 0;
  document.querySelectorAll('.legal-tab').forEach(t=>t.classList.remove('active'));
  const tab = document.getElementById('tab-'+page);
  if(tab) tab.classList.add('active');
}

function closeLegal() { document.getElementById('legalOverlay').style.display = 'none'; }

document.addEventListener('keydown',(e)=>{
  if(e.key==='Escape'){
    closeLegal();
    closeCheckout();
    document.getElementById('orderSuccessModal').style.display='none';
  }
});
</script>

<!-- 100% privacy-first analytics -->
<script async src="https://scripts.simpleanalyticscdn.com/latest.js"></script>

</body>
</html>
