<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SDN Lembang Bau No 16 Kepulauan Selayar</title>
  <meta name="description" content="Template website sekolah modern berbasis Bootstrap 5">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{
      --primary:#e2232a;
      --primary-dark:#b5161d;
      --accent:#ffc107;
      --soft:#fff5f5;
      --dark:#222;
    }
    body{
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      color:#333;
      background:#fff;
    }
    .topbar{
      background:var(--primary);
      color:#fff;
      font-size:.9rem;
      padding:.45rem 0;
    }
    .navbar{
      box-shadow:0 8px 25px rgba(0,0,0,.08);
      background:#fff;
    }
    .navbar-brand img{
      width:42px;
      height:42px;
      object-fit:cover;
      border-radius:50%;
    }
    .nav-link{
      font-weight:600;
    }
    .nav-link:hover{
      color:var(--primary);
    }
    .btn-primary-custom{
      background:var(--primary);
      border:0;
      color:#fff;
      font-weight:700;
      padding:.8rem 1.25rem;
      border-radius:999px;
      box-shadow:0 12px 24px rgba(226,35,42,.24);
    }
    .btn-primary-custom:hover{
      background:var(--primary-dark);
      color:#fff;
    }
    .btn-outline-custom{
      border:2px solid var(--primary);
      color:var(--primary);
      font-weight:700;
      padding:.7rem 1.25rem;
      border-radius:999px;
    }
    .btn-outline-custom:hover{
      background:var(--primary);
      color:#fff;
    }
    .hero{
      position:relative;
      overflow:hidden;
      background:
        linear-gradient(110deg, rgba(226,35,42,.95), rgba(181,22,29,.82)),
        url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80') center/cover;
      color:#fff;
      padding:110px 0 90px;
    }
    .hero::after{
      content:"";
      position:absolute;
      right:-120px;
      top:-120px;
      width:360px;
      height:360px;
      border-radius:50%;
      background:rgba(255,255,255,.12);
    }
    .hero-card{
      background:rgba(255,255,255,.13);
      border:1px solid rgba(255,255,255,.25);
      backdrop-filter: blur(6px);
      border-radius:26px;
      padding:1.25rem;
    }
    .section-title{
      font-weight:800;
      color:#222;
    }
    .section-subtitle{
      color:#777;
      max-width:760px;
      margin:auto;
    }
    section{
      padding:80px 0;
    }
    .feature-card,
    .why-card,
    .news-card,
    .testimonial-card{
      border:0;
      border-radius:24px;
      box-shadow:0 12px 30px rgba(0,0,0,.08);
      height:100%;
      overflow:hidden;
      transition:.25s ease;
    }
    .feature-card:hover,
    .why-card:hover,
    .news-card:hover{
      transform:translateY(-6px);
    }
    .icon-circle{
      width:58px;
      height:58px;
      display:inline-grid;
      place-items:center;
      border-radius:18px;
      background:var(--soft);
      color:var(--primary);
      font-size:1.7rem;
      margin-bottom:1rem;
    }
    .bg-soft{
      background:linear-gradient(180deg,#fff,#fff5f5);
    }
    .video-box{
      border-radius:28px;
      overflow:hidden;
      box-shadow:0 15px 35px rgba(0,0,0,.12);
      aspect-ratio:16/9;
      background:#111;
    }
    .video-box iframe{
      width:100%;
      height:100%;
    }
    .stats{
      background:var(--primary);
      color:#fff;
      border-radius:30px;
      padding:40px 20px;
      box-shadow:0 14px 34px rgba(226,35,42,.28);
    }
    .stat-number{
      font-size:2.5rem;
      font-weight:900;
    }
    .gallery-img{
      height:220px;
      object-fit:cover;
      border-radius:22px;
      width:100%;
      box-shadow:0 10px 25px rgba(0,0,0,.1);
    }
    .news-card img{
      height:210px;
      object-fit:cover;
    }
    .badge-category{
      background:var(--soft);
      color:var(--primary);
      border-radius:999px;
      padding:.45rem .75rem;
      font-weight:700;
      font-size:.8rem;
    }
    .faq .accordion-button:not(.collapsed){
      color:var(--primary);
      background:var(--soft);
      box-shadow:none;
    }
    footer{
      background:#171717;
      color:#ddd;
      padding:60px 0 25px;
    }
    footer a{
      color:#ddd;
      text-decoration:none;
    }
    footer a:hover{
      color:#fff;
    }
    .footer-logo{
      width:52px;
      height:52px;
      border-radius:50%;
      object-fit:cover;
      background:#fff;
    }
    @media(max-width:768px){
      .hero{
        padding:80px 0 60px;
      }
      section{
        padding:55px 0;
      }
      .display-4{
        font-size:2.3rem;
      }
    }
  </style>
</head>
<body>

  <div class="topbar">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
      <div><i class="bi bi-geo-alt-fill me-1"></i> Lembang Bau, Desa Bone Tumur, Kec. Bontomanai, Kab. Kepulauan Selayar</div>
      <div>
        <span class="me-3"><i class="bi bi-envelope-fill me-1"></i> sdn_lembangbau50@yahoo.com</span>
        <span><i class="bi bi-telephone-fill me-1"></i> 085796063002</span>
      </div>
    </div>
  </div>

  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="#">
        <img src="https://placehold.co/100x100/e2232a/ffffff?text=S" alt="Logo Sekolah">
        <span>SDN Lembang Bau No 16 Kepulauan Selayar</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="#profil">Profil</a></li>
          <li class="nav-item"><a class="nav-link" href="#kegiatan">Kegiatan</a></li>
          <li class="nav-item ms-lg-3"><a class="btn btn-primary-custom btn-sm" href="{{ route('login') }}">E-Learning</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header id="beranda" class="hero">
    <div class="container position-relative">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <span class="badge text-bg-light text-danger rounded-pill px-3 py-2 mb-3">Sekolah Sahabat Generasi Baru</span>
          <h1 class="display-4 fw-black fw-bold mb-3">Membentuk Generasi Cerdas, Berkarakter, dan Siap Digital</h1>
          <p class="lead mb-4">Website resmi sekolah sebagai pusat informasi, publikasi kegiatan, layanan PPDB, dan komunikasi dengan orang tua siswa.</p>
          <div class="d-flex flex-wrap gap-3">
            <a href="#profil" class="btn btn-light fw-bold rounded-pill px-4 py-3">Lihat Profil</a>
            <a href="#ppdb" class="btn btn-outline-light fw-bold rounded-pill px-4 py-3">Daftar Sekarang</a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="hero-card">
            <img class="img-fluid rounded-4 mb-3" src="{{ asset('foto2.jpg') }}" alt="Kegiatan belajar siswa">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <h5 class="fw-bold mb-1">Pendidikan Modern</h5>
                <p class="mb-0 small">Belajar aktif, kreatif, dan menyenangkan.</p>
              </div>
              <i class="bi bi-stars fs-1 text-warning"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <section id="sambutan">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5">
          <img class="img-fluid rounded-5 shadow" src="{{ asset('gambar6.jpg') }}" alt="Kepala sekolah">
        </div>
        <div class="col-lg-7">
          <span class="badge-category">Sambutan</span>
          <h2 class="section-title mt-3 mb-3">Selamat Datang di Website Resmi Sekolah</h2>
          <p>Assalamu’alaikum warahmatullahi wabarakatuh.
          Salam sejahtera untuk kita semua.</p>

          <p>Puji syukur kita panjatkan ke hadirat Allah SWT, Tuhan Yang Maha Esa, karena atas rahmat dan karunia-Nya website sekolah ini dapat hadir sebagai media informasi dan komunikasi bagi seluruh warga sekolah, orang tua siswa, serta masyarakat.</p>
          <p>Website ini kami hadirkan sebagai sarana untuk memperkenalkan profil sekolah, kegiatan pembelajaran, prestasi siswa, informasi akademik, serta berbagai program sekolah. Melalui website ini, kami berharap masyarakat dapat mengenal lebih dekat lingkungan sekolah kami, baik dari segi pembelajaran, kegiatan siswa, maupun upaya sekolah dalam membentuk karakter peserta didik.</p>
          <p>Sebagai sekolah dasar, kami berkomitmen untuk menciptakan suasana belajar yang aman, nyaman, menyenangkan, dan bermakna. Kami percaya bahwa pendidikan dasar merupakan fondasi penting dalam membentuk generasi yang cerdas, berakhlak mulia, kreatif, mandiri, dan bertanggung jawab.</p>
          <p>Kami juga menyadari bahwa keberhasilan pendidikan tidak hanya menjadi tanggung jawab sekolah, tetapi juga membutuhkan dukungan dari orang tua, masyarakat, dan seluruh pihak terkait. Oleh karena itu, melalui website ini kami berharap komunikasi antara sekolah dan masyarakat dapat terjalin dengan lebih baik.</p>
          <p>Akhir kata, semoga website ini dapat memberikan manfaat, menjadi sumber informasi yang positif, serta mendukung kemajuan pendidikan di sekolah kita tercinta.</p>
          <p>Wassalamu’alaikum warahmatullahi wabarakatuh.</p>
          <h6 class="fw-bold mb-0">HUSNI TAMRIN, S.Pd</h6>
          <small class="text-muted">Kepala Sekolah</small>
        </div>
      </div>
    </div>
  </section>

  <section id="profil" class="bg-soft">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-12 col-lg-12">
          <div class="card feature-card p-4">
            <!-- <div class="icon-circle"><i class="bi bi-laptop"></i></div> -->
            @include('landing.sto')
          </div>
        </div>
        <!-- <div class="col-md-6 col-lg-4">
          <div class="card feature-card p-4">
            <div class="icon-circle"><i class="bi bi-chat-square-text"></i></div>
            <h5 class="fw-bold">Kelas Bilingual</h5>
            <p class="text-muted mb-0">Membiasakan siswa menggunakan Bahasa Indonesia dan Bahasa Inggris dalam aktivitas tertentu.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="card feature-card p-4">
            <div class="icon-circle"><i class="bi bi-heart-pulse"></i></div>
            <h5 class="fw-bold">Character Building</h5>
            <p class="text-muted mb-0">Membentuk karakter disiplin, jujur, peduli, mandiri, dan bertanggung jawab.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="card feature-card p-4">
            <div class="icon-circle"><i class="bi bi-controller"></i></div>
            <h5 class="fw-bold">Playing, Living, Studying</h5>
            <p class="text-muted mb-0">Pembelajaran aktif yang dekat dengan kehidupan sehari-hari dan minat siswa.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="card feature-card p-4">
            <div class="icon-circle"><i class="bi bi-display"></i></div>
            <h5 class="fw-bold">Smart Classroom</h5>
            <p class="text-muted mb-0">Ruang kelas nyaman dengan dukungan proyektor, smart TV, internet, dan media digital.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="card feature-card p-4">
            <div class="icon-circle"><i class="bi bi-award"></i></div>
            <h5 class="fw-bold">Prestasi Siswa</h5>
            <p class="text-muted mb-0">Mendorong siswa berprestasi dalam akademik, olahraga, seni, dan kegiatan ekstrakurikuler.</p>
          </div>
        </div> -->
      </div>
    </div>
  </section>

  <!-- <section id="video">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <h2 class="section-title">Video Profile Sekolah</h2>
          <p class="text-muted">Tampilkan video profil sekolah, dokumentasi kegiatan, atau pengenalan fasilitas agar calon siswa dan orang tua mengenal sekolah dengan lebih dekat.</p>
          <a href="#" class="btn btn-primary-custom">Lihat Virtual Tour</a>
        </div>
        <div class="col-lg-6">
          <div class="video-box">
            <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="Video Profil Sekolah" allowfullscreen></iframe>
          </div>
        </div>
      </div>
    </div>
  </section> -->

  <!-- <section id="testimoni" class="bg-soft">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title">Kata Alumni dan Orang Tua</h2>
        <p class="section-subtitle">Pengalaman mereka selama menjadi bagian dari keluarga besar sekolah.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card testimonial-card p-4">
            <p>“Sekolah ini membuat anak saya lebih percaya diri dan semangat belajar karena gurunya ramah dan pembelajarannya menyenangkan.”</p>
            <div class="d-flex align-items-center gap-3 mt-3">
              <img src="https://placehold.co/64x64/e2232a/ffffff?text=A" class="rounded-circle" alt="Alumni">
              <div><strong>Nama Alumni</strong><br><small class="text-muted">Alumni 2024</small></div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card testimonial-card p-4">
            <p>“Fasilitas sekolah lengkap dan kegiatan ekstrakurikulernya membantu siswa menemukan bakat masing-masing.”</p>
            <div class="d-flex align-items-center gap-3 mt-3">
              <img src="https://placehold.co/64x64/e2232a/ffffff?text=O" class="rounded-circle" alt="Orang tua">
              <div><strong>Nama Orang Tua</strong><br><small class="text-muted">Wali Siswa</small></div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card testimonial-card p-4">
            <p>“Anak-anak tidak hanya belajar pelajaran umum, tetapi juga dibimbing untuk disiplin, mandiri, dan berkarakter.”</p>
            <div class="d-flex align-items-center gap-3 mt-3">
              <img src="https://placehold.co/64x64/e2232a/ffffff?text=S" class="rounded-circle" alt="Siswa">
              <div><strong>Nama Siswa</strong><br><small class="text-muted">Siswa Kelas 6</small></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section> -->

  <!-- <section id="ppdb">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <img class="img-fluid rounded-5 shadow" src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=900&q=80" alt="Siswa sekolah">
        </div>
        <div class="col-lg-6">
          <span class="badge-category">Kenapa memilih kami?</span>
          <h2 class="section-title mt-3">Lingkungan Belajar Aman, Nyaman, dan Modern</h2>
          <div class="row g-3 mt-2">
            <div class="col-sm-6">
              <div class="why-card p-3">
                <i class="bi bi-building-check fs-2 text-danger"></i>
                <h6 class="fw-bold mt-2">Fasilitas Lengkap</h6>
                <p class="small text-muted mb-0">Ruang kelas, aula, perpustakaan, laboratorium, dan area bermain.</p>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="why-card p-3">
                <i class="bi bi-geo-alt fs-2 text-danger"></i>
                <h6 class="fw-bold mt-2">Lokasi Strategis</h6>
                <p class="small text-muted mb-0">Mudah dijangkau oleh siswa dan orang tua.</p>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="why-card p-3">
                <i class="bi bi-person-video3 fs-2 text-danger"></i>
                <h6 class="fw-bold mt-2">Guru Kompeten</h6>
                <p class="small text-muted mb-0">Didukung guru profesional dan kreatif.</p>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="why-card p-3">
                <i class="bi bi-shield-check fs-2 text-danger"></i>
                <h6 class="fw-bold mt-2">Pembinaan Karakter</h6>
                <p class="small text-muted mb-0">Membentuk siswa yang sopan, disiplin, dan peduli.</p>
              </div>
            </div>
          </div>
          <a href="#" class="btn btn-primary-custom mt-4">Daftar PPDB</a>
        </div>
      </div>

      <div class="stats mt-5">
        <div class="row text-center g-4">
          <div class="col-6 col-lg-3">
            <div class="stat-number" data-target="450">0</div>
            <p class="mb-0">Peserta Didik</p>
          </div>
          <div class="col-6 col-lg-3">
            <div class="stat-number" data-target="35">0</div>
            <p class="mb-0">Tenaga Pendidik</p>
          </div>
          <div class="col-6 col-lg-3">
            <div class="stat-number" data-target="18">0</div>
            <p class="mb-0">Kelas</p>
          </div>
          <div class="col-6 col-lg-3">
            <div class="stat-number" data-target="25">0</div>
            <p class="mb-0">Prestasi</p>
          </div>
        </div>
      </div>
    </div>
  </section> -->

  <section id="kegiatan" class="bg-soft">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title">Kegiatan Siswa</h2>
        <p class="section-subtitle">Dokumentasi kegiatan belajar, lomba, ekstrakurikuler, dan aktivitas sekolah lainnya.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-4"><img class="gallery-img" src="{{ asset('foto3.jpg') }}" alt="Kegiatan 1"></div>
        <div class="col-md-4"><img class="gallery-img" src="{{ asset('gambar2.jpg') }}" alt="Kegiatan 2"></div>
        <div class="col-md-4"><img class="gallery-img" src="{{ asset('gambar3.jpg') }}" alt="Kegiatan 3"></div>
        <div class="col-md-4"><img class="gallery-img" src="{{ asset('gambar4.jpg') }}" alt="Kegiatan 4"></div>
        <div class="col-md-4"><img class="gallery-img" src="{{ asset('gambar5.jpg') }}" alt="Kegiatan 5"></div>
        <div class="col-md-4"><img class="gallery-img" src="{{ asset('foto5.jpg') }}" alt="Kegiatan 6"></div>
      </div>
    </div>
  </section>

  <!-- <section id="berita">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title">Berita Terbaru</h2>
        <p class="section-subtitle">Informasi terbaru seputar prestasi, kegiatan, dan pengumuman sekolah.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <article class="card news-card">
            <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Berita 1">
            <div class="card-body">
              <span class="badge-category">Prestasi</span>
              <h5 class="fw-bold mt-3">Siswa Meraih Juara dalam Lomba Sains Tingkat Kota</h5>
              <p class="text-muted small">12 Juni 2026</p>
              <a href="#" class="fw-bold text-danger text-decoration-none">Baca selengkapnya <i class="bi bi-arrow-right"></i></a>
            </div>
          </article>
        </div>
        <div class="col-md-4">
          <article class="card news-card">
            <img src="https://images.unsplash.com/photo-1607453998774-d533f65dac99?auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Berita 2">
            <div class="card-body">
              <span class="badge-category">Kegiatan</span>
              <h5 class="fw-bold mt-3">Kegiatan Literasi Pagi untuk Menumbuhkan Minat Baca</h5>
              <p class="text-muted small">10 Juni 2026</p>
              <a href="#" class="fw-bold text-danger text-decoration-none">Baca selengkapnya <i class="bi bi-arrow-right"></i></a>
            </div>
          </article>
        </div>
        <div class="col-md-4">
          <article class="card news-card">
            <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Berita 3">
            <div class="card-body">
              <span class="badge-category">Pengumuman</span>
              <h5 class="fw-bold mt-3">Pendaftaran Peserta Didik Baru Telah Dibuka</h5>
              <p class="text-muted small">8 Juni 2026</p>
              <a href="#" class="fw-bold text-danger text-decoration-none">Baca selengkapnya <i class="bi bi-arrow-right"></i></a>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section> -->

  <!-- <section id="faq" class="faq bg-soft">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title">Yang Sering Ditanyakan</h2>
        <p class="section-subtitle">Pertanyaan dan jawaban seputar sekolah.</p>
      </div>
      <div class="accordion" id="faqAccordion">
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">Apa akreditasi sekolah?</button>
          </h2>
          <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
            <div class="accordion-body">Sekolah telah terakreditasi dengan predikat yang dapat disesuaikan dengan data sekolah.</div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">Apa kurikulum yang digunakan?</button>
          </h2>
          <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">Sekolah menggunakan kurikulum yang berlaku dan dapat dipadukan dengan program unggulan sekolah.</div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">Bagaimana cara mendaftar PPDB?</button>
          </h2>
          <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">Calon siswa dapat mendaftar melalui formulir online atau datang langsung ke sekolah.</div>
          </div>
        </div>
      </div>
    </div>
  </section> -->

  <footer id="kontak">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="d-flex align-items-center gap-3 mb-3">
            <img class="footer-logo" src="https://placehold.co/100x100/e2232a/ffffff?text=S" alt="Logo">
            <h5 class="fw-bold text-white mb-0">SDN Lembang Bau No 16 Kepulauan Selayar</h5>
          </div>
          <p>Website resmi sekolah sebagai media informasi, publikasi, dan layanan digital sekolah.</p>
        </div>
        <div class="col-lg-2">
          <h6 class="fw-bold text-white">Menu</h6>
          <ul class="list-unstyled">
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#profil">Profil</a></li>
            <li><a href="#kegiatan">Kegiatan</a></li>
            <li><a href="#berita">Berita</a></li>
          </ul>
        </div>
        <div class="col-lg-3">
          <h6 class="fw-bold text-white">School Apps</h6>
          <ul class="list-unstyled">
            <li><a href="#">E-Learning</a></li>
            <li><a href="#">E-Library</a></li>
            <li><a href="#">PPDB Online</a></li>
          </ul>
        </div>
        <div class="col-lg-3">
          <h6 class="fw-bold text-white">Kontak</h6>
          <p class="mb-1"><i class="bi bi-geo-alt me-2"></i> Lembang Bau, Desa Bone Tumur, Kec. Bontomanai, Kab. Kepulauan Selayar</p>
          <p class="mb-1"><i class="bi bi-envelope me-2"></i> sdn_lembangbau50@yahoo.com</p>
          <p class="mb-0"><i class="bi bi-whatsapp me-2"></i> 085796063002</p>
        </div>
      </div>
      <hr class="border-secondary my-4">
      <div class="text-center small">© 2026 Nama Sekolah. All Rights Reserved.</div>
    </div>
  </footer>

  <script>
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor){
      anchor.addEventListener('click', function(e){
        const target = document.querySelector(this.getAttribute('href'));
        if(target){
          e.preventDefault();
          target.scrollIntoView({behavior:'smooth'});
        }
      });
    });

    // Counter animation
    const counters = document.querySelectorAll('.stat-number');
    const runCounter = (counter) => {
      const target = +counter.dataset.target;
      let current = 0;
      const increment = Math.ceil(target / 70);
      const update = () => {
        current += increment;
        if(current >= target){
          counter.textContent = target;
        }else{
          counter.textContent = current;
          requestAnimationFrame(update);
        }
      };
      update();
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if(entry.isIntersecting && !entry.target.dataset.done){
          entry.target.dataset.done = 'true';
          runCounter(entry.target);
        }
      });
    }, {threshold:.6});

    counters.forEach(counter => observer.observe(counter));
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
