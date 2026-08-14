<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SIABSEN — Presensi Perkuliahan Modern &amp; Terpadu UNIROW Tuban</title>
<meta name="description" content="SIABSEN: Sistem Informasi Presensi Perkuliahan Modern di UNIROW Tuban dengan QR Code dinamis, verifikasi GPS area perkuliahan, dan rekapitulasi otomatis.">
<link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

<!-- Fonts & Icons -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

@vite(['resources/css/welcome.css', 'resources/js/modules/welcome-landing.js'])
</head>
<body>

<!-- Navigation Header -->
<header class="site">
  <div class="wrap nav-container">
    <div class="brand">
      <div class="brand-mark">
        <img src="{{ asset('images/logo.jpg') }}" alt="SIABSEN Logo" />
      </div>
      <div class="brand-text">
        <b>SIABSEN</b>
        <span>UNIROW Tuban</span>
      </div>
    </div>
    
    <nav class="nav-menu">
      <a href="#peran" class="nav-link">Peran</a>
      <a href="#fitur" class="nav-link">Fitur Utama</a>
      <a href="#alur" class="nav-link">Cara Kerja</a>
      <a href="#faq" class="nav-link">FAQ</a>
    </nav>
    
    @if (Route::has('login'))
      @auth
        <a href="{{ route('dashboard') }}" class="btn btn-primary">
          <span class="material-symbols-outlined">dashboard</span>
          Dashboard Portal
        </a>
      @else
        <a href="{{ route('login') }}" class="btn btn-primary">
          <span class="material-symbols-outlined">login</span>
          Portal Login
        </a>
      @endauth
    @endif
  </div>
</header>

<main>
  <!-- Hero Section -->
  <section class="hero-section hero-gradient">
    <div class="wrap hero-grid">
      <div class="z-10">
        <span class="eyebrow mb-6">
          <span class="dot"></span> Presensi Digital Akademik
        </span>
        <h1 class="hero-title">
          Presensi Perkuliahan <br>
          <span class="highlight">Modern &amp; Terpadu.</span>
        </h1>
        <p class="hero-desc">
          SIABSEN memodernisasi pencatatan presensi perkuliahan di lingkungan UNIROW Tuban dengan sistem QR Code dinamis dan verifikasi area lokasi perkuliahan. Cepat, aman, dan terekap otomatis.
        </p>
        <div class="hero-actions">
          @auth
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
              Buka Dashboard
              <span class="material-symbols-outlined">arrow_forward</span>
            </a>
          @else
            <a href="{{ route('login') }}" class="btn btn-primary">
              Masuk ke Portal
              <span class="material-symbols-outlined">arrow_forward</span>
            </a>
          @endauth
          <a href="#alur" class="btn btn-ghost">
            <span class="material-symbols-outlined">play_circle</span>
            Lihat Cara Kerja
          </a>
        </div>
        
        <div class="hero-stats">
          <div class="stat-item">
            <b>&lt;3 dtk</b>
            <span>Kecepatan Scan</span>
          </div>
          <div class="stat-item">
            <b>500 m</b>
            <span>Radius GPS Maks</span>
          </div>
          <div class="stat-item">
            <b>3 Peran</b>
            <span>Admin • Dosen • Mahasiswa</span>
          </div>
        </div>
      </div>

      <!-- Live Mockup Panel -->
      <div class="mockup-wrapper">
        <!-- Glow accents behind mockup -->
        <div class="glow-bg-1"></div>
        <div class="glow-bg-2"></div>
        
        <div class="mockup-card">
          <div class="mockup-header">
            <div>
              <h3 class="mockup-course-title">Pemrograman Web A</h3>
              <p class="mockup-course-sub">Pertemuan ke-6 • Lab Komputer 1</p>
            </div>
            <span class="status-badge-active">
              <span class="blip"></span> Sesi Aktif
            </span>
          </div>

          <div class="token-container">
            <p class="token-label">Token Sesi Berjalan</p>
            <div class="token-code mono" id="tokenCode">NSW3BZ21MNPQ</div>
            <div class="bar-track">
              <div class="bar-fill" id="tokenBar"></div>
            </div>
          </div>

          <!-- Dynamic seat roster initialized by welcome-landing.js -->
          <div class="roster-grid" id="roster"></div>

          <div class="roster-legend">
            <span><i class="c-hadir"></i> Hadir</span>
            <span><i class="c-terlambat"></i> Terlambat</span>
            <span><i class="c-izin"></i> Izin</span>
            <span><i class="c-sakit"></i> Sakit</span>
            <span><i class="c-alpa"></i> Alpa</span>
          </div>

          <div class="mockup-footer">
            <span style="color: var(--on-surface-variant);">
              <b id="hadirCount" style="color: var(--on-surface); font-size: 16px;">0</b> / 40 mahasiswa hadir
            </span>
            <span id="pctLabel" style="color: var(--primary-container); font-weight: 700;">0% terisi</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Peran (Roles) Section -->
  <section id="peran" class="reveal">
    <div class="wrap">
      <div class="sec-header center">
        <span class="eyebrow">Tiga Peran, Satu Sistem</span>
        <h2>Antarmuka Terintegrasi Berdasarkan Peran</h2>
        <p>Sistem menyediakan hak akses terstruktur yang disesuaikan dengan kewenangan masing-masing entitas akademik.</p>
      </div>

      <div class="roles-grid">
        <!-- Admin Role Card -->
        <div class="role-card reveal">
          <div class="role-icon-box">
            <span class="material-symbols-outlined">admin_panel_settings</span>
          </div>
          <span class="role-tag">Administrator</span>
          <h3>Admin</h3>
          <p class="desc">Mengelola data master akademik meliputi akun pengguna, jadwal perkuliahan, mata kuliah, pengumuman kampus, kalender akademik, serta rekapitulasi presensi seluruh program studi.</p>
          <ul>
            <li><span class="material-symbols-outlined">check_circle</span> Pengelolaan data user, kelas &amp; mata kuliah</li>
            <li><span class="material-symbols-outlined">check_circle</span> Penjadwalan &amp; pengumuman akademik</li>
            <li><span class="material-symbols-outlined">check_circle</span> Verifikasi izin &amp; klarifikasi presensi</li>
            <li><span class="material-symbols-outlined">check_circle</span> Ekspor rekapitulasi PDF &amp; Excel</li>
          </ul>
        </div>

        <!-- Dosen Role Card -->
        <div class="role-card reveal">
          <div class="role-icon-box">
            <span class="material-symbols-outlined">co_present</span>
          </div>
          <span class="role-tag">Pengampu Perkuliahan</span>
          <h3>Dosen</h3>
          <p class="desc">Membuka sesi presensi perkuliahan, menampilkan QR Code pada layar proyektor, memantau kehadiran mahasiswa secara langsung, serta memverifikasi pengajuan izin.</p>
          <ul>
            <li><span class="material-symbols-outlined">check_circle</span> Pembukaan sesi &amp; tampilan QR proyektor</li>
            <li><span class="material-symbols-outlined">check_circle</span> Pembaruan token &amp; penutupan sesi otomatis</li>
            <li><span class="material-symbols-outlined">check_circle</span> Pengisian presensi manual per mahasiswa</li>
            <li><span class="material-symbols-outlined">check_circle</span> Verifikasi permohonan izin &amp; komplain</li>
          </ul>
        </div>

        <!-- Mahasiswa Role Card -->
        <div class="role-card reveal">
          <div class="role-icon-box">
            <span class="material-symbols-outlined">school</span>
          </div>
          <span class="role-tag">Peserta Didik</span>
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

  <!-- Fitur Utama Section (Bento Grid) -->
  <section id="fitur" style="background-color: var(--surface-container-lowest);">
    <div class="wrap">
      <div class="sec-header center reveal">
        <span class="eyebrow">Keunggulan Sistem</span>
        <h2>Fitur Utama SIABSEN</h2>
        <p>Setiap fitur dirancang untuk memastikan proses presensi berjalan akurat, transparan, dan efisien bagi seluruh civitas akademika.</p>
      </div>

      <div class="bento-grid">
        <!-- Bento Item 1: QR Code Dinamis (Span 2) -->
        <div class="bento-card span-2 reveal">
          <div class="bento-icon teal">
            <span class="material-symbols-outlined">qr_code_scanner</span>
          </div>
          <h3>QR Code Dinamis dengan Token Berganti</h3>
          <p>Dosen menampilkan QR Code di layar kelas yang tokennya dapat diperbarui sewaktu-waktu. Mekanisme ini mencegah penyalahgunaan berupa penyebaran kode melalui pesan singkat. Mahasiswa juga dapat memasukkan token secara manual apabila kamera perangkat tidak berfungsi.</p>
          <div class="bento-foot" style="color: var(--primary-container);">
            <span class="material-symbols-outlined">bolt</span> Token dapat diperbarui kapan saja oleh dosen
          </div>
        </div>

        <!-- Bento Item 2: Verifikasi Area -->
        <div class="bento-card reveal">
          <div class="bento-icon green">
            <span class="material-symbols-outlined">location_on</span>
          </div>
          <h3>Verifikasi Area Perkuliahan</h3>
          <p>Lokasi mahasiswa diverifikasi secara presisi berdasarkan radius area perkuliahan kampus. Presensi hanya dapat diproses jika posisi mahasiswa terverifikasi berada di lingkungan kampus.</p>
          <div class="bento-foot" style="color: var(--secondary);">
            <span class="material-symbols-outlined">radar</span> Geofencing Radius Ruang Kuliah
          </div>
        </div>

        <!-- Bento Item 3: Rekap PDF & Excel -->
        <div class="bento-card reveal">
          <div class="bento-icon amber">
            <span class="material-symbols-outlined">picture_as_pdf</span>
          </div>
          <h3>Rekap PDF &amp; Excel</h3>
          <p>Unduh rekap kehadiran per kelas, per mata kuliah, atau rentang tanggal tertentu — langsung dalam format PDF atau CSV Excel.</p>
          <div class="bento-foot" style="color: var(--sakit);">
            <span class="material-symbols-outlined">download</span> Ekspor PDF &amp; Excel Instan
          </div>
        </div>

        <!-- Bento Item 4: Pengajuan Izin -->
        <div class="bento-card reveal">
          <div class="bento-icon blue">
            <span class="material-symbols-outlined">mail</span>
          </div>
          <h3>Pengajuan Izin &amp; Sakit</h3>
          <p>Mahasiswa dapat mengajukan izin atau keterangan sakit melalui dashboard, disertai lampiran surat pendukung (PDF, JPG, PNG). Verifikasi dilakukan secara fleksibel oleh dosen/admin.</p>
          <div class="bento-foot" style="color: var(--izin);">
            <span class="material-symbols-outlined">attach_file</span> Unggah Surat Pendukung
          </div>
        </div>

        <!-- Bento Item 5: Pemantauan UAS (Span 2) -->
        <div class="bento-card span-2 reveal">
          <div class="bento-icon red">
            <span class="material-symbols-outlined">warning</span>
          </div>
          <h3>Pemantauan Syarat Kehadiran UAS &amp; Auto Alpa</h3>
          <p>Sistem menghitung persentase kehadiran setiap mahasiswa secara otomatis. Apabila kehadiran berada di bawah ambang batas 75%, indikator peringatan akan ditampilkan. Mahasiswa yang tidak melakukan presensi saat sesi ditutup akan otomatis tercatat sebagai Alpa.</p>
          <div class="bento-foot" style="color: var(--error);">
            <span class="material-symbols-outlined">shield_alert</span> Ambang Batas 75% • Pencatatan Alpa Otomatis
          </div>
        </div>

        <!-- Bento Item 6: Pengajuan Komplain -->
        <div class="bento-card reveal">
          <div class="bento-icon amber">
            <span class="material-symbols-outlined">rate_review</span>
          </div>
          <h3>Pengajuan Komplain Presensi</h3>
          <p>Apabila terdapat ketidaksesuaian status kehadiran, mahasiswa dapat mengajukan komplain melalui dashboard. Dosen atau admin akan meninjau pengajuan dan memberikan tanggapan beserta resolusinya.</p>
          <div class="bento-foot" style="color: var(--sakit);">
            <span class="material-symbols-outlined">support_agent</span> Ditinjau Dosen / Admin
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Cara Kerja Section -->
  <section id="alur">
    <div class="wrap">
      <div class="flow-container reveal">
        <div class="sec-header center">
          <span class="eyebrow">Alur Presensi Digital</span>
          <h2>Cara Kerja SIABSEN</h2>
          <p>Tiga langkah praktis menuju tata kelola presensi yang modern dan efisien.</p>
        </div>

        <div class="flow-grid">
          <div class="flow-card reveal">
            <div class="flow-step-num">01</div>
            <h3>Dosen Membuka Sesi Presensi</h3>
            <p>Dosen memilih jadwal mata kuliah dan nomor pertemuan, kemudian menampilkan QR Code di layar proyektor. Token dapat diperbarui sewaktu-waktu selama sesi berlangsung.</p>
          </div>

          <div class="flow-card reveal">
            <div class="flow-step-num">02</div>
            <h3>Mahasiswa Melakukan Presensi</h3>
            <p>Mahasiswa memindai QR Code menggunakan kamera perangkat, atau memasukkan token secara manual. Lokasi mahasiswa diverifikasi secara otomatis berdasarkan radius area kampus.</p>
          </div>

          <div class="flow-card reveal">
            <div class="flow-step-num">03</div>
            <h3>Rekapitulasi Otomatis</h3>
            <p>Data kehadiran tercatat secara langsung. Dosen dapat memperbarui status izin atau sakit, kemudian menutup sesi. Mahasiswa yang belum tercatat akan otomatis diberi status Alpa.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section id="faq" style="background-color: var(--surface-container-lowest);">
    <div class="wrap">
      <div class="sec-header center reveal">
        <span class="eyebrow">Informasi Umum</span>
        <h2>Pertanyaan yang Sering Diajukan</h2>
        <p>Temukan jawaban atas pertanyaan umum seputar penggunaan sistem SIABSEN.</p>
      </div>

      <div class="faq-wrapper">
        <details open class="faq-item reveal">
          <summary class="faq-summary">
            <span>Bagaimana jika kamera tidak dapat memindai QR Code?</span>
            <span class="material-symbols-outlined">expand_more</span>
          </summary>
          <div class="faq-answer">
            Di bawah QR Code yang ditampilkan dosen terdapat token 12 karakter. Token tersebut dapat dimasukkan secara manual melalui formulir presensi tanpa memerlukan kamera.
          </div>
        </details>

        <details class="faq-item reveal">
          <summary class="faq-summary">
            <span>Apakah layanan lokasi harus aktif saat melakukan presensi?</span>
            <span class="material-symbols-outlined">expand_more</span>
          </summary>
          <div class="faq-answer">
            Ya, izin lokasi pada browser perlu diaktifkan agar sistem dapat memverifikasi bahwa mahasiswa berada di lingkungan kampus. Jika posisi berada di luar radius yang ditentukan, presensi tidak dapat diproses.
          </div>
        </details>

        <details class="faq-item reveal">
          <summary class="faq-summary">
            <span>Bagaimana prosedur pengajuan izin atau keterangan sakit?</span>
            <span class="material-symbols-outlined">expand_more</span>
          </summary>
          <div class="faq-answer">
            Mahasiswa dapat mengajukan melalui menu "Pengajuan Izin" di dashboard, disertai unggahan surat pendukung. Dosen atau admin akan memverifikasi pengajuan sebelum status kehadiran diperbarui.
          </div>
        </details>

        <details class="faq-item reveal">
          <summary class="faq-summary">
            <span>Apakah presensi masih dapat dilakukan jika token sudah berganti?</span>
            <span class="material-symbols-outlined">expand_more</span>
          </summary>
          <div class="faq-answer">
            Selama sesi presensi masih dibuka oleh dosen, token yang ditampilkan di layar tetap berlaku. Mahasiswa dapat melakukan presensi kapan saja sebelum dosen menutup sesi tersebut.
          </div>
        </details>

        <details class="faq-item reveal">
          <summary class="faq-summary">
            <span>Apa yang terjadi jika tidak melakukan presensi hingga sesi ditutup?</span>
            <span class="material-symbols-outlined">expand_more</span>
          </summary>
          <div class="faq-answer">
            Mahasiswa yang belum tercatat saat dosen menutup sesi akan otomatis diberi status Alpa. Dosen tetap memiliki wewenang untuk mengubah status secara manual apabila diperlukan.
          </div>
        </details>

        <details class="faq-item reveal">
          <summary class="faq-summary">
            <span>Berapa radius area verifikasi lokasi?</span>
            <span class="material-symbols-outlined">expand_more</span>
          </summary>
          <div class="faq-answer">
            Radius verifikasi dihitung dari titik koordinat kampus sesuai pengaturan yang ditentukan administrator (maksimal 500 meter). Jika mahasiswa berada di luar jangkauan tersebut, presensi tidak dapat diproses.
          </div>
        </details>

        <details class="faq-item reveal">
          <summary class="faq-summary">
            <span>Bagaimana jika status presensi tidak sesuai?</span>
            <span class="material-symbols-outlined">expand_more</span>
          </summary>
          <div class="faq-answer">
            Mahasiswa dapat mengajukan komplain melalui menu "Komplain Presensi" di dashboard. Dosen atau admin akan meninjau pengajuan dan memberikan tanggapan beserta resolusinya.
          </div>
        </details>

        <details class="faq-item reveal">
          <summary class="faq-summary">
            <span>Apa perbedaan antara status Hadir dan Terlambat?</span>
            <span class="material-symbols-outlined">expand_more</span>
          </summary>
          <div class="faq-answer">
            Kedua status tetap dihitung dalam persentase kehadiran untuk memenuhi syarat UAS. Status Terlambat diberikan apabila mahasiswa melakukan presensi setelah batas waktu yang ditentukan oleh dosen.
          </div>
        </details>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="reveal">
    <div class="wrap">
      <div class="cta-banner">
        <h2>Siap Beralih ke Presensi Digital?</h2>
        <p>Hubungi admin program studi untuk mulai menggunakan SIABSEN pada pertemuan berikutnya.</p>
        <div class="cta-buttons">
          @auth
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
              <span class="material-symbols-outlined">rocket_launch</span>
              Buka Dashboard
            </a>
          @else
            <a href="{{ route('login') }}" class="btn btn-primary">
              <span class="material-symbols-outlined">login</span>
              Masuk ke Portal
            </a>
          @endauth
        </div>
      </div>
    </div>
  </section>
</main>

<!-- Footer -->
<footer class="site-footer">
  <div class="wrap">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="brand">
          <div class="brand-mark">
            <img src="{{ asset('images/logo.jpg') }}" alt="SIABSEN Logo" />
          </div>
          <div class="brand-text">
            <b>SIABSEN</b>
            <span>UNIROW Tuban</span>
          </div>
        </div>
        <p>
          Sistem informasi presensi akademik modern untuk institusi pendidikan tinggi. Membangun budaya disiplin melalui teknologi terintegrasi.
        </p>
      </div>

      <div class="footer-column">
        <h4>Platform</h4>
        <ul>
          <li><a href="{{ route('login') }}">University Portal</a></li>
          <li><a href="#faq">Help Desk &amp; FAQ</a></li>
          <li><a href="#alur">Alur Presensi</a></li>
        </ul>
      </div>

      <div class="footer-column">
        <h4>Legal &amp; Info</h4>
        <ul>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms of Service</a></li>
          <li><a href="#">UNIROW Academic Systems</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <div>
        &copy; {{ date('Y') }} SIABSEN Academic Systems. All rights reserved. Built for institutional excellence.
      </div>
      <div class="mono" style="color: var(--primary-container); font-weight: 700;">
        NIM: 1412240028
      </div>
    </div>
  </div>
</footer>

</body>
</html>
