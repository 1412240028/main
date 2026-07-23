<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SIABSEN — Presensi Digital UNIROW Tuban</title>
<meta name="description" content="SIABSEN: sistem presensi kampus dengan QR dinamis, validasi GPS, dan rekap otomatis untuk Admin, Dosen, dan Mahasiswa.">
<link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

<style>
  /* ============ TOKENS (M3 palette) ============ */
  :root{
    --primary: #005e57;
    --primary-container: #157870;
    --on-primary-container: #a7fdf2;
    --primary-fixed-dim: #80d5cb;

    --secondary: #815600;
    --secondary-container: #ffb229;
    --on-secondary-container: #6c4700;
    --secondary-fixed: #ffddb1;
    --secondary-fixed-dim: #ffba49;

    --background: #f8f9ff;
    --surface: #f8f9ff;
    --surface-container: #e6eeff;
    --surface-container-high: #dde9ff;
    --surface-variant: #d5e3fd;

    --on-surface: #0d1c2f;
    --on-surface-variant: #3e4947;
    --outline: #6e7977;
    --outline-variant: #bdc9c6;

    --error: #ba1a1a;
    --error-container: #ffdad6;
    --on-error-container: #93000a;

    --hadir: #16a34a;
    --terlambat: #7c3aed;
    --izin: #2563eb;
    --sakit: #d97706;
    --alpa: #dc2626;

    --shadow-soft: 0 2px 8px -2px rgba(13,28,47,.06), 0 4px 12px -4px rgba(13,28,47,.06);
    --shadow-card: 0 4px 16px -4px rgba(13,28,47,.10), 0 8px 24px -8px rgba(13,28,47,.10);
    --radius-lg: 1.5rem;
    --radius-md: 1rem;
  }

  *{box-sizing:border-box;}
  html,body{margin:0;padding:0;}
  body{
    font-family:'Figtree',sans-serif;
    background:var(--background);
    color:var(--on-surface);
    -webkit-font-smoothing:antialiased;
    line-height:1.55;
  }
  h1,h2,h3,h4{font-family:'Figtree',sans-serif;margin:0;letter-spacing:-0.02em;}
  p{margin:0;}
  a{color:inherit;text-decoration:none;}
  ul{list-style:none;margin:0;padding:0;}
  .mono{font-family:'JetBrains Mono',monospace;}
  .material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 500,'GRAD' 0,'opsz' 24;font-size:22px;line-height:1;}

  .wrap{max-width:1180px;margin:0 auto;padding:0 24px;}
  section{padding:96px 0;}
  @media(max-width:768px){section{padding:64px 0;}}

  .eyebrow{
    display:inline-flex;align-items:center;gap:8px;
    font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;
    color:var(--primary);
    background:var(--surface-container);
    border:1px solid var(--outline-variant);
    padding:6px 14px;border-radius:999px;
  }
  .eyebrow .dot{width:6px;height:6px;border-radius:50%;background:var(--hadir);}

  /* ============ NAV ============ */
  header.site{
    position:sticky;top:0;z-index:50;
    background:rgba(248,249,255,.88);
    backdrop-filter:blur(10px);
    border-bottom:1px solid var(--outline-variant);
  }
  .nav{display:flex;align-items:center;justify-content:space-between;height:76px;}
  .brand{display:flex;align-items:center;gap:12px;}
  .brand-mark{
    width:42px;height:42px;border-radius:12px;
    background:var(--primary);
    color:var(--on-primary-container);
    display:flex;align-items:center;justify-content:center;
    box-shadow:var(--shadow-soft);
  }
  .brand-text{display:flex;flex-direction:column;line-height:1.1;}
  .brand-text b{font-size:17px;font-weight:800;color:var(--on-surface);}
  .brand-text span{font-size:11px;color:var(--on-surface-variant);font-weight:500;}
  .nav-links{display:flex;gap:32px;font-size:13px;font-weight:600;color:var(--on-surface-variant);}
  .nav-links a:hover{color:var(--primary);}
  @media(max-width:768px){.nav-links{display:none;}}
  .btn{
    display:inline-flex;align-items:center;gap:8px;
    font-weight:700;font-size:13px;
    padding:12px 22px;border-radius:12px;
    border:1px solid transparent;
    transition:transform .18s ease, box-shadow .18s ease, background .18s ease;
    cursor:pointer;
  }
  .btn:active{transform:translateY(1px);}
  .btn-primary{background:var(--primary);color:var(--on-primary-container);box-shadow:var(--shadow-soft);}
  .btn-primary:hover{background:var(--primary-container);box-shadow:var(--shadow-card);}
  .btn-ghost{background:var(--surface-container);color:var(--on-surface);border-color:var(--outline-variant);}
  .btn-ghost:hover{background:var(--surface-container-high);}

  /* ============ HERO ============ */
  .hero{
    position:relative;overflow:hidden;
    padding:88px 0 80px;
    background:
      radial-gradient(circle at 14% 20%, rgba(0,94,87,.07), transparent 45%),
      radial-gradient(circle at 88% 6%, rgba(255,178,41,.10), transparent 40%);
  }
  .hero-grid{
    display:grid;grid-template-columns:1.05fr .95fr;gap:56px;align-items:center;
  }
  @media(max-width:960px){.hero-grid{grid-template-columns:1fr;}}

  .hero h1{
    font-size:clamp(2.1rem, 4.2vw, 3.4rem);
    font-weight:900;line-height:1.08;
    margin-top:20px;color:var(--on-surface);
  }
  .hero h1 em{
    font-style:normal;color:var(--primary);
    position:relative;
  }
  .hero p.lead{
    margin-top:20px;font-size:16px;color:var(--on-surface-variant);
    max-width:520px;
  }
  .hero-cta{display:flex;gap:14px;margin-top:32px;flex-wrap:wrap;}
  .hero-stats{
    display:flex;gap:28px;margin-top:44px;padding-top:28px;
    border-top:1px solid var(--outline-variant);flex-wrap:wrap;
  }
  .hero-stat b{display:block;font-size:22px;font-weight:800;color:var(--primary);}
  .hero-stat span{font-size:12px;color:var(--on-surface-variant);font-weight:600;}

  /* ---- Signature element: live roster panel ---- */
  .panel{
    background:#fff;border:1px solid var(--outline-variant);
    border-radius:var(--radius-lg);box-shadow:var(--shadow-card);
    padding:24px;position:relative;
  }
  .panel-head{
    display:flex;align-items:center;justify-content:space-between;
    padding-bottom:16px;margin-bottom:18px;border-bottom:1px solid var(--surface-container-high);
  }
  .panel-head .course b{display:block;font-size:14px;font-weight:800;}
  .panel-head .course span{font-size:11px;color:var(--on-surface-variant);}
  .live-pill{
    display:inline-flex;align-items:center;gap:6px;
    background:var(--error-container);color:var(--on-error-container);
    font-size:10px;font-weight:800;letter-spacing:.05em;
    padding:5px 10px;border-radius:999px;
  }
  .live-pill .blip{width:6px;height:6px;border-radius:50%;background:var(--error);animation:blip 1.4s infinite;}
  @keyframes blip{0%,100%{opacity:1;}50%{opacity:.25;}}

  .token-box{
    background:var(--on-surface);color:var(--on-primary-container);
    border-radius:var(--radius-md);padding:18px;text-align:center;margin-bottom:20px;
    position:relative;overflow:hidden;
  }
  .token-box .label{font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:var(--primary-fixed-dim);font-weight:700;}
  .token-box .code{font-size:22px;font-weight:700;letter-spacing:.14em;margin:8px 0;}
  .token-box .bar-track{height:3px;background:rgba(255,255,255,.15);border-radius:2px;overflow:hidden;}
  .token-box .bar-fill{height:100%;background:var(--secondary-fixed-dim);width:100%;transform-origin:left;animation:tick 4s linear infinite;}
  @keyframes tick{from{transform:scaleX(1);}to{transform:scaleX(0);}}

  .roster{display:grid;grid-template-columns:repeat(8,1fr);gap:7px;margin-bottom:16px;}
  .seat{
    aspect-ratio:1;border-radius:6px;background:var(--surface-container);
    border:1px solid var(--outline-variant);
    transition:background .5s ease, border-color .5s ease, transform .3s ease;
  }
  .seat.hadir{background:var(--hadir);border-color:var(--hadir);}
  .seat.terlambat{background:var(--terlambat);border-color:var(--terlambat);}
  .seat.izin{background:var(--izin);border-color:var(--izin);}
  .seat.sakit{background:var(--sakit);border-color:var(--sakit);}
  .seat.alpa{background:var(--alpa);border-color:var(--alpa);}
  .seat.pop{transform:scale(1.25);}

  .legend{display:flex;gap:14px;flex-wrap:wrap;font-size:11px;font-weight:700;color:var(--on-surface-variant);}
  .legend span{display:inline-flex;align-items:center;gap:6px;}
  .legend i{width:8px;height:8px;border-radius:50%;display:inline-block;}
  .legend .c-hadir{background:var(--hadir);} .legend .c-terlambat{background:var(--terlambat);}
  .legend .c-izin{background:var(--izin);} .legend .c-sakit{background:var(--sakit);}
  .legend .c-alpa{background:var(--alpa);}

  .roster-count{
    margin-top:16px;padding-top:16px;border-top:1px dashed var(--outline-variant);
    display:flex;justify-content:space-between;align-items:baseline;
  }
  .roster-count b{font-size:20px;font-weight:800;}
  .roster-count span{font-size:11px;color:var(--on-surface-variant);font-weight:600;}

  /* ============ SECTION HEADERS ============ */
  .sec-head{max-width:640px;margin-bottom:52px;}
  .sec-head.center{margin-left:auto;margin-right:auto;text-align:center;}
  .sec-head h2{font-size:clamp(1.7rem,3vw,2.4rem);font-weight:800;margin-top:14px;}
  .sec-head p{margin-top:12px;color:var(--on-surface-variant);font-size:15px;}

  /* ============ ROLES ============ */
  .roles-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;}
  @media(max-width:900px){.roles-grid{grid-template-columns:1fr;}}
  .role-card{
    background:#fff;border:1px solid var(--outline-variant);border-radius:var(--radius-lg);
    padding:32px;box-shadow:var(--shadow-soft);
    transition:transform .25s cubic-bezier(.16,1,.3,1), box-shadow .25s ease, border-color .25s ease;
  }
  .role-card:hover{transform:translateY(-6px);box-shadow:var(--shadow-card);border-color:var(--primary-fixed-dim);}
  .role-icon{
    width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;
    margin-bottom:20px;
  }
  .role-card:nth-child(1) .role-icon{background:var(--surface-container-high);color:var(--primary);}
  .role-card:nth-child(2) .role-icon{background:#fff2dc;color:var(--secondary);}
  .role-card:nth-child(3) .role-icon{background:#e2f4ea;color:var(--hadir);}
  .role-card h3{font-size:19px;font-weight:800;}
  .role-card .tag{font-size:11px;font-weight:700;color:var(--on-surface-variant);text-transform:uppercase;letter-spacing:.05em;}
  .role-card p.desc{margin-top:10px;font-size:14px;color:var(--on-surface-variant);}
  .role-card ul{margin-top:18px;display:flex;flex-direction:column;gap:10px;}
  .role-card li{display:flex;gap:10px;font-size:13px;font-weight:600;color:var(--on-surface);align-items:flex-start;}
  .role-card li .material-symbols-outlined{font-size:17px;color:var(--primary);margin-top:1px;}

  /* ============ FEATURES (bento) ============ */
  .bento{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;}
  @media(max-width:900px){.bento{grid-template-columns:1fr;}}
  .bento .card{
    background:#fff;border:1px solid var(--outline-variant);border-radius:var(--radius-lg);
    padding:30px;box-shadow:var(--shadow-soft);position:relative;overflow:hidden;
    transition:transform .25s ease, box-shadow .25s ease;
  }
  .bento .card:hover{transform:translateY(-4px);box-shadow:var(--shadow-card);}
  .bento .span2{grid-column:span 2;}
  @media(max-width:900px){.bento .span2{grid-column:span 1;}}
  .card .ico{
    width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:18px;
  }
  .ico.teal{background:var(--surface-container-high);color:var(--primary);}
  .ico.amber{background:var(--secondary-fixed);color:var(--secondary);}
  .ico.green{background:#e2f4ea;color:var(--hadir);}
  .ico.red{background:var(--error-container);color:var(--error);}
  .ico.blue{background:var(--surface-variant);color:var(--izin);}
  .card h3{font-size:18px;font-weight:800;}
  .card p{margin-top:10px;font-size:14px;color:var(--on-surface-variant);}
  .card .foot{
    margin-top:20px;padding-top:16px;border-top:1px solid var(--surface-container-high);
    font-size:12px;font-weight:700;display:flex;align-items:center;gap:8px;
  }

  /* ============ ALUR ============ */
  .flow{background:var(--surface-container);border-radius:2.5rem;}
  .flow-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;position:relative;}
  @media(max-width:900px){.flow-grid{grid-template-columns:1fr;}}
  .flow-step{
    background:#fff;border-radius:var(--radius-lg);padding:30px;border:1px solid var(--outline-variant);
    box-shadow:var(--shadow-soft);
  }
  .flow-num{
    width:38px;height:38px;border-radius:10px;background:var(--on-surface);color:var(--on-primary-container);
    display:flex;align-items:center;justify-content:center;font-family:'JetBrains Mono',monospace;font-weight:700;
    margin-bottom:18px;font-size:14px;
  }
  .flow-step:nth-child(1) .flow-num{background:var(--primary);}
  .flow-step:nth-child(2) .flow-num{background:var(--secondary-container);color:var(--on-secondary-container);}
  .flow-step:nth-child(3) .flow-num{background:var(--hadir);}
  .flow-step h3{font-size:17px;font-weight:800;}
  .flow-step p{margin-top:10px;font-size:13.5px;color:var(--on-surface-variant);}

  /* ============ FAQ ============ */
  .faq-list{max-width:760px;margin:0 auto;display:flex;flex-direction:column;gap:12px;}
  details{
    background:#fff;border:1px solid var(--outline-variant);border-radius:var(--radius-md);
    padding:20px 22px;
  }
  details[open]{border-color:var(--primary-fixed-dim);}
  summary{
    display:flex;justify-content:space-between;align-items:center;cursor:pointer;
    font-weight:700;font-size:14.5px;list-style:none;
  }
  summary::-webkit-details-marker{display:none;}
  summary .material-symbols-outlined{transition:transform .25s ease;color:var(--on-surface-variant);}
  details[open] summary .material-symbols-outlined{transform:rotate(180deg);color:var(--primary);}
  details p{margin-top:12px;font-size:13.5px;color:var(--on-surface-variant);}

  /* ============ CTA BAND ============ */
  .cta-band{
    background:var(--on-surface);color:#fff;border-radius:2.5rem;
    padding:64px 48px;text-align:center;position:relative;overflow:hidden;
  }
  .cta-band::before{
    content:"";position:absolute;inset:0;
    background:radial-gradient(circle at 20% 20%, rgba(167,253,242,.12), transparent 45%),
               radial-gradient(circle at 85% 80%, rgba(255,178,41,.12), transparent 40%);
  }
  .cta-band h2{position:relative;font-size:clamp(1.5rem,3vw,2.1rem);font-weight:800;}
  .cta-band p{position:relative;margin-top:12px;color:rgba(255,255,255,.7);font-size:14.5px;}
  .cta-band .hero-cta{justify-content:center;position:relative;margin-top:28px;}

  /* ============ FOOTER ============ */
  footer{background:var(--primary);color:rgba(255,255,255,.75);padding:44px 0;margin-top:0;}
  .foot-row{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:18px;}
  .foot-brand{display:flex;align-items:center;gap:12px;}
  .foot-brand .brand-mark{background:rgba(255,255,255,.12);color:#fff;}
  .foot-brand b{color:#fff;font-size:15px;font-weight:800;}
  .foot-brand span{font-size:11px;}
  .foot-meta{font-size:12px;display:flex;gap:16px;align-items:center;color:rgba(255,255,255,.6);}
  .foot-meta .mono{color:var(--secondary-fixed-dim);}

  /* ============ REVEAL ANIMATION ============ */
  .reveal{opacity:0;transform:translateY(18px);transition:opacity .6s ease, transform .6s ease;}
  .reveal.in{opacity:1;transform:translateY(0);}
  @media (prefers-reduced-motion: reduce){
    .reveal{opacity:1;transform:none;transition:none;}
    .seat, .token-box .bar-fill, .live-pill .blip{animation:none !important;transition:none !important;}
  }
</style>
</head>
<body>

<header class="site">
  <div class="wrap nav">
    <div class="brand">
      <div class="brand-mark" style="overflow:hidden; border-radius:10px;"><img src="{{ asset('images/logo.jpg') }}" alt="SIABSEN Logo" style="width:100%; height:100%; object-fit:cover;" /></div>
      <div class="brand-text"><b>SIABSEN</b><span>UNIROW Tuban</span></div>
    </div>
    <nav class="nav-links">
      <a href="#peran">Peran</a>
      <a href="#fitur">Fitur</a>
      <a href="#alur">Cara Kerja</a>
      <a href="#faq">FAQ</a>
    </nav>
    @if (Route::has('login'))
      @auth
        <a href="{{ route('dashboard') }}" class="btn btn-primary">
          <span class="material-symbols-outlined" style="font-size:18px;">dashboard</span> Dashboard
        </a>
      @else
        <a href="{{ route('login') }}" class="btn btn-primary">
          <span class="material-symbols-outlined" style="font-size:18px;">login</span> Masuk Portal
        </a>
      @endauth
    @endif
  </div>
</header>

<main>
  <!-- HERO -->
  <section class="hero">
    <div class="wrap hero-grid">
      <div>
        <span class="eyebrow"><span class="dot"></span> Presensi Digital Akademik</span>
        <h1>Presensi Perkuliahan<br>Modern &amp; <em>Terpadu.</em></h1>
        <p class="lead">SIABSEN memodernisasi pencatatan presensi perkuliahan di lingkungan UNIROW Tuban dengan sistem QR Code dinamis dan verifikasi area lokasi perkuliahan. Dosen membuka sesi kuliah, mahasiswa melakukan presensi mandiri, dan rekapitulasi data tersimpan secara akurat.</p>
        <div class="hero-cta">
          @auth
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
              <span class="material-symbols-outlined" style="font-size:18px;">rocket_launch</span> Buka Dashboard
            </a>
          @else
            <a href="{{ route('login') }}" class="btn btn-primary">
              <span class="material-symbols-outlined" style="font-size:18px;">login</span> Masuk ke Portal
            </a>
          @endauth
          <a href="#alur" class="btn btn-ghost">
            <span class="material-symbols-outlined" style="font-size:18px;">play_circle</span> Lihat Cara Kerja
          </a>
        </div>
        <div class="hero-stats">
          <div class="hero-stat"><b>&lt;3 dtk</b><span>Kecepatan Scan</span></div>
          <div class="hero-stat"><b>500 m</b><span>Radius GPS Maks</span></div>
          <div class="hero-stat"><b>3 Peran</b><span>Admin · Dosen · Mahasiswa</span></div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-head">
          <div class="course">
            <b>Pemrograman Web A</b>
            <span>Pertemuan ke-6 · Lab Komputer 1</span>
          </div>
          <span class="live-pill"><span class="blip"></span> SESI AKTIF</span>
        </div>

        <div class="token-box">
          <div class="label">Token Sesi Berjalan</div>
          <div class="code mono" id="tokenCode">K7X9AB21MNPQ</div>
          <div class="bar-track"><div class="bar-fill" id="tokenBar"></div></div>
        </div>

        <div class="roster" id="roster"></div>

        <div class="legend">
          <span><i class="c-hadir"></i> Hadir</span>
          <span><i class="c-terlambat"></i> Terlambat</span>
          <span><i class="c-izin"></i> Izin</span>
          <span><i class="c-sakit"></i> Sakit</span>
          <span><i class="c-alpa"></i> Alpa</span>
        </div>

        <div class="roster-count">
          <div><b id="hadirCount">0</b><span> / 40 mahasiswa hadir</span></div>
          <span id="pctLabel">0%</span>
        </div>
      </div>
    </div>
  </section>

  <!-- PERAN -->
  <section id="peran" class="reveal">
    <div class="wrap">
      <div class="sec-head center">
        <span class="eyebrow">Tiga Peran, Satu Sistem</span>
        <h2>Antarmuka Terintegrasi Berdasarkan Peran</h2>
        <p>Sistem menyediakan hak akses terstruktur yang disesuaikan dengan kewenangan masing-masing entitas akademik.</p>
      </div>

      <div class="roles-grid">
        <div class="role-card reveal">
          <div class="role-icon"><span class="material-symbols-outlined">admin_panel_settings</span></div>
          <span class="tag">Administrator</span>
          <h3>Admin</h3>
          <p class="desc">Mengelola data master akademik meliputi akun pengguna, jadwal perkuliahan, mata kuliah, pengumuman kampus, kalender akademik, serta rekapitulasi presensi seluruh program studi.</p>
          <ul>
            <li><span class="material-symbols-outlined">check_circle</span> Pengelolaan data user, kelas &amp; mata kuliah</li>
            <li><span class="material-symbols-outlined">check_circle</span> Penjadwalan &amp; pengumuman akademik</li>
            <li><span class="material-symbols-outlined">check_circle</span> Verifikasi izin &amp; klarifikasi presensi</li>
            <li><span class="material-symbols-outlined">check_circle</span> Ekspor rekapitulasi PDF &amp; Excel</li>
          </ul>
        </div>

        <div class="role-card reveal">
          <div class="role-icon"><span class="material-symbols-outlined">co_present</span></div>
          <span class="tag">Pengampu Perkuliahan</span>
          <h3>Dosen</h3>
          <p class="desc">Membuka sesi presensi perkuliahan, menampilkan QR Code pada layar proyektor, memantau kehadiran mahasiswa secara langsung, serta memverifikasi pengajuan izin.</p>
          <ul>
            <li><span class="material-symbols-outlined">check_circle</span> Pembukaan sesi &amp; tampilan QR proyektor</li>
            <li><span class="material-symbols-outlined">check_circle</span> Pembaruan token &amp; penutupan sesi otomatis</li>
            <li><span class="material-symbols-outlined">check_circle</span> Pengisian presensi manual per mahasiswa</li>
            <li><span class="material-symbols-outlined">check_circle</span> Verifikasi permohonan izin &amp; komplain</li>
          </ul>
        </div>

        <div class="role-card reveal">
          <div class="role-icon"><span class="material-symbols-outlined">school</span></div>
          <span class="tag">Peserta Didik</span>
          <h3>Mahasiswa</h3>
          <p class="desc">Melakukan pemindaian QR Code untuk pencatatan kehadiran mandiri, memantau riwayat akumulasi kehadiran, serta mengajukan permohonan izin atau sakit secara resmi.</p>
          <ul>
            <li><span class="material-symbols-outlined">check_circle</span> Pemindaian QR Code atau input token manual</li>
            <li><span class="material-symbols-outlined">check_circle</span> Pemantauan persentase kelayakan UAS</li>
            <li><span class="material-symbols-outlined">check_circle</span> Pengajuan izin/sakit beserta bukti lampiran</li>
            <li><span class="material-symbols-outlined">check_circle</span> Pengajuan sanggahan/komplain kehadiran</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- FITUR -->
  <section id="fitur" style="background:#fff;">
    <div class="wrap">
      <div class="sec-head center reveal">
        <span class="eyebrow">Keunggulan Sistem</span>
        <h2>Fitur Utama SIABSEN</h2>
        <p>Setiap fitur dirancang untuk memastikan proses presensi berjalan akurat, transparan, dan efisien bagi seluruh civitas akademika.</p>
      </div>

      <div class="bento">
        <div class="card span2 reveal">
          <div class="ico teal"><span class="material-symbols-outlined">qr_code_scanner</span></div>
          <h3>QR Code Dinamis dengan Token Berganti</h3>
          <p>Dosen menampilkan QR Code di layar kelas yang tokennya dapat diperbarui sewaktu-waktu. Mekanisme ini mencegah penyalahgunaan berupa penyebaran kode melalui pesan singkat. Mahasiswa juga dapat memasukkan token secara manual apabila kamera perangkat tidak berfungsi.</p>
          <div class="foot" style="color:var(--primary);"><span class="material-symbols-outlined" style="font-size:17px;">bolt</span> Token dapat diperbarui kapan saja oleh dosen</div>
        </div>

        <div class="card reveal">
          <div class="ico green"><span class="material-symbols-outlined">location_on</span></div>
          <h3>Verifikasi Area Perkuliahan</h3>
          <p>Lokasi mahasiswa diverifikasi secara presisi berdasarkan radius area perkuliahan kampus. Presensi hanya dapat diproses jika posisi mahasiswa terverifikasi berada di lingkungan kampus.</p>
          <div class="foot" style="color:var(--hadir);"><span class="material-symbols-outlined" style="font-size:17px;">radar</span> Geofencing Radius Ruang Kuliah</div>
        </div>

        <div class="card reveal">
          <div class="ico amber"><span class="material-symbols-outlined">picture_as_pdf</span></div>
          <h3>Rekap PDF & Excel</h3>
          <p>Unduh rekap kehadiran per kelas, per mata kuliah, atau rentang tanggal tertentu — langsung dalam format PDF atau CSV Excel.</p>
          <div class="foot" style="color:var(--secondary);"><span class="material-symbols-outlined" style="font-size:17px;">download</span> Ekspor PDF & Excel</div>
        </div>

        <div class="card reveal">
          <div class="ico blue"><span class="material-symbols-outlined">mail</span></div>
          <h3>Pengajuan Izin & Sakit</h3>
          <p>Mahasiswa dapat mengajukan izin atau keterangan sakit melalui dashboard, disertai lampiran surat pendukung (PDF, JPG, PNG). Setelah diverifikasi oleh dosen atau admin, status kehadiran akan diperbarui secara otomatis.</p>
          <div class="foot" style="color:var(--izin);"><span class="material-symbols-outlined" style="font-size:17px;">attach_file</span> Unggah surat pendukung</div>
        </div>

        <div class="card span2 reveal">
          <div class="ico red"><span class="material-symbols-outlined">warning</span></div>
          <h3>Pemantauan Syarat Kehadiran UAS</h3>
          <p>Sistem menghitung persentase kehadiran setiap mahasiswa secara otomatis. Apabila kehadiran berada di bawah ambang batas 75%, indikator peringatan akan ditampilkan. Mahasiswa yang tidak melakukan presensi saat sesi ditutup akan tercatat sebagai Alpa.</p>
          <div class="foot" style="color:var(--error);"><span class="material-symbols-outlined" style="font-size:17px;">shield_alert</span> Ambang batas kehadiran 75% · Pencatatan Alpa otomatis</div>
        </div>

        <div class="card reveal">
          <div class="ico amber"><span class="material-symbols-outlined">rate_review</span></div>
          <h3>Pengajuan Komplain Presensi</h3>
          <p>Apabila terdapat ketidaksesuaian status kehadiran, mahasiswa dapat mengajukan komplain melalui dashboard. Dosen atau admin akan meninjau pengajuan dan memberikan tanggapan beserta resolusinya.</p>
          <div class="foot" style="color:var(--secondary);"><span class="material-symbols-outlined" style="font-size:17px;">support_agent</span> Ditinjau oleh dosen atau admin</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ALUR -->
  <section id="alur">
    <div class="wrap">
      <div class="flow reveal">
        <div style="padding:64px 48px 56px;">
          <div class="sec-head center">
            <span class="eyebrow">Alur Presensi Digital</span>
            <h2>Cara Kerja SIABSEN</h2>
          </div>
          <div class="flow-grid">
            <div class="flow-step reveal">
              <div class="flow-num">01</div>
              <h3>Dosen Membuka Sesi Presensi</h3>
              <p>Dosen memilih jadwal mata kuliah dan nomor pertemuan, kemudian menampilkan QR Code di layar proyektor. Token dapat diperbarui sewaktu-waktu selama sesi berlangsung.</p>
            </div>
            <div class="flow-step reveal">
              <div class="flow-num">02</div>
              <h3>Mahasiswa Melakukan Presensi</h3>
              <p>Mahasiswa memindai QR Code menggunakan kamera perangkat, atau memasukkan token secara manual. Lokasi mahasiswa diverifikasi secara otomatis berdasarkan radius area kampus.</p>
            </div>
            <div class="flow-step reveal">
              <div class="flow-num">03</div>
              <h3>Rekapitulasi Otomatis</h3>
              <p>Data kehadiran tercatat secara langsung. Dosen dapat memperbarui status izin atau sakit, kemudian menutup sesi. Mahasiswa yang belum tercatat akan otomatis diberi status Alpa.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq" style="background:#fff;">
    <div class="wrap">
      <div class="sec-head center reveal">
        <span class="eyebrow">Informasi Umum</span>
        <h2>Pertanyaan yang Sering Diajukan</h2>
      </div>
      <div class="faq-list">
        <details open class="reveal">
          <summary>Bagaimana jika kamera tidak dapat memindai QR Code?<span class="material-symbols-outlined">expand_more</span></summary>
          <p>Di bawah QR Code yang ditampilkan dosen terdapat token 12 karakter. Token tersebut dapat dimasukkan secara manual melalui formulir presensi tanpa memerlukan kamera.</p>
        </details>
        <details class="reveal">
          <summary>Apakah layanan lokasi harus aktif saat melakukan presensi?<span class="material-symbols-outlined">expand_more</span></summary>
          <p>Ya, izin lokasi pada browser perlu diaktifkan agar sistem dapat memverifikasi bahwa mahasiswa berada di lingkungan kampus. Jika posisi berada di luar radius yang ditentukan, presensi tidak dapat diproses.</p>
        </details>
        <details class="reveal">
          <summary>Bagaimana prosedur pengajuan izin atau keterangan sakit?<span class="material-symbols-outlined">expand_more</span></summary>
          <p>Mahasiswa dapat mengajukan melalui menu "Pengajuan Izin" di dashboard, disertai unggahan surat pendukung. Dosen atau admin akan memverifikasi pengajuan sebelum status kehadiran diperbarui.</p>
        </details>
        <details class="reveal">
          <summary>Apakah presensi masih dapat dilakukan jika token sudah berganti?<span class="material-symbols-outlined">expand_more</span></summary>
          <p>Selama sesi presensi masih dibuka oleh dosen, token yang ditampilkan di layar tetap berlaku. Mahasiswa dapat melakukan presensi kapan saja sebelum dosen menutup sesi tersebut.</p>
        </details>
        <details class="reveal">
          <summary>Apa yang terjadi jika tidak melakukan presensi hingga sesi ditutup?<span class="material-symbols-outlined">expand_more</span></summary>
          <p>Mahasiswa yang belum tercatat saat dosen menutup sesi akan otomatis diberi status Alpa. Dosen tetap memiliki wewenang untuk mengubah status secara manual apabila diperlukan.</p>
        </details>
        <details class="reveal">
          <summary>Berapa radius area verifikasi lokasi?<span class="material-symbols-outlined">expand_more</span></summary>
          <p>Radius verifikasi dihitung dari titik koordinat kampus sesuai pengaturan yang ditentukan administrator. Jika mahasiswa berada di luar jangkauan tersebut, presensi tidak dapat diproses.</p>
        </details>
        <details class="reveal">
          <summary>Bagaimana jika status presensi tidak sesuai?<span class="material-symbols-outlined">expand_more</span></summary>
          <p>Mahasiswa dapat mengajukan komplain melalui menu "Komplain Presensi" di dashboard. Dosen atau admin akan meninjau pengajuan dan memberikan tanggapan beserta resolusinya.</p>
        </details>
        <details class="reveal">
          <summary>Apa perbedaan antara status Hadir dan Terlambat?<span class="material-symbols-outlined">expand_more</span></summary>
          <p>Kedua status tetap dihitung dalam persentase kehadiran untuk memenuhi syarat UAS. Status Terlambat diberikan apabila mahasiswa melakukan presensi setelah batas waktu yang ditentukan oleh dosen.</p>
        </details>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section>
    <div class="wrap">
      <div class="cta-band reveal">
        <h2>Siap Beralih ke Presensi Digital?</h2>
        <p>Hubungi admin program studi untuk mulai menggunakan SIABSEN pada pertemuan berikutnya.</p>
        <div class="hero-cta">
          @auth
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
              <span class="material-symbols-outlined" style="font-size:18px;">rocket_launch</span> Buka Dashboard
            </a>
          @else
            <a href="{{ route('login') }}" class="btn btn-primary">
              <span class="material-symbols-outlined" style="font-size:18px;">login</span> Masuk ke Portal
            </a>
          @endauth
        </div>
      </div>
    </div>
  </section>
</main>

<footer>
  <div class="wrap foot-row">
    <div class="foot-brand">
      <div class="brand-mark" style="overflow:hidden; border-radius:10px;"><img src="{{ asset('images/logo.jpg') }}" alt="SIABSEN Logo" style="width:100%; height:100%; object-fit:cover;" /></div>
      <div>
        <b>SIABSEN</b><br>
        <span>Sistem Informasi Absensi Mahasiswa · UNIROW Tuban</span>
      </div>
    </div>
    <div class="foot-meta">
      <span>&copy; {{ date('Y') }} SIABSEN</span>
      <span class="mono">NIM: 1412240028</span>
    </div>
  </div>
</footer>

<script>
  // ---- Rotating session token ----
  const chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
  function randToken(){
    let t = "";
    for(let i=0;i<12;i++) t += chars[Math.floor(Math.random()*chars.length)];
    return t;
  }
  const tokenEl = document.getElementById('tokenCode');
  const barEl = document.getElementById('tokenBar');
  function rotateToken(){
    tokenEl.textContent = randToken();
    barEl.style.animation = 'none';
    void barEl.offsetWidth;
    barEl.style.animation = 'tick 4s linear infinite';
  }
  setInterval(rotateToken, 4000);

  // ---- Live roster grid ----
  const TOTAL = 40;
  const rosterEl = document.getElementById('roster');
  const seats = [];
  for(let i=0;i<TOTAL;i++){
    const d = document.createElement('div');
    d.className = 'seat';
    rosterEl.appendChild(d);
    seats.push(d);
  }
  // pra-tentukan komposisi akhir: mayoritas hadir, sedikit izin/sakit/alpa
  const finalStatus = [];
  for(let i=0;i<31;i++) finalStatus.push('hadir');
  for(let i=0;i<3;i++) finalStatus.push('terlambat');
  for(let i=0;i<2;i++) finalStatus.push('izin');
  for(let i=0;i<1;i++) finalStatus.push('sakit');
  for(let i=0;i<3;i++) finalStatus.push('alpa');
  // shuffle
  for(let i=finalStatus.length-1;i>0;i--){
    const j = Math.floor(Math.random()*(i+1));
    [finalStatus[i],finalStatus[j]] = [finalStatus[j],finalStatus[i]];
  }
  const order = [...Array(TOTAL).keys()];
  for(let i=order.length-1;i>0;i--){
    const j = Math.floor(Math.random()*(i+1));
    [order[i],order[j]] = [order[j],order[i]];
  }

  const hadirCountEl = document.getElementById('hadirCount');
  const pctLabelEl = document.getElementById('pctLabel');
  let filled = 0, hadirTotal = 0;

  function fillNext(){
    if(filled >= TOTAL){
      setTimeout(resetRoster, 3800);
      return;
    }
    const idx = order[filled];
    const status = finalStatus[filled];
    seats[idx].classList.add(status, 'pop');
    setTimeout(()=> seats[idx].classList.remove('pop'), 260);
    if(status === 'hadir' || status === 'terlambat') hadirTotal++;
    filled++;
    hadirCountEl.textContent = hadirTotal;
    pctLabelEl.textContent = Math.round((filled/TOTAL)*100) + '% terisi';
    setTimeout(fillNext, 140);
  }

  function resetRoster(){
    seats.forEach(s => s.className = 'seat');
    filled = 0; hadirTotal = 0;
    hadirCountEl.textContent = '0';
    pctLabelEl.textContent = '0%';
    setTimeout(fillNext, 900);
  }

  if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
    fillNext();
  } else {
    seats.forEach((s,i)=> s.classList.add(finalStatus[i] || 'hadir'));
    hadirCountEl.textContent = '34';  // 31 hadir + 3 terlambat
    pctLabelEl.textContent = '100%';
  }

  // ---- Reveal on scroll ----
  const revealEls = document.querySelectorAll('.reveal');
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{ if(e.isIntersecting) e.target.classList.add('in'); });
  }, {threshold:.15});
  revealEls.forEach(el=> io.observe(el));
</script>

</body>
</html>
