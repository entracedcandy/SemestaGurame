<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Semesta Gurame - Ultra Premium</title>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>

  <style>
    /* ===== RESET ===== */
    *{box-sizing:border-box;margin:0;padding:0}
    :root{
      --bg:#07101a;
      --card:#0f1720;
      --muted:#cfd8e3;
      --accent:#66b3ff;
      --accent-2:#43d07a;
      --glass: rgba(255,255,255,0.05);
      --glass-2: rgba(255,255,255,0.06);
      --glass-3: rgba(255,255,255,0.03);
      --footer-bg: #05293f;
      --glass-border: rgba(255,255,255,0.08);
      --shadow: 0 12px 40px rgba(2,6,23,0.7);
      --wa-gradient: linear-gradient(135deg,#2ea043,#1fa34a);
      --glass-hover: rgba(255,255,255,0.08);
      --glass-accent: linear-gradient(135deg, rgba(102,179,255,0.08), rgba(67,208,122,0.05));
      --glow: 0 0 30px rgba(102,179,255,0.3);
    }

    /* Light theme */
    body.light-mode{
      --bg:#f0f4f8;
      --card:#ffffff;
      --muted:#334155;
      --glass: rgba(0,0,0,0.04);
      --glass-2: rgba(0,0,0,0.03);
      --glass-3: rgba(0,0,0,0.02);
      --footer-bg: #0d2847;
      --glass-border: rgba(0,0,0,0.08);
      --shadow: 0 10px 35px rgba(8,12,20,0.08);
      --wa-gradient: linear-gradient(135deg,#0fbf63,#0b9d4b);
      --glass-accent: linear-gradient(135deg, rgba(102,179,255,0.15), rgba(67,208,122,0.08));
      --glow: 0 0 25px rgba(102,179,255,0.2);
      --text-dark: #0f172a;
      --text-medium: #475569;
    }

    body{
      font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
      background:
        radial-gradient(900px 300px at 10% 5%, rgba(102,179,255,0.06), transparent),
        radial-gradient(700px 250px at 90% 95%, rgba(67,208,122,0.05), transparent),
        var(--bg);
      color:var(--muted);
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      min-height:100vh;
      transition:background .4s cubic-bezier(0.4, 0, 0.2, 1), color .4s;
      padding-bottom:90px;
      overflow-x:hidden;
    }

    /* Light mode text improvements */
    body.light-mode{
      font-weight:500;
    }
    body.light-mode .hero-card h1,
    body.light-mode .info-text h2,
    body.light-mode .about h2,
    body.light-mode .carousel .caption h3{
      font-weight:900;
      letter-spacing:-0.02em;
    }
    body.light-mode .hero-card p,
    body.light-mode .info-text p,
    body.light-mode .about .text-block{
      color:#475569;
      font-weight:500;
      line-height:1.8;
    }
    body.light-mode nav ul li a{
      color:#334155;
      font-weight:700;
    }
    body.light-mode .btn{
      color:#1e293b;
      font-weight:700;
    }
    body.light-mode .logo-sub{
      color:#64748b;
      font-weight:600;
    }
    body.light-mode .hero-subtext{
      color:#475569;
      font-weight:500;
    }
    body.light-mode .carousel .caption p{
      color:#f1f5f9;
      font-weight:500;
      text-shadow:0 2px 8px rgba(0,0,0,0.4);
    }

    a{color:inherit;text-decoration:none}
    button{font-family:inherit}

    /* ===== HEADER - MODERN FLOATING ===== */
    header{
      position:sticky;top:20px;z-index:999;
      display:flex;align-items:center;justify-content:space-between;
      gap:24px;padding:14px 32px;
      background: linear-gradient(135deg, rgba(255,255,255,0.08), rgba(255,255,255,0.04));
      border-radius:20px;
      margin:0 24px;
      border:1px solid var(--glass-border);
      backdrop-filter: blur(20px) saturate(180%);
      box-shadow:var(--shadow), inset 0 1px 0 rgba(255,255,255,0.1);
      transition:all .3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    header:hover{
      transform:translateY(-2px);
      box-shadow:0 16px 50px rgba(2,6,23,0.8), inset 0 1px 0 rgba(255,255,255,0.15);
    }
    
    .logo-area{display:flex;align-items:center;gap:14px}
    .logo-area img{
      width:60px;height:60px;border-radius:16px;
      border:2px solid rgba(255,255,255,0.1);
      box-shadow:0 10px 35px rgba(0,0,0,0.6), inset 0 1px 2px rgba(255,255,255,0.1);
      transition:all .4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .logo-area img:hover{
      transform:rotate(-8deg) scale(1.05);
      box-shadow:0 15px 45px rgba(102,179,255,0.3);
    }
    .logo-text{
      font-weight:800;font-size:22px;
      background:linear-gradient(135deg, var(--accent), var(--accent-2));
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-clip:text;
      letter-spacing:0.5px;
    }
    .logo-sub{font-size:12px;color:rgba(255,255,255,0.7);margin-top:3px;font-weight:500}

    nav ul{list-style:none;display:flex;gap:8px;align-items:center}
    nav ul li a{
      padding:10px 16px;border-radius:12px;
      transition:all .25s cubic-bezier(0.4, 0, 0.2, 1);
      font-weight:700;font-size:14px;color:var(--muted);
      position:relative;overflow:hidden;
    }
    nav ul li a::before{
      content:"";position:absolute;inset:0;
      background:var(--glass-accent);
      opacity:0;transition:opacity .25s;
      border-radius:12px;
    }
    nav ul li a::after{
      content:"";position:absolute;left:50%;transform:translateX(-50%) scaleX(0);
      bottom:8px;width:50%;height:3px;border-radius:3px;
      background:linear-gradient(90deg,var(--accent),var(--accent-2));
      transition:transform .3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    nav ul li a:hover{
      color:#fff;transform:translateY(-2px);
    }
    nav ul li a:hover::before{opacity:1}
    nav ul li a:hover::after{transform:translateX(-50%) scaleX(1)}

    .controls{display:flex;gap:10px;align-items:center}

    .btn{
      background:var(--glass);
      padding:10px 16px;border-radius:14px;color:var(--muted);
      border:1px solid var(--glass-border);cursor:pointer;font-weight:700;
      display:inline-flex;align-items:center;gap:10px;
      transition:all .25s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 5px 20px rgba(2,6,23,0.4);
      position:relative;overflow:hidden;
      font-size:14px;
    }
    .btn::before{
      content:"";position:absolute;inset:0;
      background:var(--glass-accent);
      opacity:0;transition:opacity .25s;
    }
    .btn:hover{
      transform:translateY(-2px);
      box-shadow: 0 8px 28px rgba(102,179,255,0.2);
      border-color:rgba(255,255,255,0.12);
    }
    .btn:hover::before{opacity:1}
    .btn:active{transform:translateY(0) scale(.98)}
    
    .btn span{position:relative;z-index:1}

    /* Modern Theme Toggle Icon */
    .theme-icon{
      width:20px;height:20px;position:relative;
      transition:transform .4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .btn:hover .theme-icon{transform:rotate(180deg)}


    /* hamburger mobile */
    .hamburger{display:none;padding:10px;border-radius:12px}
    .hamburger svg{width:24px;height:24px}

    /* ===== HERO - ULTRA MODERN ===== */
    .hero{
      height:560px;display:flex;align-items:center;justify-content:center;
      position:relative;margin:30px 24px 20px 24px;
      border-radius:24px;overflow:hidden;
      border:1px solid var(--glass-border);
      box-shadow:0 35px 100px rgba(2,6,23,0.7), inset 0 1px 0 rgba(255,255,255,0.1);
      background-color:rgba(0,0,0,0.1);
    }
    
    .hero .bg-blobs{
      position:absolute;inset:0;pointer-events:none;z-index:1;
    }
    .blob{
      position:absolute;border-radius:50%;filter:blur(80px);opacity:.95;mix-blend-mode:screen;
      animation:blobMove 14s infinite alternate cubic-bezier(0.4, 0, 0.2, 1);
    }
    .blob.b1{
      width:700px;height:460px;left:-8%;top:-8%;
      background:linear-gradient(135deg, rgba(102,179,255,0.22), rgba(67,208,122,0.15));
      animation-duration:20s;
    }
    .blob.b2{
      width:480px;height:360px;right:-4%;bottom:-6%;
      background:linear-gradient(135deg, rgba(255,189,73,0.15), rgba(102,179,255,0.12));
      animation-duration:16s;opacity:.88;
    }
    @keyframes blobMove{to{transform:translateY(20px) scale(1.08) rotate(10deg)}}

    .hero::after{
      content:"";position:absolute;inset:0;
      background-image:url('images/herogurameh.png');
      background-size:cover;background-position:center;
      opacity:0.2;mix-blend-mode:overlay;
      filter:grayscale(.15) contrast(.9);
      transform:scale(1.04);
    }

    .hero-card{
      position:relative;z-index:3;padding:40px 50px;border-radius:20px;max-width:1000px;text-align:center;
      background: linear-gradient(135deg, rgba(255,255,255,0.08), rgba(255,255,255,0.04));
      box-shadow:0 20px 70px rgba(2,6,23,0.7), inset 0 1px 0 rgba(255,255,255,0.15);
      backdrop-filter: blur(20px) saturate(180%);
      border:1px solid var(--glass-border);
      color:#fff;
      transition:all .5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .hero-card:hover{
      transform:translateY(-5px);
      box-shadow:0 25px 80px rgba(102,179,255,0.2);
    }
    .hero-card h1{
      font-size:3.2rem;
      background:linear-gradient(135deg, var(--accent), var(--accent-2));
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-clip:text;
      margin-bottom:12px;letter-spacing:0.3px;
      animation:glow 3s ease-in-out infinite;
    }
    @keyframes glow{
      0%, 100%{filter:drop-shadow(0 0 8px rgba(102,179,255,0.3))}
      50%{filter:drop-shadow(0 0 16px rgba(102,179,255,0.5))}
    }
    .hero-card p{font-size:1.1rem;opacity:0.95;margin-bottom:22px;line-height:1.6}
    .hero-cta{display:flex;gap:14px;justify-content:center;align-items:center;flex-wrap:wrap}
    .cta-primary{
      padding:14px 28px;border-radius:14px;
      background:linear-gradient(135deg,var(--accent),var(--accent-2));
      color:#06202a;font-weight:800;border:0;cursor:pointer;
      box-shadow:0 12px 35px rgba(102,179,255,0.3);
      transition:all .3s cubic-bezier(0.34, 1.56, 0.64, 1);
      font-size:15px;
    }
    .cta-primary:hover{
      transform:translateY(-3px) scale(1.03);
      box-shadow:0 16px 45px rgba(102,179,255,0.4);
    }
    .cta-primary:active{transform:translateY(0) scale(.98)}
    .cta-ghost{
      padding:12px 24px;border-radius:14px;background:rgba(255,255,255,0.05);
      border:1px solid rgba(255,255,255,0.1);
      color:var(--muted);font-weight:700;cursor:pointer;
      transition:all .3s cubic-bezier(0.4, 0, 0.2, 1);
      backdrop-filter:blur(10px);
    }
    .cta-ghost:hover{
      background:rgba(255,255,255,0.08);
      border-color:rgba(255,255,255,0.15);
      transform:translateY(-2px);
    }
    .hero-subtext{font-size:13px;color:rgba(255,255,255,0.8);margin-top:12px;line-height:1.5}

    .hero .fish{
      position:absolute;right:6%;top:12%;width:140px;height:140px;z-index:2;
      opacity:0.92;
      filter:drop-shadow(0 10px 40px rgba(102,179,255,0.3));
      animation:float 4s ease-in-out infinite;
    }
    @keyframes float{
      0%, 100%{transform:translateY(0)}
      50%{transform:translateY(-15px)}
    }

    /* ===== CONTAINER ===== */
    .container{max-width:1200px;margin:32px auto;padding:0 24px}

    /* ===== INFO SECTIONS - GLASSMORPHISM ===== */
    .info-section{
      display:grid;grid-template-columns: 1fr 1fr;gap:32px;align-items:center;
      margin:32px 0;padding:28px;border-radius:20px;
      background:linear-gradient(135deg,rgba(255,255,255,0.06), rgba(255,255,255,0.03));
      box-shadow:0 15px 45px rgba(2,6,23,0.6), inset 0 1px 0 rgba(255,255,255,0.1);
      transform:translateY(20px);transition:all .6s cubic-bezier(0.4, 0, 0.2, 1);
      opacity:0;
      border:1px solid var(--glass-border);
      backdrop-filter:blur(20px);
    }
    .info-section.revealed{opacity:1;transform:none}
    .info-section:hover{
      transform:translateY(-5px);
      box-shadow:0 20px 55px rgba(102,179,255,0.15);
    }
    .info-section.reverse{direction:ltr}
    .info-section img{
      width:100%;height:100%;object-fit:cover;border-radius:16px;
      border:1px solid rgba(255,255,255,0.06);
      box-shadow:0 10px 35px rgba(0,0,0,0.4);
      transition:transform .4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .info-section:hover img{transform:scale(1.03) rotate(1deg)}

    .info-text h2{
      background:linear-gradient(135deg, var(--accent), var(--accent-2));
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-clip:text;
      margin-bottom:14px;font-size:1.6rem;font-weight:800;
    }
    .info-text p{line-height:1.8;color:var(--muted);opacity:0.95;font-size:1.05rem}

    /* ===== CAROUSEL - MODERN ===== */
    .carousel-wrap{
      position:relative;margin:40px 0;border-radius:20px;overflow:hidden;
      border:1px solid var(--glass-border);
      background:linear-gradient(135deg, rgba(255,255,255,0.04), rgba(0,0,0,0.03));
      box-shadow:0 25px 70px rgba(2,6,23,0.6), inset 0 1px 0 rgba(255,255,255,0.08);
    }
    .carousel{
      width:100%;display:flex;
      transition:transform .8s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .slide{
      min-width:100%;height:480px;display:flex;align-items:center;justify-content:center;
      background-size:cover;background-position:center;position:relative;
      transition:transform .7s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .slide.is-active{transform:scale(1)}
    .slide-overlay{
      position:absolute;inset:0;
      background: linear-gradient(180deg, rgba(0,0,0,0.2), rgba(0,0,0,0.5));
    }
    .carousel .caption{
      position:absolute;left:52px;bottom:50px;color:#fff;z-index:3;
      text-shadow:0 12px 50px rgba(0,0,0,0.7);
      max-width:65%;
    }
    .carousel .caption h3{
      font-size:1.8rem;
      background:linear-gradient(135deg, #fff, var(--accent));
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-clip:text;
      margin-bottom:8px;font-weight:800;
    }
    .carousel .caption p{max-width:760px;line-height:1.7;color:rgba(255,255,255,0.93);font-size:1.05rem}

    /* arrows - modern */
    .arrow{
      position:absolute;top:50%;transform:translateY(-50%);z-index:20;
      background:rgba(0,0,0,0.5);
      border-radius:14px;padding:14px;cursor:pointer;
      border:1px solid rgba(255,255,255,0.08);
      transition:all .3s cubic-bezier(0.34, 1.56, 0.64, 1);
      backdrop-filter: blur(10px);
    }
    .arrow:hover{
      transform:translateY(-50%) scale(1.1);
      background:rgba(0,0,0,0.7);
      box-shadow:0 10px 35px rgba(102,179,255,0.3);
    }
    .arrow.left{left:20px}
    .arrow.right{right:20px}
    .arrow svg{width:20px;height:20px;fill:rgba(255,255,255,0.95)}

    /* dots - modern */
    .dots{position:absolute;right:20px;bottom:20px;display:flex;gap:10px;z-index:20}
    .dot{
      width:10px;height:10px;border-radius:50%;
      background:rgba(255,255,255,0.25);cursor:pointer;
      transition:all .3s cubic-bezier(0.34, 1.56, 0.64, 1);
      box-shadow:0 4px 14px rgba(2,6,23,0.5);
    }
    .dot.active{
      transform:scale(1.5);
      background:linear-gradient(135deg,var(--accent),var(--accent-2));
      box-shadow:0 8px 35px rgba(102,179,255,0.4);
    }
    .dot:hover{transform:scale(1.2)}

    /* ===== ABOUT / CARDS - MODERN ===== */
    .about-grid{
      display:grid;grid-template-columns:1fr 1fr;gap:28px;margin-top:20px;padding:28px 0;
    }
    .card{
      background:linear-gradient(135deg, rgba(255,255,255,0.06), rgba(255,255,255,0.03));
      padding:24px;border-radius:18px;
      border:1px solid var(--glass-border);
      box-shadow:0 12px 40px rgba(2,6,23,0.4), inset 0 1px 0 rgba(255,255,255,0.1);
      backdrop-filter:blur(20px);
      transition:all .4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .card:hover{
      transform:translateY(-6px);
      box-shadow:0 16px 50px rgba(102,179,255,0.2);
    }
    .about h2{
      text-align:center;
      background:linear-gradient(135deg, #fff, var(--accent));
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-clip:text;
      font-size:2.4rem;margin-bottom:24px;font-weight:800;
    }
    .about .text-block{color:var(--muted);line-height:1.8;font-size:1.05rem}
    .about .icon-wrap{
      display:flex;align-items:center;gap:14px;
      color:var(--accent);font-size:18px;font-weight:700;margin-bottom:14px;
    }
    .about .icon-wrap svg{
      filter:drop-shadow(0 4px 12px rgba(102,179,255,0.3));
    }

    /* ===== FOOTER - MODERN ===== */
    .footer-section{
      margin-top:40px;
      background:linear-gradient(135deg, rgba(25, 31, 92, 0.95), rgba(7, 8, 51, 0.98));
      padding:32px 24px;border-radius:20px;color:#fff;
      box-shadow:0 15px 50px rgba(2,6,23,0.6), inset 0 1px 0 rgba(255,255,255,0.05);
      border:1px solid var(--glass-border);
      backdrop-filter:blur(20px);
    }
    .footer-content{
      max-width:1200px;margin:auto;
      display:grid;grid-template-columns: 2fr 1fr 1fr 1fr;gap:40px;align-items:flex-start;
    }
    .footer-col h4{color:#fff;margin-bottom:14px;font-size:1.1rem;font-weight:700}
    .footer-logo img{
      width:150px;
      filter:drop-shadow(0 8px 28px rgba(0,0,0,0.7));
      transition:transform .4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .footer-logo img:hover{transform:scale(1.05) rotate(-3deg)}
    .footer-logo p{font-size:.95rem;opacity:.95;line-height:1.6;margin-top:12px}
    .footer-col-contact{font-size:.95rem;line-height:1.6}

    .social-icons a{
      display:inline-block;margin-right:14px;font-size:26px;color:white;
      transition:all .3s cubic-bezier(0.34, 1.56, 0.64, 1);
      filter:drop-shadow(0 4px 12px rgba(0,0,0,0.4));
    }
    .social-icons a:hover{
      transform:translateY(-6px) scale(1.1);
      color:var(--accent);
      filter:drop-shadow(0 8px 20px rgba(102,179,255,0.5));
    }

    /* ===== RESPONSIVE ===== */
    @media(max-width:980px){
      header{padding:12px 20px;margin:10px 16px}
      nav ul{display:none}
      .hamburger{display:inline-flex}
      .hero{height:460px;border-radius:18px}
      .hero-card{padding:24px 28px}
      .hero-card h1{font-size:2.2rem}
      .carousel .caption{left:24px;bottom:35px;max-width:80%}
      .footer-content{grid-template-columns:1fr 1fr;gap:20px}
      .info-section{grid-template-columns:1fr;gap:16px;padding:20px}
      .about-grid{grid-template-columns:1fr}
    }

    @media(max-width:520px){
      header{margin:8px 12px;padding:10px 16px}
      .hero{height:380px;border-radius:16px;margin:16px 12px}
      .logo-text{font-size:18px}
      .logo-area img{width:50px;height:50px}
      .hero-card{padding:20px 24px}
      .hero-card h1{font-size:1.8rem}
      .controls{gap:8px}
      .btn{padding:8px 12px;font-size:13px}
    }

    /* ===== REVEAL ANIM ===== */
    .fade-in-up{
      transform:translateY(20px);opacity:0;
      transition:all .8s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .fade-in-up.visible{transform:none;opacity:1}

    .muted{color:rgba(255,255,255,0.75);font-size:.95rem}
  </style>
</head>
<body>

  <header>
    <div class="logo-area" aria-hidden="false">
      <img src="images/LOGO.png" alt="Logo Semesta Gurame" id="logoImg">
      <div>
        <div class="logo-text">Semesta Gurame</div>
        <div class="logo-sub">Supplier Ikan Segar</div>
      </div>
    </div>

    <nav aria-label="Main navigation">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#product">Produk</a></li>
        <li><a href="#about">Tentang Kami</a></li>
      </ul>
    </nav>

    <div class="controls">
      <button id="themeToggle" class="btn toggle" title="Toggle theme" aria-pressed="false">
        <svg class="theme-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="5"/>
          <line x1="12" y1="1" x2="12" y2="3"/>
          <line x1="12" y1="21" x2="12" y2="23"/>
          <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
          <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
          <line x1="1" y1="12" x2="3" y2="12"/>
          <line x1="21" y1="12" x2="23" y2="12"/>
          <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
          <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
        </svg>
        <span class="muted" style="font-weight:700">Tema</span>
      </button>


      <button class="hamburger" id="hamburger" aria-label="Menu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
      </button>
    </div>
  </header>

  <section class="hero" id="home" aria-label="hero">
    <div class="bg-blobs" aria-hidden="true">
      <div class="blob b1"></div>
      <div class="blob b2"></div>
    </div>

    <img src="images/produk1.png" alt="" class="fish" style="display:none" id="fishIcon">

    <div class="hero-card fade-in-up visible" role="region" aria-labelledby="heroTitle">
      <h1 id="heroTitle">Semesta Gurame</h1>
      <p>Menyediakan ikan gurame segar berkualitas untuk restoran, pasar, dan mitra bisnis. Pengiriman cepat, kualitas terjamin.</p>
      <div class="hero-cta">
        <button class="cta-primary" id="btnOrder">Pesan Sekarang</button>
        <button class="cta-ghost" id="btnExplore">Lihat Produk</button>
      </div>
      <div class="hero-subtext">Butuh penawaran khusus untuk pembelian besar? Klik <strong>Pesan Sekarang</strong> atau hubungi kami via WhatsApp.</div>
    </div>
  </section>

  <main class="container">

    <section class="info-section fade-in-up reverse" aria-labelledby="info1">
      <div class="info-image">
        <img src="images/produk1.jpg" alt="Ikan gurame segar">
      </div>
      <div class="info-text">
        <h2 id="info1">Segar dari Kolam ke Meja Anda</h2>
        <p>Kami menjaga kualitas dari budidaya hingga distribusi. Konsistensi ukuran dan kondisi ikan dijaga agar sampai ke pelanggan dalam kondisi prima. Proses higienis dan pengemasan profesional.</p>
      </div>
    </section>

    <section class="info-section fade-in-up" aria-labelledby="info2">
      <div class="info-image">
        <img src="images/produk2.jpg" alt="Ikan gurame di wadah">
      </div>
      <div class="info-text">
        <h2 id="info2">Dari Kolam Hingga Konsumen</h2>
        <p>Proses panen yang berhati-hati dan sistem pendinginan yang cepat memastikan kesegaran sampai tujuan. Kami melayani skala kecil hingga besar dengan armada distribusi andal.</p>
      </div>
    </section>

    <!-- PRODUCT CAROUSEL -->
    <section id="product" class="carousel-wrap fade-in-up" aria-label="produk">
      <div class="carousel" id="carousel" role="list">
        <div class="slide is-active" style="background-image:url('images/produk3.jpg')" role="listitem" aria-hidden="false">
          <div class="slide-overlay"></div>
          <div class="caption">
            <h3>Gurame Mentah Premium</h3>
            <p>Ukuran seragam, siap distribusi untuk restoran dan pasar besar.</p>
          </div>
        </div>

        <div class="slide" style="background-image:url('images/hero.jpg')" role="listitem">
          <div class="slide-overlay"></div>
          <div class="caption">
            <h3>Gurame Olahan & Siap Masak</h3>
            <p>Produk olahan premium — proses higienis dan siap didistribusikan.</p>
          </div>
        </div>

        <div class="slide" style="background-image:url('images/produk1.jpg')" role="listitem">
          <div class="slide-overlay"></div>
          <div class="caption">
            <h3>Distribusi Cepat</h3>
            <p>Logistik tercepat untuk area Jawa Timur dan sekitarnya.</p>
          </div>
        </div>
      </div>

      <button class="arrow left" id="prevBtn" aria-label="Previous slide">
        <svg viewBox="0 0 24 24"><path d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
      </button>
      <button class="arrow right" id="nextBtn" aria-label="Next slide">
        <svg viewBox="0 0 24 24"><path d="M8.59 16.59 10 18l6-6-6-6-1.41 1.41L13.17 12z"/></svg>
      </button>

      <div class="dots" id="dots" role="tablist" aria-label="Carousel navigation"></div>
    </section>

    <section class="about" id="about" aria-label="about">
      <h2>Tentang Kami</h2>
      <div class="about-grid">
        <div class="card fade-in-up">
          <div class="icon-wrap">
             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M6.5 17a2.5 2.5 0 0 1 0-5H20M6.5 12a2.5 2.5 0 0 1 0-5H20M6.5 7a2.5 2.5 0 0 1 0-5H20"/></svg>
             Visi & Misi
          </div>
          <p class="text-block">Semesta Gurame berdiri dengan visi untuk menjadi pemasok ikan gurame segar dan terpercaya bagi restoran, pasar, dan mitra bisnis di seluruh Indonesia.
Misi kami adalah menjamin kualitas dan kepercayaan sebagai prioritas utama dalam setiap proses. Kami berkomitmen untuk menyediakan ikan gurame terbaik, dikelola secara profesional, dan bertanggung jawab terhadap lingkungan.</p>
        </div>
        <div class="card fade-in-up">
          <div class="icon-wrap">
             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2v20M4.93 4.93l14.14 14.14M4.93 19.07l14.14-14.14"/></svg>
             Kemitraan Jangka Panjang
          </div>
          <p class="text-block">Kami memahami pentingnya kontinuitas pasokan dan standar kualitas tinggi bagi bisnis Anda. Semesta Gurame siap melayani kebutuhan dalam skala besar dan berkelanjutan, menjadikan kami mitra andal yang siap mendukung kesuksesan bisnis kuliner dan retail Anda.</p>
        </div>
      </div>
    </section>

 <footer class="footer-section" role="contentinfo">
  <style>
    .footer-section {
      padding: 30px 20px;
      background: #111;
      color: #fff;
    }

    .footer-content {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .footer-col {
      flex: 1;
      min-width: 220px;
    }

    .footer-logo img {
      width: 120px;
      margin-bottom: 10px;
    }

    .footer-maps iframe {
      width: 100%;
      height: 170px;
      border: 0;
      border-radius: 10px;
    }

    /* FOLLOW US SUPER RAPI & DEKAT */
    .footer-follow {
      display: flex;
      flex-direction: column;
      align-items: flex-end;  /* rata kanan */
    }

    .footer-follow h4 {
      margin: 0 0 4px 0; /* dekatkan ke ikon */
      text-align: right;
      width: 100%;
    }

    .social-icons {
      margin-top: 4px;               /* ikon lebih dekat ke teks */
      display: flex;
      justify-content: flex-end;     /* ikon rata kanan */
      gap: 8px;                      /* ikon lebih rapat */
      width: 100%;
    }

    .social-icons img {
      width: 32px;
      height: 32px;
      transition: 0.25s;
      cursor: pointer;
    }

    .social-icons img:hover {
      transform: scale(1.15);
      opacity: 0.8;
    }

    /* Responsive — HP */
    @media (max-width: 768px) {
      .footer-follow {
        align-items: flex-start;
      }
      .footer-follow h4,
      .social-icons {
        text-align: left;
        justify-content: flex-start;
      }
    }
  </style>

  <div class="footer-content">

    <!-- LOGO -->
    <div class="footer-col footer-logo">
      <img src="images/LOGO.png" alt="logo Semesta Gurame">
      <p>© Semesta Gurame — All rights reserved</p>
    </div>

    <!-- GOOGLE MAPS -->
    <div class="footer-col footer-maps">
      <h4>Google Maps</h4>
    <iframe 
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3647.143112928329!2d112.5542878746113!3d-7.44055669257041!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e780b00798e0c4b%3A0x149f4a8ce203cd3c!2sSEMESTA%20GURAMI!5e1!3m2!1sen!2sus!4v1764144663383!5m2!1sen!2sus" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</iframe>


    </div>

    <!-- ADDRESS -->
    <div class="footer-col footer-col-contact">
      <h4>Alamat</h4>
      <div>HH54+VGG, Bendotretek, Kec. Prambon, Kabupaten Sidoarjo, Jawa Timur 61264</div>

      <br>

      <h4>Phone</h4>
      <div>+62081216344834</div>
    </div>

    <!-- FOLLOW US -->
    <div class="footer-col footer-follow">
      <h4>Kunjungi Kami</h4>

      <div class="social-icons">
        <a href="https://www.tiktok.com/@xristzy?_r=1&_t=ZS-91cF4kgyg3b" target="_blank">
          <img src="images/tt.png" alt="TikTok">
        </a>

        <a href="https://www.instagram.com/404form?igsh=MWo4Y3d4cnRvZ3dhcw%3D%3D&utm_source=qr" target="_blank">
          <img src="images/ig.png" alt="Instagram">
        </a>
      </div>
    </div>

  </div>
</footer>


  </main>


  <script>
    /* =========================
       THEME (dark/light) with localStorage
       ========================= */
    const themeToggle = document.getElementById('themeToggle');
    const userPref = localStorage.getItem('sg_theme');
    const body = document.body;
    if(userPref === 'light'){ body.classList.add('light-mode'); themeToggle.setAttribute('aria-pressed','true') }

    themeToggle.addEventListener('click', () => {
      const isLight = body.classList.toggle('light-mode');
      localStorage.setItem('sg_theme', isLight ? 'light' : 'dark');
      themeToggle.setAttribute('aria-pressed', String(isLight));
    });

    /* =========================
       HERO PARALLAX (mouse move) & subtle tilt
       ========================= */
    const hero = document.querySelector('.hero');
    hero.addEventListener('mousemove', (e) => {
      const rect = hero.getBoundingClientRect();
      const mx = (e.clientX - rect.left) / rect.width;
      const my = (e.clientY - rect.top) / rect.height;
      const rx = (mx - 0.5) * 10;
      const ry = (my - 0.5) * -6;
      const card = document.querySelector('.hero-card');
      card.style.transform = `translateZ(0) translateY(${ry}px) rotateX(${ry/8}deg) rotateY(${rx/8}deg)`;
      const blobs = document.querySelectorAll('.blob');
      blobs.forEach((b, i) => {
        const speed = (i+1) * 6;
        b.style.transform = `translate3d(${(mx-0.5)*speed}px, ${(my-0.5)*speed}px, 0)`;
      });
    });
    hero.addEventListener('mouseleave', () => {
      const card = document.querySelector('.hero-card');
      card.style.transform = '';
      document.querySelectorAll('.blob').forEach(b => b.style.transform = '');
    });

    /* =========================
       FADE-IN ON SCROLL (IntersectionObserver)
       ========================= */
    const faders = document.querySelectorAll('.fade-in-up');
    const appearOptions = {threshold:0.12, rootMargin: "0px 0px -50px 0px"};
    const appearOnScroll = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if(!entry.isIntersecting) return;
        entry.target.classList.add('visible');
        obs.unobserve(entry.target);
      });
    }, appearOptions);
    faders.forEach(f => appearOnScroll.observe(f));

    /* =========================
       CAROUSEL (touch, keyboard, autoplay, accessibility)
       ========================= */
    const carousel = document.getElementById('carousel');
    const slides = Array.from(carousel.children);
    let current = 0;
    const total = slides.length;
    const dotsWrap = document.getElementById('dots');

    // create dots
    slides.forEach((s,i) => {
      const dot = document.createElement('button');
      dot.className = 'dot' + (i===0 ? ' active' : '');
      dot.dataset.index = i;
      dot.setAttribute('aria-label', 'Slide '+(i+1));
      dot.setAttribute('role','tab');
      dot.addEventListener('click', () => { goToSlide(i); resetAuto() });
      dotsWrap.appendChild(dot);
    });

    const dots = Array.from(document.querySelectorAll('.dot'));

    function updateCarousel(){
      carousel.style.transform = `translateX(-${current * 100}%)`;
      slides.forEach((s, idx) => s.classList.toggle('is-active', idx === current));
      dots.forEach(d => d.classList.remove('active'));
      dots[current].classList.add('active');
      carousel.setAttribute('aria-live','polite');
    }
    function nextSlide(){ current = (current+1) % total; updateCarousel(); }
    function prevSlide(){ current = (current-1+total) % total; updateCarousel(); }
    function goToSlide(i){ current = (i+total) % total; updateCarousel(); }

    document.getElementById('nextBtn').addEventListener('click', () => { nextSlide(); resetAuto(); });
    document.getElementById('prevBtn').addEventListener('click', () => { prevSlide(); resetAuto(); });

    // keyboard
    document.addEventListener('keydown', (e) => {
      if(e.key === 'ArrowRight') { nextSlide(); resetAuto(); }
      if(e.key === 'ArrowLeft') { prevSlide(); resetAuto(); }
    });

    // touch support
    let startX = 0, isDown = false;
    carousel.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; isDown = true; clearInterval(autoSlide); });
    carousel.addEventListener('touchmove', (e) => {
      if(!isDown) return;
      const dx = e.touches[0].clientX - startX;
      if(Math.abs(dx) > 60){
        if(dx < 0) nextSlide(); else prevSlide();
        isDown = false;
      }
    });
    carousel.addEventListener('touchend', () => { isDown = false; resetAuto(); });

    // auto slide with pause on hover
    let autoSlide = setInterval(nextSlide, 5200);
    function resetAuto(){ clearInterval(autoSlide); autoSlide = setInterval(nextSlide, 5200); }
    carousel.addEventListener('mouseenter', () => clearInterval(autoSlide));
    carousel.addEventListener('mouseleave', () => autoSlide = setInterval(nextSlide, 5200));

    /* =========================
       Smooth scroll for anchor links
       ========================= */
    document.querySelectorAll('a[href^="#"]').forEach(a => {
      a.addEventListener('click', e => {
        const target = document.querySelector(a.getAttribute('href'));
        if(target){ e.preventDefault(); target.scrollIntoView({behavior:'smooth', block:'start'}); }
      });
    });

    /* =========================
       Mobile hamburger opening nav overlay
       ========================= */
    const hamburger = document.getElementById('hamburger');
    hamburger.addEventListener('click', () => {
      if(document.getElementById('mobileNav')){ document.getElementById('mobileNav').remove(); return; }
      const nav = document.createElement('div');
      nav.id = 'mobileNav';
      nav.style.position = 'fixed';
      nav.style.inset = '0';
      nav.style.background = 'linear-gradient(180deg, rgba(2,6,23,0.92), rgba(2,6,23,0.96))';
      nav.style.display = 'flex';
      nav.style.alignItems = 'center';
      nav.style.justifyContent = 'center';
      nav.style.zIndex = '99999';
      nav.style.backdropFilter = 'blur(20px)';
      nav.innerHTML = `
        <div style="text-align:center">
          <a href="#home" style="display:block;margin:16px 0;font-size:24px;color:#fff;font-weight:700">Home</a>
          <a href="#product" style="display:block;margin:16px 0;font-size:24px;color:#fff;font-weight:700">Produk</a>
          <a href="#about" style="display:block;margin:16px 0;font-size:24px;color:#fff;font-weight:700">Tentang Kami</a>
          <a href="login.html" style="display:block;margin:16px 0;font-size:24px;color:#fff;font-weight:700">Login</a>
          <button id="closeMobile" style="margin-top:24px;padding:12px 24px;border-radius:14px;background:linear-gradient(135deg, #66b3ff, #43d07a);border:none;color:#0a1929;font-weight:800;font-size:16px;cursor:pointer">Tutup</button>
        </div>
      `;
      document.body.appendChild(nav);
      document.getElementById('closeMobile').addEventListener('click', () => nav.remove());
      nav.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => nav.remove());
      });
    });

    /* =========================
       CTA Buttons
       ========================= */
    document.getElementById('btnOrder').addEventListener('click', () => {
      const url = "https://wa.me/6281216344834?text=" + encodeURIComponent("Halo Semesta Gurame, saya ingin memesan gurame. Mohon info harga & stok.");
      window.open(url, '_blank');
    });
    document.getElementById('btnExplore').addEventListener('click', () => {
      document.getElementById('product').scrollIntoView({behavior:'smooth'});
    });

    /* =========================
       Micro interactions: logo pulse
       ========================= */
    const logo = document.getElementById('images/');
    setInterval(() => { 
      logo.animate([
        {transform:'translateY(0) scale(1)'},
        {transform:'translateY(-4px) scale(1.02)'},
        {transform:'translateY(0) scale(1)'}
      ],{duration:1000,iterations:1,easing:'cubic-bezier(0.34, 1.56, 0.64, 1)'}); 
    }, 5000);

    /* =========================
       Accessibility
       ========================= */
    carousel.setAttribute('role','region');
    carousel.setAttribute('aria-label','Gallery produk utama');
  </script>
</body>
</html>