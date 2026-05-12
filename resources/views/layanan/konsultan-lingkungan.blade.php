<!DOCTYPE html>
<html lang="id" x-data="{ navOpen: false }" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <title>Triwala Mitra Bestari</title>
    <link rel="stylesheet" href="http://127.0.0.1:8000/assets/css/style.css">

    
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
@extends('layouts.layout3')

@php

    $bodyClass='index-five';

@endphp

@section('content')

  <!-- Start Konsultan Lingkungan Area -->
<div class="breadcrumb-area bg_image tmp-section-gap breadcrumb-bg"
     style="background-image: url('{{ asset('assets/images/breadcrumb/lingkungan1.jpeg') }}'); background-size: cover; background-position: center;">
    <div class="absolute inset-0 bg-black/50 z-0"></div>
    <div class="container relative z-10">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-center">
                    <h1 class="title split-collab">Konsultan Lingkungan</h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Konsultan Lingkungan</li>
                    </ul>
                    <div class="circle-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Konsultan Lingkungan Area -->


<!-- ================== Section: Layanan Konsultan Lingkungan ================== -->
<section class="tmp-section-gap" style="background-color: #fff;">
  <div class="container">
    <div class="row">
      <!-- Judul -->
      <div class="col-12 text-start mb-4">
        <h5 class="section-subtitle">Tentang Layanan</h5>
        <h2 class="section-title mb-2">Layanan Konsultan Lingkungan</h2>
      </div>
    </div>

    <div class="row align-items-start">
      <!-- Kolom Kiri: Teks -->
      <div class="col-lg-7 col-md-12 mb-4">
        <div class="content-wrap">
          <p class="service-desc">
            <strong>TRIWALA CONSULTANT</strong> menyediakan jasa konsultan di bidang lingkungan dan kehutanan, 
            perencanaan umum termasuk perencanaan wilayah kota, bisnis dan manajemen, pemetaan atau GIS, 
            pertambangan dan energi, pertanian umum, perikanan dan pesisir, transportasi, mitigasi bencana, 
            kajian sosial budaya dan corporate social responsibility, keselamatan dan kesehatan kerja (K3), 
            sistem manajemen/ISO, jasa sampling dan laboratorium, serta pengurusan perizinan pembangunan.
          </p>
        </div>
      </div>

      <!-- Kolom Kanan: Gambar -->
      <div class="col-lg-5 col-md-12 text-center" 
           style="background: transparent !important; box-shadow: none !important; border: none !important; margin-top: -70px;">
        <img src="{{ asset('assets/images/about/konsultan.jpg') }}" 
             alt="Konsultan Lingkungan"
             class="img-fluid" 
             style="width: 100%; max-width: 550px; height: auto; transform: scale(1.2); background: transparent !important; box-shadow: none !important; border: none !important;">
      </div>
    </div>
  </div>
</section>

<!-- ================== CSS ================== -->
<style>
/* Section Padding */
.tmp-section-gap {
    padding: 60px 60px;
}



/* Judul */
.section-subtitle {
    font-size: 16px;
    font-weight: 600;
    color: #28a745; 
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
    padding: 0 20px;
}

.section-title {
    font-size: 28px;
    font-weight: 800;
    color: #222;
    margin-bottom: 25px;
    padding: 0 20px;
}

/* Deskripsi */
.service-desc {
    font-size: 16px;
    line-height: 1.8;
    text-align: justify;
    color: #444;
    margin-bottom: 20px;
    max-width: 550px;
    margin-left: 0;
    margin-right: auto;
    padding: 0 20px;
}
</style>




<!-- End Section 1 -->
<!-- Section 2: Kajian Lingkungan Hidup & Kehutanan -->
<!-- Section 2: Kajian Lingkungan Hidup & Kehutanan -->
<section class="tmp-section-gap pt-3 pb-5 bg-light">
    <div class="container">
        <!-- Judul -->
        <div class="row">
            <div class="col-12 text-center mb-4">
                <h2 class="section-title mb-2">Kajian Lingkungan Hidup & Kehutanan</h2>
                <div class="title-underline"></div>
            </div>
        </div>

        <!-- Isi List -->
      <div class="row g-3">
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-leaf text-success"></i>
            <span>AMDAL (Analisis Mengenai Dampak Lingkungan Hidup)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-seedling text-success"></i>
            <span>UKL/UPL (Upaya Pengelolaan dan Upaya Pemantauan Lingkungan)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-droplet text-primary"></i>
            <span>Pemantauan Lingkungan / Implementasi RKL-RPL</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-globe text-info"></i>
            <span>KLHS (Kajian Lingkungan Hidup Strategis)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-flask text-danger"></i>
            <span>Persetujuan Teknik (Pertek) - Air Limbah, Emisi</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-recycle text-success"></i>
            <span>Rincian Teknis (Rintek) Limbah B3</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-mountain text-secondary"></i>
            <span>Daya Dukung Daya Tampung Lingkungan Hidup (DDDT LH)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-car-side text-dark"></i>
            <span>Analisis Dampak Lalu Lintas (Andalalin)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-paw text-success"></i>
            <span>Profil & Rencana Induk Keanekaragaman Hayati</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-scale-balanced text-warning"></i>
            <span>Kajian Kompensasi Dampak</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-file-lines text-info"></i>
            <span>Studi Kelayakan (FS)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-industry text-secondary"></i>
            <span>IPAL Design / Pembangunan IPAL</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-fish text-primary"></i>
            <span>ERA (Ecological Risk Assessment)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-tree text-success"></i>
            <span>HCV (High Conservation Value)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-database text-dark"></i>
            <span>IKPLHD (Informasi Kinerja Lingkungan Hidup Daerah)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-book text-primary"></i>
            <span>RPPLH (Rencana Perlindungan & Pengelolaan Lingkungan Hidup)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-magnifying-glass text-warning"></i>
            <span>Audit Lingkungan</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-solar-panel text-warning"></i>
            <span>Kajian Energi Terbarukan</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-chart-line text-info"></i>
            <span>Baseline Studi</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-water text-primary"></i>
            <span>Blue Economy</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-leaf text-success"></i>
            <span>Green PDB</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-tree-city text-success"></i>
            <span>IUPHHK-HTI (Izin Usaha Pemanfaatan Hasil Hutan Kayu pada HTI)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-map text-secondary"></i>
            <span>Pengukuhan Kawasan (Tata Batas)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-draw-polygon text-danger"></i>
            <span>Deliniasi Makro & Mikro</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-seedling text-success"></i>
            <span>IHB - Restorasi Ekosistem</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-hand-holding-water text-primary"></i>
            <span>Kajian Jasa Lingkungan</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-tree text-success"></i>
            <span>Inventarisasi Hutan Rakyat (IHR)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-recycle text-success"></i>
            <span>Kajian Pemanfaatan Limbah Industri Sawit</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-gavel text-dark"></i>
            <span>FLEGT (Forest Law Enforcement, Governance and Trade)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-people-group text-info"></i>
            <span>Social Forestry</span>
        </div>
    </div>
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
    background: green;
    margin: 0 auto;
    border-radius: 5px;
}

.tmp-section-gap .container {
  padding-left: 50px;   /* tambahin ruang kiri */
  padding-right: 50px;  /* tambahin ruang kanan */
}

.list-box {
  display: flex;
  align-items: center;
  gap: 10px;            /* jarak ikon sama teks */
  background: #fff;     /* biar rapi (opsional) */
  padding: 12px 15px;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08); /* efek elegan */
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
