@extends('layouts.layout3')

@section('content')


   <!-- Start Konsultan Lingkungan Area -->
<div class="breadcrumb-area bg_image tmp-section-gap breadcrumb-bg"
     style="background-image: url('{{ asset('assets/images/breadcrumb/lingkungan1.jpeg') }}'); background-size: cover; background-position: center;">
     
    <div class="absolute inset-0 bg-black/50 z-0"></div>
    <div class="container relative z-10">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-center">
                    <h1 class="title split-collab">Profile</h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Profile</li>
                    </ul>
                    <div class="circle-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Konsultan Lingkungan Area -->


    <!-- Section 1: Judul Utama -->
  <!-- Section 1: Deskripsi Konsultan Lingkungan -->
<section class="tmp-section-gap" style="padding: 80px 0; background: linear-gradient(135deg, #f9fafb, #eefbf3);">
  <div class="container">
    <div class="row justify-content-center">

      <!-- Judul -->
      <div class="col-12 text-center mb-5">
        <h2 style="font-size: 38px; font-weight: 800; color: #1a1a1a; margin-bottom: 10px; letter-spacing: -0.5px;">
          TRIWALA INDONESIA
        </h2>
        <div style="width: 90px; height: 5px; background-color: #28a745; border-radius: 3px; margin: 0 auto;"></div>
      </div>

      <!-- Konten -->
      <div class="col-lg-10">
        <div style="background: #ffffff; padding: 45px; border-radius: 20px; box-shadow: 0 12px 32px rgba(0,0,0,0.08); line-height: 1.9; color: #333; font-size: 17px;">

          <p>
            <strong>TRIWALA INDONESIA</strong> merupakan Perseroan Terbatas yang memiliki beberapa anak perusahaan 
            yang bergerak di berbagai bidang, menjadi bagian dari <strong>Triwala Group</strong>. Bidang usaha Triwala 
            antara lain <em>Consultant, IT & Research Center</em> dan <em>Business Development</em>.
          </p>

          <h4 style="margin-top:30px; font-weight:700; color:#28a745; font-size:20px;">TRIWALA Consultant</h4>
          <p>
            Memberikan pelayanan jasa yang mencakup sektor usaha di bidang Planning, Management, Mapping/GIS, 
            Environment, Forestry, Palm Oil, Mining & Energy, Agricultural, Marine & Coastal, Transportation, 
            Mitigation, Survey, Social & Cultural, Sertification, Legal Services, Laboratory Services, 
            dan Construction.
          </p>

          <h4 style="margin-top:30px; font-weight:700; color:#28a745; font-size:20px;">TRIWALA IT & Research Center</h4>
          <p>
            Lembaga yang dikhususkan untuk pengembangan di bidang IT seperti penyediaan Server IT, Web Developer, 
            Software Developer, dan IT Maintenance. Research Center lebih difokuskan pada berbagai kajian riset, 
            lembaga pelatihan, dan Pusat Survey (Polling) Indonesia.
          </p>

          <p>
            Dalam menjalankan kegiatan tersebut, Triwala senantiasa memberikan solusi yang inovatif dengan tetap 
            berlandaskan pada nilai-nilai akademis. Triwala didukung oleh tenaga ahli yang berpengalaman dan 
            profesional dibidangnya mulai dari teknisi, master, doktor hingga professor.
          </p>

          <blockquote style="margin: 40px 0; padding: 25px; border-left: 6px solid #28a745; background: #f4fef8; border-radius: 10px; font-style: italic; font-size: 20px; color:#222; text-align: center;">
            “…tumbuh dan maju bersama…”
          </blockquote>

          <div style="margin-top: 40px; text-align: right;">
            <p style="margin:0; font-weight:700; font-size: 18px;">Best Regards</p>
            <p style="margin:0;"> Dr. Ir. Irman Firmansyah, S.Hut, M.Si, M.Sc</p>
            <p style="margin:0; color:#28a745;">(Direktur Utama – PT. Triwala Mitra Bestari)</p>
          </div>

        </div>
      </div>


      <!-- Download Company Profile -->
      <div class="col-12 text-center mb-5" style="margin-top: 60px;">
        <h2 style="font-size: 36px; font-weight: 800; color: #1a1a1a; margin-bottom: 12px; letter-spacing: -0.5px;">
          Download Company Profile
        </h2>
        <div style="width: 90px; height: 5px; background: linear-gradient(90deg, #28a745, #6ddf92); border-radius: 3px; margin: 0 auto;"></div>
      </div>

      <div class="col-lg-8 mx-auto">
        <div style="background:#fff; border-radius:24px; box-shadow:0 12px 32px rgba(0,0,0,0.08); padding:40px 35px; text-align:center;">

          <p style="font-size:17px; color:#555; margin-bottom:30px; line-height:1.6;">
            Unduh <strong>Company Profile resmi TRIWALA INDONESIA</strong> dalam format PDF untuk mengenal lebih jauh tentang layanan dan perjalanan kami.
          </p>

          <div style="display:flex; justify-content:center; gap:10px; flex-wrap:wrap;">
  <!-- Tombol Lihat PDF -->
  <a href="{{ asset('files/company-profile.pdf') }}" target="_blank"
     style="display:inline-flex; align-items:center; gap:6px; padding:8px 18px; font-size:14px; font-weight:600; color:#fff; background:linear-gradient(135deg,#007bff,#6ec1ff); border-radius:8px; text-decoration:none; transition:all 0.3s ease; box-shadow:0 2px 6px rgba(0,123,255,0.25);">
     <i class="fa-solid fa-eye"></i> Lihat PDF
  </a>

  <!-- Tombol Download PDF -->
  <a href="{{ asset('files/company-profile.pdf') }}" download
     style="display:inline-flex; align-items:center; gap:6px; padding:8px 18px; font-size:14px; font-weight:600; color:#fff; background:linear-gradient(135deg,#28a745,#6ddf92); border-radius:8px; text-decoration:none; transition:all 0.3s ease; box-shadow:0 2px 6px rgba(40,167,69,0.25);">
     <i class="fa-solid fa-download"></i> Download PDF
  </a>
</div>
        </div>
      </div>
      <!-- End Download Company Profile -->

      <style>
        /* Efek hover untuk tombol */
        a:hover {
          transform: translateY(-2px);
          box-shadow: 0 5px 14px rgba(0,0,0,0.15) !important;
        }
      </style>

<!-- Cards VISI & MISI -->
     <div class="col-12 text-center mb-5" style="margin-top: 60px;">
        <h2 style="font-size: 36px; font-weight: 800; color: #1a1a1a; margin-bottom: 12px; letter-spacing: -0.5px;">
          VISI & MISI
        </h2>
        <div style="width: 90px; height: 5px; background: linear-gradient(90deg, #28a745, #6ddf92); border-radius: 3px; margin: 0 auto;"></div>
      </div>
<div class="vision-section section-padding">
        <div class="container">
            <div class="row align-items-center min-vh-50">
                <div class="col-lg-6">
                    <div class="vision-image-container">
                        <img src="{{ asset('assets/images/about/visi.jpg') }}" 
                             alt="Vision Envitech" 
                             class="vision-image" 
                             style="width:100%; height:80%;">
                    </div>
                    
                </div>
                <div class="col-lg-6">
                    <div class="vision-content">
                        <div class="section-head text-align-left">
                           
                            <h2 class="title split-collab">Visi Kami</h2>
                        </div>
                        <div class="vision-card">
                            <div class="quote-icon">
                                <i class="fa-duotone fa-quote-left"></i>
                            </div>
                            <blockquote>
                               Menjadi perusahaan penyedia jasa konsultan dan perdagangan umum yang andal, berkualitas dan terpercaya yang mampu bersaing secara kompetitif dan inovatif.
                            </blockquote>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Bagian Misi --}}
     <!-- Mission Section -->
     <div class="mission-section section-padding bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 order-lg-2 d-flex">
                    <div class="mission-image-container">
                        <img src="{{ asset('assets/images/about/misi.jpg') }}" alt="Mission Envitech" class="mission-image">
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1 d-flex">
                    <div class="mission-content">
                        <div class="section-head text-align-left">
                           
                            <h2 class="title split-collab">Misi Kami</h2>
                        </div>
                        
                       <div class="mission-list">
  <div class="mission-item">
    <div class="mission-number">01</div>
    <div class="mission-content-item">
      <h4>Membangun Kemitraan yang Kuat</h4>
      <p>Memberikan layanan prima dengan rekanan Pemerintah, Masyarakat, Swasta, Pelaku Usaha, dan Akademisi untuk mencapai hasil terbaik.</p>
    </div>
  </div>
  
  <div class="mission-item">
    <div class="mission-number">02</div>
    <div class="mission-content-item">
      <h4>Mendorong Inovasi dan Kajian Ilmiah</h4>
      <p>Melakukan kajian dengan menerapkan prinsip keilmiahan serta menciptakan solusi yang kreatif dan inovatif untuk mendukung kemajuan perusahaan.</p>
    </div>
  </div>

  <div class="mission-item">
    <div class="mission-number">03</div>
    <div class="mission-content-item">
      <h4>Meningkatkan Kualitas Produk dan Layanan</h4>
      <p>Menghasilkan produk dan layanan yang bermutu tinggi sesuai dengan standar nasional maupun internasional.</p>
    </div>
  </div>

  <div class="mission-item">
    <div class="mission-number">04</div>
    <div class="mission-content-item">
      <h4>Meningkatkan Kapasitas dan SDM</h4>
      <p>Meningkatkan kapasitas kelembagaan, sumber daya manusia, dan kualitas penelitian melalui pelatihan, pendidikan, serta pengembangan berkelanjutan.</p>
    </div>
  </div>
</div>

                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>

<style>
/* Tambahan untuk jarak kiri-kanan dan antar bagian */
.section-padding {
    padding: 0 80px !important; /* ✅ Padding kiri-kanan */
}

.vision-section,
.mission-section {
   margin-bottom: 40px;
}

/* Hero Section */
.hero-content .title {
    font-size: 42px;
    font-weight: 700;
    color: #2c3e50;
    line-height: 1.2;
    margin-bottom: 20px;
}

.hero-content .description {
    font-size: 16px;
    color: #666;
    line-height: 1.6;
    margin-bottom: 0;
}

/* Image Containers */
.hero-image-container,
.vision-image-container {
    width: 100%;
    aspect-ratio: 16/10;
    overflow: hidden;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    position: relative;
}

.mission-image-container {
    width: 100%;
    aspect-ratio: 9/16;
    overflow: hidden;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    position: relative;
    max-height: 600px;
    max-width: 350px;
    margin: 0 auto;
}

.hero-image,
.vision-image,
.mission-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 0.3s ease;
}

.hero-image-container:hover .hero-image,
.vision-image-container:hover .vision-image,
.mission-image-container:hover .mission-image {
    transform: scale(1.05);
}

/* Vision Section */
.vision-section {
    position: relative;
}

.vision-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    height: 100%;
    padding-left: 30px;
}

/* Mission Section */
.mission-section {
    position: relative;
}

.mission-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    height: 100%;
    padding-right: 30px;
}

/* Vision Card */
.vision-card {
    background: white;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    position: relative;
    margin: 25px 0;
}

.vision-card .quote-icon {
    position: absolute;
    top: -15px;
    left: 30px;
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #22d34b 0%, #15c045 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
}

.vision-card blockquote {
    font-size: 17px;
    font-style: italic;
    color: #2c3e50;
    line-height: 1.6;
    margin: 20px 0 0 0;
    font-weight: 500;
}

/* Mission List */
.mission-list {
    margin-top: 25px;
}

.mission-item {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    padding: 20px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.mission-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.mission-number {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    font-weight: 700;
    flex-shrink: 0;
}

.mission-content-item h4 {
    font-size: 18px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 8px;
}

.mission-content-item p {
    color: #666;
    line-height: 1.6;
    margin: 0;
    font-size: 14px;
}

/* Section Headers */
.section-head .title {
    font-size: 32px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 15px;
}

.section-sub-title {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.section-sub-title .subtitle {
    font-size: 14px;
    font-weight: 600;
    color: #26ca4c;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.section-sub-title img {
    width: 10px;
    height: auto;
}

/* Responsive */
@media (max-width: 991px) {
    .section-wrapper {
        padding: 0 30px;
    }
    .vision-section,
    .mission-section {
        margin-top: 40px;
    }
}

@media (max-width: 576px) {
    .section-wrapper {
        padding: 0 20px;
    }
    .vision-section,
    .mission-section {
        margin-top: 30px;
    }
}

.section-head {
    text-align: center;
    padding-bottom: 0px !important;
}

body .bg-light {
    background-color: transparent !important;
}
</style>








    </div>
  </div>
</section>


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
                        <h5 class="ft-title">Berita Terbaru:</h5>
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
</style>

    <!-- End Section -->
@endsection
