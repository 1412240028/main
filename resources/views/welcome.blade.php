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
@vite(['resources/css/welcome.css', 'resources/js/modules/welcome-landing.js'])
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
</body>
</html>
