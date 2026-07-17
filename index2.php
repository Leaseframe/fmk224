<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5, user-scalable=yes">
  <title>FMK 224 TV</title>

  <!-- JavaScript Libraries -->
  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <!-- Template Javascript -->
  
  <style>
    /* --- Votre CSS avec les modifications pour le live --- */
    @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Source+Serif+4:ital,wght@0,300;0,400;0,600;1,400&family=Inter:wght@400;500;600&display=swap');
    :root {
      --red: #CC0000;
      --red-bright: #E8000A;
      --red-dark: #8B0000;
      --black: #0A0A0A;
      --black-card: #141414;
      --black-border: #222222;
      --silver: #C8C8C8;
      --silver-light: #E8E8E8;
      --gold: #D4930A;
      --gold-light: #F5C842;
      --white: #F5F5F5;
      --text-muted: #888;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { background: var(--black); color: var(--silver-light); font-family: 'Inter', sans-serif; font-size: 15px; line-height: 1.6; }
    a { color: inherit; text-decoration: none; }
    a:hover { color: var(--red-bright); }
    .ticker-bar { background: var(--red); color: #fff; display: flex; align-items: center; overflow: hidden; height: 34px; font-family: 'Oswald', sans-serif; font-size: 13px; letter-spacing: .04em; }
    .ticker-label { background: var(--black); padding: 0 16px; height: 100%; display: flex; align-items: center; font-weight: 700; white-space: nowrap; color: var(--gold-light); flex-shrink: 0; }
    .ticker-track-wrap { overflow: hidden; flex: 1; }
    .ticker-track { display: inline-flex; gap: 60px; animation: ticker 35s linear infinite; white-space: nowrap; padding-left: 100%; }
    @keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }
    header { background: var(--black); border-bottom: 2px solid var(--red); padding: 12px 0; position: sticky; top: 0; z-index: 100; }
    .header-inner { max-width: 1280px; margin: 0 auto; padding: 0 20px; display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
    .logo-block { display: flex; align-items: center; gap: 12px; flex-shrink: 0; cursor: pointer; }
    .logo-text { font-family: 'Oswald', sans-serif; font-weight: 700; line-height: 1; }
    .logo-fmk { font-size: 38px; color: var(--silver-light); letter-spacing: -1px; }
    .logo-fmk span { color: var(--red-bright); }
    .logo-sub { display: flex; align-items: center; gap: 6px; font-size: 16px; letter-spacing: .12em; }
    .logo-224 { background: var(--red); color: #fff; padding: 1px 7px; font-size: 17px; font-weight: 700; }
    .logo-tv { color: var(--silver); font-size: 17px; }
    .logo-tagline { font-size: 9px; color: var(--text-muted); letter-spacing: .1em; text-transform: uppercase; margin-top: 3px; font-family: 'Inter', sans-serif; font-weight: 400; }
    nav.main-nav { display: flex; align-items: center; gap: 2px; flex-wrap: wrap; }
    nav.main-nav a { font-family: 'Oswald', sans-serif; font-size: 13px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; padding: 6px 11px; border-radius: 2px; color: var(--silver); transition: background .2s, color .2s; cursor: pointer; }
    nav.main-nav a:hover, nav.main-nav a.active { background: var(--red); color: #fff; }
    nav.main-nav a.live-btn { background: var(--red-bright); color: #fff; display: flex; align-items: center; gap: 6px; }
    nav.main-nav a.live-btn::before { content: ''; width: 8px; height: 8px; background: #fff; border-radius: 50%; animation: pulse 1.2s infinite; }
    @keyframes pulse { 0%,100% { opacity: 1; transform: scale(1); } 50% { opacity: .4; transform: scale(1.3); } }
    .header-actions { display: flex; gap: 8px; align-items: center; }
    .search-box { display: flex; align-items: center; background: #1a1a1a; border: 1px solid var(--black-border); border-radius: 3px; overflow: hidden; }
    .search-box input { background: transparent; border: none; outline: none; color: var(--white); padding: 6px 12px; font-size: 13px; width: 160px; font-family: 'Inter', sans-serif; }
    .search-box input::placeholder { color: var(--text-muted); }
    .search-box button { background: var(--red); border: none; color: #fff; padding: 6px 10px; cursor: pointer; font-size: 14px; }
    .mobile-menu-toggle { display: none; background: none; border: none; color: var(--silver); font-size: 28px; cursor: pointer; padding: 4px 8px; }
    
    /* ---- HERO ---- */
    .hero { max-width: 1280px; margin: 28px auto 0; padding: 0 20px; display: grid; grid-template-columns: 1fr 340px; gap: 20px; }
    .hero-main { position: relative; border-radius: 4px; overflow: hidden; cursor: pointer; background: var(--black-card); }
    .hero-img { width: 100%; aspect-ratio: 16/9; object-fit: cover; display: block; }
    .hero-img-placeholder { width: 100%; aspect-ratio: 16/9; background: linear-gradient(135deg, #1a0000 0%, #2d0000 50%, #0a0a0a 100%); display: flex; align-items: center; justify-content: center; font-size: 80px; position: relative; overflow: hidden; }
    .hero-img-placeholder img { width: 100%; height: 100%; object-fit: cover; }
    .hero-img-placeholder::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,.85) 0%, transparent 60%); }
    .hero-overlay { position: absolute; bottom: 0; left: 0; right: 0; padding: 28px 24px 24px; background: linear-gradient(to top, rgba(0,0,0,.9) 0%, rgba(0,0,0,.4) 70%, transparent 100%); }
    .category-badge { display: inline-block; background: var(--red-bright); color: #fff; font-family: 'Oswald', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; padding: 3px 10px; margin-bottom: 10px; }
    .hero-title { font-family: 'Oswald', sans-serif; font-size: 28px; font-weight: 700; color: #fff; line-height: 1.2; margin-bottom: 8px; }
    .hero-excerpt { font-size: 14px; color: rgba(255,255,255,.75); line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .hero-meta { margin-top: 10px; font-size: 12px; color: rgba(255,255,255,.5); display: flex; gap: 14px; }
    .hero-side { display: flex; flex-direction: column; gap: 12px; }
    .side-card { display: flex; gap: 12px; padding: 12px; background: var(--black-card); border: 1px solid var(--black-border); border-radius: 3px; cursor: pointer; transition: border-color .2s; }
    .side-card:hover { border-color: var(--red); }
    .side-thumb { width: 90px; height: 66px; border-radius: 2px; flex-shrink: 0; overflow: hidden; background: linear-gradient(135deg, #1a0000, #2d0000); display: flex; align-items: center; justify-content: center; font-size: 24px; }
    .side-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .side-info { flex: 1; min-width: 0; }
    .side-badge { font-family: 'Oswald', sans-serif; font-size: 10px; font-weight: 700; color: var(--red-bright); letter-spacing: .08em; text-transform: uppercase; margin-bottom: 4px; }
    .side-title { font-family: 'Source Serif 4', serif; font-size: 14px; font-weight: 600; line-height: 1.35; color: var(--silver-light); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .side-time { font-size: 11px; color: var(--text-muted); margin-top: 4px; }
    
    .live-banner { max-width: 1280px; margin: 28px auto 0; padding: 0 20px; }
    .live-inner { background: linear-gradient(90deg, #0a0a0a 0%, #1a0000 40%, #0a0a0a 100%); border: 1px solid var(--red-dark); border-radius: 4px; display: flex; align-items: center; gap: 0; overflow: hidden; flex-wrap: wrap; justify-content: center; padding: 12px 0; }
    .live-label { background: var(--red-bright); color: #fff; font-family: 'Oswald', sans-serif; font-size: 18px; font-weight: 700; letter-spacing: .15em; padding: 22px 28px; display: flex; flex-direction: column; align-items: center; gap: 4px; flex-shrink: 0; }
    .live-dot { width: 10px; height: 10px; background: #fff; border-radius: 50%; animation: pulse 1s infinite; }
    .live-content { flex: 1; padding: 20px 24px; }
    .live-title { font-family: 'Oswald', sans-serif; font-size: 22px; font-weight: 700; color: #fff; margin-bottom: 4px; }
    .live-desc { font-size: 13px; color: var(--text-muted); }
    .live-watch { margin-right: 24px; background: var(--red); color: #fff; font-family: 'Oswald', sans-serif; font-size: 14px; font-weight: 700; letter-spacing: .08em; border: none; padding: 12px 24px; cursor: pointer; border-radius: 2px; transition: background .2s; text-transform: uppercase; display: flex; align-items: center; gap: 8px; }
    .live-watch:hover { background: var(--red-bright); }
    
    /* ===== MODAL LIVE AVEC IFRAME ===== */
    .modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,.95);
      z-index: 1000;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .modal-overlay.open { display: flex; }
    
    .modal-box {
      background: var(--black-card);
      border: 1px solid var(--red-dark);
      border-radius: 8px;
      width: 100%;
      max-width: 1000px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0,0,0,0.8);
    }
    
    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 16px 24px;
      background: #0a0a0a;
      border-bottom: 2px solid var(--red-dark);
    }
    
    .modal-header span {
      font-family: 'Oswald', sans-serif;
      font-size: 18px;
      font-weight: 700;
      color: var(--red-bright);
      display: flex;
      align-items: center;
      gap: 12px;
    }
    
    .modal-header .live-dot {
      width: 12px;
      height: 12px;
      background: var(--red-bright);
      border-radius: 50%;
      animation: pulse 1s infinite;
    }
    
    .modal-close {
      background: none;
      border: none;
      color: var(--silver);
      font-size: 28px;
      cursor: pointer;
      line-height: 1;
      transition: color .3s;
      padding: 0 8px;
    }
    .modal-close:hover { color: #fff; }
    
    /* ===== CONTENEUR DE LA VIDÉO LIVE ===== */
    .video-container {
      position: relative;
      width: 100%;
      background: #000;
    }
    
    .video-container iframe {
      width: 100%;
      height: 70vh;
      min-height: 400px;
      border: none;
      display: block;
      background: #000;
    }
    
    /* Message de chargement */
    .video-loading {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: #fff;
      font-family: 'Oswald', sans-serif;
      font-size: 20px;
      letter-spacing: .1em;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 16px;
      z-index: 1;
      pointer-events: none;
    }
    
    .video-loading .spinner {
      width: 50px;
      height: 50px;
      border: 4px solid rgba(255,255,255,0.1);
      border-top-color: var(--red-bright);
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
    
    /* Infos live en bas */
    .live-info-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 24px;
      background: #0a0a0a;
      border-top: 1px solid var(--black-border);
      flex-wrap: wrap;
      gap: 10px;
    }
    
    .live-info-bar .live-status {
      display: flex;
      align-items: center;
      gap: 10px;
      color: var(--text-muted);
      font-size: 13px;
    }
    
    .live-info-bar .live-status .dot {
      width: 8px;
      height: 8px;
      background: #00ff00;
      border-radius: 50%;
      animation: pulse 1.5s infinite;
    }
    
    .live-info-bar .live-actions {
      display: flex;
      gap: 12px;
    }
    
    .live-info-bar .live-actions button {
      background: none;
      border: 1px solid var(--black-border);
      color: var(--silver);
      padding: 6px 16px;
      border-radius: 4px;
      cursor: pointer;
      font-size: 13px;
      transition: all .3s;
      font-family: 'Inter', sans-serif;
    }
    
    .live-info-bar .live-actions button:hover {
      background: var(--red);
      border-color: var(--red);
      color: #fff;
    }
    
    /* ---- AUTRES SECTIONS ---- */
    .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
    .section-title { font-family: 'Oswald', sans-serif; font-size: 20px; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: .06em; display: flex; align-items: center; gap: 10px; }
    .section-title::before { content: ''; display: block; width: 4px; height: 22px; background: var(--red-bright); border-radius: 2px; }
    .see-all { font-family: 'Oswald', sans-serif; font-size: 12px; font-weight: 600; color: var(--red); letter-spacing: .08em; text-transform: uppercase; border: 1px solid var(--red-dark); padding: 4px 12px; border-radius: 2px; transition: background .2s, color .2s; cursor: pointer; }
    .see-all:hover { background: var(--red); color: #fff; }
    .grid-section { max-width: 1280px; margin: 36px auto 0; padding: 0 20px; }
    .articles-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
    .article-card { background: var(--black-card); border: 1px solid var(--black-border); border-radius: 3px; overflow: hidden; cursor: pointer; transition: border-color .2s, transform .2s; display: flex; flex-direction: column; }
    .article-card:hover { border-color: var(--red); transform: translateY(-2px); }
    .card-thumb { aspect-ratio: 16/9; background: linear-gradient(135deg, #1a0000, #1a1a1a); display: flex; align-items: center; justify-content: center; font-size: 36px; position: relative; overflow: hidden; }
    .card-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .card-thumb .no-image { display: flex; align-items: center; justify-content: center; font-size: 36px; width: 100%; height: 100%; background: linear-gradient(135deg, #1a0000, #1a1a1a); }
    .card-body { padding: 14px; flex: 1; display: flex; flex-direction: column; }
    .card-cat { font-family: 'Oswald', sans-serif; font-size: 10px; font-weight: 700; color: var(--red-bright); letter-spacing: .1em; text-transform: uppercase; margin-bottom: 6px; }
    .card-title { font-family: 'Source Serif 4', serif; font-size: 15px; font-weight: 600; line-height: 1.4; color: var(--silver-light); flex: 1; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .card-meta { margin-top: 10px; font-size: 11px; color: var(--text-muted); display: flex; justify-content: space-between; }
    .two-col { max-width: 1280px; margin: 36px auto 0; padding: 0 20px; display: grid; grid-template-columns: 1fr 320px; gap: 28px; }
    .sport-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .sport-card { background: var(--black-card); border: 1px solid var(--black-border); border-radius: 3px; overflow: hidden; cursor: pointer; transition: border-color .2s; }
    .sport-card:hover { border-color: var(--red); }
    .sport-thumb { aspect-ratio: 3/2; display: flex; align-items: center; justify-content: center; font-size: 40px; background: linear-gradient(135deg, #000d1a, #001a0d); overflow: hidden; }
    .sport-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .sport-body { padding: 12px; }
    .sport-title { font-family: 'Source Serif 4', serif; font-size: 14px; font-weight: 600; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .sport-time { font-size: 11px; color: var(--text-muted); margin-top: 5px; }
    .sidebar { display: flex; flex-direction: column; gap: 24px; }
    .sidebar-widget { background: var(--black-card); border: 1px solid var(--black-border); border-radius: 3px; overflow: hidden; }
    .widget-header { background: var(--red); padding: 10px 14px; font-family: 'Oswald', sans-serif; font-size: 13px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #fff; }
    .widget-list { padding: 0; }
    .widget-item { display: flex; align-items: flex-start; gap: 10px; padding: 11px 14px; border-bottom: 1px solid var(--black-border); cursor: pointer; transition: background .2s; }
    .widget-item:last-child { border-bottom: none; }
    .widget-item:hover { background: rgba(204,0,0,.08); }
    .widget-num { font-family: 'Oswald', sans-serif; font-size: 20px; font-weight: 700; color: var(--red-dark); line-height: 1; width: 24px; flex-shrink: 0; }
    .widget-title { font-size: 13px; line-height: 1.4; color: var(--silver); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .social-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1px; background: var(--black-border); }
    .social-btn { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; padding: 16px; background: var(--black-card); cursor: pointer; transition: background .2s; font-family: 'Oswald', sans-serif; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--silver); }
    .social-btn:hover { background: rgba(204,0,0,.1); color: #fff; }
    .social-icon { font-size: 22px; }
    .themes-strip { max-width: 1280px; margin: 36px auto 0; padding: 0 20px; display: grid; grid-template-columns: repeat(6, 1fr); gap: 12px; }
    .theme-pill { background: var(--black-card); border: 1px solid var(--black-border); border-radius: 3px; padding: 16px 12px; display: flex; flex-direction: column; align-items: center; gap: 8px; cursor: pointer; transition: border-color .2s, background .2s; text-align: center; }
    .theme-pill:hover { border-color: var(--red); background: rgba(204,0,0,.06); }
    .theme-icon { font-size: 28px; }
    .theme-label { font-family: 'Oswald', sans-serif; font-size: 12px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: var(--silver); }
    .featured-row { display: grid; grid-template-columns: 2fr 1fr; gap: 18px; }
    .featured-main { background: var(--black-card); border: 1px solid var(--black-border); border-radius: 3px; overflow: hidden; cursor: pointer; transition: border-color .2s; }
    .featured-main:hover { border-color: var(--red); }
    .featured-thumb { aspect-ratio: 16/7; background: linear-gradient(135deg, #001a00, #0a1a00); display: flex; align-items: center; justify-content: center; font-size: 60px; position: relative; overflow: hidden; }
    .featured-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .featured-thumb::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to right, rgba(0,0,0,.7) 0%, transparent 60%); }
    .featured-body { padding: 16px; }
    .featured-title { font-family: 'Source Serif 4', serif; font-size: 20px; font-weight: 600; line-height: 1.3; margin-bottom: 8px; }
    .featured-excerpt { font-size: 13px; color: var(--text-muted); line-height: 1.6; }
    .mini-list { display: flex; flex-direction: column; gap: 10px; }
    .mini-item { background: var(--black-card); border: 1px solid var(--black-border); border-radius: 3px; padding: 12px; cursor: pointer; transition: border-color .2s; }
    .mini-item:hover { border-color: var(--red); }
    .mini-item .card-cat { margin-bottom: 4px; }
    .mini-title { font-family: 'Source Serif 4', serif; font-size: 13px; font-weight: 600; line-height: 1.35; color: var(--silver-light); }
    .mini-time { font-size: 11px; color: var(--text-muted); margin-top: 4px; }
    .gold-line { max-width: 1280px; margin: 36px auto 0; padding: 0 20px; }
    .gold-line hr { border: none; height: 1px; background: linear-gradient(to right, transparent, var(--gold), transparent); }

    /* ===== SECTION PARTENAIRES ===== */
    .partners-section {
      max-width: 1280px;
      margin: 48px auto 0;
      padding: 0 20px;
    }
    .partners-inner {
      background: var(--black-card);
      border: 1px solid var(--black-border);
      border-radius: 4px;
      padding: 32px 24px;
      overflow: hidden;
    }
    .partners-header {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 14px;
      margin-bottom: 28px;
      flex-wrap: wrap;
    }
    .partners-header .section-title {
      font-size: 22px;
      margin-bottom: 0;
    }
    .partners-header .section-title::before {
      height: 26px;
      width: 5px;
    }
    
    /* === NOUVEAU : CARROUSEL DES PARTENAIRES === */
    .partners-carousel-wrapper {
      overflow: hidden;
      position: relative;
      width: 100%;
    }
    .partners-carousel-track {
      display: flex;
      gap: 40px;
      animation: scrollPartners 25s linear infinite;
      width: max-content;
    }
    .partner-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
      text-align: center;
      flex-shrink: 0;
      opacity: 0.7;
      transition: opacity 0.3s, transform 0.3s;
      cursor: default;
      padding: 8px 12px;
      min-width: 120px;
    }
    .partner-item:hover {
      opacity: 1;
      transform: scale(1.05);
    }
    .partner-logo-img {
      width: 80px;
      height: 80px;
      object-fit: contain;
      border-radius: 50%;
      background: #1a1a1a;
      padding: 8px;
      border: 2px solid var(--black-border);
      transition: border-color 0.3s;
    }
    .partner-item:hover .partner-logo-img {
      border-color: var(--red-bright);
    }
    .partner-name {
      font-family: 'Oswald', sans-serif;
      font-size: 13px;
      font-weight: 600;
      letter-spacing: .06em;
      text-transform: uppercase;
      color: var(--text-muted);
      transition: color 0.3s;
      margin-top: 4px;
    }
    .partner-item:hover .partner-name {
      color: var(--silver-light);
    }

    @keyframes scrollPartners {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }

    /* Arrêt au survol */
    .partners-carousel-wrapper:hover .partners-carousel-track {
      animation-play-state: paused;
    }

    footer { background: #060606; border-top: 2px solid var(--red-dark); margin-top: 48px; padding: 40px 20px 20px; }
    .footer-inner { max-width: 1280px; margin: 0 auto; display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 32px; margin-bottom: 32px; }
    .footer-brand .logo-fmk { font-size: 28px; }
    .footer-desc { font-size: 13px; color: var(--text-muted); margin-top: 10px; line-height: 1.7; }
    .footer-socials { display: flex; gap: 10px; margin-top: 16px; }
    .footer-soc { width: 36px; height: 36px; background: var(--black-border); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 16px; cursor: pointer; transition: background .2s; }
    .footer-soc:hover { background: var(--red); }
    .footer-col h4 { font-family: 'Oswald', sans-serif; font-size: 14px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--red); margin-bottom: 14px; padding-bottom: 8px; border-bottom: 1px solid var(--black-border); }
    .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 8px; }
    .footer-col ul li a { font-size: 13px; color: var(--text-muted); transition: color .2s; display: flex; align-items: center; gap: 6px; cursor: pointer; }
    .footer-col ul li a::before { content: '›'; color: var(--red-dark); }
    .footer-col ul li a:hover { color: var(--silver-light); }
    .footer-bottom { max-width: 1280px; margin: 0 auto; padding-top: 16px; border-top: 1px solid var(--black-border); display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: var(--text-muted); }
    .footer-motto { font-family: 'Oswald', sans-serif; font-size: 12px; letter-spacing: .15em; text-transform: uppercase; color: var(--red-dark); }
    .footer-motto span { color: var(--red); }
    .page-container { max-width: 1280px; margin: 28px auto 0; padding: 0 20px; }
    .page-back { display: inline-flex; align-items: center; gap: 8px; color: var(--red); font-family: 'Oswald', sans-serif; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; margin-bottom: 24px; cursor: pointer; transition: color .2s; }
    .page-back:hover { color: var(--red-bright); }
    .page-content { background: var(--black-card); border: 1px solid var(--black-border); border-radius: 4px; padding: 32px; }
    .page-content .category-badge { margin-bottom: 16px; }
    .page-content h1 { font-family: 'Oswald', sans-serif; font-size: 36px; font-weight: 700; color: #fff; line-height: 1.2; margin-bottom: 16px; }
    .page-content .page-meta { display: flex; gap: 20px; font-size: 13px; color: var(--text-muted); margin-bottom: 24px; flex-wrap: wrap; }
    .page-content .page-image { width: 100%; aspect-ratio: 16/9; border-radius: 4px; margin-bottom: 24px; overflow: hidden; background: linear-gradient(135deg, #1a0000, #2d0000); display: flex; align-items: center; justify-content: center; font-size: 80px; }
    .page-content .page-image img { width: 100%; height: 100%; object-fit: cover; }
    .page-content .page-body { font-size: 16px; line-height: 1.8; color: var(--silver); }
    .page-content .page-body p { margin-bottom: 16px; }
    .page-content .page-body h2 { font-family: 'Oswald', sans-serif; font-size: 24px; color: #fff; margin: 24px 0 12px; }
    .page-content .page-body ul { padding-left: 24px; margin-bottom: 16px; }
    .page-content .page-body ul li { margin-bottom: 8px; }
    .all-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .all-grid .article-card { cursor: pointer; }
    .page-hidden { display: none; }
    .page-active { display: block; }
    #homePage { display: block; }
    #detailPage, #allPage { display: none; }

    /* ===== NOUVEAU : MISE EN PAGE DÉTAIL ARTICLE EN 2 COLONNES ===== */
    .detail-layout {
      display: grid;
      grid-template-columns: 1fr 340px;
      gap: 28px;
    }
    .detail-main {
      min-width: 0;
    }
    .detail-sidebar {
      display: flex;
      flex-direction: column;
      gap: 24px;
    }
    .detail-sidebar .sidebar-widget {
      background: var(--black-card);
      border: 1px solid var(--black-border);
      border-radius: 3px;
      overflow: hidden;
    }
    .detail-sidebar .widget-header {
      background: var(--red);
      padding: 10px 14px;
      font-family: 'Oswald', sans-serif;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: #fff;
    }
    .detail-sidebar .widget-list {
      padding: 0;
    }
    .detail-sidebar .widget-item {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 11px 14px;
      border-bottom: 1px solid var(--black-border);
      cursor: pointer;
      transition: background .2s;
    }
    .detail-sidebar .widget-item:last-child {
      border-bottom: none;
    }
    .detail-sidebar .widget-item:hover {
      background: rgba(204,0,0,.08);
    }
    .detail-sidebar .widget-num {
      font-family: 'Oswald', sans-serif;
      font-size: 20px;
      font-weight: 700;
      color: var(--red-dark);
      line-height: 1;
      width: 24px;
      flex-shrink: 0;
    }
    .detail-sidebar .widget-title {
      font-size: 13px;
      line-height: 1.4;
      color: var(--silver);
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .detail-sidebar .social-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1px;
      background: var(--black-border);
    }
    .detail-sidebar .social-btn {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 4px;
      padding: 16px;
      background: var(--black-card);
      cursor: pointer;
      transition: background .2s;
      font-family: 'Oswald', sans-serif;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: var(--silver);
    }
    .detail-sidebar .social-btn:hover {
      background: rgba(204,0,0,.1);
      color: #fff;
    }
    .detail-sidebar .social-icon {
      font-size: 22px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) { .hero { grid-template-columns: 1fr; } .hero-side { display: grid; grid-template-columns: 1fr 1fr; } .articles-grid { grid-template-columns: repeat(2, 1fr); } .themes-strip { grid-template-columns: repeat(3, 1fr); } .two-col { grid-template-columns: 1fr; } .footer-inner { grid-template-columns: 1fr 1fr; } .all-grid { grid-template-columns: repeat(2, 1fr); } .page-content { padding: 24px; } .page-content h1 { font-size: 28px; }
      .detail-layout { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) { nav.main-nav { display: none; } .mobile-menu-toggle { display: block; } nav.main-nav.mobile-open { display: flex; flex-direction: column; width: 100%; gap: 4px; padding: 12px 0 4px 0; border-top: 1px solid var(--black-border); margin-top: 8px; } nav.main-nav.mobile-open a { width: 100%; text-align: center; padding: 10px 12px; font-size: 14px; } .header-inner { flex-wrap: wrap; } .hero-side { grid-template-columns: 1fr; } .articles-grid { grid-template-columns: 1fr; } .sport-grid { grid-template-columns: 1fr 1fr; } .themes-strip { grid-template-columns: repeat(3, 1fr); } .featured-row { grid-template-columns: 1fr; } .footer-inner { grid-template-columns: 1fr; } .all-grid { grid-template-columns: 1fr; } .page-content { padding: 16px; } .page-content h1 { font-size: 22px; } .page-content .page-meta { font-size: 12px; gap: 12px; } .live-inner { flex-wrap: wrap; justify-content: center; padding: 12px 0; } .live-label { padding: 12px 20px; font-size: 16px; flex-direction: row; gap: 8px; width: 100%; justify-content: center; } .live-content { padding: 12px 20px; text-align: center; } .live-watch { margin: 0 0 12px 0; width: 90%; justify-content: center; } .logo-fmk { font-size: 28px; } .search-box input { width: 100px; } .video-container iframe { height: 50vh; min-height: 250px; } .modal-box { margin: 10px; } .live-info-bar { flex-direction: column; align-items: stretch; text-align: center; }
      .partners-inner { padding: 24px 16px; }
      .partner-item { min-width: 80px; }
      .partner-logo-img { width: 60px; height: 60px; }
      .partner-name { font-size: 11px; }
      .detail-layout { grid-template-columns: 1fr; }
    }
    @media (max-width: 380px) { .themes-strip { grid-template-columns: repeat(2, 1fr); } .logo-fmk { font-size: 24px; } .sport-grid { grid-template-columns: 1fr; } .search-box input { width: 80px; font-size: 12px; }
      .partners-grid { grid-template-columns: repeat(2, 1fr); }
    }
  </style>

   <script>
      document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && (e.key === 'u' || e.key === 'U')) {
          e.preventDefault();
        }
      });

      document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
      });

      document.addEventListener('keydown', function(e) {
          // Détection de Print Screen (Windows)
          if (e.key === 'PrintScreen' || e.keyCode === 44) {
              e.preventDefault();
              alert('Les captures d\'écran sont désactivées sur ce site');
              return false;
          }
          
          // Détection de Cmd+Shift+3/4 (Mac)
          if ((e.metaKey || e.ctrlKey) && e.shiftKey && (e.key === '3' || e.key === '4')) {
              e.preventDefault();
              alert('Les captures d\'écran sont désactivées sur ce site'); 
              return false;
          }
      });
  </script>

  
</head>
<body>

<!-- BREAKING NEWS TICKER -->
<div class="ticker-bar">
  <div class="ticker-label">🔴 FLASH</div>
  <div class="ticker-track-wrap">
    <div class="ticker-track" id="tickerTrack">
      <!-- Rempli dynamiquement par l'API -->
    </div>
  </div>
</div>

<!-- HEADER -->
<header>
  <div class="header-inner">
    <div class="logo-block" onclick="showHome()">
      <div class="logo-text">
        <div class="logo-fmk">F<span>M</span>K</div>
        <div class="logo-sub">
          <span class="logo-224">224</span>
          <span class="logo-tv">TV</span>
        </div>
        <div class="logo-tagline">L'information au cœur de la Guinée</div>
      </div>
    </div>
    <button class="mobile-menu-toggle" id="menuToggle" aria-label="Menu">☰</button>
    <nav class="main-nav" id="mainNav">
      <a class="active" onclick="showHome(); return false;">Accueil</a>
      <a onclick="showAll('actualites'); return false;">Actualités</a>
      <a onclick="showAll('sport'); return false;">Sport</a>
      <a onclick="showAll('sante'); return false;">Santé</a>
      <a onclick="showAll('mines'); return false;">Mines</a>
      <a onclick="showAll('education'); return false;">Éducation</a>
      <a onclick="showAll('culture'); return false;">Culture</a>
      <a onclick="showAll('divers'); return false;">Divers</a>
      <a class="live-btn" onclick="openLive(); return false;">DIRECT</a>
    </nav>
    <div class="header-actions">
      <div class="search-box">
        <input type="text" placeholder="Rechercher…" id="searchInput">
        <button onclick="searchArticles()">🔍</button>
      </div>
    </div>
  </div>
</header>

<!-- ==================== PAGE D'ACCUEIL ==================== -->
<div id="homePage">
  <!-- HERO -->
  <section class="hero" id="heroSection">
    <!-- Rempli dynamiquement -->
  </section>

  <!-- LIVE BANNER -->
  <div class="live-banner">
    <div class="live-inner">
      <div class="live-label">
        <div class="live-dot"></div>
        DIRECT
      </div>
      <div class="live-content">
        <div class="live-title" id="liveTitle">FMK 224 TV – EN DIRECT</div>
        <div class="live-desc" id="liveDesc">Regardez notre direct 24h/24 · Actualités, débats et émissions</div>
      </div>
      <button class="live-watch" onclick="openLive()">▶ Regarder</button>
    </div>
  </div>

  <!-- THEMES STRIP -->
  <div class="themes-strip" id="themesStrip">
    <!-- Rempli dynamiquement -->
  </div>

  <!-- ACTUALITÉS -->
  <section class="grid-section" id="actu-grid">
    <div class="section-header">
      <div class="section-title">Dernières Actualités</div>
      <span class="see-all" onclick="showAll('actualites')">Tout voir →</span>
    </div>
    <div class="articles-grid" id="actuArticles"></div>
  </section>

  <div class="gold-line"><hr></div>

  <!-- SPORT + SIDEBAR -->
  <section class="two-col" id="sportSection">
    <div>
      <div class="section-header">
        <div class="section-title">⚽ Sport</div>
        <span class="see-all" onclick="showAll('sport')">Tout voir →</span>
      </div>
      <div class="sport-grid" id="sportArticles"></div>
    </div>
    <div class="sidebar" id="sidebar">
      <!-- Rempli dynamiquement -->
    </div>
  </section>

  <div class="gold-line"><hr></div>

  <!-- SANTÉ -->
  <section class="grid-section" id="santeSection">
    <div class="section-header">
      <div class="section-title">💊 Santé</div>
      <span class="see-all" onclick="showAll('sante')">Tout voir →</span>
    </div>
    <div class="articles-grid" id="santeArticles"></div>
  </section>

  <div class="gold-line"><hr></div>

  <!-- MINES -->
  <section class="grid-section" id="minesSection">
    <div class="section-header">
      <div class="section-title">⛏️ Mines & Environnement</div>
      <span class="see-all" onclick="showAll('mines')">Tout voir →</span>
    </div>
    <div class="featured-row" id="minesRow">
      <!-- Rempli dynamiquement -->
    </div>
  </section>

  <div class="gold-line"><hr></div>

  <!-- ÉDUCATION -->
  <section class="grid-section" id="educationSection">
    <div class="section-header">
      <div class="section-title">🎓 Éducation</div>
      <span class="see-all" onclick="showAll('education')">Tout voir →</span>
    </div>
    <div class="articles-grid" id="eduArticles"></div>
  </section>

  <div class="gold-line"><hr></div>

  <!-- CULTURE -->
  <section class="grid-section" id="cultureSection">
    <div class="section-header">
      <div class="section-title">🎭 Culture</div>
      <span class="see-all" onclick="showAll('culture')">Tout voir →</span>
    </div>
    <div class="articles-grid" id="cultureArticles"></div>
  </section>

  <div class="gold-line"><hr></div>

  <!-- DIVERS -->
  <section class="grid-section" id="diversSection">
    <div class="section-header">
      <div class="section-title">🌐 Divers</div>
      <span class="see-all" onclick="showAll('divers')">Tout voir →</span>
    </div>
    <div class="articles-grid" id="diversArticles"></div>
  </section>

  <!-- ===== SECTION PARTENAIRES (AJOUTÉE AVEC DÉFILEMENT) ===== -->
  <section class="partners-section">
    <div class="partners-inner">
      <div class="partners-header">
        <div class="section-title">🤝 Nos Partenaires</div>
      </div>
      <div class="partners-carousel-wrapper">
        <div class="partners-carousel-track" id="partnersTrack">
          <!-- Rempli dynamiquement par JS -->
        </div>
      </div>
    </div>
  </section>
</div>

<!-- ==================== PAGE DÉTAIL ==================== -->
<div id="detailPage" class="page-hidden">
  <div class="page-container">
    <div class="page-back" onclick="showHome()">← Retour à l'accueil</div>
    <div class="page-content" id="detailContent"></div>
  </div>
</div>

<!-- ==================== PAGE TOUT VOIR ==================== -->
<div id="allPage" class="page-hidden">
  <div class="page-container">
    <div class="page-back" onclick="showHome()">← Retour à l'accueil</div>
    <div class="section-header">
      <div class="section-title" id="allPageTitle">Tous les articles</div>
    </div>
    <div class="all-grid" id="allPageGrid"></div>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <div class="footer-inner">
    <div class="footer-brand">
      <div class="logo-text" onclick="showHome()" style="cursor:pointer;">
        <div class="logo-fmk">F<span style="color:var(--red-bright)">M</span>K</div>
        <div class="logo-sub" style="font-size:13px">
          <span class="logo-224" style="font-size:13px">224</span>
          <span class="logo-tv" style="font-size:13px">TV</span>
        </div>
      </div>
      <div class="footer-desc">L'Information au coeur de la Guinée. Actualités, reportages, enquêtes et directs 24h/24 — Voir vrai, Dire vrai, Informer juste.</div>
    </div>
    <div class="footer-col">
      <h4>Rubriques</h4>
      <ul>
        <li><a onclick="showAll('actualites'); return false;">Actualités</a></li>
        <li><a onclick="showAll('sport'); return false;">Sport</a></li>
        <li><a onclick="showAll('mines'); return false;">Mines / Environnement</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Lien Rapide</h4>
      <ul>
        <li><a onclick="showAll('education'); return false;">Éducation</a></li>
        <li><a onclick="showAll('culture'); return false;">Culture</a></li>
        <li><a onclick="showAll('divers'); return false;">Divers</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Nous Contacter</h4>
      <ul>
        <li><a href="#">📘 +224629-48-48-54</a></li>
        <li><a href="#">🌐 fmk224@gmail.com</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2026 Leaseframe — Tous droits réservés</span>
    <span class="footer-motto">VOIR VRAI &nbsp;·&nbsp; <span>DIRE VRAI</span> &nbsp;·&nbsp; INFORMER JUSTE</span>
  </div>
</footer>

<!-- ===== MODAL LIVE AVEC IFRAME ===== -->
<div class="modal-overlay" id="liveModal">
  <div class="modal-box">
    <div class="modal-header">
      <span>
        <div class="live-dot"></div>
        FMK 224 TV — DIRECT
      </span>
      <button class="modal-close" onclick="closeLive()">&times;</button>
    </div>
    
    <div class="video-container">
      <!-- Message de chargement -->
      <div class="video-loading" id="liveLoading">
        <div class="spinner"></div>
        <span>Chargement du direct...</span>
      </div>
      
      <!-- IFRAME pour le live -->
      <iframe 
        id="liveFrame"
        src="https://www.youtube.com/embed/live_stream?channel=UCV8W4H5E8XkQyZ7x9XqXxXw" 
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
        allowfullscreen>
      </iframe>
    </div>
    
    <!-- Barre d'information live -->
    <div class="live-info-bar">
      <div class="live-status">
        <span class="dot"></span>
        <span>En direct</span>
        <span style="color:var(--text-muted);margin-left:8px;">•</span>
        <span style="color:var(--text-muted);" id="liveTime">00:00:00</span>
      </div>
      <div class="live-actions">
        <button onclick="toggleFullscreen()">
          <i class="fas fa-expand"></i> Plein écran
        </button>
        <button onclick="reloadLive()">
          <i class="fas fa-sync"></i> Rafraîchir
        </button>
        <button onclick="closeLive()">
          <i class="fas fa-times"></i> Fermer
        </button>
      </div>
    </div>
  </div>
</div>

<script>
  // ============================================================
  //  CODE DYNAMIQUE AVEC FETCH ET API
  // ============================================================

  // ---- Configuration de l'API ----
  const API_BASE_URL = 'http://localhost/fmk224/Api/api.php';

  // ---- URL du live (à modifier selon votre source) ----
  const LIVE_STREAM_URL = 'https://www.youtube.com/embed/live_stream?channel=UCV8W4H5E8XkQyZ7x9XqXxXw';

  // ---- État global ----
  let allArticles = [];
  let categories = [];
  let liveInterval = null;

  // ============================================================
  // 1. CHARGEMENT DES DONNÉES DEPUIS L'API
  // ============================================================
  async function loadData() {
    try {
      const articlesRes = await fetch(`${API_BASE_URL}?action=getArticles`);
      if (!articlesRes.ok) throw new Error('Erreur API articles');
      const articlesData = await articlesRes.json();
      allArticles = articlesData.data || [];

      const catRes = await fetch(`${API_BASE_URL}?action=getCategories`);
      if (!catRes.ok) throw new Error('Erreur API catégories');
      const catData = await catRes.json();
      categories = catData.data || [];

      renderAllSections();
      renderPartners(); // Ajout
    } catch (error) {
      console.error('Erreur de chargement des données:', error);
      document.querySelector('.hero').innerHTML = `
        <div style="background:var(--black-card);padding:40px;text-align:center;border:1px solid var(--red-dark);border-radius:4px;">
          <p style="font-size:20px;color:var(--red-bright);">⚠️ Erreur de chargement des données</p>
          <p style="color:var(--text-muted);">Vérifiez la connexion à l'API ou réessayez plus tard.</p>
          <button onclick="loadData()" style="margin-top:16px;background:var(--red);color:#fff;border:none;padding:10px 24px;border-radius:3px;cursor:pointer;">Réessayer</button>
        </div>
      `;
    }
  }

  // ============================================================
  // 2. FONCTIONS UTILITAIRES POUR LES IMAGES
  // ============================================================
  function getImageHtml(imageUrl, alt = 'Image', className = '') {
    if (imageUrl && imageUrl.trim() !== '') {
      const imgSrc = imageUrl.startsWith('http') ? imageUrl : imageUrl;
      return `<img src="${imgSrc}" alt="${alt}" class="${className}">`;
    }
    return `<div class="${className} no-image">📰</div>`;
  }

  // ============================================================
  // 3. RENDU DES SECTIONS
  // ============================================================
  function renderAllSections() {
    renderTicker();
    renderHero();
    renderThemes();
    renderArticlesGrid('actuArticles', 'actualites', 4);
    renderSportGrid();
    renderSidebar();
    renderArticlesGrid('santeArticles', 'sante', 4);
    renderMinesRow();
    renderArticlesGrid('eduArticles', 'education', 4);
    renderArticlesGrid('cultureArticles', 'culture', 4);
    renderArticlesGrid('diversArticles', 'divers', 4);
  }

  // ---- TICKER ----
  function renderTicker() {
    const ticker = document.getElementById('tickerTrack');
    if (!allArticles.length) return;
    const items = allArticles.slice(0, 8).map(a => 
      `<span>${a.title} &bull;</span>`
    ).join(' ');
    ticker.innerHTML = items + ' ' + items;
  }

  // ---- HERO ----
  function renderHero() {
    const heroSection = document.getElementById('heroSection');
    const hero = allArticles.find(a => a.is_hero === 1) || allArticles[0];
    if (!hero) {
      heroSection.innerHTML = `<div class="hero-main" style="padding:40px;background:var(--black-card);text-align:center;color:var(--text-muted);">Aucun article à la une</div>`;
      return;
    }
    const sideArticles = allArticles.filter(a => a.id !== hero.id).slice(0, 4);

    const heroImageHtml = hero.image ? 
      `<img src="admin/Api/${hero.image}" alt="${hero.title}" style="width:100%;height:100%;object-fit:cover;">` :
      `<span style="font-size:80px;">${hero.icon || '🇬🇳'}</span>`;

    heroSection.innerHTML = `
      <div class="hero-main" onclick="showDetail(${hero.id})">
        <div class="hero-img-placeholder">${heroImageHtml}</div>
        <div class="hero-overlay">
          <span class="category-badge">${hero.category_name || 'À la une'}</span>
          <div class="hero-title">${hero.title}</div>
          <div class="hero-excerpt">${hero.excerpt || hero.content?.substring(0, 120) || ''}</div>
          <div class="hero-meta">
            <span>📍 ${hero.location || 'Guinée'}</span>
            <span>🕐 ${hero.time_ago || 'Il y a quelques minutes'}</span>
            <span>👁 ${hero.views || 0} vues</span>
          </div>
        </div>
      </div>
      <div class="hero-side">
        ${sideArticles.map(a => `
          <div class="side-card" onclick="showDetail(${a.id})">
            <div class="side-thumb">${a.image ? `<img src="admin/Api/${a.image}" alt="${a.title}">` : (a.icon || '📰')}</div>
            <div class="side-info">
              <div class="side-badge">${a.category_name || 'Actualité'}</div>
              <div class="side-title">${a.title}</div>
              <div class="side-time">${a.time_ago || 'Il y a quelques minutes'}</div>
            </div>
          </div>
        `).join('')}
      </div>
    `;
  }

  // ---- THEMES STRIP ----
  function renderThemes() {
    const strip = document.getElementById('themesStrip');
    const themeMap = {
      'actualites': '📰',
      'sport': '⚽',
      'sante': '💊',
      'mines': '⛏️',
      'education': '🎓',
      'culture': '🎭'
    };
    const cats = categories.length ? categories : Object.keys(themeMap);
    strip.innerHTML = cats.map(cat => {
      const key = cat.slug || cat;
      const icon = cat.icon || themeMap[key] || '📰';
      const label = cat.name || key.charAt(0).toUpperCase() + key.slice(1);
      return `
        <div class="theme-pill" onclick="showAll('${key}')">
          <span class="theme-icon">${icon}</span>
          <span class="theme-label">${label}</span>
        </div>
      `;
    }).join('');
  }

  // ---- GRILLE D'ARTICLES ----
  function renderArticlesGrid(containerId, categorySlug, limit = 4) {
    const container = document.getElementById(containerId);
    if (!container) return;
    const filtered = allArticles
      .filter(a => a.category_slug === categorySlug || a.category_name?.toLowerCase() === categorySlug)
      .slice(0, limit);
    if (!filtered.length) {
      container.innerHTML = `<div style="padding:20px;text-align:center;color:var(--text-muted);">Aucun article dans cette catégorie</div>`;
      return;
    }
    container.innerHTML = filtered.map(a => {
      const thumbHtml = a.image ? 
        `<img src="admin/Api/${a.image}" alt="${a.title}" style="width:100%;height:100%;object-fit:cover;">` :
        `<span style="font-size:36px;">${a.icon || '📰'}</span>`;
      
      return `
      <div class="article-card" onclick="showDetail(${a.id})">
        <div class="card-thumb">${thumbHtml}</div>
        <div class="card-body">
          <div class="card-cat">${a.category_name || 'Actualité'}</div>
          <div class="card-title">${a.title}</div>
          <div class="card-meta">
            <span>${a.time_ago || 'Il y a quelques minutes'}</span>
            <span>👁 ${a.views || 0}</span>
          </div>
        </div>
      </div>
    `}).join('');
  }

  // ---- SPORT ----
  function renderSportGrid() {
    const container = document.getElementById('sportArticles');
    const filtered = allArticles
      .filter(a => a.category_slug === 'sport' || a.category_name?.toLowerCase() === 'sport')
      .slice(0, 3);
    if (!filtered.length) {
      container.innerHTML = `<div style="padding:20px;text-align:center;color:var(--text-muted);">Aucun article sportif</div>`;
      return;
    }
    container.innerHTML = filtered.map(a => {
      const thumbHtml = a.image ? 
        `<img src="admin/Api/${a.image}" alt="${a.title}" style="width:100%;height:100%;object-fit:cover;">` :
        `<span style="font-size:40px;">${a.icon || '⚽'}</span>`;
      
      return `
      <div class="sport-card" onclick="showDetail(${a.id})">
        <div class="sport-thumb">${thumbHtml}</div>
        <div class="sport-body">
          <div class="card-cat">${a.category_name || 'Sport'}</div>
          <div class="sport-title">${a.title}</div>
          <div class="sport-time">${a.time_ago || 'Il y a quelques minutes'}</div>
        </div>
      </div>
    `}).join('');
  }

  // ---- SIDEBAR ----
  function renderSidebar() {
    const sidebar = document.getElementById('sidebar');
    const topArticles = [...allArticles].sort((a, b) => (b.views || 0) - (a.views || 0)).slice(0, 5);

    sidebar.innerHTML = `
      <div class="sidebar-widget">
        <div class="widget-header">🔥 Les plus lus</div>
        <div class="widget-list">
          ${topArticles.map((a, i) => `
            <div class="widget-item" onclick="showDetail(${a.id})">
              <span class="widget-num">${String(i + 1).padStart(2, '0')}</span>
              <span class="widget-title">${a.title}</span>
            </div>
          `).join('')}
        </div>
      </div>
      <div class="sidebar-widget">
        <div class="widget-header">📱 Suivez-nous</div>
        <div class="social-grid">
          <div class="social-btn"><a href=""><span class="social-icon">📘</span>Facebook</a></div>
          <div class="social-btn"><a href=""><span class="social-icon">▶️</span>YouTube</a></div>
          <div class="social-btn"><a href=""><span class="social-icon">🎵</span>TikTok</a></div>
          <div class="social-btn"><a href=""><span class="social-icon">🐦</span>Twitter/X</a></div>
        </div>
      </div>
      
    `;
  }

  // ---- MINES FEATURED ROW ----
  function renderMinesRow() {
    const container = document.getElementById('minesRow');
    const minesArticles = allArticles
      .filter(a => a.category_slug === 'mines' || a.category_name?.toLowerCase() === 'mines')
      .slice(0, 4);
    if (!minesArticles.length) {
      container.innerHTML = `<div style="padding:20px;text-align:center;color:var(--text-muted);">Aucun article sur les mines</div>`;
      return;
    }
    const main = minesArticles[0];
    const mini = minesArticles.slice(1, 4);

    const mainThumbHtml = main.image ? 
      `<img src="admin/Api/${main.image}" alt="${main.title}" style="width:100%;height:100%;object-fit:cover;">` :
      `<span style="font-size:60px;">${main.icon || '⛰️'}</span>`;

    container.innerHTML = `
      <div class="featured-main" onclick="showDetail(${main.id})">
        <div class="featured-thumb">${mainThumbHtml}</div>
        <div class="featured-body">
          <span class="category-badge">${main.category_name || 'Dossier'}</span>
          <div class="featured-title">${main.title}</div>
          <div class="featured-excerpt">${main.excerpt || main.content?.substring(0, 120) || ''}</div>
          <div style="margin-top:12px;display:flex;gap:12px;font-size:12px;color:var(--text-muted)">
            <span>📅 ${main.date || ''}</span>
            <span>⏱ ${main.read_time || '5 min de lecture'}</span>
            <span>👁 ${main.views || 0} vues</span>
          </div>
        </div>
      </div>
      <div class="mini-list">
        ${mini.map(a => `
          <div class="mini-item" onclick="showDetail(${a.id})">
            <div class="card-cat">${a.category_name || 'Actualité'}</div>
            <div class="mini-title">${a.title}</div>
            <div class="mini-time">${a.time_ago || 'Il y a quelques minutes'}</div>
          </div>
        `).join('')}
      </div>
    `;
  }

  // ============================================================
  // 4. RENDU PARTENAIRES AVEC DÉFILEMENT
  // ============================================================
  function renderPartners() {
    const track = document.getElementById('partnersTrack');
    
    // Liste des partenaires avec images et noms
    const partners = [
      { name: 'CBG', image: 'http://localhost/fmk224/partenaire/cbg.jpg' },
      { name: 'Energie SARLU', image: 'http://localhost/fmk224/partenaire/energie.jpg' },
      { name: 'Guimab', image: 'http://localhost/fmk224/partenaire/guimab.jpg' },
      { name: 'PMService', image: 'http://localhost/fmk224/partenaire/pservice.jpg' }
    ];

    // Dupliquer pour l'effet infini
    const allPartners = [...partners, ...partners];

    track.innerHTML = allPartners.map(p => `
      <div class="partner-item">
        <img src="${p.image}" alt="${p.name}" class="partner-logo-img" loading="lazy" 
             onerror="this.style.display='none';this.parentElement.querySelector('.partner-fallback').style.display='flex';">
        <div class="partner-fallback" style="display:none;width:80px;height:80px;border-radius:50%;background:var(--black-border);align-items:center;justify-content:center;font-size:32px;">🏢</div>
        <span class="partner-name">${p.name}</span>
      </div>
    `).join('');

    // Gérer les images qui ne chargent pas
    document.querySelectorAll('.partner-logo-img').forEach(img => {
      img.addEventListener('error', function() {
        this.style.display = 'none';
        const fallback = this.parentElement.querySelector('.partner-fallback');
        if (fallback) fallback.style.display = 'flex';
      });
    });
  }

  // ============================================================
  // 5. NAVIGATION
  // ============================================================
  function showHome() {
    document.getElementById('homePage').style.display = 'block';
    document.getElementById('detailPage').style.display = 'none';
    document.getElementById('allPage').style.display = 'none';
    window.scrollTo({ top: 0, behavior: 'smooth' });
    document.getElementById('mainNav').classList.remove('mobile-open');
    document.getElementById('menuToggle').textContent = '☰';
  }

  function showDetail(id) {
    const article = allArticles.find(a => a.id === id);
    if (!article) {
      alert('Article non trouvé');
      return;
    }

    // Récupérer les articles les plus lus (pour la sidebar)
    const topArticles = [...allArticles]
      .filter(a => a.id !== id)
      .sort((a, b) => (b.views || 0) - (a.views || 0))
      .slice(0, 5);

    const content = document.getElementById('detailContent');
    
    const imageHtml = article.image ? 
      `<img src="admin/Api/${article.image}" alt="${article.title}" style="width:100%;height:100%;object-fit:cover;">` :
      `<span style="font-size:80px;">${article.icon || '📰'}</span>`;

    // Construction du contenu avec mise en page 2 colonnes
    content.innerHTML = `
      <div class="detail-layout">
        <!-- Colonne gauche : article -->
        <div class="detail-main">
          <span class="category-badge">${article.category_name || 'Actualité'}</span>
          <h1>${article.title}</h1>
          <div class="page-meta">
            <span>📅 ${article.date || ''}</span>
            <span>🕐 ${article.time_ago || ''}</span>
            <span>👁 ${article.views || 0} vues</span>
            <span>📍 ${article.location || 'Guinée'}</span>
          </div>
          <div class="page-image">${imageHtml}</div>
          <div class="page-body">
            ${article.content || '<p>Contenu non disponible.</p>'}
          </div>
        </div>

        <!-- Colonne droite : sidebar avec les plus lus et réseaux sociaux -->
        <div class="detail-sidebar">
          <!-- Widget Les plus lus -->
          <div class="sidebar-widget">
            <div class="widget-header">🔥 Les plus lus</div>
            <div class="widget-list">
              ${topArticles.map((a, i) => `
                <div class="widget-item" onclick="showDetail(${a.id})">
                  <span class="widget-num">${String(i + 1).padStart(2, '0')}</span>
                  <span class="widget-title">${a.title}</span>
                </div>
              `).join('')}
            </div>
          </div>

          <!-- Widget Suivez-nous -->
          <div class="sidebar-widget">
            <div class="widget-header">📱 Suivez-nous</div>
            <div class="social-grid">
              <div class="social-btn"><a href="#"><span class="social-icon">📘</span>Facebook</a></div>
              <div class="social-btn"><a href="#"><span class="social-icon">▶️</span>YouTube</a></div>
              <div class="social-btn"><a href="#"><span class="social-icon">🎵</span>TikTok</a></div>
              <div class="social-btn"><a href="#"><span class="social-icon">🐦</span>Twitter/X</a></div>
            </div>
          </div>
        </div>
      </div>
    `;

    document.getElementById('homePage').style.display = 'none';
    document.getElementById('detailPage').style.display = 'block';
    document.getElementById('allPage').style.display = 'none';
    window.scrollTo({ top: 0, behavior: 'smooth' });
    document.getElementById('mainNav').classList.remove('mobile-open');
    document.getElementById('menuToggle').textContent = '☰';
  }

  function showAll(categorySlug) {
    const filtered = allArticles.filter(a => 
      a.category_slug === categorySlug || 
      a.category_name?.toLowerCase() === categorySlug
    );
    const grid = document.getElementById('allPageGrid');
    const titleEl = document.getElementById('allPageTitle');
    const catName = categories.find(c => c.slug === categorySlug)?.name || categorySlug.charAt(0).toUpperCase() + categorySlug.slice(1);
    titleEl.textContent = `📰 Tous les articles - ${catName}`;

    if (!filtered.length) {
      grid.innerHTML = `<div style="padding:40px;text-align:center;color:var(--text-muted);">Aucun article dans cette catégorie</div>`;
    } else {
      grid.innerHTML = filtered.map(a => {
        const thumbHtml = a.image ? 
          `<img src="admin/Api/${a.image}" alt="${a.title}" style="width:100%;height:100%;object-fit:cover;">` :
          `<span style="font-size:36px;">${a.icon || '📰'}</span>`;
        
        return `
        <div class="article-card" onclick="showDetail(${a.id})">
          <div class="card-thumb">${thumbHtml}</div>
          <div class="card-body">
            <div class="card-cat">${a.category_name || 'Actualité'}</div>
            <div class="card-title">${a.title}</div>
            <div class="card-meta">
              <span>${a.time_ago || ''}</span>
              <span>👁 ${a.views || 0}</span>
            </div>
          </div>
        </div>
      `}).join('');
    }

    document.getElementById('homePage').style.display = 'none';
    document.getElementById('detailPage').style.display = 'none';
    document.getElementById('allPage').style.display = 'block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
    document.getElementById('mainNav').classList.remove('mobile-open');
    document.getElementById('menuToggle').textContent = '☰';
  }

  // ============================================================
  // 6. RECHERCHE
  // ============================================================
  function searchArticles() {
    const query = document.getElementById('searchInput').value.toLowerCase().trim();
    if (!query) return;
    const results = allArticles.filter(a => 
      a.title.toLowerCase().includes(query) || 
      a.content?.toLowerCase().includes(query) ||
      a.category_name?.toLowerCase().includes(query)
    );
    const grid = document.getElementById('allPageGrid');
    const titleEl = document.getElementById('allPageTitle');
    titleEl.textContent = `🔍 Résultats pour "${query}" (${results.length} article${results.length > 1 ? 's' : ''})`;

    if (!results.length) {
      grid.innerHTML = `<div style="padding:40px;text-align:center;color:var(--text-muted);">Aucun résultat trouvé pour "${query}"</div>`;
    } else {
      grid.innerHTML = results.map(a => {
        const thumbHtml = a.image ? 
          `<img src="admin/Api/${a.image}" alt="${a.title}" style="width:100%;height:100%;object-fit:cover;">` :
          `<span style="font-size:36px;">${a.icon || '📰'}</span>`;
        
        return `
        <div class="article-card" onclick="showDetail(${a.id})">
          <div class="card-thumb">${thumbHtml}</div>
          <div class="card-body">
            <div class="card-cat">${a.category_name || 'Actualité'}</div>
            <div class="card-title">${a.title}</div>
            <div class="card-meta">
              <span>${a.time_ago || ''}</span>
              <span>👁 ${a.views || 0}</span>
            </div>
          </div>
        </div>
      `}).join('');
    }

    document.getElementById('homePage').style.display = 'none';
    document.getElementById('detailPage').style.display = 'none';
    document.getElementById('allPage').style.display = 'block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') searchArticles();
  });

  // ============================================================
  // 7. LIVE MODAL AVEC IFRAME
  // ============================================================
  function openLive() {
    const modal = document.getElementById('liveModal');
    const frame = document.getElementById('liveFrame');
    const loading = document.getElementById('liveLoading');
    
    loading.style.display = 'flex';
    frame.src = LIVE_STREAM_URL;
    
    frame.onload = function() {
      loading.style.display = 'none';
    };
    
    setTimeout(function() {
      loading.style.display = 'none';
    }, 5000);
    
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
    startLiveTimer();
  }

  function closeLive() {
    const modal = document.getElementById('liveModal');
    const frame = document.getElementById('liveFrame');
    modal.classList.remove('open');
    document.body.style.overflow = 'auto';
    frame.src = '';
    stopLiveTimer();
  }

  function startLiveTimer() {
    let seconds = 0;
    const timeElement = document.getElementById('liveTime');
    stopLiveTimer();
    liveInterval = setInterval(function() {
      seconds++;
      const hours = String(Math.floor(seconds / 3600)).padStart(2, '0');
      const minutes = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
      const secs = String(seconds % 60).padStart(2, '0');
      timeElement.textContent = `${hours}:${minutes}:${secs}`;
    }, 1000);
  }

  function stopLiveTimer() {
    if (liveInterval) {
      clearInterval(liveInterval);
      liveInterval = null;
    }
  }

  function reloadLive() {
    const frame = document.getElementById('liveFrame');
    const loading = document.getElementById('liveLoading');
    loading.style.display = 'flex';
    frame.src = '';
    setTimeout(function() {
      frame.src = LIVE_STREAM_URL;
    }, 500);
    setTimeout(function() {
      loading.style.display = 'none';
    }, 3000);
  }

  function toggleFullscreen() {
    const modal = document.getElementById('liveModal');
    if (!document.fullscreenElement) {
      if (modal.requestFullscreen) {
        modal.requestFullscreen();
      } else if (modal.webkitRequestFullscreen) {
        modal.webkitRequestFullscreen();
      } else if (modal.msRequestFullscreen) {
        modal.msRequestFullscreen();
      }
    } else {
      if (document.exitFullscreen) {
        document.exitFullscreen();
      } else if (document.webkitExitFullscreen) {
        document.webkitExitFullscreen();
      } else if (document.msExitFullscreen) {
        document.msExitFullscreen();
      }
    }
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeLive();
    }
  });

  document.getElementById('liveModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeLive();
    }
  });

  // ============================================================
  // 8. MENU MOBILE
  // ============================================================
  const menuToggle = document.getElementById('menuToggle');
  const mainNav = document.getElementById('mainNav');
  menuToggle.addEventListener('click', function(e) {
    e.stopPropagation();
    mainNav.classList.toggle('mobile-open');
    menuToggle.textContent = mainNav.classList.contains('mobile-open') ? '✕' : '☰';
  });
  document.addEventListener('click', function(e) {
    if (!e.target.closest('.header-inner')) {
      mainNav.classList.remove('mobile-open');
      menuToggle.textContent = '☰';
    }
  });

  // ============================================================
  // 9. LANCEMENT
  // ============================================================
  loadData();
</script>
</body>
</html>