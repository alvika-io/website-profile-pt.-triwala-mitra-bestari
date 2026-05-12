@extends('layouts.layout3')

@section('content')
   <!-- Start Konsultan Lingkungan Area -->
<div class="breadcrumb-area bg_image tmp-section-gap breadcrumb-bg"
     style="background-image: url('{{ asset('assets/images/breadcrumb/ITT.jpeg') }}'); background-size: cover; background-position: center;">
    <div class="absolute inset-0 bg-black/50 z-0"></div>
    <div class="container relative z-10">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-center">
                    <h1 class="title split-collab">Informasi Teknologi</h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Informasi Teknologi</li>
                    </ul>
                    <div class="circle-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Konsultan Lingkungan Area -->
    <!-- Section 1: Judul Utama -->

<!-- Section Software Developer -->
<section class="tmp-section-gap bg-light">
  <div class="container">
    <div class="row">
      <div class="col-12 text-center mb-4">
        <h2 class="section-title mb-2">Software Developer</h2>
        <div class="title-underline"></div>
      </div>
    </div>

    <div class="accordion" id="devAccordion">
<!-- Item 1 -->
<div class="accordion-item" style="border: 1px solid #ddd; background-color: #ffffffff; margin-bottom: 12px; border-radius: 8px;">
    <h2 class="accordion-header" id="headingOne">
        <button class="accordion-button d-flex align-items-center" type="button" data-bs-toggle="collapse" 
                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"
                style="background-color: #2eda67ff; color: #333; font-weight: 600; padding:12px 16px;">
            <!-- Bikin container flex biar icon fix di kiri -->
            <span class="d-flex align-items-center w-100">
                <i class="fas fa-briefcase me-2" style="min-width:20px;"></i>
                <span>Pembuatan dan Pemeliharaan Software</span>
            </span>
        </button>
    </h2>

    <!-- Buka default dengan class show -->
    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionLegal">
        <div class="accordion-body" style="padding: 15px 20px; line-height: 1.7; font-size: 14px; text-align: justify;">

            <p>
                Pengembangan bidang pada Software Developer mengikuti perkembangan dan kemajuan perangkat/tools IT. 
                Kebutuhan IT yang semakin meningkat diberbagai bidang, serta kemudahan sistem manajemen perusahaan berbasis ICT. 
                Perlunya teknologi yang sesuai dalam menjawab kebutuhan tersebut. 
                Saat ini <strong>Triwala IT</strong> telah dapat menjawab segala kebutuhan klien dalam bidang Informasi Teknologi 
                khususnya software baik berbasis desktop, server maupun Android/iOS system.
            </p>

            <ul>
                <li>Software berbasis Visual Basic</li>
                <li>Software berbasis Borland</li>
                <li>Pengembangan dan Pemeliharaan Sistem Aplikasi/IT berbasis Desktop, Server, dan Android/iOS</li>
            </ul>

            <p>
                Software dapat dibuat sesuai kebutuhan klien dalam perusahaan atau kegiatannya. 
                Beberapa software yang telah dibangun antara lain:
            </p>

        </div>
    </div>
</div>


             <!-- Accordion Item 2 -->
            <div class="accordion-item" style="border: 1px solid #ddd; background-color: #f8f9fa; margin-bottom: 12px; border-radius: 8px;">
                <h2 class="accordion-header" id="headingTwo">
                 <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo"
    style="background-color: #28a745; color: #fff; font-weight: 600; padding:12px 16px;">
    
    <span class="d-flex align-items-center w-100">
        <i class="fas fa-building me-2" style="min-width:20px;"></i>
        <span>Sistem Aplikasi (Software) Perencanaan Barang Milik Negara</span>
    </span>
</button>
</h2>
              <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionLegal">
  <div class="accordion-body" style="padding: 15px 20px; line-height: 1.7;">
    <div class="sirenabamin-container">
      <div class="sirenabamin-image">
        <img src="/images/sire.jpg" alt="SIRENABAMIN" />
      </div>
      <div class="sirenabamin-text">
        <p>
          Penyediaan dan pengembangan perangkat Sistem Informasi yang digunakan oleh DPD-RI untuk melakukan pengusulan perancanaan dan pemeliharaan barang, sistem ini diberi nama <b>SIRENABAMIN</b> (Sistem Informasi Perencanaan Barang Milik Negara). Termasuk pengusulan dari DPD Daerah (Provinsi) Seluruh Indonesia. Sistem ini berbasis desktop dan untuk pengusulan setelah pengisian dapat terkoneksi internet, sehingga memudahkan pusat dalam memeriksa dan menyetujui usulan-usulan dari masing-masing wilayah.
        </p>
      </div>
    </div>
  </div>
</div>

<style>
   .sirenabamin-container {
  display: flex;
  align-items: flex-start;
  gap: 20px;
  flex-wrap: wrap; /* biar bisa turun ke bawah kalau sempit */
}

.sirenabamin-image img {
  width: 180px;
  height: auto;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}

.sirenabamin-text {
  flex: 1;
  font-size: 14px;
  color: #333;
  line-height: 1.7;
}

/* Responsive untuk HP */
@media (max-width: 768px) {
  .sirenabamin-container {
    flex-direction: column;
    align-items: center;
    text-align: center;
  }

  .sirenabamin-image img {
    width: 100%;
    max-width: 300px; /* batasi biar ga terlalu lebar */
  }

  .sirenabamin-text {
    text-align: justify;
    margin-top: 10px;
  }
}

</style>
</div>



        <!-- Accordion Item 3 -->
<div class="accordion-item" style="border: 1px solid #ddd; background-color: #f8f9fa; margin-bottom: 12px; border-radius: 8px;">
  <h2 class="accordion-header" id="headingThree">
    <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree"
      style="background-color: #28a745; color: #fff; font-weight: 600; padding:12px 16px;">
      <span class="d-flex align-items-center w-100">
        <i class="fas fa-project-diagram me-2" style="min-width:20px;"></i>
        <span>ISM Software 2.0 (Interpretative Structural Modeling)</span>
      </span>
    </button>
  </h2>
  <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionLegal">
    <div class="accordion-body" style="padding: 15px 20px; line-height: 1.7;">
      
      <div class="accordion-content">
        <!-- Gambar kiri -->
        <div class="accordion-image">
          <h6 style="font-size:14px; margin-bottom:6px; color:#555;">Tampilan ISM 2.0</h6>
          <img src="/images/ism02.jpg" alt="ISM Software 2.0" />
           <h6 style="font-size:14px; margin-bottom:6px; color:#555;">Tampilan ISM 1.0</h6>
          <img src="/images/ism01.jpg" alt="ISM Software 1.0" style="margin-top:10px;" />
        </div>

        <!-- Deskripsi kanan -->
        <div class="accordion-text">
          <p>
            Merupakan pengembangan software ISM dari versi sebelumnya 1.0, versi 2.0 ini telah banyak modifikasi untuk responden secara online, kombinasi pemetaan GIS untuk strukturisasi per wilayah dan penggunaan yang user friendly.
          </p>
          <p>
            Software ISM ini merupakan analisis untuk penilaian pendapat pakar, output yang dihasilkan dapat berupa prioritas tingkat kepentingan. Kelebihan dari ISM ini variabel-variabel dapat distrukturkan, sehingga akar terlihat akar permasalahan terpenting serta dapat dilakukan pemetaan variabel dengan kuadran tingkat pengaruh dan tingkat kepentingan.
          </p>
        </div>
      </div>

    </div>
  </div>
</div>

<style>
.accordion-content {
  display: flex;
  gap: 20px;
  align-items: flex-start;
}

.accordion-image {
  flex: 0 0 280px; /* lebar gambar */
}

.accordion-image img {
  width: 100%;
  border-radius: 6px;
  border: 1px solid #ccc;
}

.accordion-text {
  flex: 1;
  text-align: justify;
}

/* Responsive untuk tablet dan HP */
@media (max-width: 768px) {
  .accordion-content {
    flex-direction: column;
    align-items: center;
    text-align: center;
  }

  .accordion-image {
    flex: unset;
    width: 80%; /* gambar agak besar di HP */
    margin-bottom: 15px;
  }

  .accordion-text {
    text-align: justify;
    width: 100%;
  }
}
</style>



<!-- Accordion Item 4 -->
<div class="accordion-item" style="border: 1px solid #ddd; background-color: #f8f9fa; margin-bottom: 12px; border-radius: 8px;">
  <h2 class="accordion-header" id="headingFour">
    <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour"
      style="background-color: #28a745; color: #fff; font-weight: 600; padding:12px 16px;">
      <span class="d-flex align-items-center w-100">
        <i class="fas fa-chart-bar me-2" style="min-width:20px;"></i>
        <span>MDS Software 2.0 (RSI) - MultiDimensional Scaling Analysis</span>
      </span>
    </button>
  </h2>
  <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionLegal">
    <div class="accordion-body" style="padding: 15px 20px; line-height: 1.7;">
     <div class="mds-container">
  <div class="mds-image">
    <img src="/images/MDS.jpg" alt="MDS Software 2.0" />
  </div>
  <div class="mds-text">
    <p>
      Software MDS digunakan untuk melakukan analisis keberlanjutan dari suatu kajian/kegiatan/wilayah. 
      Dapat melihat keberlanjutan berdasarkan dimensi yang dibutuhkan (misal: sosial, ekonomi, ekologi, 
      teknologi, hukum dan kelembagaan, serta kebutuhan dimensi lainnya). Penilaian juga dapat menunjukkan 
      variabel mana yang paling penting (faktor pengungkit/leverage factors), serta dapat dilakukan skenario 
      kebijakan untuk analisis skenario.
    </p>
  </div>
</div>

    </div>
  </div>
</div>
<style>
.mds-container {
  display: flex;
  align-items: stretch; /* biar gambar ikut full tinggi sejajar teks */
  gap: 20px;
}

.mds-image img {
  height: auto;        /* biar proporsional */
  max-height: 300px;   /* batas biar nggak kebesaran */
  width: 400px;        /* sedikit lebih lebar */
  max-width: 100%;     /* aman di layar kecil */
  object-fit: contain; /* gambar tampil full, nggak kepotong */
  border-radius: 8px;
}

.mds-text {
  flex: 1;
  display: flex;
  align-items: center; /* teks rata tengah secara vertikal */
  font-size: 10px;     /* perkecil ukuran font */
  line-height: 1.6;    /* biar tetap enak dibaca */
}

.mds-desc {
  text-align: justify;
  font-size: 14px !important;
  line-height: 1.6;
}

/* Responsive untuk HP/tablet */
@media (max-width: 768px) {
  .mds-container {
    flex-direction: column;
    align-items: center;
    text-align: center;
  }

  .mds-image img {
    width: 80%;
    max-height: 220px;
    margin-bottom: 15px;
  }

  .mds-text {
    font-size: 12px; /* sedikit lebih besar di HP biar terbaca */
    text-align: justify;
    width: 100%;
  }
}
</style>



<!-- Accordion Item 5 -->
<div class="accordion-item" style="border: 1px solid #ddd; background-color: #f8f9fa; margin-bottom: 12px; border-radius: 8px;">
  <h2 class="accordion-header" id="headingFive">
    <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive"
      style="background-color: #28a745; color: #fff; font-weight: 600; padding:12px 16px;">
      <span class="d-flex align-items-center w-100">
        <i class="fas fa-leaf me-2" style="min-width:20px;"></i>
        <span>Sistem Informasi Ketahanan Pangan</span>
      </span>
    </button>
  </h2>
  <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionLegal">
    <div class="accordion-body" style="padding: 15px 20px; line-height: 1.7;">
      <div class="mds-container">
        <div class="mds-image">
          <img src="/images/ketpa.jpg" alt="Sistem Informasi Ketahanan Pangan" />
        </div>
        <div class="mds-text mds-desc">
          <p>
            Software Untuk Ketahanan Pangan Nasional. Didesain dengan pendekatan sistem dinamik berdasarkan 
            perkembangan perubahan luasan lahan sawah, produktifitas, Indeks Penanaman, dan variabel lainnya. 
            Software ini digunakan untuk memprediksi kebutuhan di masa yang akan datang (sampai Tahun 2031), 
            antara lain luasan lahan sawah kedepannya, jumlah produksi beras wilayah, berapa lahan sawah yang 
            harus dilindungi jika akan membuat Perda terkait kebutuhan akan pangan, variabel apa saja sebagai 
            penggerak skenario kebijakan hingga dapat memprediksi dimana luas lahan sawah yang akan hilang 
            setiap tahunnya hingga tahun 2030 dengan mengkombinasikan analisis sistem dinamik dan spasial (GIS).
          </p>
        </div>
      </div>
    </div>
  </div>
</div>


   
      
    </div>
  </div>

<!-- Section: Server dan Web -->
<!-- ================== Section: Server dan Web ================== -->
<div style="background-color: #f5f5f5; padding: 80px 0;">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-12 mb-5">
        <!-- Judul -->
        <h2 class="section-title mb-2" style="font-weight: 700; color: #222;">
          Server dan Web
        </h2>
        <div class="title-underline mb-5" 
             style="width: 80px; height: 3px; background-color: #28a745; margin: 0 auto; border-radius: 4px;">
        </div>
      </div>

      <!-- Card -->
      <div class="col-lg-10">
        <div class="card shadow-lg mx-auto"
             style="width: 100%; border-radius: 20px; border: none; padding: 30px; background-color: #fff;">
          <div class="card-body p-4 text-center">
            
            <!-- Deskripsi -->
            <p style="font-size: 17px; color: #444; line-height: 1.9; text-align: justify; max-width: 900px; margin: 0 auto 40px;">
              Kami menyediakan layanan <strong>server dan web</strong> yang andal untuk mendukung kebutuhan digital Anda. 
              Dengan infrastruktur yang <strong>kuat, aman, dan scalable</strong>, kami membantu perusahaan maupun individu 
              dalam pengelolaan website, aplikasi, serta sistem berbasis web secara profesional dan efisien.
            </p>

            <!-- Tombol -->
            <a href="https://triwala.net/" target="_blank"
               class="btn px-5 py-3"
               style="background: #28a745; color: #fff; border-radius: 40px; font-weight: 600; 
                      font-size: 16px; box-shadow: 0 6px 14px rgba(40,167,69,0.35); transition: all 0.3s;">
              Kunjungi Website 
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
/* ==== Efek Hover pada Tombol ==== */
.btn:hover {
  background-color: #23963d !important;
  transform: translateY(-3px);
  box-shadow: 0 8px 16px rgba(40, 167, 69, 0.4);
}
</style>



<!-- CSS tambahan (optional kalau mau lebih modern animasi tombol) -->
<style>
  .btn:hover {
    background: #218838 !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(33,136,56,0.4);
  }
</style>


<!-- ================== Section: Powersim Software ================== -->
<section class="software-section" style="padding: 60px 20px; background-color: #f9fdf7;">
  <div class="container text-center">

    <h3 style="font-weight: 700; color: #333; margin-bottom: 10px;">
      Powersim Software AS
    </h3>

    <h5 style="color: #28a745; font-weight: 600; letter-spacing: 1px; margin-bottom: 25px;">
      AUTHORIZED INDONESIA
    </h5>

    <img 
      src="/images/pwersimobg.png" 
      alt="Powersim Software"
      style="max-width: 220px; margin-bottom: 25px;"
    >

    <p style="font-size: 15px; color: #555; line-height: 1.7; max-width: 700px; margin: 0 auto 25px;">
      Tingkatkan kecepatan dan akurasi analisis bisnis dengan 
      <strong>Powersim Studio 10</strong> — software simulasi dinamis yang digunakan oleh 
      perusahaan dan akademisi di seluruh dunia untuk 
      <strong>perencanaan, kebijakan, dan pengambilan keputusan strategis</strong>.
    </p>

    <p style="font-size: 15px; color: #555; line-height: 1.7; max-width: 700px; margin: 0 auto 30px;">
      Kami, <strong>Powersim Software AS – Authorized Indonesia</strong>, siap membantu Anda 
      mendapatkan lisensi resmi dan dukungan teknis profesional.
    </p>

    <a 
      href="https://powersim.co.id/" 
      target="_blank" 
      rel="noopener noreferrer"
      style="display: inline-block; background-color: #28a745; color: #fff; font-weight: 600; 
             padding: 12px 30px; border-radius: 50px; text-decoration: none; transition: 0.3s;"
    >
      Kunjungi Website
    </a>

  </div>
</section>

<style>
  /* ==== Style tombol hover Powersim ==== */
  .software-section a:hover {
    background-color: #23963d;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
  }
</style>




     
    </div>
  </div>
</div>






</section>



<style>
   .accordion-button {
  background-color: #f0f0f0 !important;
  color: #333333ff !important;
  font-weight: 600;
  padding: 12px 16px; /* sedikit lebih rapat */
}

.accordion-button:not(.collapsed) {
  background-color: #e0e0e0 !important; /* lebih gelap pas dibuka */
  color: #000 !important;
}

.accordion-item {
  border: 1px solid #3dda22ff;
  margin-bottom: 1px; /* <== dikurangi agar lebih rapat */
  border-radius: 6px;
  overflow: hidden;
}

.accordion-item {
  margin-bottom: 0 !important; /* hilangkan jarak antar item */
  border-radius: 8px !important; /* pastikan radius tetap */

}


.accordion {
  padding: 20px 40px 40px 40px; /* atas lebih kecil, biar rapat ke konten atas */
  background-color: #fff;
}

/* isi accordion */
.accordion-body ul {
  margin: 12px 0;
  padding-left: 0;
  list-style: none;
}

.accordion-body ul li {
  position: relative;
  margin-bottom: 8px;
  padding-left: 22px;
  font-size: 14px;
  color: #333;
}

.accordion-body ul li::before {
  content: "";
  position: absolute;
  left: 0;
  top: 8px;
  width: 8px;
  height: 8px;
  background: #28a745;
  border-radius: 50%;
}


</style>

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
.section-title {
    font-size: 24px;
    font-weight: 700;
    color: #222;
}
.title-underline {
    width: 60px;
    height: 3px;
    background: orange;
    margin: 0 auto;
    border-radius: 5px;
}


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

</style>

<style>
    .list-box {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 15px;
      
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 3px 6px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }

    .list-box:hover {
        background: #fff7e6; /* efek hover dengan nuansa oren lembut */
        transform: translateY(-3px);
    }

    .list-box i {
        font-size: 1.2rem;
    }

    .list-box span {
        font-weight: 500;
        color: #333;
    }
</style>

<style>
.service-desc {
    font-size: 14px;  /* lebih kecil dari default */
    line-height: 1.6; /* biar tetap enak dibaca */
    color: #444;
    text-align: justify;
}

.tmp-section-gap {
    padding: 60px 0;
}
</style>

    <!-- End Section -->
@endsection
