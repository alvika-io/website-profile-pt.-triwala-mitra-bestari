@extends('layouts.layout3')

@section('content')
   <!-- Start Konsultan Perencanaan Area -->
<div class="breadcrumb-area bg_image tmp-section-gap breadcrumb-bg"
     style="position: relative;
            background-image: linear-gradient(
                rgba(0,0,0,0.5), 
                rgba(0,0,0,0.5)
            ), url('{{ asset('assets/images/breadcrumb/perencanaan.jpeg') }}');
            background-size: cover;
            background-position: center;
             height: 560px; 
            color: #fff;">

    <!-- Konten -->
    <div class="container" style="position: relative; z-index: 1;">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-center">
                    <h1 class="title split-collab">Konsultan Perencanaan &amp; Manajemen</h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Konsultan Perencanaan &amp; Manajemen</li>
                    </ul>
                    <div class="circle-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Konsultan Perencanaan Area -->

  
<section class="tmp-section-gap">
  <div class="container">
    <div class="row">
      <!-- Judul -->
      <div class="col-12 text-start mb-4">
        <h5 class="section-subtitle">Tentang Layanan</h5>
        <h2 class="section-title mb-2">Konsultan Perencanaan &amp; Manajemen</h2>
      </div>
    </div>

    <div class="row align-items-start">
      <!-- Kolom Kiri: Teks + Accordion -->
      <div class="col-lg-7 col-md-12 mb-4">
        <div class="content-wrap">
          <!-- Teks -->
          <p class="service-desc"> Triwala Perencanaan & Manajemen memberikan layanan konsultasi dalam perencanaan strategi dan pengelolaan proyek untuk mendukung kelancaran kegiatan usaha klien, dengan fokus pada efisiensi, ketepatan, serta hasil yang berkelanjutan.
          </p>
         
        </div>

        <!-- Accordion -->
     <div class="accordion" id="legalAccordion">
  <!-- Item 1: Perizinan Usaha -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
        Perencanaan dan Wilayah
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#legalAccordion">
      <div class="accordion-body">
        <ul class="list-unstyled mb-0">
         <li><i class="fas fa-check-circle text-success me-2"></i>RPJP (Rencana Pembangunan Jangka Panjang)</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>RPJM (Rencana Pembangunan Jangka Menengah)</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>Renstra (Rencana Strategi Daerah)</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>RTRW (Rencana Tata Ruang Wilayah) – Nasional, Provinsi, Kabupaten/Kota</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>RDTR (Rencana Detail Tata Ruang)</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>RTBL (Rencana Tata Bangunan dan Lingkungan)</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>RKT (Rencana Kawasan Transmigrasi)</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>RSKP (Rencana Satuan Kawasan Pemukiman)</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>RTSP (Rencana Tata Ruang Satuan Permukiman)</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>Master Plan</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>RKT Kehutanan</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>DED (Detail Engineering Design)</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>Perencanaan Sosial Ekonomi Wilayah</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>Kajian Perkotaan dan Perdesaan</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>Pemetaan Wilayah (GIS)</li>

        </ul>
      </div>
    </div>
  </div>

  <!-- Item 2 -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
       Transportasi
      </button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#legalAccordion">
      <div class="accordion-body">
        <ul class="list-unstyled mb-0">
 

        <li><i class="fas fa-check-circle text-success me-2"></i>ANDAL LALIN (Analisis Dampak Lingkungan Lalu Lintas)</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Rekayasa Lalu Lintas</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Sistem Manajemen Transportasi Wilayah</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Manajemen Transportasi Lalu Lintas Laut</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Jasa Survey Pengamatan Lalu Lintas</li>

        </ul>
      </div>
    </div>
  </div>

  <!-- Item 3 -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingThree">
    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
      Mitigasi Bencana
    </button>
  </h2>
  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#legalAccordion">
    <div class="accordion-body">
      <ul class="list-unstyled mb-0">
             <li><i class="fas fa-check-circle text-success me-2"></i>Renkon (Rencana Kontijensi Kebencanaan)</li>
<li><i class="fas fa-check-circle text-success me-2"></i>Renaksi (Rencana Aksi Kebencanaan)</li>
<li><i class="fas fa-check-circle text-success me-2"></i>Pemetaan Daerah Bencana</li>
<li><i class="fas fa-check-circle text-success me-2"></i>Pemetaan Rawan Bencana</li>
<li><i class="fas fa-check-circle text-success me-2"></i>Pemetaan Resiko Bencana</li>
<li><i class="fas fa-check-circle text-success me-2"></i>Perencanaan Jalur Evakuasi</li>
<li><i class="fas fa-check-circle text-success me-2"></i>Pedoman Bantuan Kedaruratan</li>
      </ul>
    </div>
  </div>
</div>

<!-- Item 4 -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingFour">
    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
      Sistem Manajemen & K3
    </button>
  </h2>
  <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#legalAccordion">
    <div class="accordion-body">
      <ul class="list-unstyled mb-0">
        <li><i class="fas fa-check-circle text-success me-2"></i>ISO 9001 : 2015 (Sistem Manajemen Mutu / Quality Management System)</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>ISO 14001 : 2015 (Sistem Manajemen Lingkungan / Environmental Management System)</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>ISO 26000 : (Sistem Manajemen Corporate Social Responsibility)</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Integrated System ISO 9001 – ISO 14001 – OHSAS 18001 (QHSE)</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Sistem Manajemen Keselamatan dan Kesehatan Kerja (SMK3) OHSAS 18001 : 2007</li>
      </ul>
    </div>
  </div>
</div>

<!-- Item 5 -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingFive">
    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
      CSR dan Sosial Budaya
    </button>
  </h2>
  <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#legalAccordion">
    <div class="accordion-body">
      <ul class="list-unstyled mb-0">
        <li><i class="fas fa-check-circle text-success me-2"></i>Perencanaan Program CSR (Corporate Social Responsibility)</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Pengembangan Masyarakat Pedesaan</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Social Forestry</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Program Kemitraan Bina Lingkungan</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Pusat Kegiatan Belajar Masyarakat</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Pemberdayaan Masyarakat</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Kajian Sosial Budaya dan Indigenous People / Penyuluhan</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Jasa Survey dan Sensus Sosial Kemasyarakatan</li>
      </ul>
    </div>
  </div>
</div>

<!-- Item 6 -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingSix">
    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
      Bisnis dan Manajemen
    </button>
  </h2>
  <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#legalAccordion">
    <div class="accordion-body">
      <ul class="list-unstyled mb-0">
        <li><i class="fas fa-check-circle text-success me-2"></i>Studi Kelayakan Bisnis</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Business Plan</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Audit Manajemen</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Market Riset</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Pembuatan dan Perencanaan SOP (Standar Operasional Prosedur)</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Kajian Komoditas Unggulan</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Regional Branding</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Corporate Plan Strategy</li>
        <li><i class="fas fa-check-circle text-success me-2"></i>Marketing and Supply Chain Management (Pemasaran dan Rantai Pasok)</li>
      </ul>
    </div>
  </div>
</div>

  

</div>



        <!-- End Accordion -->
      </div>

      <!-- Kolom Kanan: Gambar -->
<!-- Kolom Kanan: Gambar -->
<div class="col-lg-5 col-md-12 text-center img-col" 
     style="background: transparent !important; box-shadow: none !important; border: none !important; margin-top: -20px;">
  <img src="{{ asset('assets/images/about/diagram.png') }}" 
       alt="Konsultan Lingkungan"
       class="img-fluid" 
       style="width: 100%; max-width: 250px; height: auto; transform: scale(1.4) translateY(-20px); background: transparent !important; box-shadow: none !important; border: none !important;">
</div>






    </div>
  </div>
</section>

<!-- CSS -->
<style>

/* ================== Section Padding ================== */
.tmp-section-gap {
    padding: 60px 60px; /* lebih lega kiri & kanan */
}

.col-lg-5 img {
    background: transparent !important;
    box-shadow: none !important;
    border: none !important;
}
.col-lg-5 {
    background: transparent !important;
    box-shadow: none !important;
    border: none !important;
}




/* ================== Judul ================== */
.section-subtitle {
    font-size: 16px;
    font-weight: 600;
    color: #28a745; 
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
     padding: 0 20px;        /* beri jarak dari container */
}

.section-title {
    font-size: 28px;
    font-weight: 800;
    color: #222;
    margin-bottom: 25px; /* beri jarak lebih ke teks */
     padding: 0 20px;        /* beri jarak dari container */
}

/* ================== Deskripsi ================== */
.service-desc {
    font-size: 16px;
    line-height: 1.8;
    text-align: justify;
    color: #444;
    margin-bottom: 20px;
    max-width: 550px;     /* batasi lebar teks */
    margin-left: 0;       /* tetap nempel kiri */
    margin-right: auto;   /* dorong ke kanan */
    padding: 0 20px;      /* jarak kiri-kanan tetap ada */
}

.accordion {
  border: none;
  border-radius: 8px;
  overflow: hidden;

  /* Samakan dengan service-desc */
  max-width: 550px;     
  margin-left: 0;       
  margin-right: auto;   
  padding: 0 20px;      

  margin-top: 20px; /* jarak atas dari deskripsi */
}

.accordion-body {
  padding: 12px 16px; /* lebih kecil dari default (15-20px) */
}


.accordion-button {
  background-color: #f8f9fa;
  font-weight: 600;
  color: #222;
  padding: 15px 20px;
  transition: background-color 0.3s;
}

.accordion-button:hover {
  background-color: #e9ecef;
}

.accordion-button:not(.collapsed) {
  background-color: #198754; /* hijau */
  color: #fff;
}

.accordion-body ul li {
  margin-bottom: 8px;
  font-size: 15px;
}

/* Hilangkan panah default Bootstrap */
.accordion-button::after {
  display: none !important;
}

/* Tambahkan icon di sebelah kiri judul */
.accordion-button {
  position: relative;
  padding-left: 40px; /* kasih ruang kiri buat icon */
}

.accordion-button::before {
  content: "\f067"; /* fa-plus */
  font-family: "Font Awesome 5 Free";
  font-weight: 900;
  font-size: 14px;
  color: #000; /* hitam */
  position: absolute;
  left: 15px;   /* posisikan di kiri */
  top: 50%;
  transform: translateY(-50%);
  transition: color 0.3s, content 0.3s;
}

/* Saat terbuka (minus putih) */
.accordion-button:not(.collapsed)::before {
  content: "\f068"; /* fa-minus */
  color: #fff; /* putih */
}

/* Hilangkan gambar di tablet & hp */
@media (max-width: 991px) {
  .img-col {
    display: none !important;
  }
}

/* Kurangi padding di HP & Tablet */
@media (max-width: 991px) {
  .tmp-section-gap {
    padding: 40px 20px; /* atas-bawah 40px, kiri-kanan 20px */
  }

  .section-title,
  .section-subtitle {
    padding: 0 10px; /* biar judul lebih rapat */
  }

  .service-desc {
    padding: 0 10px; /* teks lebih rapat */
  }

  .accordion {
    padding: 0 10px; /* ikutin teks biar gak terlalu masuk */
  }
}


</style>


<script>
  // Ganti ikon plus/minus sesuai state
  document.querySelectorAll('.accordion-button').forEach(btn => {
    btn.addEventListener('click', function () {
      setTimeout(() => {
        const icon = this.querySelector('i');
        const expanded = this.getAttribute('aria-expanded') === 'true';
        if (expanded) {
          icon.classList.remove('fa-plus');
          icon.classList.add('fa-minus');
        } else {
          icon.classList.remove('fa-minus');
          icon.classList.add('fa-plus');
        }
      }, 100);
    });
  });
</script>

<section class="cta-section">
  <div class="container text-center">

    <h2 class="cta-title">Butuh Konsultan Perizinan, Kontruksi, Sampling, dan Teknologi?</h2>

    <div class="cta-divider"></div>

    <p class="cta-desc">
     Kami siap menjadi solusi dari kendala anda
    </p>

    <a href="/contact" class="cta-btn">
      Hubungi Kami ➜
    </a>

  </div>
</section>

<style>
/* Reset dasar agar tidak ada jarak default */
html, body {
  margin: 0;
  padding: 0;
}

/* Section CTA */
.cta-section {
  margin-bottom: 0;   /* hilangkan jarak bawah */
  padding: 50px 0;
  background-image: url('/images/bg.jpg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  text-align: center;
  animation: fadeInUp 1s ease both;
  border: none;
}

.footer-area {
  margin-top: 0;      /* hilangkan jarak atas */
  padding-top: 50px;  /* atur padding sesuai desain */
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
}

/* Pastikan container tidak menambahkan jarak */
.cta-section .container {
  margin: 0 auto;
  padding: 0;
}

/* Title */
.cta-title {
  font-size: 26px;
  font-weight: 800;
  color: #fff;
  margin: 10px 0 10px;
  line-height: 1.2;
}

/* Divider dekoratif */
.cta-divider {
  width: 60px;
  height: 3px;
  background: rgba(255,255,255,0.4);
  border-radius: 2px;
  margin: 12px auto 18px;
}

.cta-desc {
  font-size: 15px;
  color: #e6fff1;
  max-width: 600px;
  margin: 0 auto 24px;
  line-height: 1.6;
}

/* Tombol */
.cta-btn {
  display:inline-block;
  background:#fff;
  color:#28a745;
  padding:12px 28px;
  font-size:15px;
  border-radius:40px;
  text-decoration:none;
  font-weight:600;
  box-shadow:0 5px 12px rgba(0,0,0,0.1);
  transition:all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.cta-btn:hover {
  background:#e6fff1;
  color:#1d7c35;
  transform:scale(1.05);
  box-shadow:0 8px 18px rgba(0,0,0,0.15);
}

.cta-btn::after {
  content: "";
  position: absolute;
  top: 0; left: -75%;
  width: 50%; height: 100%;
  background: linear-gradient(120deg, rgba(255,255,255,0.2), transparent);
  transform: skewX(-25deg);
  transition: 0.5s;
}
.cta-btn:hover::after {
  left: 130%;
}

/* Animasi fadeIn */
@keyframes fadeInUp {
  from {opacity: 0; transform: translateY(20px);}
  to {opacity: 1; transform: translateY(0);}
}
</style>

 <footer class="footer-area footer-style-one-wrapper" 
   style="background-image: url('{{ asset('assets/images/footer/bg-03.jpeg') }}'); background-repeat: no-repeat; background-size: cover;">
    <div class="container">
        <div class="footer-main footer-style-one">
            <div class="row g-5">
                <div class="col-lg-4 col-md-4">
                    <div class="single-footer-wrapper border-right mr--20">
                        <div class="logo">
                            <a href="/">
                                <img src="{{ asset('assets/images/logo/logo triwala no bg.png') }}" alt="logo"
                                     class="w-[100px] md:w-[140px] lg:w-[200px] h-auto object-contain">
                            </a>
                        </div>

                        <p class="description">
                            TRIWALA INDONESIA merupakan Perseroan Terbatas yang merupakan Group Bisnis dengan beberapa bidang yang dikembangkan menjadi bagian dari Triwala Group. Bidang usaha Triwala antara lain Consultant & Contractor serta IT & Research Center
                        </p>

                        <div class="day-time">
                            <div class="icon"><i class="fa-solid fa-clock"></i></div>
                            <div class="content">
                                <div class="day">Senin - Jumat</div>
                                <div class="time">8:00 – 15:00 </div>
                            </div>
                        </div>

                        <ul class="social-icons solid-social-icons rounded-social-icons">
                            <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>

                <!-- <div class="col-lg-2 col-md-6">
                    <div class="single-footer-wrapper pl-50 pl_md--0 pl_sm--0">
                        <h5 class="ft-title">Quick Link</h5>
                        <ul class="ft-link">
                            <li><a href="{{ route('about') }}">Konsultan Lingkungan</a></li>
                            <li><a href="{{ route('team') }}">Konsultan Perencanaan Manajemen</a></li>
                            <li><a href="{{ route('service') }}">Sampling & Laboratorary</a></li>
                            <li><a href="{{ route('blog') }}">Legal & Construction</a></li>
                            <li><a href="{{ route('contact') }}">Informasi Teknologi</a></li>
                            <li><a href="{{ route('faq') }}">Research Training Center</a></li>
                        </ul>
                    </div>
                </div> -->

                <div class="col-lg-4 col-md-4">
                    <div class="single-footer-wrapper pr--15">
                        <h5 class="ft-title">Berita Terbaru</h5>
                        @foreach ($recentPosts->take(2) as $recent)
                        <div class="single-post flex items-start gap-3 mb-4">
                            <div class="thumbnail w-12 h-12 overflow-hidden rounded">
                                <a href="{{ route('blog-details', $recent->slug) }}">
                                    <img src="{{ asset('storage/' . $recent->cover) }}" alt="{{ $recent->judul }}" class="object-cover w-full h-full">
                                </a>
                            </div>
                            <div class="content text-sm">
                                <div class="date text-gray-500 text-xs mb-1">
                                    <i class="fa-light fa-calendar-days"></i>
                                    <span>{{ \Carbon\Carbon::parse($recent->tanggal)->translatedFormat('d M Y') }}</span>
                                </div>
                                <a href="{{ route('blog-details', $recent->slug) }}" class="hover:underline">
                                    <h6 class="title font-medium leading-snug">
                                        {{ Str::limit($recent->judul, 50) }}
                                    </h6>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-4 col-md-4">
                    <div class="single-footer-wrapper">
                        <h5 class="ft-title">Info Resmi:</h5>
                        <ul class="ft-link">
                            <li class="ft-location">Jl. Mercurius No.4 Blk. C, RW.5, Ciherang, Kec. Dramaga, Kabupaten Bogor, Jawa Barat 16680</li>
                            <li>
                                <div class="single-contact">
                                    <div class="icon">
                                        <i class="fa-solid fa-envelope-open-text"></i>
                                    </div>
                                    <div class="content">
                                        <span>E-mail:</span>
                                        <a href="mailto:sixgaming16@gmail.com">admin@triwala.co.id</a>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="single-contact">
                                    <div class="icon">
                                        <i class="fa-light fa-phone"></i>
                                    </div>
                                    <div class="content">
                                        <span>Phone:</span>
                                        <a href="tel:+4733378901">+62 811-1919-711</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
</footer>

<div class="copyright-area-one">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="main-wrapper">
                    <p>© Copyright 2012 - 2025. All Rights Reserved by <a href="#">TRIWALA GROUP</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Footer Area  -->


<style>



.single-post .thumbnail {
  width: 50px;   /* lebar gambar */
  height: 50px;  /* tinggi gambar */
}

.single-post .thumbnail img {
  width: 100%;
  height: 100%;
  object-fit: cover; /* biar crop rapi */
  border-radius: 6px; /* opsional biar lebih halus */
}
</style>

<style>
    .section-title {
    font-size: 28px;
    font-weight: 700;
    color: #222;
    margin-bottom: 8px; /* biar lebih dekat */
}

.title-underline {
    width: 80px;
    height: 4px;
    background-color: green;
    margin: 0 auto 20px auto;
    border-radius: 2px;
}

.breadcrumb-inner .title {
    color: var(--color-white);
    margin-bottom: 5px;
    font-size: 30px;
}

</style>



    <!-- End Section -->
@endsection
