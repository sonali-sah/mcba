<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>MCB Navbar Mega Menu • Centered Colorful UI</title>

  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  

  <style>
    :root{
      /* ✅ DARK THEME TOKENS (content untouched) */
      --mcb-bg:#0b1220;
      --mcb-surface: rgba(15, 23, 42, .78);
      --mcb-surface-2: rgba(2, 6, 23, .55);

      --mcb-border: rgba(148, 163, 184, .14);
      --mcb-text:#e5e7eb;
      --mcb-muted:#94a3b8;

      /* colorful accents remain */
      --mcb-primary:#60a5fa;
      --mcb-purple:#a78bfa;
      --mcb-cyan:#22d3ee;

      --mcb-soft: rgba(96,165,250,.10);
      --mcb-shadow: 0 26px 70px rgba(0, 0, 0, .45);
      --mcb-radius: 18px;
    }

    body{
      background:
        radial-gradient(900px 450px at 50% 0%, rgba(96,165,250,.16), transparent 60%),
        radial-gradient(700px 350px at 20% 0%, rgba(167,139,250,.14), transparent 60%),
        radial-gradient(800px 420px at 80% 10%, rgba(34,211,238,.10), transparent 55%),
        var(--mcb-bg);
      color: var(--mcb-text);
    }

    /* Navbar shell */
    .mcb-navbar{
      background: rgba(2, 6, 23, .70);
      border-bottom: 1px solid var(--mcb-border);
      position: sticky;
      top: 0;
      z-index: 1030;
      backdrop-filter: blur(14px);
    }

    .mcb-brand{
      display:flex; align-items:center; gap:.65rem;
      font-weight:900; letter-spacing:.2px; color:var(--mcb-text);
      text-decoration:none;
    }
    .mcb-brand-badge{
      width:44px; height:44px; border-radius:14px;
      display:grid; place-items:center;
      background: linear-gradient(135deg, var(--mcb-primary), var(--mcb-purple));
      color:#0b1220; font-weight:1000;
      box-shadow: 0 16px 34px rgba(96,165,250,.20);
    }
    .mcb-brand small{ color:var(--mcb-muted); font-weight:700; display:block; margin-top:-2px; }

    /* Top links */
    .navbar .nav-link{
      color: var(--mcb-text);
      font-weight: 850;
      padding: .75rem .95rem;
      border-radius: 999px;
      transition: .18s ease;
    }
    .navbar .nav-link:hover,
    .navbar .nav-link:focus{
      background: linear-gradient(90deg, rgba(96,165,250,.16), rgba(167,139,250,.14));
      color: var(--mcb-primary);
    }

    /* CTA button */
    .btn-demo{
      background: linear-gradient(135deg, var(--mcb-primary), var(--mcb-purple));
      color:#0b1220;
      border: 0;
      font-weight: 900;
      border-radius: 999px;
      padding: .62rem 1.05rem;
      box-shadow: 0 18px 40px rgba(96,165,250,.18);
    }
    .btn-demo:hover{ filter: brightness(.98); color:#0b1220; }

    /* ✅ CENTERED Mega dropdown (main fix kept) */
    .dropdown-menu.mega{
      width: min(1040px, calc(100vw - 2rem));
      border: 1px solid var(--mcb-border);
      border-radius: var(--mcb-radius);
      box-shadow: var(--mcb-shadow);
      padding: 0;
      margin-top: 12px;
      overflow: hidden;

      background: rgba(2, 6, 23, .92);

      left: 50% !important;
      transform: translateX(-50%) !important;
    }

    /* colorful header strip inside mega */
    .mega-head{
      display:flex; align-items:center; justify-content:space-between;
      padding: 14px 16px;
      border-bottom: 1px solid rgba(148, 163, 184, .14);
      margin: 0;
      background: linear-gradient(135deg,
        rgba(96,165,250,.16),
        rgba(167,139,250,.14),
        rgba(34,211,238,.12)
      );
    }
    .mega-head .title{
      font-weight: 1000; color: var(--mcb-text);
      display:flex; align-items:center; gap:.55rem;
    }
    .mega-head .hint{ color: var(--mcb-muted); font-weight:750; font-size: .92rem; }

    /* inner content padding */
    .mega-pad{
      padding: 14px;
      background: rgba(2, 6, 23, .92);
    }

    .mcb-cardlink{
      display:flex;
      gap: 12px;
      padding: 12px;
      border-radius: 16px;
      text-decoration:none;
      border: 1px solid transparent;
      transition: .15s ease;
      color: var(--mcb-text);
      background: rgba(15, 23, 42, .58);
    }
    .mcb-cardlink:hover{
      background: rgba(96,165,250,.10);
      border-color: rgba(96,165,250,.22);
      transform: translateY(-1px);
    }

    .mcb-ic{
      width: 40px; height: 40px; border-radius: 14px;
      display:grid; place-items:center;
      background: linear-gradient(135deg, rgba(96,165,250,.14), rgba(167,139,250,.12));
      color: var(--mcb-primary);
      font-size: 1.2rem;
      flex: 0 0 auto;
    }
    .mcb-cardlink h6{ margin:0; font-weight: 1000; font-size: .98rem; color: var(--mcb-text); }
    .mcb-cardlink p{
      margin:.18rem 0 0 0;
      color: var(--mcb-muted);
      font-weight: 700;
      font-size: .86rem;
      line-height: 1.25rem;
    }

    /* Nested flyout inside mega */
    .mega-grid{
      display:grid;
      grid-template-columns: 1.1fr .9fr;
      gap: 12px;
    }

    .flyout-wrap{
      position: relative;
      border-left: 1px dashed rgba(148, 163, 184, .18);
      padding-left: 12px;
    }
    .flyout-title{
      font-weight: 1000;
      color: var(--mcb-text);
      display:flex; align-items:center; gap:.5rem;
      padding: 10px 12px;
      border-radius: 14px;
      background: rgba(96,165,250,.10);
      border: 1px solid rgba(96,165,250,.18);
      margin-bottom: 10px;
    }

    .flyout-list{
      display:grid;
      grid-template-columns: 1fr;
      gap: 8px;
      max-height: 420px;
      overflow:auto;
      padding-right: 6px;
    }

    /* Desktop hover behavior */
    @media (min-width: 992px){
      .navbar .dropdown:hover > .dropdown-menu{
        display: block;
        animation: mcbPop .16s ease-out;
      }
      @keyframes mcbPop{
        from{ opacity:0; transform: translateX(-50%) translateY(8px); }
        to{ opacity:1; transform: translateX(-50%) translateY(0); }
      }
      .navbar .dropdown-menu{ top: 100%; }
    }

    /* Mobile dropdown look */
    @media (max-width: 991.98px){
      .dropdown-menu.mega{
        width: 100%;
        margin-top: 6px;
        left: 0 !important;
        transform: none !important;
      }
      .mega-grid{ grid-template-columns: 1fr; }
      .flyout-wrap{
        border-left: 0;
        padding-left: 0;
        border-top: 1px dashed rgba(148, 163, 184, .18);
        padding-top: 12px;
      }
      .flyout-list{ max-height: 320px; }
    }

    /* Small helpers */
    .subtle-pill{
      display:inline-flex; align-items:center; gap:.4rem;
      padding: .35rem .6rem;
      border-radius: 999px;
      background: rgba(167,139,250,.14);
      color: #c4b5fd;
      font-weight: 900;
      font-size: .82rem;
      border: 1px solid rgba(167,139,250,.22);
    }

    /* ✅ Make the hamburger icon visible in dark navbar */
    .navbar-toggler-icon{
      filter: invert(1) grayscale(1);
      opacity: .9;
    }

    /* ✅ Dummy content card dark */
    .mcb-demo-card{
      background: rgba(2, 6, 23, .72) !important;
      border: 1px solid var(--mcb-border) !important;
      color: var(--mcb-text);
    }


.hero-wrap { overflow:hidden; }

.hero-carousel .carousel-item {
  min-height: 560px;
  padding: 80px 0;
}

/* SLIDE 1 */
.slide-adm {
  background: linear-gradient(90deg,#020a2a 0%,#020a2a 40%,#f6b800 40%,#020a2a 100%);
}
.adm-title {
  font-size: 3rem;
  font-weight: 900;
  color: #fbbf24;
  margin-bottom: 20px;
}
.adm-list {
  list-style: none;
  padding: 0;
  margin-bottom: 30px;
}
.adm-list li {
  font-weight: 700;
  margin-bottom: 12px;
  font-size: 1.1rem;
}

/* SLIDE 2 */
.slide-ved {
  background: #fbf6ef;
}
.ved-title {
  font-size: 3rem;
  font-weight: 900;
}
.grad-text {
  background: linear-gradient(90deg,#ff3d57,#ff7a00);
  -webkit-background-clip:text;
  color: transparent;
}
.ved-sub {
  font-size: 1.1rem;
  margin: 20px 0 30px;
  color:#555;
}

.hero-img {
  border-radius: 20px;
}

/* Arrow styling */
.carousel-control-prev-icon,
.carousel-control-next-icon {
  background-color: rgba(0,0,0,.5);
  border-radius: 50%;
  padding: 20px;
}

  /* HERO HEIGHT */
  .mcb-hero{ width:100%; }
  .mcb-hero .carousel-item{ height: 72vh; min-height: 520px; }
  @media (max-width: 991.98px){
    .mcb-hero .carousel-item{ height: 62vh; min-height: 420px; }
  }

  /* FULL IMAGE COVER */
  .mcb-hero-slide{
    height: 100%;
    width: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    position: relative;
  }

  /* Optional overlay (light) to keep image premium */
  .mcb-hero-overlay{
    position:absolute; inset:0;
    background:
      radial-gradient(900px 420px at 70% 20%, rgba(0,0,0,.18), transparent 60%),
      linear-gradient(180deg, rgba(0,0,0,.06), rgba(0,0,0,.14));
    pointer-events:none;
  }

  /* Dots style */
  .mcb-hero-dots [data-bs-target]{
    width: 34px;
    height: 8px;
    border-radius: 999px;
    border: 0;
    opacity: .35;
  }
  .mcb-hero-dots .active{ opacity: 1; }

  /* Arrow style */
  .mcb-hero-arrow{ width: 64px; opacity: 1; }
  .mcb-hero-arrow .carousel-control-prev-icon,
  .mcb-hero-arrow .carousel-control-next-icon{
    width: 44px;
    height: 44px;
    border-radius: 999px;
    background-color: rgba(0,0,0,.55);
    background-size: 60% 60%;
    box-shadow: 0 18px 45px rgba(0,0,0,.25);
  }


  :root{
    --navy:#020a2a;
    --navy2:#030f3b;
    --gold:#f6b800;
    --ink:#0f172a;
    --muted:#64748b;
  }

  /* breadcrumb */
  .mcb-crumb{
    background:#fff;
    border-bottom:1px solid rgba(15,23,42,.10);
    padding:.55rem 0;
    font-weight:700;
    color:#6b7280;
  }
  .mcb-crumb .sep{ margin:0 .5rem; opacity:.65; }
  .mcb-crumb .active{ color:#111827; }

  /* hero sizing */
  .mcb-hero .carousel-item{ height: 74vh; min-height: 520px; }
  @media (max-width: 991.98px){
    .mcb-hero .carousel-item{ height: auto; min-height: 620px; }
  }

  .mcb-slide{
    position:relative;
    width:100%;
    height:100%;
    overflow:hidden;
  }

  /* Slide 1 background (navy + yellow strip like screenshot) */
  .mcb-slide-adm{
    background: linear-gradient(90deg,
      var(--navy) 0%,
      var(--navy) 18%,
      var(--gold) 18%,
      var(--gold) 40%,
      var(--navy2) 40%,
      var(--navy2) 100%
    );
  }
  .mcb-slide-pad{
    height:100%;
    display:flex;
    align-items:center;
    padding: 28px 0;
  }

  /* Layout */
  .mcb-adm-grid{
    width:100%;
    display:grid;
    grid-template-columns: 42% 58%;
    gap: 22px;
    align-items:center;
  }
  @media (max-width: 991.98px){
    .mcb-adm-grid{
      grid-template-columns: 1fr;
      gap: 18px;
      padding: 18px 0 70px;
    }
  }

  /* Left art (use your exact screenshot image) */
  .mcb-adm-left{ display:flex; justify-content:center; }
  .mcb-adm-art{
    width: 100%;
    max-width: 620px;
    height: auto;
    border-radius: 0;
    display:block;
    /* keep it crisp */
    image-rendering: -webkit-optimize-contrast;
  }

  /* Right text */
  .mcb-adm-right{ color:#fff; }
  .mcb-adm-title{
    font-weight: 1000;
    letter-spacing:.2px;
    font-size: clamp(2rem, 3.2vw, 3.2rem);
    color: #fbbf24;
    margin: 0 0 16px 0;
  }
  .mcb-adm-points{
    display:grid;
    gap: 14px;
    font-size: 1.08rem;
    font-weight: 800;
    line-height: 1.45;
    color: rgba(255,255,255,.92);
    max-width: 760px;
  }
  .mcb-adm-points .pt{
    display:flex;
    gap: 12px;
    align-items:flex-start;
  }
  .mcb-adm-points .arr{
    color:#fbbf24;
    font-size: 1.25rem;
    margin-top: 1px;
    line-height: 1;
  }
  .mcb-adm-points b{ color:#fbbf24; }

  /* Slide 2: full image collage */
  .mcb-slide-ved{
    background:#fff;
  }
  .mcb-ved-art{
    width:100%;
    height:100%;
    object-fit: cover;
    object-position: center;
    display:block;
  }
  /* subtle overlay to keep premium (optional) */
  .mcb-ved-overlay{
    position:absolute; inset:0;
    background: radial-gradient(900px 420px at 70% 25%, rgba(0,0,0,.06), transparent 60%);
    pointer-events:none;
  }

  /* Enquiry bubble (bottom-right) */
  .mcb-enquiry{
    position:absolute;
    right: 22px;
    bottom: 22px;
    width: 82px;
    height: 82px;
    border-radius: 999px;
    background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.55), transparent 45%),
                linear-gradient(135deg, #1d4ed8, #7c3aed);
    box-shadow: 0 22px 55px rgba(2,6,23,.28);
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    color:#fff;
    z-index: 5;
  }
  .mcb-enquiry .logo{
    background:#fff;
    color:#0b1220;
    font-weight:1000;
    padding:.18rem .45rem;
    border-radius:999px;
    font-size:.78rem;
    box-shadow: 0 12px 25px rgba(0,0,0,.18);
  }
  .mcb-enquiry .txt{
    margin-top:.25rem;
    font-weight: 900;
    font-size:.78rem;
    letter-spacing:.2px;
  }

  /* Dots */
  .mcb-dots [data-bs-target]{
    width: 34px;
    height: 8px;
    border-radius: 999px;
    border: 0;
    opacity: .35;
  }
  .mcb-dots .active{ opacity: 1; }

  /* Arrows */
  .mcb-arrow{ width: 64px; opacity: 1; }
  .mcb-arrow .carousel-control-prev-icon,
  .mcb-arrow .carousel-control-next-icon{
    width: 44px;
    height: 44px;
    border-radius: 999px;
    background-color: rgba(2,6,23,.55);
    background-size: 60% 60%;
    box-shadow: 0 18px 45px rgba(2,6,23,.25);
  }


  :root{
    --navy:#020a2a;
    --navy2:#030f3b;
    --gold:#f6b800;
  }

  /* Breadcrumb (optional, like your screenshot) */
  .mcb-crumb{
    background:#fff;
    border-bottom:1px solid rgba(15,23,42,.10);
    padding:.55rem 0;
    font-weight:700;
    color:#6b7280;
  }
  .mcb-crumb .sep{ margin:0 .5rem; opacity:.65; }
  .mcb-crumb .active{ color:#111827; }

  /* HERO sizing */
  .mcb-hero .carousel-item{ height: 74vh; min-height: 520px; }
  @media (max-width: 991.98px){
    .mcb-hero .carousel-item{ height: auto; min-height: 620px; }
  }

  .mcb-slide{
    position:relative;
    width:100%;
    height:100%;
    overflow:hidden;
  }

  /* Slide 1 background (navy + yellow strip like screenshot) */
  .mcb-slide-adm{
    background: linear-gradient(90deg,
      var(--navy) 0%,
      var(--navy) 18%,
      var(--gold) 18%,
      var(--gold) 40%,
      var(--navy2) 40%,
      var(--navy2) 100%
    );
  }

  .mcb-slide-pad{
    height:100%;
    display:flex;
    align-items:center;
    padding: 28px 0;
  }

  .mcb-adm-grid{
    width:100%;
    display:grid;
    grid-template-columns: 42% 58%;
    gap: 22px;
    align-items:center;
  }
  @media (max-width: 991.98px){
    .mcb-adm-grid{
      grid-template-columns: 1fr;
      gap: 18px;
      padding: 18px 0 90px;
    }
  }

  .mcb-adm-left{ display:flex; justify-content:center; }
  .mcb-adm-art{
    width: 100%;
    max-width: 640px;
    height: auto;
    display:block;
    image-rendering: -webkit-optimize-contrast;
    filter: drop-shadow(0 24px 50px rgba(0,0,0,.35));
  }

  .mcb-adm-right{ color:#fff; }
  .mcb-adm-title{
    font-weight: 1000;
    letter-spacing:.2px;
    font-size: clamp(2rem, 3.2vw, 3.2rem);
    color: #fbbf24;
    margin: 0 0 16px 0;
  }

  .mcb-adm-points{
    display:grid;
    gap: 14px;
    font-size: 1.08rem;
    font-weight: 800;
    line-height: 1.45;
    color: rgba(255,255,255,.92);
    max-width: 760px;
  }
  .mcb-adm-points .pt{
    display:flex;
    gap: 12px;
    align-items:flex-start;
  }
  .mcb-adm-points .arr{
    color:#fbbf24;
    font-size: 1.25rem;
    margin-top: 1px;
    line-height: 1;
  }
  .mcb-adm-points b{ color:#fbbf24; }

  /* Slide 2: full image (cover) */
  .mcb-slide-ved{ background:#fff; }
  .mcb-ved-art{
    width:100%;
    height:100%;
    object-fit: cover;
    object-position: center;
    display:block;
  }
  .mcb-ved-overlay{
    position:absolute; inset:0;
    background: radial-gradient(900px 420px at 70% 25%, rgba(0,0,0,.06), transparent 60%);
    pointer-events:none;
  }

  /* Enquiry bubble (bottom-right) */
  .mcb-enquiry{
    position:absolute;
    right: 22px;
    bottom: 22px;
    width: 82px;
    height: 82px;
    border-radius: 999px;
    background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.55), transparent 45%),
                linear-gradient(135deg, #1d4ed8, #7c3aed);
    box-shadow: 0 22px 55px rgba(2,6,23,.28);
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    color:#fff;
    z-index: 5;
  }
  .mcb-enquiry .logo{
    background:#fff;
    color:#0b1220;
    font-weight:1000;
    padding:.18rem .45rem;
    border-radius:999px;
    font-size:.78rem;
    box-shadow: 0 12px 25px rgba(0,0,0,.18);
  }
  .mcb-enquiry .txt{
    margin-top:.25rem;
    font-weight: 900;
    font-size:.78rem;
    letter-spacing:.2px;
  }

  /* Dots */
  .mcb-dots [data-bs-target]{
    width: 34px;
    height: 8px;
    border-radius: 999px;
    border: 0;
    opacity: .35;
  }
  .mcb-dots .active{ opacity: 1; }

  /* Arrows */
  .mcb-arrow{ width: 64px; opacity: 1; }
  .mcb-arrow .carousel-control-prev-icon,
  .mcb-arrow .carousel-control-next-icon{
    width: 44px;
    height: 44px;
    border-radius: 999px;
    background-color: rgba(2,6,23,.55);
    background-size: 60% 60%;
    box-shadow: 0 18px 45px rgba(2,6,23,.25);
  }

  .mcb-feature-section{
    background:#fff;
    padding: 56px 0 44px;
  }

  .mcb-feature-kicker{
    font-size: clamp(1.9rem, 3.2vw, 2.7rem);
    font-weight: 1000;
    color:#0b1220;
    margin: 0 0 18px;
    letter-spacing: .2px;
  }

  .mcb-feature-title{
    font-size: clamp(2.2rem, 4vw, 3.2rem);
    font-weight: 1000;
    color:#0b1220;
    line-height: 1.1;
    margin: 0 0 16px;
  }

  /* light blue highlight behind title */
  .mcb-feature-title .hl{
    background: #e7f0ff;
    padding: .12em .18em;
    box-decoration-break: clone;
    -webkit-box-decoration-break: clone;
  }

  .mcb-feature-desc{
    font-size: 1.08rem;
    line-height: 1.75;
    color:#334155;
    font-weight: 650;
    max-width: 860px;
  }

  /* right image area */
  .mcb-feature-media{
    display:flex;
    justify-content: flex-end;
    align-items: flex-end;
    min-height: 260px;
    position: relative;
  }
  .mcb-feature-media img{
    width: min(520px, 100%);
    height: auto;
    filter: drop-shadow(0 20px 45px rgba(2,6,23,.18));
  }

  /* fine tune spacing on small screens */
  @media (max-width: 991.98px){
    .mcb-feature-section{ padding: 40px 0 28px; }
    .mcb-feature-media{
      justify-content: center;
      margin-top: 26px;
      min-height: 0;
    }
    .mcb-feature-media img{
      width: min(520px, 92%);
    }
  }


  .mcb-step{
    --band:#dfe0ff;           /* light lavender band */
    --bandBorder:#bfbfbf;     /* grey line top/bottom */
    --num:#7c79c9;            /* big number color */
    --title:#5b5aa0;          /* heading color */
    --text:#2b2f3a;

    padding: 56px 0;
    background:#fff;
  }

  .mcb-step-band{
    position: relative;
    background: var(--band);
    border-top: 3px solid var(--bandBorder);
    border-bottom: 3px solid var(--bandBorder);
    padding: 46px 0;
    overflow: visible;
  }

  .mcb-step-grid{
    display:grid;
    grid-template-columns: 140px 1fr 360px;
    align-items:center;
    gap: 18px;
  }

  .mcb-step-num{
    font-size: clamp(4.8rem, 6vw, 6.2rem);
    font-weight: 300;
    color: var(--num);
    line-height: 1;
    text-align:center;
  }

  .mcb-step-copy h3{
    margin:0 0 8px 0;
    color: var(--title);
    font-weight: 900;
    font-size: clamp(1.35rem, 2vw, 1.85rem);
  }
  .mcb-step-copy p{
    margin:0;
    color: var(--text);
    font-weight: 550;
    font-size: clamp(1.05rem, 1.35vw, 1.25rem);
    line-height: 1.6;
    max-width: 820px;
  }

  .mcb-step-phone{
    display:flex;
    justify-content:flex-end;
    align-items:flex-end;
    position: relative;
  }

  /* phone overlaps band like screenshot */
  .mcb-step-phone img{
    width: 320px;
    max-width: 100%;
    height:auto;
    transform: translateY(-38%);
    filter: drop-shadow(0 22px 45px rgba(2,6,23,.22));
  }

  @media (max-width: 991.98px){
    .mcb-step{ padding: 36px 0; }
    .mcb-step-band{ padding: 34px 0 18px; }
    .mcb-step-grid{
      grid-template-columns: 1fr;
      text-align:center;
      gap: 14px;
    }
    .mcb-step-num{ text-align:center; }
    .mcb-step-phone{
      justify-content:center;
      margin-top: 14px;
    }
    .mcb-step-phone img{
      transform: translateY(0);
      width: min(340px, 92%);
    }
  }

 
  .mcb-feature{
    padding: 42px 0;
    background:#fff;
  }

  .mcb-feature-box{
    position: relative;
    border: 3px solid rgba(15,23,42,.22);
    border-radius: 18px;
    background: #eefbe3; /* light green */
    min-height: 320px;
    display: grid;
    grid-template-columns: 220px 1fr 420px;
    align-items: center;
    gap: 14px;
    padding: 38px 28px;
    overflow: hidden;
  }

  /* big number */
  .mcb-num{
    font-size: 140px;
    font-weight: 900;
    line-height: .9;
    color: rgba(67, 104, 64, .65);
    letter-spacing: -4px;
    justify-self: start;
  }

  /* text */
  .mcb-copy{
    justify-self: start;
    max-width: 680px;
  }
  .mcb-kicker{
    font-weight: 900;
    color: #4b7f45;
    font-size: clamp(20px, 2.2vw, 34px);
    margin-bottom: 6px;
  }
  .mcb-title{
    font-weight: 500;
    color: #0f172a;
    font-size: clamp(18px, 2.0vw, 32px);
  }

  /* phone mock (right) */
  .mcb-mock{
    justify-self: end;
    align-self: center;
  }
  .mcb-mock img{
    width: min(360px, 42vw);
    max-height: 520px;
    height: auto;
    display: block;
    filter: drop-shadow(0 18px 40px rgba(2,6,23,.18));
    border-radius: 18px;
  }

  /* subtle center line like screenshot */
  .mcb-feature-box:before{
    content:"";
    position:absolute;
    left:0; right:0;
    top:50%;
    height:2px;
    background: rgba(15,23,42,.18);
    transform: translateY(-50%);
  }

  /* responsive */
  @media (max-width: 991.98px){
    .mcb-feature-box{
      grid-template-columns: 1fr;
      text-align: left;
      padding: 26px 18px 22px;
      gap: 10px;
    }
    .mcb-num{
      font-size: 92px;
      opacity: .65;
    }
    .mcb-mock{
      justify-self: center;
      margin-top: 8px;
    }
    .mcb-feature-box:before{
      top: 58%;
    }
  }
  
.mcb-feature-3{
  padding: 44px 0;
  background: #ffffff;
}

.mcb-feature3-box{
  position: relative;
  background: #efd7c3; /* peach background */
  border: 3px solid rgba(15,23,42,.18);
  border-radius: 20px;
  padding: 40px 28px;
  min-height: 320px;

  display: grid;
  grid-template-columns: 220px 1fr 420px;
  align-items: center;
  gap: 18px;
  overflow: hidden;
}

/* subtle horizontal line */
.mcb-feature3-box:before{
  content:"";
  position:absolute;
  left:0; right:0;
  top:50%;
  height:2px;
  background: rgba(15,23,42,.18);
  transform: translateY(-50%);
}

/* number */
.mcb-f3-num{
  font-size: 150px;
  font-weight: 900;
  color: rgba(180,120,80,.55);
  line-height: .9;
  letter-spacing: -4px;
}

/* copy */
.mcb-f3-copy{
  max-width: 780px;
}

.mcb-f3-title{
  font-weight: 900;
  color: #c28f68;
  font-size: clamp(22px, 2.4vw, 36px);
  margin-bottom: 10px;
}

.mcb-f3-desc{
  font-size: clamp(18px, 1.6vw, 26px);
  line-height: 1.9;
  color: #0f172a;
  font-weight: 500;
}

/* phone */
.mcb-f3-phone{
  justify-self: end;
}

.mcb-f3-phone img{
  width: min(360px, 42vw);
  max-height: 560px;
  height: auto;
  display: block;
  border-radius: 18px;
  filter: drop-shadow(0 22px 45px rgba(2,6,23,.18));
}

/* responsive */
@media (max-width: 991.98px){
  .mcb-feature3-box{
    grid-template-columns: 1fr;
    text-align: left;
    padding: 26px 18px 20px;
    gap: 12px;
  }

  .mcb-f3-num{
    font-size: 100px;
    opacity: .65;
  }

  .mcb-f3-phone{
    justify-self: center;
    margin-top: 8px;
  }

  .mcb-feature3-box:before{
    top: 58%;
  }
}

.mcb-download{
  padding: 36px 0 70px;
  background:#fff;
}

/* top white rounded box */
.mcb-topbox{
  border: 3px solid rgba(15,23,42,.18);
  border-radius: 18px;
  padding: 26px 26px;
  display: grid;
  grid-template-columns: 1fr 36px 1fr;
  align-items: start;
  gap: 10px;
}

.mcb-topbox-col h3{
  font-weight: 900;
  font-size: 34px;
  margin: 0 0 10px 0;
  color:#0f172a;
}
.mcb-topbox-col p{
  margin:0;
  font-size: 24px;
  line-height: 1.55;
  color:#334155;
  font-weight: 500;
}

/* divider in the middle like screenshot */
.mcb-topbox-divider{
  height: 100%;
  width: 100%;
  position: relative;
}
.mcb-topbox-divider:before{
  content:"";
  position:absolute;
  left: 50%;
  top: 6px;
  bottom: 6px;
  width: 2px;
  background: rgba(15,23,42,.18);
  transform: translateX(-50%);
  border-radius: 99px;
}

/* center title */
.mcb-download-title{
  margin: 28px auto 26px;
  width: fit-content;
  background: #142a42;
  color: #fff;
  font-weight: 1000;
  font-size: 44px;
  line-height: 1;
  padding: 16px 44px;
  border-radius: 6px;
  letter-spacing: .2px;
}

/* buttons row */
.mcb-download-row{
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 26px;
  align-items: center;
}

.mcb-store-btn{
  display:flex;
  align-items:center;
  justify-content:center;
  gap: 16px;
  height: 110px;
  border-radius: 999px;
  text-decoration:none;
  font-weight: 1000;
  font-size: 46px;
  letter-spacing: .2px;
  box-shadow: 0 24px 55px rgba(2,6,23,.10);
}

.mcb-store-ico svg{
  width: 56px;
  height: 56px;
}

/* ANDROID */
.mcb-android{
  background: #eff6ec;
  border: 2px solid #66b34e;
  color: #0b1220;
}
.mcb-android .mcb-store-ico svg{ fill:#66b34e; }

/* iOS */
.mcb-ios{
  background: #e7f1ff;
  border: 2px solid #3b82f6;
  color: #0b1220;
}
.mcb-ios .mcb-store-ico svg{ fill:#4f7cff; }

/* responsive */
@media (max-width: 991.98px){
  .mcb-topbox{
    grid-template-columns: 1fr;
    gap: 16px;
  }
  .mcb-topbox-divider{ display:none; }

  .mcb-topbox-col h3{ font-size: 26px; }
  .mcb-topbox-col p{ font-size: 18px; }

  .mcb-download-title{
    font-size: 30px;
    padding: 14px 24px;
  }

  .mcb-download-row{
    grid-template-columns: 1fr;
  }

  .mcb-store-btn{
    height: 86px;
    font-size: 34px;
  }
  .mcb-store-ico svg{
    width: 44px;
    height: 44px;
  }
}


.mcb-chatbot-sec{
  background:#fff;
  padding: 46px 0 34px;
}

.mcb-chatbot-title{
  font-weight: 1000;
  font-size: clamp(30px, 3vw, 44px);
  margin: 0 0 14px 0;
  color:#0b1220;
  display:inline-block;
  padding: 6px 12px;
  background: rgba(219,234,254,.55); /* light highlight like screenshot */
}

.mcb-chatbot-para{
  margin: 10px 0 26px;
  font-size: 22px;
  line-height: 1.8;
  color:#111827;
  max-width: 1400px;
}

.mcb-branch-title{
  font-weight: 1000;
  font-size: clamp(26px, 2.6vw, 42px);
  margin: 18px 0 10px;
  color:#0b1220;
}

.mcb-branch-para{
  margin: 0 0 22px;
  font-size: 22px;
  line-height: 1.7;
  color:#111827;
  max-width: 1400px;
}

/* bullet list like screenshot (dark round dot with gap) */
.mcb-bullet{
  list-style: none;
  padding: 0;
  margin: 0;
  max-width: 1200px;
}
.mcb-bullet li{
  position: relative;
  padding-left: 64px;
  margin: 18px 0;
  font-size: 22px;
  line-height: 1.55;
  color:#0f172a;
}
.mcb-bullet li::before{
  content:"";
  position:absolute;
  left: 10px;
  top: 9px;
  width: 18px;
  height: 18px;
  border-radius: 999px;
  background:#0f172a;
  box-shadow: 0 0 0 6px #fff inset; /* creates ring feel */
  outline: 3px solid rgba(15,23,42,.15);
}

/* responsive */
@media (max-width: 991.98px){
  .mcb-chatbot-para,
  .mcb-branch-para,
  .mcb-bullet li{
    font-size: 18px;
  }
  .mcb-bullet li{ padding-left: 48px; }
  .mcb-bullet li::before{
    left: 6px;
    top: 7px;
    width: 16px;
    height: 16px;
  }
}


.mcb-chatbot-ui{ background:#fff; padding: 44px 0 60px; }
.mcb-chatbot-ui-wrap{
  position: relative;
  min-height: 520px;
  display:flex;
  align-items:center;
  justify-content:center;
  gap: 48px;
  overflow: hidden;
}

/* soft cyan shape behind */
.mcb-soft-shape{
  position:absolute;
  inset: 0;
  margin:auto;
  width: min(980px, 92vw);
  height: 420px;
  background: radial-gradient(circle at 50% 50%, rgba(186,230,253,.55) 0%, rgba(186,230,253,.25) 38%, transparent 62%);
  filter: blur(.2px);
  z-index: 0;
}

/* ====== CHAT CARDS ====== */
.mcb-chatcard{
  position: relative;
  z-index: 1;
  width: 420px;
  max-width: calc(50vw - 40px);
  background:#fff;
  border: 1px solid rgba(15,23,42,.14);
  border-radius: 22px;
  box-shadow: 0 26px 70px rgba(2,6,23,.10);
  overflow:hidden;
}

.mcb-chatcard-left{ transform: translateY(-6px); }
.mcb-chatcard-right{ transform: translateY(10px); }

/* top bar */
.mcb-chat-top{
  display:flex;
  align-items:flex-start;
  justify-content:space-between;
  gap: 12px;
  padding: 12px 12px 10px;
  background: #f6b800;
}
.mcb-chat-top-left{ display:flex; gap: 10px; align-items:center; }
.mcb-mcbdots{ display:flex; gap:4px; }
.mcb-mcbdots span{
  width: 22px; height: 22px;
  border-radius: 999px;
  display:grid; place-items:center;
  font-weight: 1000;
  font-size: 12px;
  color:#fff;
  box-shadow: 0 10px 18px rgba(2,6,23,.15);
}
.mcb-mcbdots span:nth-child(1){ background:#ef4444; }
.mcb-mcbdots span:nth-child(2){ background:#f59e0b; }
.mcb-mcbdots span:nth-child(3){ background:#22c55e; }

.mcb-chat-title{ font-weight: 1000; color:#0b1220; line-height:1.1; }
.mcb-chat-sub{ font-weight: 800; color: rgba(11,18,32,.85); font-size: 12.5px; display:flex; align-items:center; gap:6px; }
.mcb-live-dot{ width: 8px; height: 8px; background:#22c55e; border-radius:999px; box-shadow: 0 0 0 3px rgba(34,197,94,.18); }

.mcb-close{
  width: 28px; height: 28px;
  border-radius: 10px;
  border: 0;
  background: rgba(2,6,23,.12);
  color:#0b1220;
  font-weight: 1000;
  line-height: 1;
}

/* quick tabs */
.mcb-quick-tabs{
  padding: 10px 12px 12px;
  display:grid;
  grid-template-columns: 1fr 1fr;
  gap: 10px;
  background:#fff;
}
.mcb-tab{
  border: 2px solid #f6b800;
  background:#fff;
  border-radius: 10px;
  padding: 10px 10px;
  font-weight: 900;
  color:#0b1220;
}
.mcb-tab.active{
  background:#374151;
  border-color:#374151;
  color:#fff;
}

/* body */
.mcb-chat-body{ padding: 14px 14px 18px; }
.mcb-chat-body-tight{ padding: 14px; }

.mcb-msg-row{ margin-bottom: 14px; }
.mcb-meta{ font-size: 12px; color:#6b7280; font-weight:800; margin-bottom: 6px; }
.mcb-msg-row.right{ text-align:right; }
.mcb-bubble{
  display:inline-block;
  padding: 8px 12px;
  border-radius: 10px;
  font-weight: 900;
  font-size: 13.5px;
}
.mcb-bubble.user{ background:#c7f9b4; color:#0b1220; }

/* custom select mock (left screen) */
.mcb-select-box{
  border: 2px solid #f6b800;
  border-radius: 10px;
  overflow:hidden;
  background:#fff;
}
.mcb-select-head{
  padding: 10px 12px;
  font-weight: 800;
  color:#111827;
  background:#fff;
  display:flex;
  align-items:center;
  justify-content:space-between;
}
.mcb-select-head::after{
  content:"▾";
  font-weight: 900;
  color:#111827;
}
.mcb-select-drop{
  border-top: 2px solid #f6b800;
}
.mcb-opt{
  padding: 8px 12px;
  font-weight: 800;
  color:#111827;
  background:#fff;
}
.mcb-opt.active{
  background:#1d4ed8;
  color:#fff;
}
.mcb-note{
  margin-top: 10px;
  font-size: 12px;
  color:#6b7280;
}

/* right screen: native select */
.mcb-select-native{
  border-radius: 10px;
  font-weight: 900;
  border: 2px solid rgba(59,130,246,.35);
  box-shadow: 0 0 0 4px rgba(59,130,246,.10);
}

/* branch card (right) */
.mcb-branch-card{
  background: rgba(2,6,23,.03);
  border: 1px solid rgba(15,23,42,.12);
  border-radius: 14px;
  padding: 12px;
}
.mcb-branch-title{ font-weight: 1000; font-size: 18px; margin-bottom: 10px; color:#0b1220; }
.mcb-branch-line{ display:flex; gap: 8px; align-items:center; color:#374151; font-weight: 800; margin: 6px 0; }
.mcb-branch-line .ic{ width: 18px; display:inline-flex; justify-content:center; }

/* input */
.mcb-chat-input{
  display:flex;
  gap: 10px;
  padding: 10px 12px;
  border-top: 1px solid rgba(15,23,42,.12);
  background:#fff;
}
.mcb-chat-input input{ border-radius: 10px; }
.mcb-send{
  width: 46px; height: 38px;
  border-radius: 10px;
  border: 1px solid rgba(15,23,42,.12);
  background:#f3f4f6;
  font-weight: 1000;
}

/* consent + powered */
.mcb-consent{
  padding: 0 12px 10px;
  font-size: 12px;
  color:#6b7280;
  font-weight: 700;
}
.mcb-powered{
  padding: 10px 12px 12px;
  font-size: 12px;
  color:#6b7280;
  font-weight: 800;
  text-align:center;
}
.mcb-powered a{ color:#2563eb; text-decoration: underline; }

/* ===== RESPONSIVE ===== */
@media (max-width: 991.98px){
  .mcb-chatbot-ui-wrap{
    flex-direction: column;
    gap: 18px;
    min-height: auto;
  }
  .mcb-chatcard{
    width: min(480px, 92vw);
    max-width: 92vw;
  }
}


  .mcb-curriculum{
    background:#fff;
    padding: 44px 0 56px;
  }

  .mcb-cur-title{
    font-size: clamp(1.6rem, 2.4vw, 2.25rem);
    font-weight: 1000;
    color:#0b1220;
    margin: 0 0 10px 0;
    letter-spacing: .2px;
  }

  .mcb-cur-sub{
    color:#475569;
    font-weight: 700;
    font-size: 1.05rem;
    max-width: 980px;
    margin: 0 0 26px 0;
    line-height: 1.6;
  }

  .mcb-cur-grid{
    display:grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
  }

  .mcb-cur-card{
    background:#172a3f; /* navy like screenshot */
    border-radius: 18px;
    padding: 26px 26px 30px;
    min-height: 265px;
    box-shadow: 0 24px 60px rgba(2,6,23,.12);
    border: 1px solid rgba(255,255,255,.08);
    position: relative;
    overflow:hidden;
  }

  /* subtle highlight */
  .mcb-cur-card::before{
    content:"";
    position:absolute;
    inset:-80px -80px auto auto;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.10), transparent 60%);
    transform: rotate(12deg);
    pointer-events:none;
  }

  .mcb-cur-pill{
    display:inline-block;
    background:#d4a62a; /* gold */
    color:#fff;
    font-weight: 1000;
    font-size: 1.35rem;
    line-height: 1;
    padding: 10px 12px;
    border-radius: 8px;
    letter-spacing: .2px;
    box-shadow: 0 14px 30px rgba(212,166,42,.20);
    margin-bottom: 18px;
  }

  .mcb-cur-text{
    color:#fff;
    font-weight: 700;
    font-size: 1.22rem;
    line-height: 1.55;
    letter-spacing: .1px;
  }

  /* responsive */
  @media (max-width: 991.98px){
    .mcb-cur-grid{ grid-template-columns: 1fr; }
    .mcb-cur-card{ min-height: auto; }
    .mcb-cur-text{ font-size: 1.12rem; }
    .mcb-cur-pill{ font-size: 1.25rem; }
  }


  .mcb-chatbot-showcase{
    background:#fff;
    padding: 34px 0 56px;
    position: relative;
    overflow:hidden;
  }

  .mcb-chatbot-grid{
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: center;
  }

  /* generic mock frame */
  .mcb-mock{ position: relative; min-height: 560px; }
  .mcb-mock-frame{
    width: 100%;
    max-width: 520px;
    margin: 0 auto;
    background: #fff;
    border-radius: 24px;
    border: 1px solid rgba(15,23,42,.10);
    box-shadow: 0 26px 70px rgba(2,6,23,.12);
    overflow:hidden;
    position: relative;
    z-index: 2;
  }

  /* topbar */
  .mcb-mock-topbar{
    background: #f5b400;
    padding: 12px 12px;
    display:flex;
    align-items:center;
    justify-content: space-between;
  }
  .mcb-mock-brand{ display:flex; align-items:center; gap:10px; }
  .mcb-mock-dot{
    width:22px;height:22px;border-radius:999px;
    display:grid;place-items:center;
    font-weight:1000;font-size:.8rem;color:#fff;
  }
  .m1{ background:#ef4444; }
  .m2{ background:#f59e0b; }
  .m3{ background:#3b82f6; }
  .mcb-mock-title{ display:flex; flex-direction:column; line-height:1.1; }
  .mcb-mock-title b{ font-weight:1000; color:#0b1220; }
  .mcb-mock-title small{ font-weight:800; color: rgba(15,23,42,.70); margin-top:2px; }

  .mcb-mock-close{
    width:32px;height:32px;border-radius:10px;border:0;
    background: rgba(15,23,42,.10);
    font-size: 1.25rem;
    line-height: 1;
    font-weight: 900;
    color:#0b1220;
  }

  /* tabs */
  .mcb-mock-tabs{
    padding: 12px 12px 8px;
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    background: #fff;
  }
  .mcb-tab{
    border: 1px solid #f5b400;
    background:#fff;
    border-radius: 10px;
    padding: 9px 10px;
    font-weight: 900;
    color:#0b1220;
  }
  .mcb-tab.active{
    background:#475569;
    border-color:#475569;
    color:#fff;
    box-shadow: 0 14px 30px rgba(2,6,23,.12);
  }

  /* body */
  .mcb-mock-body{ padding: 16px 16px 18px; background:#fff; }
  .mcb-msg-row{ margin-bottom: 14px; }
  .mcb-msg-row.right{ text-align:right; }
  .mcb-time{
    font-weight: 800;
    color: rgba(15,23,42,.55);
    font-size: .88rem;
    margin-top: 6px;
  }
  .mcb-bubble{
    display:inline-block;
    border-radius: 10px;
    padding: 8px 12px;
    font-weight: 900;
    font-size: .95rem;
  }
  .mcb-bubble.user{
    background:#d9f0c7;
    color:#0b1220;
  }

  /* fake dropdown list */
  .mcb-select-wrap{
    border-radius: 12px;
    border: 2px solid #f5b400;
    overflow:hidden;
    max-width: 420px;
  }
  .mcb-select-head{
    background:#1e6bd6;
    color:#fff;
    font-weight: 1000;
    padding: 8px 10px;
  }
  .mcb-select-list{ background:#fff; padding: 10px; }
  .mcb-select-item{ padding: 6px 0; font-weight: 800; color:#0b1220; }
  .mcb-select-item.head{ font-weight: 1000; margin-top: 6px; }

  /* RIGHT mock body style */
  .mcb-mock-right .mcb-mock-frame{ max-width: 540px; }
  .mcb-field-label{
    font-weight: 900;
    color: rgba(15,23,42,.60);
    font-size: .9rem;
    margin-bottom: 8px;
  }
  .mcb-field-label.mt{ margin-top: 10px; }

  .mcb-select2{
    border: 2px solid rgba(59,130,246,.35);
    border-radius: 10px;
    padding: 10px 12px;
    display:flex;
    align-items:center;
    justify-content: space-between;
    font-weight: 900;
    color:#0b1220;
    box-shadow: 0 10px 24px rgba(59,130,246,.10);
  }
  .mcb-caret{ opacity:.7; }

  .mcb-card{
    border: 1px solid rgba(15,23,42,.12);
    border-radius: 12px;
    padding: 14px 14px;
    margin-top: 12px;
    box-shadow: 0 10px 26px rgba(2,6,23,.06);
  }
  .mcb-card:first-of-type{ border: 2px solid rgba(245,180,0,.55); }
  .mcb-card-title{
    font-weight: 1000;
    color:#0b1220;
    margin-bottom: 8px;
    font-size: 1.05rem;
  }
  .mcb-card-row{
    font-weight: 800;
    color: rgba(15,23,42,.72);
    margin-top: 4px;
  }

  .mcb-inputbar{
    margin-top: 14px;
    display:flex;
    gap: 8px;
    align-items:center;
  }
  .mcb-inputbar input{
    width:100%;
    height: 44px;
    border-radius: 8px;
    border: 1px solid rgba(15,23,42,.18);
    padding: 0 12px;
    outline: none;
  }
  .mcb-inputbar button{
    width: 48px;
    height: 44px;
    border-radius: 8px;
    border: 1px solid rgba(15,23,42,.18);
    background:#f8fafc;
    font-weight: 1000;
  }

  .mcb-consent{
    margin-top: 10px;
    font-weight: 800;
    color: rgba(15,23,42,.60);
    font-size: .92rem;
  }
  .mcb-powered{
    margin-top: 10px;
    text-align:right;
    font-weight: 900;
    color: rgba(15,23,42,.55);
  }
  .mcb-powered a{ color:#2563eb; text-decoration: underline; }

  /* background shapes */
  .mcb-blob{
    position:absolute;
    width: 520px;
    height: 520px;
    border-radius: 999px;
    background: radial-gradient(circle at 30% 30%, rgba(59,130,246,.18), transparent 60%),
                radial-gradient(circle at 70% 70%, rgba(34,211,238,.16), transparent 55%);
    filter: blur(0px);
    opacity: .7;
    z-index: 1;
  }
  .blob-left{ left: -120px; top: 40px; }

  .mcb-plus{
    position:absolute;
    right: 20px;
    top: 44px;
    display:grid;
    grid-template-columns: repeat(4, 18px);
    gap: 22px 26px;
    opacity: .5;
    z-index: 1;
    pointer-events:none;
  }
  .mcb-plus span{
    width: 10px;
    height: 10px;
    position: relative;
    opacity: .55;
  }
  .mcb-plus span::before,
  .mcb-plus span::after{
    content:"";
    position:absolute;
    background: rgba(148,163,184,.65);
    border-radius: 99px;
  }
  .mcb-plus span::before{ width: 10px; height: 2px; left:0; top:4px; }
  .mcb-plus span::after{ width: 2px; height: 10px; left:4px; top:0; }

  /* responsive */
  @media (max-width: 991.98px){
    .mcb-chatbot-grid{ grid-template-columns: 1fr; gap: 26px; }
    .mcb-mock{ min-height: auto; }
    .mcb-blob{ display:none; }
    .mcb-plus{ display:none; }
  }


  .mcb-admissions-flow{ background:#fff; padding: 46px 0 60px; position:relative; overflow:hidden; }

  .mcb-flow-stage{
    position:relative;
    min-height: 520px;
  }

  .mcb-flow-card{
    background:#fff;
    border-radius: 22px;
    border: 1px solid rgba(15,23,42,.10);
    box-shadow: 0 26px 70px rgba(2,6,23,.12);
    position:absolute;
    top: 70px;
    overflow:hidden;
  }

  /* positions (desktop) */
  .mcb-flow-chat{ left: 40px; width: 290px; height: 320px; }
  .mcb-flow-form{ left: 360px; width: 280px; height: 340px; top: 86px; }
  .mcb-flow-crm{ right: 40px; width: 520px; height: 300px; top: 100px; }

  /* arrows svg sits behind cards */
  .mcb-flow-arrows{
    position:absolute;
    left: 0; top: 0;
    width: 100%;
    height: 420px;
    z-index: 1;
    pointer-events:none;
  }

  .mcb-flow-card{ z-index: 2; }

  /* ===== CHAT CARD ===== */
  .mcb-flow-topbar{
    background:#f5b400;
    padding: 10px 12px;
    display:flex;
    align-items:center;
    justify-content: space-between;
  }
  .mcb-flow-brand{ display:flex; align-items:center; gap:10px; }
  .mcb-dot{
    width:20px;height:20px;border-radius:999px;
    display:grid;place-items:center;
    color:#fff;font-weight:1000;font-size:.78rem;
  }
  .d1{ background:#ef4444; } .d2{ background:#f59e0b; } .d3{ background:#3b82f6; }

  .mcb-flow-title{ display:flex; flex-direction:column; line-height:1.1; }
  .mcb-flow-title b{ font-weight:1000; color:#0b1220; font-size:.95rem; }
  .mcb-flow-title small{ font-weight:800; color: rgba(15,23,42,.70); }

  .mcb-x{
    width:30px;height:30px;border-radius:10px;border:0;
    background: rgba(15,23,42,.10);
    font-size: 1.25rem;
    line-height: 1;
    font-weight: 900;
    color:#0b1220;
  }

  .mcb-flow-tabs{
    padding: 10px 12px;
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    background:#fff;
  }
  .mcb-flow-tabs span{
    border:1px solid #f5b400;
    border-radius: 10px;
    padding: 7px 8px;
    font-weight:900;
    font-size:.8rem;
    text-align:center;
    color:#0b1220;
    background:#fff;
  }
  .mcb-flow-tabs .active{
    background:#475569;
    border-color:#475569;
    color:#fff;
  }

  .mcb-flow-body{ padding: 12px 12px 14px; }
  .mcb-mini-label{ font-weight: 900; color: rgba(15,23,42,.55); font-size: .82rem; margin-bottom: 8px; }

  .mcb-f-label{ display:block; font-weight:900; color: rgba(15,23,42,.75); font-size:.82rem; margin: 8px 0 6px; }
  .mcb-f-control{
    width:100%;
    height: 34px;
    border-radius: 8px;
    border: 1px solid rgba(15,23,42,.16);
    padding: 0 10px;
    font-weight: 800;
    font-size: .85rem;
    outline: none;
    background:#fff;
  }

  .mcb-inputbar{
    margin-top: 10px;
    display:flex;
    gap: 8px;
    align-items:center;
  }
  .mcb-inputbar input{
    width:100%;
    height: 34px;
    border-radius: 8px;
    border: 1px solid rgba(15,23,42,.16);
    padding: 0 10px;
    outline:none;
  }
  .mcb-inputbar button{
    width: 40px;
    height: 34px;
    border-radius: 8px;
    border: 1px solid rgba(15,23,42,.16);
    background:#f8fafc;
    font-weight: 1000;
  }

  /* ===== FORM CARD ===== */
  .mcb-form-h{ font-weight: 1000; margin: 6px 0 6px; color:#0b1220; }
  .mcb-date{ position:relative; }
  .mcb-cal{
    position:absolute;
    right: 10px;
    top: 7px;
    font-size: .95rem;
    opacity: .75;
  }
  .mcb-submit{
    width:100%;
    margin-top: 12px;
    height: 38px;
    border-radius: 8px;
    border: 0;
    background: #2563eb;
    color:#fff;
    font-weight: 1000;
    box-shadow: 0 18px 35px rgba(37,99,235,.18);
  }

  /* ===== CRM CARD ===== */
  .mcb-flow-crm{ padding: 10px; }
  .mcb-crm-top{
    display:flex;
    justify-content: space-between;
    align-items:center;
    padding: 6px 8px 10px;
  }
  .mcb-crm-breadcrumb{
    font-weight: 900;
    color: rgba(15,23,42,.70);
    font-size: .85rem;
  }
  .mcb-crm-breadcrumb span{ margin:0 6px; opacity:.6; }
  .mcb-crm-actions{ display:flex; gap: 8px; align-items:center; }
  .mcb-pill{
    padding: 6px 10px;
    border-radius: 999px;
    background: rgba(15,23,42,.06);
    border: 1px solid rgba(15,23,42,.10);
    font-weight: 900;
    font-size: .78rem;
    color: rgba(15,23,42,.75);
  }
  .mcb-user{
    width: 30px;height:30px;border-radius: 999px;
    display:grid;place-items:center;
    background: rgba(37,99,235,.10);
    border: 1px solid rgba(37,99,235,.18);
  }

  .mcb-crm-tabs{
    display:flex;
    gap: 10px;
    padding: 0 8px 10px;
    flex-wrap: wrap;
  }
  .mcb-crm-tabs span{
    font-weight: 900;
    font-size: .78rem;
    color: rgba(15,23,42,.70);
    padding: 4px 8px;
    border-radius: 999px;
  }
  .mcb-crm-tabs .active{
    background: rgba(239,68,68,.10);
    color:#ef4444;
    border: 1px solid rgba(239,68,68,.18);
  }

  .mcb-crm-filters{
    display:flex;
    gap: 8px;
    padding: 0 8px 10px;
    align-items:center;
  }
  .mcb-crm-filters select{
    height: 32px;
    border-radius: 8px;
    border: 1px solid rgba(15,23,42,.14);
    padding: 0 10px;
    font-weight: 800;
    font-size: .78rem;
    background:#fff;
  }
  .mcb-getdata{
    height: 32px;
    padding: 0 12px;
    border-radius: 8px;
    border: 0;
    background:#ef4444;
    color:#fff;
    font-weight: 1000;
  }

  .mcb-crm-table{
    background: rgba(15,23,42,.02);
    border: 1px solid rgba(15,23,42,.08);
    border-radius: 14px;
    overflow:hidden;
  }
  .mcb-row{
    display:grid;
    grid-template-columns: 48px 1.5fr 1fr 1fr 1fr 1fr;
    gap: 10px;
    padding: 10px 10px;
    font-weight: 800;
    font-size: .78rem;
    color: rgba(15,23,42,.78);
    border-top: 1px solid rgba(15,23,42,.06);
    background:#fff;
  }
  .mcb-row.mcb-head{
    background: rgba(2,6,23,.06);
    font-weight: 1000;
    color: rgba(15,23,42,.85);
    border-top: 0;
  }
  .mcb-row i{
    font-style: normal;
    padding: 3px 8px;
    border-radius: 999px;
    background: rgba(59,130,246,.10);
    border: 1px solid rgba(59,130,246,.18);
    color:#2563eb;
    font-weight: 1000;
  }

  /* dotted points cluster */
  .mcb-dots-cluster{
    position:absolute;
    left: 52%;
    bottom: 66px;
    transform: translateX(-50%);
    display:grid;
    grid-template-columns: repeat(6, 8px);
    gap: 10px 14px;
    opacity: .65;
    z-index: 1;
    pointer-events:none;
  }
  .mcb-dots-cluster span{
    width: 6px; height: 6px; border-radius: 999px;
    background: rgba(59,130,246,.55);
  }

  /* mobile */
  @media (max-width: 991.98px){
    .mcb-flow-stage{ min-height: auto; }
    .mcb-flow-card{ position:relative; top:0; left:0; right:auto; width: 100% !important; height:auto !important; margin: 0 0 18px 0; }
    .mcb-flow-arrows{ display:none; }
    .mcb-dots-cluster{ display:none; }
  }


    .mcb-two-way-chat{
    background:#fff;
    padding: 34px 0 10px;
  }

  .mcb-sec-title{
    margin: 0 0 18px 0;
    font-weight: 1000;
    letter-spacing: -.2px;
    font-size: clamp(1.8rem, 2.6vw, 2.6rem);
    color:#0b1220;
  }

  /* light blue highlight behind title (like screenshot) */
  .mcb-title-hl{
    display:inline-block;
    background: rgba(191, 219, 254, .55);
    padding: .25rem .45rem;
    border-radius: 2px;
  }

  .mcb-chat-points{
    display:grid;
    gap: 18px;
    max-width: 1200px;
  }

  .mcb-point{
    display:grid;
    grid-template-columns: 44px 1fr;
    gap: 18px;
    align-items:flex-start;
    padding: 2px 0;
  }

  /* big yellow arrow */
  .mcb-arrow{
    width: 44px;
    height: 44px;
    display:grid;
    place-items:center;
    font-size: 2.1rem;
    line-height: 1;
    font-weight: 1000;
    color: #f6b800;
    transform: translateY(2px);
  }

  .mcb-point-text p{
    margin: 0;
    font-size: 1.06rem;
    line-height: 1.85rem;
    color: rgba(15,23,42,.78);
    font-weight: 650;
  }

  .mcb-point-text b{
    color: #0f172a;
    font-weight: 900;
  }

  @media (max-width: 576px){
    .mcb-point{
      grid-template-columns: 36px 1fr;
      gap: 12px;
    }
    .mcb-arrow{
      width: 36px;
      height: 36px;
      font-size: 1.85rem;
    }
    .mcb-point-text p{ font-size: 1rem; line-height: 1.7rem; }
  }

.mcb-comm-tools{
  background:#fff;
  padding: 56px 0 40px;
}

/* title */
.mcb-comm-title{
  font-size: clamp(1.8rem, 3vw, 2.6rem);
  font-weight: 1000;
  color:#0b1220;
  margin-bottom: 22px;
}

/* bullet points */
.mcb-comm-points{
  display:flex;
  flex-direction:column;
  gap: 22px;
}

.mcb-comm-item{
  display:flex;
  align-items:flex-start;
  gap: 18px;
}

.mcb-arrow{
  font-size: 2rem;
  color:#f4a400;
  line-height: 1;
}

.mcb-comm-item p{
  margin:0;
  font-size: 1.05rem;
  line-height: 1.8;
  color:#334155;
  font-weight:600;
}

/* right icon column */
.mcb-comm-icons{
  display:flex;
  flex-direction:column;
  gap:18px;
  align-items:flex-start;
}

.mcb-icon-card{
  background:#f8fafc;
  border-radius:12px;
  padding:16px 18px;
  display:flex;
  align-items:center;
  gap:14px;
  width: 280px;
  box-shadow: 0 8px 22px rgba(0,0,0,.05);
  position:relative;
}

/* decorative highlight top card */
.mcb-icon-card:first-child::after{
  content:"";
  position:absolute;
  top:-10px;
  right:-12px;
  width:40px;
  height:40px;
  border-radius:50%;
  background: radial-gradient(circle,#f4a400,transparent 60%);
}

.mcb-icon{
  font-size: 1.6rem;
}

/* lines inside cards */
.mcb-line{
  height:4px;
  background:#cbd5e1;
  border-radius:6px;
  flex:1;
}
.mcb-line.small{
  width:60%;
}

/* responsive */
@media(max-width:991px){
  .mcb-comm-icons{
    margin-top:30px;
    align-items:center;
  }
  .mcb-icon-card{
    width:100%;
    max-width:360px;
  }
}


.mcb-analytics{
  background:#f8fafc;
  padding:70px 0;
}

/* title */
.mcb-analytics-title{
  font-size: clamp(1.8rem,3vw,2.6rem);
  font-weight:1000;
  color:#0b1220;
  margin-bottom:22px;
}

/* bullets */
.mcb-analytics-points{
  display:flex;
  flex-direction:column;
  gap:20px;
}
.mcb-analytics-item{
  display:flex;
  gap:16px;
}
.mcb-analytics-item p{
  margin:0;
  font-size:1.05rem;
  line-height:1.8;
  color:#334155;
  font-weight:600;
}
.mcb-arrow{
  font-size:1.9rem;
  color:#f4a400;
}

/* left visuals */
.mcb-analytics-visual{
  display:flex;
  flex-direction:column;
  gap:20px;
  align-items:flex-start;
}

/* chart */
.mcb-chart-card{
  display:flex;
  gap:12px;
  background:#fff;
  padding:20px;
  border-radius:14px;
  box-shadow:0 10px 28px rgba(0,0,0,.06);
  align-items:flex-end;
}
.mcb-bar{
  width:26px;
  background:linear-gradient(180deg,#1f3b63,#3b82f6);
  border-radius:6px;
}

/* stats */
.mcb-stats{
  display:flex;
  gap:16px;
}
.mcb-stat{
  background:#fff;
  padding:18px 22px;
  border-radius:12px;
  box-shadow:0 8px 20px rgba(0,0,0,.06);
}
.mcb-stat h3{
  margin:0;
  font-weight:900;
  color:#1f3b63;
}
.mcb-stat p{
  margin:0;
  font-size:.9rem;
  color:#64748b;
}

/* responsive */
@media(max-width:991px){
  .mcb-analytics-visual{
    margin-bottom:30px;
    align-items:center;
  }
}


.mcb-landing-features{
  background:#f8fafc;
  padding:70px 0;
}

/* heading */
.mcb-landing-title{
  font-size: clamp(1.9rem,3vw,2.8rem);
  font-weight:1000;
  text-align:center;
  margin-bottom:40px;
  color:#0b1220;
}

/* feature cards */
.mcb-feature-card{
  background:#fff;
  border-radius:16px;
  padding:28px 24px;
  margin-bottom:28px;
  box-shadow:0 10px 26px rgba(0,0,0,.06);
  transition:.25s ease;
  height:100%;
}

.mcb-feature-card:hover{
  transform:translateY(-6px);
  box-shadow:0 18px 36px rgba(0,0,0,.08);
}

.mcb-feature-icon{
  font-size:28px;
  margin-bottom:14px;
}

.mcb-feature-card h4{
  font-weight:800;
  margin-bottom:10px;
  color:#1f2937;
}

.mcb-feature-card p{
  margin:0;
  font-size:.95rem;
  line-height:1.7;
  color:#64748b;
}

/* responsive */
@media(max-width:767px){
  .mcb-landing-title{
    text-align:left;
  }
}


  .mcb-kf-tiles{
    padding: 46px 0 70px;
    background:#ffffff;
  }

  .mcb-tile{
    border-radius: 28px;
    padding: 34px 34px;
    min-height: 260px;
    box-shadow: 0 18px 44px rgba(2,6,23,.06);
    border: 1px solid rgba(15,23,42,.08);
  }

  .mcb-tile-title{
    font-weight: 1000;
    font-size: clamp(1.25rem, 1.5vw, 1.65rem);
    margin: 0 0 22px 0;
    color:#0f172a;
  }

  .mcb-tile-item{
    display:flex;
    gap: 16px;
    align-items:flex-start;
    margin: 18px 0;
  }

  .mcb-tile-item p{
    margin:0;
    color:#334155;
    font-weight: 600;
    line-height: 1.75;
    font-size: 1.05rem;
    max-width: 560px;
  }

  /* tick icon box */
  .mcb-tick{
    width: 52px;
    height: 52px;
    border-radius: 16px;
    display:grid;
    place-items:center;
    flex: 0 0 auto;
    box-shadow: 0 12px 26px rgba(2,6,23,.10);
  }
  .mcb-tick svg{ width: 30px; height: 30px; }

  /* tile backgrounds like screenshot */
  .mcb-tile-blue{  background:#eaf3ff; }
  .mcb-tile-green{ background:#eefeeb; }
  .mcb-tile-pink{  background:#ffe9ea; }
  .mcb-tile-peach{ background:#fdebdc; }

  /* tick colors */
  .mcb-tick-blue{  color:#1d4ed8; background:rgba(29,78,216,.10); }
  .mcb-tick-green{ color:#16a34a; background:rgba(22,163,74,.10); }
  .mcb-tick-pink{  color:#ef4444; background:rgba(239,68,68,.10); }
  .mcb-tick-peach{ color:#ef4444; background:rgba(239,68,68,.10); }

  @media (max-width: 991.98px){
    .mcb-tile{ padding: 26px 22px; border-radius: 22px; }
    .mcb-tile-item p{ font-size: 1rem; }
    .mcb-tick{ width: 48px; height: 48px; border-radius: 14px; }
  }


.mcb-wa-features{
  padding:80px 0;
  background:#f8fafc;
}

.mcb-wa-title{
  font-size: clamp(1.8rem,3vw,2.5rem);
  font-weight:1000;
  margin-bottom:40px;
  color:#0f172a;
}

.mcb-wa-item{
  display:flex;
  gap:18px;
  margin-bottom:28px;
  align-items:flex-start;
}

.mcb-wa-icon{
  width:48px;
  height:48px;
  border-radius:14px;
  background:rgba(34,197,94,.12);
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:22px;
  flex-shrink:0;
}

.mcb-wa-item h5{
  font-weight:800;
  margin-bottom:6px;
  color:#0f172a;
}

.mcb-wa-item p{
  margin:0;
  color:#475569;
  line-height:1.7;
}

/* right visual card */
.mcb-wa-visual{
  display:flex;
  justify-content:center;
}

.mcb-wa-card{
  background:#ffffff;
  border-radius:24px;
  padding:40px 30px;
  box-shadow:0 25px 60px rgba(2,6,23,.08);
  max-width:420px;
  text-align:left;
}

.mcb-wa-badge{
  background:#25D366;
  color:#fff;
  padding:8px 16px;
  border-radius:50px;
  font-size:.9rem;
  font-weight:700;
  display:inline-block;
  margin-bottom:20px;
}

.mcb-wa-card ul{
  list-style:none;
  padding:0;
  margin:0;
}

.mcb-wa-card li{
  margin-bottom:12px;
  font-weight:600;
  color:#334155;
}

@media(max-width:991px){
  .mcb-wa-features{
    padding:60px 0;
  }
  .mcb-wa-visual{
    margin-top:40px;
  }
}


/* Section */
.mcb-next{
  padding: 70px 0;
  background: #ffffff;
}

/* Big rounded wrapper like your hero */
.mcb-next-wrap{
  border-radius: 36px;
  padding: 60px 52px;
  background: radial-gradient(1200px 500px at 15% 0%, rgba(99,102,241,.22), transparent 60%),
              radial-gradient(900px 500px at 85% 20%, rgba(59,130,246,.16), transparent 55%),
              linear-gradient(135deg, rgba(79,70,229,.06), rgba(2,132,199,.05));
  border: 1px solid rgba(15,23,42,.08);
  box-shadow: 0 25px 65px rgba(2,6,23,.08);
}

/* Heading */
.mcb-next-head h2{
  font-size: clamp(1.9rem, 3vw, 2.6rem);
  line-height: 1.2;
  font-weight: 1000;
  color: #0f172a;
  margin: 0 0 12px;
}
.mcb-next-head h2 span{
  color: #4f46e5;
}
.mcb-next-head p{
  margin: 0 0 34px;
  max-width: 820px;
  color: #475569;
  font-size: 1.05rem;
  line-height: 1.8;
}

/* Cards */
.mcb-next-card{
  height: 100%;
  border-radius: 22px;
  padding: 26px 22px;
  background: rgba(255,255,255,.85);
  border: 1px solid rgba(15,23,42,.08);
  box-shadow: 0 18px 45px rgba(2,6,23,.06);
  transition: transform .18s ease, box-shadow .18s ease;
}
.mcb-next-card:hover{
  transform: translateY(-4px);
  box-shadow: 0 26px 60px rgba(2,6,23,.10);
}
.mcb-next-card h4{
  margin: 14px 0 8px;
  font-size: 1.15rem;
  font-weight: 900;
  color: #0f172a;
}
.mcb-next-card p{
  margin: 0;
  color: #475569;
  line-height: 1.7;
}

/* Icon pill */
.mcb-ico{
  width: 54px;
  height: 54px;
  border-radius: 16px;
  background: rgba(79,70,229,.10);
  color: #4f46e5;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}
.mcb-ico svg{
  width: 26px;
  height: 26px;
}

/* CTA */
.mcb-next-cta{
  margin-top: 34px;
  display: flex;
  align-items: center;
  gap: 18px;
  flex-wrap: wrap;
}
.mcb-btn{
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 14px 22px;
  border-radius: 14px;
  background: #fbbf24; /* matches your yellow CTA vibe */
  color: #0b1220;
  font-weight: 900;
  text-decoration: none;
  box-shadow: 0 18px 40px rgba(251,191,36,.35);
  transition: transform .18s ease, box-shadow .18s ease;
}
.mcb-btn:hover{
  transform: translateY(-2px);
  box-shadow: 0 22px 55px rgba(251,191,36,.45);
}
.mcb-note{
  color: #334155;
  font-weight: 700;
}

/* Responsive */
@media (max-width: 991px){
  .mcb-next-wrap{ padding: 46px 22px; border-radius: 28px; }
}

.mcb-footer{
  background:#000;
  color:#fff;
  padding: 46px 0 10px;
}

/* Brand */
.mcb-footer-logo{ display:flex; gap:6px; }
.mcb-footer-logo span{
  width:42px; height:42px; border-radius:50%;
  display:flex; align-items:center; justify-content:center;
  font-weight:900; font-size:18px; color:#fff;
}
.mcb-footer-logo .b1{ background:#e11d48; }
.mcb-footer-logo .b2{ background:#f59e0b; }
.mcb-footer-logo .b3{ background:#2563eb; }

.mcb-footer-brand{
  letter-spacing:.20em;
  font-weight:800;
  font-size:12px;
  opacity:.95;
}

/* Text */
.mcb-footer-text{
  font-size: 18px;
  line-height: 2.15rem;
  opacity:.92;
  max-width: 520px;
  margin: 18px 0 0;
}

.mcb-footer-subtitle{
  font-size: 18px;
  opacity:.92;
}

/* Contact */
.mcb-footer-contact{ display:flex; flex-direction:column; gap: 14px; margin-top: 16px; }
.mcb-footer-contact-item{
  display:flex; gap: 14px; align-items:center;
  color:#fff; text-decoration:none;
  font-size: 22px;
  font-weight: 700;
}
.mcb-footer-contact-item .ic{
  width:44px; height:44px; border-radius: 999px;
  display:flex; align-items:center; justify-content:center;
  background: rgba(255,255,255,.10);
  border: 1px solid rgba(255,255,255,.10);
}
.mcb-footer-contact-item:hover{ opacity:.9; }

/* Columns */
.mcb-footer-title{
  font-size: 28px;
  font-weight: 900;
  margin-bottom: 18px;
}

.mcb-footer-links{
  list-style:none;
  padding:0; margin:0;
  display:flex; flex-direction:column;
  gap: 16px;
}

.mcb-footer-links a{
  color: rgba(255,255,255,.92);
  text-decoration:none;
  font-size: 20px;
  font-weight: 600;
}
.mcb-footer-links a:hover{
  color:#fff;
  text-decoration: underline;
}

/* ISO */
.mcb-iso-badge{
  display:flex; align-items:center; gap: 16px;
  width: 100%;
  max-width: 240px;
  padding: 18px 16px;
  border: 1px solid rgba(255,255,255,.12);
  border-radius: 14px;
  background: rgba(255,255,255,.04);
}
.mcb-iso-badge .iso-left{
  font-weight: 1000;
  font-size: 42px;
  line-height: 1;
  letter-spacing:.05em;
}
.mcb-iso-badge .iso-right{
  border-left: 2px solid rgba(255,255,255,.30);
  padding-left: 14px;
}
.mcb-iso-badge .l1{ font-weight: 800; opacity:.95; }
.mcb-iso-badge .l2{ font-weight: 900; font-size: 18px; }
.mcb-iso-badge .l3{ font-weight: 700; opacity:.9; }

/* Bottom */
.mcb-footer-hr{
  border-color: rgba(255,255,255,.12);
  margin: 32px 0 18px;
}

.mcb-footer-copy{
  opacity:.85;
  font-weight: 600;
}

.mcb-footer-mini{
  display:flex; align-items:center; gap: 10px;
  opacity:.85;
}
.mcb-footer-mini a{ color:#fff; text-decoration:none; font-weight:600; }
.mcb-footer-mini a:hover{ text-decoration: underline; }
.mcb-footer-mini .dot{ opacity:.55; }

/* Responsive */
@media (max-width: 991.98px){
  .mcb-footer-title{ font-size: 22px; }
  .mcb-footer-links a{ font-size: 16px; }
  .mcb-footer-text{ font-size: 16px; line-height: 1.9rem; }
  .mcb-footer-contact-item{ font-size: 18px; }
}


/* 🔔 MCB Ticker Styling */
.mcb-ticker-wrapper {
  display: flex;
  align-items: center;
  background: linear-gradient(90deg, #111827, #1f2937);
  border-top: 1px solid rgba(255,255,255,.08);
  border-bottom: 1px solid rgba(255,255,255,.08);
  overflow: hidden;
  height: 45px;
}

.mcb-ticker-label {
  background: #2563eb;
  color: #fff;
  padding: 0 20px;
  font-weight: 600;
  height: 100%;
  display: flex;
  align-items: center;
  white-space: nowrap;
}

.mcb-ticker {
  flex: 1;
  overflow: hidden;
  position: relative;
}

.mcb-ticker-track {
  display: flex;
  gap: 60px;
  white-space: nowrap;
  animation: tickerScroll 25s linear infinite;
}

.mcb-ticker-track span {
  color: #e5e7eb;
  font-size: 14px;
  font-weight: 500;
}

/* Smooth scrolling animation */
@keyframes tickerScroll {
  0% { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}

/* Pause on hover */
.mcb-ticker:hover .mcb-ticker-track {
  animation-play-state: paused;
}

/* ✅ Ticker wrapper */
.mcb-ticker-wrap{
  display:flex;
  align-items:center;
  height:46px;
  overflow:hidden;
  border-top:1px solid rgba(255,255,255,.08);
  border-bottom:1px solid rgba(255,255,255,.08);
  background: linear-gradient(90deg, #0b1220, #111827);
}

/* label */
.mcb-ticker-label{
  height:100%;
  display:flex;
  align-items:center;
  gap:10px;
  padding:0 18px;
  white-space:nowrap;
  color:#fff;
  font-weight:700;
  background:#2563eb;
}

/* viewport */
.mcb-ticker{
  flex:1;
  overflow:hidden;
  position:relative;
}

/* marquee container */
.mcb-marquee{
  display:flex;
  width: max-content;
  will-change: transform;
  animation: mcb-marquee 22s linear infinite;
}

/* groups */
.mcb-marquee__group{
  display:flex;
  align-items:center;
  gap:60px;
  padding-left:60px; /* spacing at start */
  white-space:nowrap;
}

/* text */
.mcb-marquee__group span{
  color:#e5e7eb;
  font-size:14px;
  font-weight:600;
}

/* ✅ keyframes: move one full group width */
@keyframes mcb-marquee{
  0%   { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}

/* pause on hover */
.mcb-ticker-wrap:hover .mcb-marquee{
  animation-play-state: paused;
}

/* reduced motion accessibility */
@media (prefers-reduced-motion: reduce){
  .mcb-marquee{ animation:none; }
}

  </style>
</head>

<body>

<nav class="navbar navbar-expand-lg mcb-navbar">
  <div class="container py-2">

    <!-- Left Logo -->
    <a class="mcb-brand" href="#">
      <span class="mcb-brand-badge">MCB</span>
      <span>
        MyClassboard
        <small>School ERP & Learning Platform</small>
      </span>
    </a>

    <!-- Mobile toggle -->
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mcbNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Right menu -->
    <div class="collapse navbar-collapse" id="mcbNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 mt-3 mt-lg-0">

        <!-- ABOUT -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">About</a>

          <div class="dropdown-menu mega">
            <div class="mega-head">
              <div class="title"><i class="bi bi-info-circle"></i> About MyClassboard</div>
              <div class="hint">Know the story, people & support</div>
            </div>

            <div class="mega-pad">
              <div class="row g-2">
                <div class="col-md-6">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-stars"></i></div>
                    <div><h6>Why MyClassboard</h6><p>What makes MCB the preferred platform for schools.</p></div>
                  </a>
                </div>
                <div class="col-md-6">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-clock-history"></i></div>
                    <div><h6>Our Journey</h6><p>Milestones, evolution, and growth timeline.</p></div>
                  </a>
                </div>
                <div class="col-md-6">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-envelope-paper"></i></div>
                    <div><h6>News Letter</h6><p>Product updates, releases and school success stories.</p></div>
                  </a>
                </div>
                <div class="col-md-6">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-people"></i></div>
                    <div><h6>Team</h6><p>The people building MCB with passion & purpose.</p></div>
                  </a>
                </div>
                <div class="col-md-6">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-diagram-3"></i></div>
                    <div><h6>Channel Partner</h6><p>Join our partner network & scale school transformation.</p></div>
                  </a>
                </div>
                <div class="col-md-6">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-headset"></i></div>
                    <div><h6>Customer Support</h6><p>Helpdesk, onboarding and quick resolution center.</p></div>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </li>

        <!-- PRODUCTS -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Products</a>

          <div class="dropdown-menu mega">
            <div class="mega-head">
              <div class="title"><i class="bi bi-box-seam"></i> Products</div>
              <div class="hint">Explore modules & platforms</div>
            </div>

            <div class="mega-pad">
              <div class="mega-grid">

                <!-- Left: main product categories -->
                <div class="row g-2">
                  <div class="col-12">
                    <a class="mcb-cardlink js-flyout" href="#" data-flyout="erp">
                      <div class="mcb-ic"><i class="bi bi-building-gear"></i></div>
                      <div>
                        <h6>ERP <span class="subtle-pill"><i class="bi bi-arrow-right"></i> Hover</span></h6>
                        <p>Core school operations: SIS, documents, transport, more.</p>
                      </div>
                    </a>
                  </div>

                  <div class="col-12">
                    <a class="mcb-cardlink js-flyout" href="#" data-flyout="finance">
                      <div class="mcb-ic"><i class="bi bi-cash-coin"></i></div>
                      <div>
                        <h6>FINANCE <span class="subtle-pill"><i class="bi bi-arrow-right"></i> Hover</span></h6>
                        <p>Budgeting, banking, fees, expenses & transparency.</p>
                      </div>
                    </a>
                  </div>

                  <div class="col-12">
                    <a class="mcb-cardlink js-flyout" href="#" data-flyout="admission">
                      <div class="mcb-ic"><i class="bi bi-person-plus"></i></div>
                      <div>
                        <h6>ADMISSION <span class="subtle-pill"><i class="bi bi-arrow-right"></i> Hover</span></h6>
                        <p>Lead-to-enrollment with CRM-driven admissions.</p>
                      </div>
                    </a>
                  </div>

                  <div class="col-12">
                    <a class="mcb-cardlink js-flyout" href="#" data-flyout="hr">
                      <div class="mcb-ic"><i class="bi bi-person-badge"></i></div>
                      <div>
                        <h6>HR <span class="subtle-pill"><i class="bi bi-arrow-right"></i> Hover</span></h6>
                        <p>Employees, assessments, feedback & payroll compliance.</p>
                      </div>
                    </a>
                  </div>

                  <div class="col-12">
                    <a class="mcb-cardlink js-flyout" href="#" data-flyout="lms">
                      <div class="mcb-ic"><i class="bi bi-mortarboard"></i></div>
                      <div>
                        <h6>LMS <span class="subtle-pill"><i class="bi bi-arrow-right"></i> Hover</span></h6>
                        <p>Teaching plans, exams, content & curriculum gradebooks.</p>
                      </div>
                    </a>
                  </div>

                  <div class="col-12">
                    <a class="mcb-cardlink js-flyout" href="#" data-flyout="connect">
                      <div class="mcb-ic"><i class="bi bi-chat-dots"></i></div>
                      <div>
                        <h6>CONNECT <span class="subtle-pill"><i class="bi bi-arrow-right"></i> Hover</span></h6>
                        <p>SMS, WhatsApp, email, wall, calls, alerts & gallery.</p>
                      </div>
                    </a>
                  </div>

                  <div class="col-12">
                    <a class="mcb-cardlink" href="#">
                      <div class="mcb-ic"><i class="bi bi-robot"></i></div>
                      <div>
                        <h6>VED AI</h6>
                        <p>AI-powered automation & smart education workflows.</p>
                      </div>
                    </a>
                  </div>

                  <div class="col-12">
                    <a class="mcb-cardlink" href="#">
                      <div class="mcb-ic"><i class="bi bi-grid"></i></div>
                      <div>
                        <h6>EXPLORE ALL PRODUCTS</h6>
                        <p>Browse the complete product suite in one view.</p>
                      </div>
                    </a>
                  </div>
                </div>

                <!-- Right: flyout details -->
                <div class="flyout-wrap">
                  <div class="flyout-title"><i class="bi bi-arrow-repeat"></i> Product Details</div>

                  <!-- ERP -->
                  <div class="flyout-list flyout-panel" id="flyout-erp">
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">🎓</div><div><h6>SIS</h6><p>Effortless student data management and analysis.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">📜</div><div><h6>Certificates</h6><p>Automated certificate issuance and management.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">👤</div><div><h6>Student Profile</h6><p>Complete student profile and collaboration ecosystem.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">📁</div><div><h6>Digital Document Library</h6><p>Easy document access and management.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">🛠️</div><div><h6>School Services</h6><p>School services and requests in one place.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">📦</div><div><h6>Inventory</h6><p>Streamlined school resource management.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">📚</div><div><h6>Library</h6><p>Seamless access to vast digital resources.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">✅</div><div><h6>SQAA</h6><p>Facilitates academic excellence and feedback.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">🏆</div><div><h6>School Achievements</h6><p>Showcasing school milestones and successes.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">🧩</div><div><h6>Dynamic Forms</h6><p>Customizable data collection for school needs.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">🏠</div><div><h6>Hostel</h6><p>Simplified hostel administration and communication.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">🤝</div><div><h6>Alumni Management</h6><p>Foster lifelong connections and engagement.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">🔔</div><div><h6>Automated Alerts</h6><p>Real-time notifications for important events.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">🚌</div><div><h6>Transport</h6><p>Safer & smarter transport management.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">🧑‍⚕️</div><div><h6>Concerns</h6><p>Prompt addressing of student concerns.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">🏢</div><div><h6>Franchise</h6><p>Centralized oversight for multiple locations.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic">🗳️</div><div><h6>Student Council</h6><p>Student Council.</p></div></a>
                  </div>

                  <!-- FINANCE -->
                  <div class="flyout-list flyout-panel d-none" id="flyout-finance">
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-bar-chart"></i></div><div><h6>Finance</h6><p>Simplify budgeting, reporting, and transparency in school finances.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-bag"></i></div><div><h6>School Store</h6><p>Manage merchandise and transactions for convenience.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-bank"></i></div><div><h6>Connected Banking</h6><p>Seamlessly integrate banking processes.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-receipt"></i></div><div><h6>PDC Management</h6><p>Simplify Post-Dated Cheque handling.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-wallet2"></i></div><div><h6>Expenses</h6><p>Track and manage expenses efficiently.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-mortarboard"></i></div><div><h6>Student Loans</h6><p>Streamline student financial assistance programs.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-cup-hot"></i></div><div><h6>Canteen</h6><p>Enhance cafeteria operations with cashless transactions.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-gear"></i></div><div><h6>School Services</h6><p>Centralize access to school services for convenience.</p></div></a>
                  </div>

                  <!-- ADMISSION -->
                  <div class="flyout-list flyout-panel d-none" id="flyout-admission">
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-funnel"></i></div><div><h6>Lead Management</h6><p>Efficiently handle potential leads for admissions.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-heart"></i></div><div><h6>Lead Nurturing</h6><p>Cultivate relationships with prospective students.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-megaphone"></i></div><div><h6>Campaigns Management</h6><p>Strategically plan and execute marketing campaigns.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-lightning-charge"></i></div><div><h6>Admission Plus CRM</h6><p>Boost enrollment efficiency with intelligent CRM solutions.</p></div></a>
                  </div>

                  <!-- HR -->
                  <div class="flyout-list flyout-panel d-none" id="flyout-hr">
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-person-lines-fill"></i></div><div><h6>HR</h6><p>Centralize employee management and documentation.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-clipboard-check"></i></div><div><h6>Staff Assessment</h6><p>Objective, outcome-based staff evaluations.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-collection"></i></div><div><h6>Staff Wall</h6><p>Announcements and achievements for engagement.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-emoji-smile"></i></div><div><h6>Praises & Feedback</h6><p>Peer recognition and growth feedback loops.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-cash-stack"></i></div><div><h6>HR Plus</h6><p>Accurate salary processing and compliance.</p></div></a>
                  </div>

                  <!-- LMS -->
                  <div class="flyout-list flyout-panel d-none" id="flyout-lms">
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-clipboard-data"></i></div><div><h6>Assessments</h6><p>Evaluate student progress and understanding effectively.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-people"></i></div><div><h6>Collaborative Learning</h6><p>Fostering teamwork and knowledge sharing.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-diagram-2"></i></div><div><h6>Blooms Taxonomy</h6><p>Enhance teaching with cognitive development.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-balloon"></i></div><div><h6>Preschool</h6><p>Tailored curriculum and activities for early learners.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-journal-bookmark"></i></div><div><h6>Course Management</h6><p>Access rich educational resources easily.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-map"></i></div><div><h6>Teaching Plan</h6><p>Empower educators with comprehensive plans.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-laptop"></i></div><div><h6>Online Exams</h6><p>Conduct exams anytime, anywhere with advanced online tools.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-controller"></i></div><div><h6>Games and PET</h6><p>Promote physical education engagement.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-flower1"></i></div><div><h6>Montessori Schools</h6><p>Integration of Montessori principles for holistic development.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-google"></i></div><div><h6>GSuite</h6><p>Transforming student experiences for streamlined student wall management.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-camera-video"></i></div><div><h6>Online Classes</h6><p>Facilitate seamless remote learning.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-journal-check"></i></div><div><h6>State & CBSE Grade Book</h6><p>Manage grades seamlessly for State and CBSE curriculums.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-award"></i></div><div><h6>IB Grade Book</h6><p>Manage IB grading accurately, aligning with standards.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-building"></i></div><div><h6>Higher Ed Colleges</h6><p>Optimizes academic management, assessments, and tracking for institutions.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-clipboard2-heart"></i></div><div><h6>Holistic Report Card</h6><p>Track student growth with a comprehensive assessment tool.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-folder2-open"></i></div><div><h6>Content Management</h6><p>Effortlessly manage and distribute your content across platforms.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-check2-square"></i></div><div><h6>Objective Exams</h6><p>Quick, reliable, and precise assessments for objective-based testing.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-journal-text"></i></div><div><h6>Cambridge Grade Book</h6><p>Track Cambridge curriculum seamlessly.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-pencil-square"></i></div><div><h6>Assignment</h6><p>Evaluate student progress and understanding effectively.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-cpu"></i></div><div><h6>Examcell</h6><p>AI-powered question paper creation.</p></div></a>
                  </div>

                  <!-- CONNECT -->
                  <div class="flyout-list flyout-panel d-none" id="flyout-connect">
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-chat-square-text"></i></div><div><h6>SMS</h6><p>Instant updates for efficient communication.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-journal"></i></div><div><h6>Diary</h6><p>Organize tasks and promote accountability.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-bell"></i></div><div><h6>Notifications</h6><p>Stay updated with real-time alerts.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-whatsapp"></i></div><div><h6>WhatsApp</h6><p>Foster community engagement with instant messaging.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-megaphone"></i></div><div><h6>Announcements</h6><p>Broadcast important news effectively.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-collection"></i></div><div><h6>Student Wall</h6><p>Transforming student experiences for streamlined student wall management.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-envelope"></i></div><div><h6>Email</h6><p>Reliable communication for important updates.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-calendar3"></i></div><div><h6>School Calendar</h6><p>Keep everyone informed about events.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-telephone"></i></div><div><h6>Click to Call</h6><p>Stay in touch with important updates</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-voicemail"></i></div><div><h6>Voice Calls</h6><p>Effective delivery of urgent messages.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-images"></i></div><div><h6>Photo Gallery</h6><p>Showcase memorable moments and highlights.</p></div></a>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </li>

        <!-- SOLUTIONS -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Solutions</a>

          <div class="dropdown-menu mega">
            <div class="mega-head">
              <div class="title"><i class="bi bi-lightbulb"></i> Solutions</div>
              <div class="hint">Security, apps & curriculum</div>
            </div>

            <div class="mega-pad">
              <div class="mega-grid">
                <div class="row g-2">
                  <div class="col-12">
                    <a class="mcb-cardlink js-sol-flyout" href="#" data-flyout="safety">
                      <div class="mcb-ic"><i class="bi bi-shield-check"></i></div>
                      <div><h6>SAFTEY AND SECURITY</h6><p>Campus safety systems & controls.</p></div>
                    </a>
                  </div>
                  <div class="col-12">
                    <a class="mcb-cardlink js-sol-flyout" href="#" data-flyout="apps">
                      <div class="mcb-ic"><i class="bi bi-phone"></i></div>
                      <div><h6>MOBILE APPS</h6><p>Parent/Admin/Pre-admission apps.</p></div>
                    </a>
                  </div>
                  <div class="col-12">
                    <a class="mcb-cardlink js-sol-flyout" href="#" data-flyout="curriculum">
                      <div class="mcb-ic"><i class="bi bi-journals"></i></div>
                      <div><h6>BASED ON CURRICULUM</h6><p>CBSE/IB/Cambridge/Montessori etc.</p></div>
                    </a>
                  </div>
                  <div class="col-12">
                    <a class="mcb-cardlink" href="#">
                      <div class="mcb-ic"><i class="bi bi-grid-3x3-gap"></i></div>
                      <div><h6>EXPLORE ALL SOLUTIONS</h6><p>See the full solution set.</p></div>
                    </a>
                  </div>
                </div>

                <div class="flyout-wrap">
                  <div class="flyout-title"><i class="bi bi-arrow-repeat"></i> Solution Details</div>

                  <div class="flyout-list sol-panel" id="sol-safety">
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-geo-alt"></i></div><div><h6>VTS</h6><p>Real-time vehicle tracking system for campus security.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-hospital"></i></div><div><h6>Infirmary</h6><p>Efficient management of medical records and services.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-upc-scan"></i></div><div><h6>RFID Technology</h6><p>Streamline access control and asset tracking.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-person-check"></i></div><div><h6>Visitor Management</h6><p>Enhance campus security with streamlined visitor protocols.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-check2-circle"></i></div><div><h6>SQAA</h6><p>Facilitates academic excellence and feedback.</p></div></a>
                  </div>

                  <div class="flyout-list sol-panel d-none" id="sol-apps">
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-people"></i></div><div><h6>Parent Apps</h6><p>Empower parents with school updates and student progress, fostering engagement.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-person-gear"></i></div><div><h6>Smart school app for Admins</h6><p>Streamline access control and asset tracking.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-file-earmark-arrow-up"></i></div><div><h6>Pre-Admission Mobile App</h6><p>Ensures accurate data collection, seamless document uploads, and streamlined application management—all in one platform.</p></div></a>
                  </div>

                  <div class="flyout-list sol-panel d-none" id="sol-curriculum">
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-balloon"></i></div><div><h6>Preschool</h6><p>Tailored curriculum and activities for early learners.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-journal-check"></i></div><div><h6>State & CBSE Grade Book</h6><p>Efficiently manage grades & assessments with our integrated state & CBSE gradebook.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-award"></i></div><div><h6>IB Schools</h6><p>Comprehensive support tailored to International Baccalaureate curriculum.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-building"></i></div><div><h6>Higher Ed Colleges</h6><p>Optimizes academic management, assessments, and tracking for institutions.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-journal-text"></i></div><div><h6>Cambridge Schools</h6><p>Specialized tools for tracking Cambridge curriculum progress.</p></div></a>
                    <a class="mcb-cardlink" href="#"><div class="mcb-ic"><i class="bi bi-flower1"></i></div><div><h6>Montessori Schools</h6><p>Integration of Montessori principles for holistic development.</p></div></a>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </li>

        <!-- INTEGRATION -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Integration</a>

          <div class="dropdown-menu mega">
            <div class="mega-head">
              <div class="title"><i class="bi bi-plug"></i> Integration</div>
              <div class="hint">Connect your favorite tools</div>
            </div>

            <div class="mega-pad">
              <div class="row g-2">
                <div class="col-lg-3">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-camera-video"></i></div>
                    <div><h6>LMS INTEGRATION</h6><p>Zoom, Google Meet</p></div>
                  </a>
                </div>
                <div class="col-lg-3">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-person-plus"></i></div>
                    <div><h6>ADMISSIONS INTEGRATION</h6><p>LeadSquare CRM, Meritto</p></div>
                  </a>
                </div>
                <div class="col-lg-3">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-credit-card"></i></div>
                    <div><h6>PAYMENT INTEGRATION</h6><p>Tally, PG</p></div>
                  </a>
                </div>
                <div class="col-lg-3">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-fingerprint"></i></div>
                    <div><h6>ATTENDANCE INTEGRATION</h6><p>Biometrics, RFID</p></div>
                  </a>
                </div>

                <div class="col-12">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-grid-1x2"></i></div>
                    <div><h6>EXPLORE ALL INTEGRATION</h6><p>Browse all integrations in one place.</p></div>
                  </a>
                </div>
              </div>

              <hr class="my-3" style="border-color: rgba(148,163,184,.14);">

              <div class="row g-2">
                <div class="col-md-6">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-camera-video"></i></div>
                    <div><h6>Zoom</h6><p>Evaluate student progress and understanding effectively.</p></div>
                  </a>
                </div>
                <div class="col-md-6">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-google"></i></div>
                    <div><h6>Google Meet</h6><p>Empower educators with comprehensive plans.</p></div>
                  </a>
                </div>

                <div class="col-md-6">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-diagram-3"></i></div>
                    <div><h6>Lead Square CRM</h6><p>Instant updates for efficient communication.</p></div>
                  </a>
                </div>
                <div class="col-md-6">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-inboxes"></i></div>
                    <div><h6>Meritto</h6><p>Reliable communication for important updates.</p></div>
                  </a>
                </div>

                <div class="col-md-6">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-calculator"></i></div>
                    <div><h6>Tally</h6><p>Instant updates for efficient communication.</p></div>
                  </a>
                </div>
                <div class="col-md-6">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-credit-card-2-front"></i></div>
                    <div><h6>PG</h6><p>Foster community engagement with instant messaging.</p></div>
                  </a>
                </div>

                <div class="col-md-6">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-fingerprint"></i></div>
                    <div><h6>Biometrics</h6><p>Instant updates for efficient communication.</p></div>
                  </a>
                </div>
                <div class="col-md-6">
                  <a class="mcb-cardlink" href="#">
                    <div class="mcb-ic"><i class="bi bi-upc-scan"></i></div>
                    <div><h6>RFID</h6><p>Foster community engagement with instant messaging.</p></div>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </li>

        <!-- BLOG -->
        <li class="nav-item">
          <a class="nav-link" href="#">Blog</a>
        </li>

        <!-- CTA -->
        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
          <a class="btn btn-demo w-100 w-lg-auto" href="#">
            <i class="bi bi-calendar2-check me-1"></i> Book a Demo
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<section class="mcb-hero">
  <!-- breadcrumb (optional) -->
  <div class="mcb-crumb">
    <div class="container">
      <span>Home</span> <span class="sep">/</span> <span class="active">Admission Plus CRM</span>
    </div>
  </div>

  <div id="mcbHero"
       class="carousel slide carousel-fade"
       data-bs-ride="carousel"
       data-bs-interval="5000"
       data-bs-pause="false"
       data-bs-touch="true">

    <div class="carousel-inner">

      <!-- ✅ SLIDE 1 (FULL PAGE FEEL + TEXT ON RIGHT) -->
      <div class="carousel-item active">
        <div class="mcb-slide mcb-slide-adm">
          <div class="container mcb-slide-pad">
            <div class="mcb-adm-grid">

              <!-- LEFT: your image (img_1.webp) -->
              <div class="mcb-adm-left">
                <img class="mcb-adm-art" src="images/img.webp" alt="Admission Plus CRM">
              </div>

              <!-- RIGHT: same text -->
              <div class="mcb-adm-right">
                <h1 class="mcb-adm-title">Admission Plus CRM</h1>

                <div class="mcb-adm-points">
                  <div class="pt"><span class="arr">➜</span> Free chatbot on your school websites</div>
                  <div class="pt"><span class="arr">➜</span> Unlimited 2-way chat facility with admission counsellors</div>
                  <div class="pt"><span class="arr">➜</span> Pre Admission mobile app</div>
                  <div class="pt"><span class="arr">➜</span> Single landing page for admissions enquiries, tracking, document uploads & payments</div>
                  <div class="pt"><span class="arr">➜</span> UTM parameters</div>
                </div>
              </div>

            </div>
          </div>

          <a class="mcb-enquiry" href="#" aria-label="MCB Enquiry">
            <div class="logo">MCB</div>
            <div class="txt">Enquiry</div>
          </a>
        </div>
      </div>

      <!-- ✅ SLIDE 2 (FULL IMAGE COVER) -->
      <div class="carousel-item">
        <div class="mcb-slide mcb-slide-ved">
          <img class="mcb-ved-art" src="images/img_2.png" alt="Ved AI">
          <div class="mcb-ved-overlay"></div>

          <a class="mcb-enquiry" href="#" aria-label="MCB Enquiry">
            <div class="logo">MCB</div>
            <div class="txt">Enquiry</div>
          </a>
        </div>
      </div>

    </div>

    <!-- dots -->
    <div class="carousel-indicators mcb-dots">
      <button type="button" data-bs-target="#mcbHero" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#mcbHero" data-bs-slide-to="1" aria-label="Slide 2"></button>
    </div>

    <!-- arrows -->
    <button class="carousel-control-prev mcb-arrow" type="button" data-bs-target="#mcbHero" data-bs-slide="prev" aria-label="Previous">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next mcb-arrow" type="button" data-bs-target="#mcbHero" data-bs-slide="next" aria-label="Next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>

  </div>
</section>


<section class="mcb-feature-section">
  <div class="container">
    <div class="row align-items-start g-4">
      <!-- LEFT TEXT -->
      <div class="col-lg-7">
        <h2 class="mcb-feature-kicker">Key Features:</h2>

        <h3 class="mcb-feature-title">
          <span class="hl">Pre Admission Mobile App</span>
        </h3>

        <p class="mcb-feature-desc">
          Here is a list of school branches with detailed addresses, contact numbers,
          and email addresses to provide transparency and ease of communication for parents.
        </p>
      </div>

      <!-- RIGHT IMAGE -->
      <div class="col-lg-5">
        <div class="mcb-feature-media">
          <!-- ✅ replace with your phone image path -->
          <img src="images/mob_1.png" alt="Pre Admission Mobile App">
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ===============================
   STEP 1 - Mobile & Email Validation
================================== -->
<section class="mcb-step">
  <div class="mcb-step-band">
    <div class="container">
      <div class="mcb-step-grid">

        <div class="mcb-step-num">1</div>

        <div class="mcb-step-copy">
          <h3>Mobile and Email Validation:</h3>
          <p>
            Ensure accurate parent and student information using OTP-based
            mobile and email verification for secure and reliable communication.
          </p>
        </div>

        <div class="mcb-step-phone">
          <img src="images/mob_2.png" alt="Mobile and Email Validation">
        </div>

      </div>
    </div>
  </div>
</section>


<!-- ===============================
   STEP 2 - Document Upload
================================== -->
<section class="mcb-step">
  <div class="mcb-step-band">
    <div class="container">
      <div class="mcb-step-grid">

        <div class="mcb-step-num">2</div>

        <div class="mcb-step-copy">
          <h3>Document Upload:</h3>
          <p>
            Upload mandatory admission documents directly through the app
            for faster verification and seamless application processing.
          </p>
        </div>

        <div class="mcb-step-phone">
          <img src="images/mob_2.png" alt="Document Upload">
        </div>

      </div>
    </div>
  </div>
</section>


<!-- ===============================
   STEP 3 - 2 Way Communication
================================== -->
<section class="mcb-step">
  <div class="mcb-step-band">
    <div class="container">
      <div class="mcb-step-grid">

        <div class="mcb-step-num">3</div>

        <div class="mcb-step-copy">
          <h3>2-Way Communication:</h3>
          <p>
            Real-time chat with admission counselors to clarify doubts,
            schedule campus visits, track application status, and receive
            instant updates during the admission process.
          </p>
        </div>

        <div class="mcb-step-phone">
          <img src="images/mob_2.png" alt="2 Way Communication">
        </div>

      </div>
    </div>
  </div>
</section>


<section class="mcb-download">
  <div class="container">

    <!-- Top feature box (2 columns) -->
    <div class="mcb-topbox">
      <div class="mcb-topbox-col">
        <h3>Application Management:</h3>
        <p>Accept or reject applications effortlessly with<br>our pre-configured functionality.</p>
      </div>

      <div class="mcb-topbox-divider"></div>

      <div class="mcb-topbox-col">
        <h3>Payment Gateway:</h3>
        <p>Collect application/registration fees with an<br>integrated, secure payment gateway.</p>
      </div>
    </div>

    <!-- Center heading -->
    <div class="mcb-download-title">Download Now:</div>

    <!-- Buttons row -->
    <div class="mcb-download-row">
      <a class="mcb-store-btn mcb-android" href="#">
        <span class="mcb-store-text">ANDROID</span>
        <span class="mcb-store-ico">
          <!-- Android icon -->
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M17.6 9.48 19.2 6.7c.12-.2.05-.46-.16-.58-.2-.12-.46-.05-.58.16l-1.65 2.86c-1.4-.64-2.98-1-4.81-1s-3.41.36-4.81 1L5.54 6.28c-.12-.2-.38-.28-.58-.16-.2.12-.28.38-.16.58l1.6 2.78C4.12 11.07 3 13.2 3 15.6V19c0 .55.45 1 1 1h1.1c.55 0 1-.45 1-1v-1h11.8v1c0 .55.45 1 1 1H20c.55 0 1-.45 1-1v-3.4c0-2.4-1.12-4.53-3.4-6.12zM7.5 13.5c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm9 0c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1z"/>
          </svg>
        </span>
      </a>

      <a class="mcb-store-btn mcb-ios" href="#">
        <span class="mcb-store-text">iOS</span>
        <span class="mcb-store-ico">
          <!-- Apple icon -->
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M16.7 13.2c0-2.1 1.7-3.1 1.8-3.2-1-1.5-2.6-1.7-3.1-1.7-1.3-.1-2.5.8-3.2.8-.7 0-1.7-.8-2.8-.8-1.4 0-2.8.9-3.5 2.2-1.5 2.6-.4 6.5 1.1 8.6.7 1 1.5 2 2.6 2 .9 0 1.3-.6 2.4-.6 1.1 0 1.4.6 2.5.6 1.1 0 1.8-1 2.5-2 .8-1.2 1.1-2.3 1.1-2.4-.1 0-2.4-.9-2.4-3.5zM14.7 6.7c.6-.8 1-1.8.9-2.9-.9 0-2 .6-2.7 1.3-.6.7-1.1 1.8-.9 2.8 1 .1 2-.5 2.7-1.2z"/>
          </svg>
        </span>
      </a>
    </div>

  </div>
</section>


<section class="mcb-chatbot-sec">
  <div class="container">
    <h2 class="mcb-chatbot-title">MCB Chatbot For Schools Websites</h2>

    <p class="mcb-chatbot-para">
      Incorporate our smart Chatbot on your school/college website to handle enquiries 24/7,
      providing instant responses and guiding parents through the entire admission process,
      and collect initial information for admission follow-ups.
    </p>

    <h3 class="mcb-branch-title">School Branch Selection:</h3>

    <p class="mcb-branch-para">
      Here is a list of school branches with detailed addresses, contact numbers, and email addresses
      to provide transparency and ease of communication for parents.
    </p>

    <ul class="mcb-bullet">
      <li>Provide a complete list of all school branches.</li>
      <li>Include detailed addresses, contact numbers, and email addresses.</li>
      <li>Ensure easy communication for parents by providing transparent contact information.</li>
      <li>Integrate maps for each branch location to help parents identify branches easily.</li>
      <li>Offer seamless navigation with “Get Directions functionality.</li>
    </ul>
  </div>
</section>


<section class="mcb-chatbot-ui">
  <div class="container">
    <div class="mcb-chatbot-ui-wrap">

      <!-- LEFT CHAT WINDOW -->
      <div class="mcb-chatcard mcb-chatcard-left">
        <div class="mcb-chat-top">
          <div class="mcb-chat-top-left">
            <div class="mcb-mcbdots">
              <span>M</span><span>C</span><span>B</span>
            </div>
            <div class="mcb-chat-top-text">
              <div class="mcb-chat-title">Live Automated Chat</div>
              <div class="mcb-chat-sub">
                <span class="mcb-live-dot"></span>
                We are online to assist you..
              </div>
            </div>
          </div>
          <button class="mcb-close" type="button" aria-label="Close">×</button>
        </div>

        <div class="mcb-quick-tabs">
          <button class="mcb-tab">About Us</button>
          <button class="mcb-tab active">Branches</button>
          <button class="mcb-tab">Courses / Curriculum</button>
          <button class="mcb-tab">Admissions</button>
        </div>

        <div class="mcb-chat-body">
          <div class="mcb-msg-row right">
            <div class="mcb-meta">You : 10:53 AM</div>
            <div class="mcb-bubble user">Branches</div>
          </div>

          <div class="mcb-msg-row left">
            <div class="mcb-meta">Counsellor : 10:53 AM</div>

            <div class="mcb-select-box">
              <div class="mcb-select-head">..Select Location..</div>
              <div class="mcb-select-drop">
                <div class="mcb-opt active">..Select Location..</div>
                <div class="mcb-opt">Bangalore</div>
                <div class="mcb-opt">Chennai</div>
                <div class="mcb-opt">chennai</div>
              </div>
            </div>

            <div class="mcb-note">communication from school</div>
          </div>
        </div>

        <div class="mcb-powered">Powered By <a href="#" onclick="return false;">Myclassboard</a></div>
      </div>

      <!-- RIGHT CHAT WINDOW -->
      <div class="mcb-chatcard mcb-chatcard-right">
        <div class="mcb-chat-body mcb-chat-body-tight">
          <div class="mcb-msg-row left">
            <div class="mcb-meta">Counsellor : 10:53 AM</div>
            <div class="mcb-field">
              <select class="form-select mcb-select-native">
                <option selected>Bangalore</option>
                <option>Chennai</option>
              </select>
            </div>
          </div>

          <div class="mcb-msg-row left">
            <div class="mcb-meta">Counsellor : 10:54 AM</div>
            <div class="mcb-branch-card">
              <div class="mcb-branch-title">Bangalore</div>

              <div class="mcb-branch-line">
                <span class="ic">🏫</span> CKPE Jayaram nagar
              </div>
              <div class="mcb-branch-line">
                <span class="ic">🧾</span> Test
              </div>
              <div class="mcb-branch-line">
                <span class="ic">🏙️</span> Austin Town
              </div>
              <div class="mcb-branch-line">
                <span class="ic">📍</span> Bangalore, 560047
              </div>
            </div>
          </div>
        </div>

        <div class="mcb-chat-input">
          <input type="text" class="form-control" placeholder="" />
          <button class="mcb-send" type="button" aria-label="Send">
            <span>➤</span>
          </button>
        </div>

        <div class="mcb-consent">
          By providing email id and mobile no, you agree to receive communication from school
        </div>

        <div class="mcb-powered">Powered By <a href="#" onclick="return false;">Myclassboard</a></div>
      </div>

      <!-- BACKGROUND SOFT SHAPE (like screenshot) -->
      <div class="mcb-soft-shape" aria-hidden="true"></div>

    </div>
  </div>
</section>


<section class="mcb-curriculum">
  <div class="container">

    <h2 class="mcb-cur-title">Curriculum Selection:</h2>
    <p class="mcb-cur-sub">
      Outline available class offerings and curriculum boards adopted by the school, helping parents make informed decisions.
    </p>

    <div class="mcb-cur-grid">

      <!-- Card 1 -->
      <article class="mcb-cur-card">
        <div class="mcb-cur-pill">Class Offerings:</div>

        <div class="mcb-cur-text">
          Outline the classes from<br>
          kindergarten to higher grades<br>
          (e.g., K 12 or pre-primary to<br>
          senior secondary).
        </div>
      </article>

      <!-- Card 2 -->
      <article class="mcb-cur-card">
        <div class="mcb-cur-pill">Curriculum Boards:</div>

        <div class="mcb-cur-text">
          Specify the curriculum boards<br>
          adopted by the school, such<br>
          as CBSE, ICSE, IB, or State<br>
          Boards.
        </div>
      </article>

      <!-- Card 3 -->
      <article class="mcb-cur-card">
        <div class="mcb-cur-pill">Specialized Programs:</div>

        <div class="mcb-cur-text">
          Highlight specialized academic<br>
          streams (e.g., Science, Commerce,<br>
          Arts) or advanced courses (STEM,<br>
          language immersion, etc.).
        </div>
      </article>

    </div>
  </div>
</section>


<section class="mcb-chatbot-showcase">
  <div class="container">
    <div class="mcb-chatbot-grid">

      <!-- LEFT MOCK -->
      <div class="mcb-mock mcb-mock-left">
        <div class="mcb-mock-frame">
          <div class="mcb-mock-topbar">
            <div class="mcb-mock-brand">
              <span class="mcb-mock-dot m1">M</span>
              <span class="mcb-mock-dot m2">C</span>
              <span class="mcb-mock-dot m3">B</span>
              <span class="mcb-mock-title">
                <b>Live Automated Chat</b>
                <small>● We are online to assist you..</small>
              </span>
            </div>
            <button class="mcb-mock-close" type="button" aria-label="close">×</button>
          </div>

          <div class="mcb-mock-tabs">
            <button class="mcb-tab">About Us</button>
            <button class="mcb-tab">Branches</button>
            <button class="mcb-tab active">Courses / Curriculum</button>
            <button class="mcb-tab">Admissions</button>
          </div>

          <div class="mcb-mock-body">
            <div class="mcb-msg-row right">
              <div class="mcb-bubble user">Courses / Curriculum</div>
              <div class="mcb-time">You : 11:00 AM</div>
            </div>

            <div class="mcb-msg-row left">
              <div class="mcb-time">Counsellor : 11:00 AM</div>

              <div class="mcb-select-wrap">
                <div class="mcb-select-head">..Select Branch..</div>
                <div class="mcb-select-list">
                  <div class="mcb-select-item head">Bangalore</div>
                  <div class="mcb-select-item">CKPE Jayaram nagarr</div>
                  <div class="mcb-select-item">Hyd Professional College</div>
                  <div class="mcb-select-item head">Chennai</div>
                  <div class="mcb-select-item">CKPE MSN</div>
                  <div class="mcb-select-item">CK College of Eng &amp;Tech</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- soft blob behind -->
        <div class="mcb-blob blob-left"></div>
      </div>

      <!-- RIGHT MOCK -->
      <div class="mcb-mock mcb-mock-right">
        <div class="mcb-mock-frame">
          <div class="mcb-mock-body">
            <div class="mcb-field-label">Counsellor : 11:01 AM</div>

            <div class="mcb-select2">
              <span>MCB International School</span>
              <span class="mcb-caret">▾</span>
            </div>

            <div class="mcb-field-label mt">Counsellor : 11:01 AM</div>

            <div class="mcb-card">
              <div class="mcb-card-title">Board: <b>CBSE</b></div>
              <div class="mcb-card-row"><b>Class Name:</b> Class I</div>
              <div class="mcb-card-row"><b>Class Category:</b> Primary</div>
            </div>

            <div class="mcb-card">
              <div class="mcb-card-title">Board: <b>IB</b></div>
              <div class="mcb-card-row"><b>Class Name:</b> Grade 1</div>
              <div class="mcb-card-row"><b>Class Category:</b> Primary</div>
            </div>

            <div class="mcb-inputbar">
              <input type="text" placeholder="" aria-label="message" />
              <button type="button" aria-label="send">✈</button>
            </div>

            <div class="mcb-consent">
              By providing email id and mobile no, you agree to receive communication from school
            </div>

            <div class="mcb-powered">Powered By <a href="#" onclick="return false;">Myclassboard</a></div>
          </div>
        </div>

        <!-- plus pattern -->
        <div class="mcb-plus">
          <span></span><span></span><span></span><span></span><span></span><span></span>
          <span></span><span></span><span></span><span></span><span></span><span></span>
        </div>

        <!-- enquiry bubble (same as your page) -->
        <a class="mcb-enquiry" href="#" aria-label="MCB Enquiry">
          <div class="logo">MCB</div>
          <div class="txt">Enquiry</div>
        </a>
      </div>

    </div>
  </div>
</section>


<section class="mcb-admissions-flow">
  <div class="container">
    <div class="mcb-flow-stage">

      <!-- Left: chatbot window -->
      <div class="mcb-flow-card mcb-flow-chat">
        <div class="mcb-flow-topbar">
          <div class="mcb-flow-brand">
            <span class="mcb-dot d1">M</span>
            <span class="mcb-dot d2">C</span>
            <span class="mcb-dot d3">B</span>
            <div class="mcb-flow-title">
              <b>Live Automated Chat</b>
              <small>● We are online to assist you..</small>
            </div>
          </div>
          <button class="mcb-x" type="button" aria-label="close">×</button>
        </div>

        <div class="mcb-flow-tabs">
          <span>About Us</span>
          <span>Branches</span>
          <span>Courses / Curriculum</span>
          <span class="active">Admissions</span>
        </div>

        <div class="mcb-flow-body">
          <div class="mcb-mini-label">Counsellor : 11:02 AM</div>

          <label class="mcb-f-label">Relationship with</label>
          <select class="mcb-f-control">
            <option>Father</option>
            <option>Mother</option>
            <option>Guardian</option>
          </select>

          <label class="mcb-f-label">Father Name</label>
          <input class="mcb-f-control" value="Father Name" />

          <label class="mcb-f-label">Email</label>
          <input class="mcb-f-control" value="" placeholder="" />

          <div class="mcb-inputbar">
            <input type="text" placeholder="" aria-label="message" />
            <button type="button" aria-label="send">✈</button>
          </div>
        </div>
      </div>

      <!-- Middle: enquiry form -->
      <div class="mcb-flow-card mcb-flow-form">
        <div class="mcb-mini-label">Counsellor : 11:06 AM</div>
        <h6 class="mcb-form-h">Student Details</h6>

        <label class="mcb-f-label">Name</label>
        <input class="mcb-f-control" value="Gagan" />

        <label class="mcb-f-label">Gender</label>
        <select class="mcb-f-control">
          <option>Male</option>
          <option>Female</option>
          <option>Other</option>
        </select>

        <label class="mcb-f-label">Date of Birth</label>
        <div class="mcb-date">
          <input class="mcb-f-control" value="14/09/2016" />
          <span class="mcb-cal">📅</span>
        </div>

        <label class="mcb-f-label">Classes</label>
        <select class="mcb-f-control">
          <option>GRADE 4</option>
          <option>GRADE 5</option>
          <option>GRADE 6</option>
        </select>

        <button class="mcb-submit">Submit Enquiry Details</button>
      </div>

      <!-- Right: CRM dashboard -->
      <div class="mcb-flow-card mcb-flow-crm">
        <div class="mcb-crm-top">
          <div class="mcb-crm-breadcrumb">Dashboard <span>›</span> <b>Lead Management</b></div>
          <div class="mcb-crm-actions">
            <span class="mcb-pill">Reports</span>
            <span class="mcb-pill">Settings</span>
            <span class="mcb-user">👤</span>
          </div>
        </div>

        <div class="mcb-crm-tabs">
          <span class="active">Enquiry</span>
          <span>Interested</span>
          <span>Walk-in</span>
          <span>Application</span>
          <span>Registration</span>
          <span>Admission</span>
        </div>

        <div class="mcb-crm-filters">
          <select><option>Academic Year</option></select>
          <select><option>Grade</option></select>
          <select><option>Source</option></select>
          <button class="mcb-getdata">Get Data</button>
        </div>

        <div class="mcb-crm-table">
          <div class="mcb-row mcb-head">
            <span>S.No</span><span>Student Name</span><span>Enquiry Date</span><span>Last Follow Up</span><span>Next Follow Up</span><span>Current Stage</span>
          </div>

          <div class="mcb-row">
            <span>1</span><span>Ramesh Pande</span><span>04 Dec 2023</span><span>08 Dec 2023</span><span>12 Dec 2023</span><span><i>Interested</i></span>
          </div>
          <div class="mcb-row">
            <span>2</span><span>Ramesh Pande</span><span>04 Dec 2023</span><span>—</span><span>—</span><span><i>Enquiry</i></span>
          </div>
          <div class="mcb-row">
            <span>3</span><span>Ramesh Pande</span><span>04 Dec 2023</span><span>08 Dec 2023</span><span>12 Dec 2023</span><span><i>Walk-in</i></span>
          </div>
        </div>
      </div>

      <!-- dotted arrows (SVG) -->
      <svg class="mcb-flow-arrows" viewBox="0 0 1200 420" preserveAspectRatio="none" aria-hidden="true">
        <defs>
          <marker id="mcbArrowHead" markerWidth="10" markerHeight="10" refX="8" refY="5" orient="auto">
            <path d="M0,0 L10,5 L0,10 Z" fill="rgba(148,163,184,.7)"></path>
          </marker>
          <style>
            .p{ fill:none; stroke: rgba(148,163,184,.7); stroke-width:3; stroke-dasharray:7 8; marker-end:url(#mcbArrowHead); }
          </style>
        </defs>

        <!-- chat -> form -->
        <path class="p" d="M310,115 C420,40 520,40 590,110"></path>

        <!-- form -> crm -->
        <path class="p" d="M610,110 C690,10 860,10 930,120"></path>

        <!-- big dotted oval like screenshot (around left area) -->
        <path class="p" d="M265,265 C220,140 260,70 360,70 C460,70 480,200 420,310 C360,420 250,390 265,265"></path>
      </svg>

      <!-- little dotted points cluster (bottom center like screenshot) -->
      <div class="mcb-dots-cluster" aria-hidden="true">
        <span></span><span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span><span></span><span></span>
      </div>

      <!-- enquiry bubble -->
      <a class="mcb-enquiry" href="#" aria-label="MCB Enquiry">
        <div class="logo">MCB</div>
        <div class="txt">Enquiry</div>
      </a>

    </div>
  </div>
</section>

<section class="mcb-two-way-chat">
  <div class="container">

    <h2 class="mcb-sec-title">
      <span class="mcb-title-hl">2-way chat facility with admission counsellors.</span>
    </h2>

    <div class="mcb-chat-points">

      <div class="mcb-point">
        <div class="mcb-arrow">➤</div>
        <div class="mcb-point-text">
          <p>
            <b>Real-Time Chat with Admission Counselors:</b>
            Parents can directly chat with admission counselors to schedule campus tours, clarify details on courses and curriculums, or address any concerns regarding the admissions process.
          </p>
        </div>
      </div>

      <div class="mcb-point">
        <div class="mcb-arrow">➤</div>
        <div class="mcb-point-text">
          <p>
            <b>Campus Tour Scheduling:</b>
            Counselors assist parents in booking tours for an in-person or virtual visit, providing them with a first-hand experience of the school’s facilities and atmosphere.
          </p>
        </div>
      </div>

      <div class="mcb-point">
        <div class="mcb-arrow">➤</div>
        <div class="mcb-point-text">
          <p>
            <b>Application Status &amp; Guidance:</b>
            Get instant feedback on application approvals or rejections, and counselors guide parents on document submissions, missing forms, and any required updates.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>


<section class="mcb-comm-tools">
  <div class="container">
    <div class="row align-items-center">

      <!-- LEFT CONTENT -->
      <div class="col-lg-7">
        <h2 class="mcb-comm-title">Enhanced Communication Tools</h2>

        <div class="mcb-comm-points">

          <div class="mcb-comm-item">
            <span class="mcb-arrow">➤</span>
            <p>
              Send unlimited notifications and automated custom/template-based emails to
              prospective parents at the click of a button.
            </p>
          </div>

          <div class="mcb-comm-item">
            <span class="mcb-arrow">➤</span>
            <p>
              Run successful email campaigns and Auto schedule WhatsApp campaigns
              (subject to template approval from Meta).
            </p>
          </div>

        </div>
      </div>

      <!-- RIGHT ICON STACK -->
      <div class="col-lg-5">
        <div class="mcb-comm-icons">

          <div class="mcb-icon-card">
            <span class="mcb-icon bell">🔔</span>
            <div class="mcb-line"></div>
            <div class="mcb-line small"></div>
          </div>

          <div class="mcb-icon-card">
            <span class="mcb-icon chat">💬</span>
            <div class="mcb-line"></div>
            <div class="mcb-line small"></div>
          </div>

          <div class="mcb-icon-card">
            <span class="mcb-icon mail">✉️</span>
            <div class="mcb-line"></div>
            <div class="mcb-line small"></div>
          </div>

          <div class="mcb-icon-card">
            <span class="mcb-icon whatsapp">🟢</span>
            <div class="mcb-line"></div>
            <div class="mcb-line small"></div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>


<section class="mcb-analytics">
  <div class="container">
    <div class="row align-items-center">

      <!-- LEFT VISUAL -->
      <div class="col-lg-6">
        <div class="mcb-analytics-visual">
          <div class="mcb-chart-card">
            <div class="mcb-bar" style="height:55%"></div>
            <div class="mcb-bar" style="height:80%"></div>
            <div class="mcb-bar" style="height:65%"></div>
            <div class="mcb-bar" style="height:90%"></div>
          </div>

          <div class="mcb-stats">
            <div class="mcb-stat">
              <h3>2.5K+</h3>
              <p>Admissions Enquiries</p>
            </div>
            <div class="mcb-stat">
              <h3>900+</h3>
              <p>Applications Submitted</p>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT CONTENT -->
      <div class="col-lg-6">
        <h2 class="mcb-analytics-title">Analytics & Lead Tracking</h2>

        <div class="mcb-analytics-points">

          <div class="mcb-analytics-item">
            <span class="mcb-arrow">➤</span>
            <p>
              Track enquiry sources, parent interactions, and conversion journeys
              through a centralized admissions dashboard.
            </p>
          </div>

          <div class="mcb-analytics-item">
            <span class="mcb-arrow">➤</span>
            <p>
              Monitor application progress, counsellor performance, and follow-ups
              in real time.
            </p>
          </div>

          <div class="mcb-analytics-item">
            <span class="mcb-arrow">➤</span>
            <p>
              Make data-driven decisions using insights from campaign performance,
              leads, and admission pipelines.
            </p>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>


<section class="mcb-landing-features">
  <div class="container">

    <h2 class="mcb-landing-title">Key Features of the Landing Page:</h2>

    <div class="row">

      <!-- Feature 1 -->
      <div class="col-lg-4 col-md-6">
        <div class="mcb-feature-card">
          <div class="mcb-feature-icon">📌</div>
          <h4>Clear Admission Information</h4>
          <p>
            Display eligibility criteria, admission steps, deadlines,
            and important details in a structured manner.
          </p>
        </div>
      </div>

      <!-- Feature 2 -->
      <div class="col-lg-4 col-md-6">
        <div class="mcb-feature-card">
          <div class="mcb-feature-icon">🧾</div>
          <h4>Quick Enquiry Forms</h4>
          <p>
            Enable parents to submit enquiries instantly through
            simplified admission enquiry forms.
          </p>
        </div>
      </div>

      <!-- Feature 3 -->
      <div class="col-lg-4 col-md-6">
        <div class="mcb-feature-card">
          <div class="mcb-feature-icon">📍</div>
          <h4>Branch Selection</h4>
          <p>
            Allow users to choose their preferred branch location and
            get relevant admission details quickly.
          </p>
        </div>
      </div>

      <!-- Feature 4 -->
      <div class="col-lg-4 col-md-6">
        <div class="mcb-feature-card">
          <div class="mcb-feature-icon">💬</div>
          <h4>Integrated Chat Support</h4>
          <p>
            Provide real-time chat assistance to guide parents through
            the admission journey.
          </p>
        </div>
      </div>

      <!-- Feature 5 -->
      <div class="col-lg-4 col-md-6">
        <div class="mcb-feature-card">
          <div class="mcb-feature-icon">📊</div>
          <h4>Lead Tracking</h4>
          <p>
            Capture and track leads from landing pages into your
            admissions CRM automatically.
          </p>
        </div>
      </div>

      <!-- Feature 6 -->
      <div class="col-lg-4 col-md-6">
        <div class="mcb-feature-card">
          <div class="mcb-feature-icon">🚀</div>
          <h4>Conversion Optimized Design</h4>
          <p>
            Modern UX design focused on maximizing parent engagement
            and admission conversions.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>


<section class="mcb-kf-tiles">
  <div class="container">

    <div class="row g-4">

      <!-- 1 -->
      <div class="col-lg-6">
        <div class="mcb-tile mcb-tile-blue">
          <h3 class="mcb-tile-title">Registration Portal:</h3>

          <div class="mcb-tile-item">
            <span class="mcb-tick mcb-tick-blue">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <p>Easy registration process for new users, collecting basic parent and student information.</p>
          </div>

          <div class="mcb-tile-item">
            <span class="mcb-tick mcb-tick-blue">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <p>OTP-based email and mobile number validation to ensure accurate data.</p>
          </div>
        </div>
      </div>

      <!-- 2 -->
      <div class="col-lg-6">
        <div class="mcb-tile mcb-tile-green">
          <h3 class="mcb-tile-title">Document Submission &amp; Checklist:</h3>

          <div class="mcb-tile-item">
            <span class="mcb-tick mcb-tick-green">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <p>Comprehensive checklist of mandatory documents with options to upload directly from the landing page</p>
          </div>

          <div class="mcb-tile-item">
            <span class="mcb-tick mcb-tick-green">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <p>Automated reminders and alerts for pending or missing documents.</p>
          </div>
        </div>
      </div>

      <!-- 3 -->
      <div class="col-lg-6">
        <div class="mcb-tile mcb-tile-pink">
          <h3 class="mcb-tile-title">Real-Time Application Status Tracking:</h3>

          <div class="mcb-tile-item">
            <span class="mcb-tick mcb-tick-pink">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <p>View application progress, track approvals/ rejections, and receive updates on the go.</p>
          </div>

          <div class="mcb-tile-item">
            <span class="mcb-tick mcb-tick-pink">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <p>Re-check application details and update any missed documents with ease.</p>
          </div>
        </div>
      </div>

      <!-- 4 -->
      <div class="col-lg-6">
        <div class="mcb-tile mcb-tile-peach">
          <h3 class="mcb-tile-title">Single Sign In Portal for New &amp; Existing Users:</h3>

          <div class="mcb-tile-item">
            <span class="mcb-tick mcb-tick-peach">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <p>
              Returning parents can log in to review their applications, track their status,
              and communicate with admission staff directly from the platform.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="mcb-wa-features">
  <div class="container">

    <div class="row align-items-center">

      <!-- LEFT CONTENT -->
      <div class="col-lg-6">
        <h2 class="mcb-wa-title">Advanced WhatsApp Automation</h2>

        <div class="mcb-wa-item">
          <span class="mcb-wa-icon">⚡</span>
          <div>
            <h5>Template-Based Messaging</h5>
            <p>
              Send pre-approved WhatsApp templates for enquiry confirmation,
              admission reminders, fee notifications, and status updates.
            </p>
          </div>
        </div>

        <div class="mcb-wa-item">
          <span class="mcb-wa-icon">📅</span>
          <div>
            <h5>Auto Follow-Up Scheduling</h5>
            <p>
              Automatically schedule follow-up messages based on enquiry stage,
              campus visit booking, or document submission status.
            </p>
          </div>
        </div>

        <div class="mcb-wa-item">
          <span class="mcb-wa-icon">📊</span>
          <div>
            <h5>Delivery & Read Tracking</h5>
            <p>
              Track sent, delivered, and read message statuses directly from
              your admissions CRM dashboard.
            </p>
          </div>
        </div>

        <div class="mcb-wa-item">
          <span class="mcb-wa-icon">🔄</span>
          <div>
            <h5>CRM Sync</h5>
            <p>
              All WhatsApp conversations are automatically synced with the
              student enquiry record for centralized communication management.
            </p>
          </div>
        </div>

      </div>

      <!-- RIGHT VISUAL -->
      <div class="col-lg-6 text-center">
        <div class="mcb-wa-visual">
          <div class="mcb-wa-card">
            <div class="mcb-wa-badge">WhatsApp Automation</div>
            <ul>
              <li>✔ Instant Enquiry Alerts</li>
              <li>✔ Admission Deadline Reminders</li>
              <li>✔ Campus Visit Confirmations</li>
              <li>✔ Document Pending Alerts</li>
            </ul>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>


<section class="mcb-wa-features">
  <div class="container">

    <div class="row align-items-center">

      <!-- LEFT CONTENT -->
      <div class="col-lg-6">
        <h2 class="mcb-wa-title">Advanced WhatsApp Automation</h2>

        <div class="mcb-wa-item">
          <span class="mcb-wa-icon">⚡</span>
          <div>
            <h5>Template-Based Messaging</h5>
            <p>
              Send pre-approved WhatsApp templates for enquiry confirmation,
              admission reminders, fee notifications, and status updates.
            </p>
          </div>
        </div>

        <div class="mcb-wa-item">
          <span class="mcb-wa-icon">📅</span>
          <div>
            <h5>Auto Follow-Up Scheduling</h5>
            <p>
              Automatically schedule follow-up messages based on enquiry stage,
              campus visit booking, or document submission status.
            </p>
          </div>
        </div>

        <div class="mcb-wa-item">
          <span class="mcb-wa-icon">📊</span>
          <div>
            <h5>Delivery & Read Tracking</h5>
            <p>
              Track sent, delivered, and read message statuses directly from
              your admissions CRM dashboard.
            </p>
          </div>
        </div>

        <div class="mcb-wa-item">
          <span class="mcb-wa-icon">🔄</span>
          <div>
            <h5>CRM Sync</h5>
            <p>
              All WhatsApp conversations are automatically synced with the
              student enquiry record for centralized communication management.
            </p>
          </div>
        </div>

      </div>

      <!-- RIGHT VISUAL -->
      <div class="col-lg-6 text-center">
        <div class="mcb-wa-visual">
          <div class="mcb-wa-card">
            <div class="mcb-wa-badge">WhatsApp Automation</div>
            <ul>
              <li>✔ Instant Enquiry Alerts</li>
              <li>✔ Admission Deadline Reminders</li>
              <li>✔ Campus Visit Confirmations</li>
              <li>✔ Document Pending Alerts</li>
            </ul>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- ✅ MCB Scrolling Query Bar -->
<div class="mcb-ticker-wrap">
  <div class="mcb-ticker-label">
    <i class="bi bi-megaphone-fill"></i> Updates
  </div>

  <div class="mcb-ticker">
    <div class="mcb-marquee">
      <div class="mcb-marquee__group">
        <span>🚀 New Dashboard UI Released</span>
        <span>📦 CSV Upload for Flights & Stations Added</span>
        <span>🔐 Super Admin Role & Category System Live</span>
        <span>📊 Advanced Reporting Module Coming Soon</span>
        <span>⚡ Performance Improvements Applied</span>
      </div>

      <!-- ✅ Duplicate group for seamless loop -->
      <div class="mcb-marquee__group" aria-hidden="true">
        <span>🚀 New Dashboard UI Released</span>
        <span>📦 CSV Upload for Flights & Stations Added</span>
        <span>🔐 Super Admin Role & Category System Live</span>
        <span>📊 Advanced Reporting Module Coming Soon</span>
        <span>⚡ Performance Improvements Applied</span>
      </div>
    </div>
  </div>
</div>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<footer class="mcb-footer">
  <div class="container-fluid px-4 px-lg-5">
    <div class="row g-4 align-items-start">

      <!-- LEFT: Brand + About + Contact -->
      <div class="col-12 col-lg-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="mcb-footer-logo">
            <span class="b1">M</span><span class="b2">C</span><span class="b3">B</span>
          </div>
          <div class="mcb-footer-brand">MY CLASSBOARD</div>
        </div>

        <p class="mcb-footer-text">
          MyClassboard : India’s premier School Management Software. Simplifies admin, learning,
          and communication. Features student info, fee tracking, assessments. Connects educators,
          parents, and students for collaboration and streamlined operations.
        </p>

        <div class="mcb-footer-subtitle mt-4 mb-2">
          For sales, purchase, or upgrade enquiries, contact
        </div>

        <div class="mcb-footer-contact">
          <a class="mcb-footer-contact-item" href="mailto:sales@myclassboard.in">
            <span class="ic"><i class="bi bi-envelope-fill"></i></span>
            <span>sales@myclassboard.in</span>
          </a>

          <a class="mcb-footer-contact-item" href="tel:+919618822255">
            <span class="ic"><i class="bi bi-telephone-fill"></i></span>
            <span>(+91) 96188 22255</span>
          </a>
        </div>
      </div>

      <!-- COL 2: Products -->
      <div class="col-6 col-lg-2">
        <div class="mcb-footer-title">Products</div>
        <ul class="mcb-footer-links">
          <li><a href="#">MCB ERP</a></li>
          <li><a href="#">Finance</a></li>
          <li><a href="#">Admission</a></li>
          <li><a href="#">HR</a></li>
          <li><a href="#">LMS</a></li>
          <li><a href="#">Connect</a></li>
        </ul>
      </div>

      <!-- COL 3: Solutions -->
      <div class="col-6 col-lg-2">
        <div class="mcb-footer-title">Solutions</div>
        <ul class="mcb-footer-links">
          <li><a href="#">Based on Curriculum</a></li>
          <li><a href="#">Safety &amp; Security</a></li>
          <li><a href="#">Mobile Apps</a></li>
        </ul>
      </div>

      <!-- COL 4: Integrations -->
      <div class="col-6 col-lg-2">
        <div class="mcb-footer-title">Integrations</div>
        <ul class="mcb-footer-links">
          <li><a href="#">LMS Integrations</a></li>
          <li><a href="#">Admission Integrations</a></li>
          <li><a href="#">Payment Integrations</a></li>
          <li><a href="#">WhatsApp Chat</a></li>
        </ul>
      </div>

      <!-- COL 5: Company + ISO -->
      <div class="col-6 col-lg-2 d-flex flex-column justify-content-between">
        <div>
          <div class="mcb-footer-title">Company</div>
          <ul class="mcb-footer-links">
            <li><a href="#">About</a></li>
            <li><a href="#">Blog</a></li>
            <li><a href="#">NewsLetter</a></li>
            <li><a href="#">Team</a></li>
            <li><a href="#">Partners</a></li>
          </ul>
        </div>

        <div class="mcb-iso mt-4 mt-lg-2">
          <!-- Replace with your ISO image if you have -->
          <div class="mcb-iso-badge">
            <div class="iso-left">ISO</div>
            <div class="iso-right">
              <div class="l1">ISO/IEC</div>
              <div class="l2">27001:2013</div>
              <div class="l3">Certified</div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <hr class="mcb-footer-hr">

    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2 pb-3">
      <div class="mcb-footer-copy">
        © <span id="mcbYear"></span> MyClassboard. All rights reserved.
      </div>

      <div class="mcb-footer-mini">
        <a href="#">Privacy</a>
        <span class="dot">•</span>
        <a href="#">Terms</a>
        <span class="dot">•</span>
        <a href="#">Support</a>
      </div>
    </div>
  </div>
</footer>





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Products flyout switching
  (function(){
    const items = document.querySelectorAll(".js-flyout");
    const panels = document.querySelectorAll(".flyout-panel");

    function show(id){
      panels.forEach(p => p.classList.add("d-none"));
      const el = document.getElementById("flyout-" + id);
      if(el) el.classList.remove("d-none");
    }

    items.forEach(a => {
      const id = a.dataset.flyout;
      a.addEventListener("mouseenter", () => show(id));
      a.addEventListener("click", (e) => { e.preventDefault(); show(id); });
    });
  })();

  // Solutions flyout switching
  (function(){
    const items = document.querySelectorAll(".js-sol-flyout");
    const panels = document.querySelectorAll(".sol-panel");

    function show(id){
      panels.forEach(p => p.classList.add("d-none"));
      const el = document.getElementById("sol-" + id);
      if(el) el.classList.remove("d-none");
    }

    items.forEach(a => {
      const id = a.dataset.flyout;
      a.addEventListener("mouseenter", () => show(id));
      a.addEventListener("click", (e) => { e.preventDefault(); show(id); });
    });
  })();
</script>

<script>
  document.getElementById("mcbYear").textContent = new Date().getFullYear();
</script>

</body>
</html>