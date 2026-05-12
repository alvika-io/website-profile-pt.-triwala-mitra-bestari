<!DOCTYPE html>
<html lang="id" x-data="{ navOpen: false }" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <title>Triwala Mitra Bestari</title>
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
   




@extends('layouts.layout3')

@php

    $bodyClass='index-five';

@endphp

@section('content')
<style>
    .logo-img {
    width: 100px;       /* default untuk mobile */
    height: auto;
    object-fit: contain;
}

@media (min-width: 768px) {
    .logo-img {
        width: 160px;
    }
}

@media (min-width: 1024px) {
    .logo-img {
        width: 180px;
    }
}

@media only screen and (max-width: 767px) {
    .tmp-section-gapBottom {
        padding-bottom: 0;
    }
}

.tmp-section-gapBottom {
    padding-bottom: 20px;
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

.swiper-slide img {
  max-height: 200px !important;   /* tinggi maksimal logo */
  max-width: 220px !important;   /* lebar maksimal */
  width: auto;
  height: auto;
  object-fit: contain;
}

.brand-inner {
    border-top: 0;
}

.section-head {
    text-align: center;
    padding-bottom: 0;
    padding-top: 40px;
}

.brandSwiper .swiper-slide {
    display: flex;
    justify-content: center;
    align-items: center;
    width: auto !important; /* biar nggak kepaksa full */
}

.logo-img {
    width: 120px;       /* lebar kotak */
    height: 80px;       /* tinggi kotak */
    object-fit: contain; /* biar gambar nggak ketarik */
    margin: 0 auto;
    display: block;
}


</style>

</head>
<!-- tpm-header-area start -->
    <!-- tpm-header-area start -->
   
    <!-- tpm-header-area end -->
<!-- start startup banner swiper main wrapper -->
<div class="startup-banner-swiper-wrapper">
    <div class="swiper swiper-startup-banner">
        <div class="swiper-wrapper">
            @forelse ($sliders as $slider)
                <div class="swiper-slide">
               <div class="tmp-banner-area banner-style-five tmp-section-gap banner-bg-startup bg_image"
     style="position: relative; 
            background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('storage/' . $slider->gambar) }}'); 
            background-size: cover; 
            background-position: center; 
            height: 500px;">

                        <div class="container" style="height: 100%; display: flex; align-items: center; justify-content: center;">
                            <div class="row justify-content-center">
                              <div class="col-lg-12">
    <div class="banner-startup-main-content-wrapper" 
         style="text-align: center; position: relative; top: -50px;">
        <h1 class="title" style="font-size: 48px; font-weight: bold; line-height: 1.2; margin:0;">
            {{ $slider->judul }}
        </h1>
        <p class="disc" style="font-size: 18px; margin-top: 10px;">
            {!! nl2br(e($slider->subjudul)) !!}
        </p>
    </div>
</div>

                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="swiper-slide">
                    <div class="tmp-banner-area banner-style-five tmp-section-gap banner-bg-startup bg_image"
                         style="position: relative; height: 500px; background-size: cover; background-position: center;">
                        <div class="container" style="height: 100%; display: flex; align-items: center; justify-content: center;">
                            <div class="row justify-content-center">
                                <div class="col-lg-12">
                                    <div class="banner-startup-main-content-wrapper" style="text-align: center;">
                                        <h1 class="title" style="font-size: 48px; font-weight: bold; line-height: 1.2; margin:0;">Tidak ada slider tersedia</h1>
                                        <p class="disc" style="font-size: 18px; margin-top: 10px;">Silakan tambahkan data slider di halaman admin.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="swiper-pagination"></div>
        <div class="swiper-button-next" data-tmp-cursor="md transparent fw-bold" data-tmp-cursor-text="Next"></div>
        <div class="swiper-button-prev" data-tmp-cursor="md transparent fw-bold" data-tmp-cursor-text="Prev"></div>

        <style>
     

</style>
    </div>
</div>



<!-- start startup banner swiper main wrapper end -->

   <!-- Tpm About Area Start -->
<div class="about-area tmp-section-gap about-style-one">
  <div class="container">
    <div class="row align-items-center">
      <!-- Kolom Gambar -->
      <div class="col-lg-6">
        <div class="about-thumbnails">
          <div class="thumbnail">
            <img class="about-image-1" src="{{ asset('assets/images/about/logokonsulbaru.jpeg') }}" alt="corporate_business">

            <div class="image-two">
              <img class="about-image-3" src="{{ asset('assets/images/about/logoresbaru.jpeg') }}" alt="corporate_business">
            </div>

            <div class="image-three animated">
              <img class="about-image-2" src="{{ asset('assets/images/about/logoitbaru.jpeg') }}" alt="corporate_business">
            </div>

            
            <!-- product-share (rating + profile) SUDAH DIHAPUS -->
          </div>
        </div>
      </div>
<!-- Kolom Konten -->
<div class="col-lg-6">
  <div class="about-inner">
    <div class="section-head text-align-left section-head-one-side">
      <div class="section-sub-title">
        <!-- <img src="{{ asset('assets/images/services/section-custom-menubar.png') }}" alt="Corporate_service"> -->
        <span class="subtitle">TENTANG KAMI</span>
      </div>
      <h2 class="title split-collab">Triwala Indonesia</h2>
    </div>

    <p class="description">
      TRIWALA INDONESIA merupakan Perseroan Terbatas yang merupakan Group Bisnis dengan beberapa bidang yang dikembangkan menjadi bagian dari Triwala Group. Bidang usaha Triwala antara lain Consultant & Contractor serta IT & Research Center.
    </p>

    <!-- Company Legal Info -->
    <div class="company-legal-info">
      <div class="row g-4">
        <div class="col-md-6">
          <div class="legal-card">
            <div class="legal-icon">
              <i class="fa-solid fa-receipt"></i>
            </div>
            <div class="legal-text">
              <h5 class="legal-title">LPJP AMDAL</h5>
              <p class="legal-desc">No. Registrasi 0177/LPJ/AMDAL-1/LRK/KLHK</p>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="legal-card">
            <div class="legal-icon">
              <i class="fa-solid fa-receipt"></i>
            </div>
            <div class="legal-text">
              <h5 class="legal-title">SBU KL401</h5>
              <p class="legal-desc">Jasa Konsultansi Lingkungan</p>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="legal-card">
            <div class="legal-icon">
              <i class="fa-solid fa-receipt"></i>
            </div>
            <div class="legal-text">
              <h5 class="legal-title">SBU PR102</h5>
              <p class="legal-desc">Jasa Perencanaan Wilayah</p>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="legal-card">
            <div class="legal-icon">
              <i class="fa-solid fa-receipt"></i>
            </div>
            <div class="legal-text">
              <h5 class="legal-title">SBU PR104</h5>
              <p class="legal-desc">Jasa Pengembangan Pemanfaatan Ruang</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Motto -->
    <div class="thumbnail-with-title">
      <div class="thumbnail">
<img src="{{ asset('assets/images/about/earth.png') }}" alt="" style="width: 50px; height: 50px;">

        <!-- <div class="icon"><i class="fa-regular fa-leaf"></i></div> -->
      </div>
      <div class="title">"Tumbuh Dan Maju Bersama"</div>
    </div>

  </div>
</div>
</div>
</div>
</div>

<!-- ===================== CSS ===================== -->
<style>
/* ABOUT IMAGE */
.about-image-1 {
  width: 100%;
  max-width: 410px;
  height: 590px;
  object-fit: cover;
  border-radius: 15px;
}
.about-image-2 {
  width: 410px;
  height: 200px;
  object-fit: cover;
  border-radius: 12px;
}
.about-image-3 {
  width: 170px;
  height: 305px;
  object-fit: cover;
  border-radius: 12px;
}

/* LEGAL INFO MODERN CARD */
.company-legal-info .legal-card {
  display: flex;
  gap: 15px;
  align-items: flex-start;
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 15px;
  padding: 20px 22px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
  height: 100%;
}

.company-legal-info .legal-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 18px rgba(0,0,0,0.08);
  border-color: #22c55e;
}

.company-legal-info .legal-icon {
  background: #dcfce7;
  color: #16a34a;
  border-radius: 12px;
  font-size: 24px;
  min-width: 50px;
  min-height: 50px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.company-legal-info .legal-text {
  flex: 1;
}

.company-legal-info .legal-title {
  margin: 0;
  font-size: 16px;
  font-weight: 600;
  color: #111827;
}

.company-legal-info .legal-desc {
  margin: 2px 0 0;
  font-size: 14px;
  color: #6b7280;
  line-height: 1.4;
}

@media (min-width: 768px) {
  .portfolio-feed .col-md-4 {
    flex: 0 0 25%;
    max-width: 25%;
  }
}

</style>

<div class="service-area tmp-section-gapBottom" style="background-color:#f2f2f2;"> <!-- ✅ bg abu muda -->
    <div class="container">
        <div class="row">
            <div class="col-lg-12" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                <div class="section-head">
                    <div class="section-sub-title center-title">
                        <span>Layanan Kami</span>
                    </div>
                    <h2>Layanan yang kami sediakan</h2>
                </div>
            </div>
        </div>
        <div class="row g-5">
            @foreach($layanans as $layanan)
                <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                    <div class="service-inner financial-service-inner agency-service">
                        <div class="icon">
                            <img src="{{ asset('storage/' . $layanan->cover) }}" alt="{{ $layanan->judul }}">
                        </div>
                        <div class="content" style="padding-top:12px;">
                            <h2 class="title" 
                                style="font-size:17px; line-height:1.5; text-align:center; text-transform:uppercase; 
                                       margin-bottom:6px; margin-top:4px; max-width:90%; margin-left:auto; margin-right:auto; word-wrap:break-word;">
                                {{ $layanan->judul }}
                            </h2>
                            <p class="description" 
                               style="font-size:12px; line-height:1.6; text-align:justify; color:#555; margin-top:8px;">
                                {{ $layanan->deskripsi_singkat }}
                            </p>
<div class="three--dot">
  <div class="dot dot-one" style="background-color:#ff9800 !important;"></div>
  <div class="dot dot-two" style="background-color:#ff9800 !important;"></div>
  <div class="dot dot-three" style="background-color:#ff9800 !important;"></div>
</div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- END LAYANAN -->
<!-- Stats Section with Icons -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">

            <!-- Klien Pemerintah -->
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-landmark"></i></div>
                <div class="stat-text">
                    <h3>26+</h3>
                    <p>Klien Pemerintah</p>
                </div>
            </div>

            <!-- Klien Perusahaan -->
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-building"></i></div>
                <div class="stat-text">
                    <h3>33+</h3>
                    <p>Klien Perusahaan</p>
                </div>
            </div>

            <!-- Klien Universitas -->
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-graduation-cap"></i></div>
                <div class="stat-text">
                    <h3>27+</h3>
                    <p>Klien Universitas</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Trusted Section -->
<section class="trusted-section">
    <div class="container">
        <div class="trusted-content">
            <h2>Dipercaya</h2>
            <p>Lebih dari 100+ Instansi di Seluruh Indonesia</p>
        </div>
    </div>
</section>


<style>
/* Trusted Section */
.trusted-section {
    background: #7ce14a url('/images/bgklien.jpg') no-repeat center center;
    background-size: cover;
    padding: 60px 20px;
    text-align: center;
    margin-bottom: 80px;
}

.trusted-content {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.trusted-content h2 {
    font-size: 42px;
    color: #ffffff;
    font-weight: bold;
    margin: 0;
}

.trusted-content p {
    font-size: 32px;
    color: #ffffff;
    margin: 0;
    margin-top: 8px;
}

/* Responsive */
@media (max-width: 768px) {
    .trusted-content {
        flex-direction: column;
        gap: 10px;
    }
    .trusted-content h2 {
        font-size: 36px;
    }
    .trusted-content p {
        font-size: 24px;
    }
}

.stats-section {
    background-color: #e6f4ea;
    padding: 80px 20px;
    text-align: center;
    overflow-x: auto;
}

.stats-grid {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 80px;
    flex-wrap: nowrap;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-shrink: 1;
    min-width: 0;
}

.stat-icon {
    flex-shrink: 0;
    width: 70px;
    height: 70px;
    background-color: #2a7a42;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-size: 32px;
}

.stat-text h3 {
    font-size: 40px;
    color: #2a7a42;
    margin: 0;
    font-weight: bold;
}

.stat-text p {
    font-size: 18px;
    color: #3a3a3a;
    margin: 0;
}

/* Tablet */
@media (max-width: 1024px) {
    .stats-grid {
        gap: 40px;
    }
    .stat-icon {
        width: 55px;
        height: 55px;
        font-size: 22px;
    }
    .stat-text h3 {
        font-size: 28px;
    }
    .stat-text p {
        font-size: 14px;
    }
}

/* HP */
@media (max-width: 600px) {
    .stats-section {
        padding: 40px 10px;
    }
    .stats-grid {
        flex-wrap: nowrap;
        justify-content: space-between;
        gap: 8px;
    }
    .stat-item {
        flex: 1 1 33%;
        max-width: 33%;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-align: left;
    }
    .stat-icon {
        width: 32px;
        height: 32px;
        font-size: 14px;
        flex-shrink: 0;
    }
    .stat-text h3 {
        font-size: 14px;
        margin: 0;
        line-height: 1.2;
    }
    .stat-text p {
        font-size: 11px;
        margin: 0;
        line-height: 1.2;
    }
}
</style>

<!-- START PENGALAMAN AREA -->
<section style="background:#f9fff9; padding:80px 0; text-align:center;">
  <div style="max-width:1050px; margin:0 auto; padding:0 20px;">
    
    <!-- Subjudul -->
    <span style="display:inline-block; font-size:16px; font-weight:800; color:#2e7d32; margin-bottom:14px; text-transform:uppercase; letter-spacing:1.2px;">
      Pengalaman Kami
    </span>

    <!-- Garis Hijau di bawah subjudul -->
    <div style="width:70px; height:4px; background:#2e7d32; border-radius:2px; margin:8px auto 20px;"></div>
    
    <!-- Judul -->
    <h2 style="font-size:36px; font-weight:800; color:#2e7d32; margin-bottom:20px; line-height:1.3;">
      100+ Pengalaman Sejak 2012 Hingga 2025
    </h2>
    
    <!-- Deskripsi -->
    <p style="font-size:17px; color:#444; line-height:1.6; margin-bottom:28px;">
      Kami telah dipercaya untuk menangani berbagai proyek sejak 2012 hingga 2025.  
      Dengan total <strong><span id="counterExp">100+</span> pengalaman</strong>, perusahaan kami terus berkembang dan memberikan solusi yang berdampak nyata.
    </p>

    <!-- Daftar Kategori Pengalaman -->
    <div style="margin-bottom:35px;">
      
    
      
      <!-- Baris 1 -->
      <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:12px; margin-bottom:15px;">
        <span class="kategori-item">AMDAL</span>
        <span class="kategori-item">ANDAL</span>
        <span class="kategori-item">UKL-UPL</span>
        <span class="kategori-item">SPPL</span>
        <span class="kategori-item">RKL-RPL</span>
        <span class="kategori-item">IPAL</span>
        <span class="kategori-item">DELH</span>
      </div>
      
      <!-- Baris 2 -->
      <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:12px;">
        <span class="kategori-item">Dokumen Lingkungan</span>
        <span class="kategori-item">Kajian</span>
        <span class="kategori-item">KLHS</span>
        <span class="kategori-item">DDDT LH</span>
        <span class="kategori-item">PERTEK</span>
        <span class="kategori-item">LP2B</span>
        <span class="kategori-item">Website</span>
      </div>
    </div>
    
    <!-- Tombol -->
    <a href="{{ route('about.pengalaman-perusahaan') }}" 
       style="display:inline-block; 
              background:linear-gradient(135deg,#43a047,#2e7d32); 
              color:#fff; 
              font-weight:600; 
              font-size:15px;
              padding:12px 32px; 
              border-radius:40px; 
              text-decoration:none; 
              box-shadow:0 4px 10px rgba(46,125,50,0.25);
              transition:all 0.35s ease;">
      Lihat Pengalaman Kami →
    </a>

    <!-- Garis Hijau Dekat Tombol -->
    <div style="margin-top:8px;">
      <span style="display:inline-block; width:55px; height:3px; background:#2e7d32; border-radius:2px;"></span>
    </div>

  </div>
</section>
<!-- END PENGALAMAN AREA -->

<!-- Efek Hover -->
<style>
  .kategori-item {
    background:#e8f5e9; 
    color:#2e7d32; 
    padding:7px 16px; 
    border-radius:25px; 
    font-size:14px; 
    font-weight:500; 
    cursor:pointer;
    transition:all 0.3s ease;
    display:inline-block;
  }

  .kategori-item:hover {
    transform: translateY(-4px);
    box-shadow:0 6px 12px rgba(46,125,50,0.3);
    background:#c8e6c9;
  }

  a[href="{{ route('about.pengalaman-perusahaan') }}"]:hover {
    transform: scale(1.06);
    box-shadow: 0 8px 20px rgba(46,125,50,0.45);
    background: linear-gradient(135deg,#2e7d32,#1b5e20);
  }
</style>











 <!-- <div class="tmp-button-group mb--50 filters-button-group">
                        <button class="button is-checked" data-filter="*">All Product</button>
                        <button class="button" data-filter=".creative">Dashboard</button>
                        <button class="button" data-filter=".design">Website</button>
                        <button class="button" data-filter=".photo">HTML/CSS</button>
                        <button class="button" data-filter=".style">Dashboard</button>
                    </div> -->

<!-- ================== Kerja Sama ================== -->
<div class="brand-area tmp-section-gapBottom">
  <div class="container">

    <!-- Judul Section -->
    <div class="row mb-5">
      <div class="col-12 text-center">
        <h2 class="section-title mb-3" style="font-size: 32px; font-weight: 700; color: #1a1a1a;">
          Mitra & Partner Kami
        </h2>
        <div class="title-underline" style="width: 80px; height: 3px; background: #00ff3cff; margin: 0 auto;"></div>
      </div>
    </div>

    <!-- Slider Wrapper -->
    <div class="swiper partnerSwiper">
      <div class="swiper-wrapper">
        @php
          $orderedCategories = ['Pemerintah', 'Perusahaan', 'Pelatihan', 'Universitas'];
        @endphp

        @foreach ($orderedCategories as $kategori)
          @if($logos->where('kategori', $kategori)->count() > 0)
            <!-- Setiap kategori jadi 1 slide -->
            <div class="swiper-slide">
              <div class="card p-4">
                <div class="logo-container">
                  @foreach ($logos->where('kategori', $kategori) as $logo)
                    <div class="logo-box">
                      <a href="{{ $logo->link }}" target="_blank">
                        <img src="{{ asset('storage/' . $logo->logo) }}" 
                             alt="{{ $kategori }} Logo" 
                             class="logo-img" />
                      </a>
                    </div>
                  @endforeach
                </div>
              </div>
            </div>
          @endif
        @endforeach
      </div>

      <!-- Tombol Navigasi -->
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
      
      <!-- Pagination -->
      <div class="swiper-pagination"></div>
    </div>

  </div>
</div>



<style>
.brand-area {
  padding: 60px 0;   
  background: #ffffffff;
  display: flex;
  justify-content: center;
}

/* Pagination khusus partnerSwiper */
.partnerSwiper .swiper-pagination {
  position: relative !important; 
  margin-top: 20px;
  text-align: center;
}

/* Warna bullet pagination */
.partnerSwiper .swiper-pagination-bullet {
  background: #28a745 !important; /* hijau default */
  opacity: 0.4;
  transition: all 0.3s ease;
}

/* Warna bullet aktif */
.partnerSwiper .swiper-pagination-bullet-active {
  background: #28a745 !important; /* hijau aktif */
  opacity: 1;
  transform: scale(1.2);
}


/* Tombol navigasi khusus partnerSwiper */
.partnerSwiper .swiper-button-prev {
  left: 100px !important;      
  transform: translateY(-50%) !important;
  width: 20px;
  height: 20px;
  color: #333;
}

.partnerSwiper .swiper-button-next {
  right: 100px !important;     
  transform: translateY(-50%) !important;
  width: 20px;
  height: 20px;
  color: #333;
}

.partnerSwiper .swiper-button-prev:after,
.partnerSwiper .swiper-button-next:after {
  font-size: 16px !important;  
}

.card {
  border-radius: 16px;
  background: #fff;
  max-width: 800px;   
  margin: 0 auto;
  padding: 30px 20px;   /* atas & bawah cukup rata */
  text-align: center;
  border: none;
}

/* grid logo */
.logo-container {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 12px;
  justify-items: center;
  align-items: center;
  min-height: 200px; /* lebih proporsional tanpa judul */
}

/* logo lebih kecil */
.logo-img {
  width: 60px !important;
  height: auto !important;
  max-height: 30px !important;
  object-fit: contain;
}

.logo-img:hover {
  transform: scale(1.05);
}

/* responsif tablet */
@media (max-width: 768px) {
  .logo-container {
    grid-template-columns: repeat(2, 1fr); 
  }
}

/* responsif hp */
@media (max-width: 480px) {
  .logo-container {
    grid-template-columns: repeat(1, 1fr);
  }
}
</style>



<!-- Section Karir & Magang -->
<!-- Section Karir & Magang -->
<section class="karir-section" 
    style="background-image: url('/images/bgoren.jpg'); 
           background-size: cover; 
           background-position: center; 
           background-repeat: no-repeat; 
           padding:60px 0; 
           position: relative;">

  <div class="container text-center text-white" style="position: relative; z-index: 1;">

    <!-- Judul -->
    <h2 class="fw-bold mb-2" style="font-size:28px; line-height:1.3; color:#fff;">
      Wujudkan Karir & Magang Bersama Kami
    </h2>


    <!-- Deskripsi -->
    <p class="mb-4" style="max-width:640px; margin:0 auto; font-size:16px; line-height:1.6; color:#fff9f0;">
      Temukan peluang karir dan magang sesuai minat Anda, jadilah bagian dari tim kami
    </p>

    <!-- Tombol -->
    <div class="d-flex justify-content-center gap-3 flex-wrap mt-3">
      <a href="{{ route('karir.lowongan-kerja') }}" 
         class="btn karir-btn rounded-pill fw-bold d-inline-block">
        Lowongan Kerja
      </a>
      <a href="{{ route('karir.magang') }}" 
         class="btn karir-btn rounded-pill fw-bold d-inline-block">
        Magang
      </a>
    </div>

  </div>
</section>



<!-- Style -->
<style>
.karir-btn {
  min-width:150px;
  padding:12px 22px;
  background:#fff;
  color:#cc5200 !important; /* oranye lebih gelap */
  font-size:15px;
  font-weight:700;
  border:none;
  transition:all 0.25s ease;
  box-shadow:0 4px 8px rgba(0,0,0,0.15);
}
.karir-btn:hover {
  transform: translateY(-2px);
  box-shadow:0 6px 14px rgba(0,0,0,0.25);
  background:#fff;
  color:#cc5200 !important;
}
.karir-btn:active {
  transform: scale(0.95);
  box-shadow:0 2px 4px rgba(0,0,0,0.3) inset;
  background:#fff;
  color:#cc5200 !important;
}
</style>




<!-- Tmp Blog Area Start  -->
<div class="tmp-blog-area tmp-section-gapBottom">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-head">
                    <div class="section-sub-title center-title">
                        <img src="{{ asset('assets/images/services/section-custom-menubar.png') }}" alt="Corporate_service">
                        <span class="subtitle">BERITA & ARTIKEL</span>
                    </div>
                    <h2>BERITA KAMI</h2>
                </div>
            </div>
        </div>

        <div class="row g-5">
            @foreach($berita as $item)
            <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                <div class="single-blog">
                    <div class="blog-inner">
                        <div class="thumbnail">
  <a href="#">
    <img 
      src="{{ asset('storage/' . $item->cover) }}" 
      alt="Cover Berita"
      style="width: 100%; height: 230px; object-fit: contain; background-color: #f8f9fa; border-radius: 10px; padding: 8px;"
    >
  </a>

                          <div class="pmt-blog-meta">
                                <ul class="all-meta">
                                    <li class="date">
                                        <span>{{ \Carbon\Carbon::parse($item->tanggal)->format('d') }}</span>
                                    </li>
                                    <li class="month">
                                        <span>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('M, Y') }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="blog-content">
                            <div class="blog-head">
                                <span class="name">Triwala</span>
                                <span class="designation">Berita</span>
                            </div>

                            <div class="blog-body">
                                <a href="{{ route('blog.details', $item->slug) }}" class="title-area">
                                    <h4 class="title">{{ $item->judul }}</h4>
                                </a>
                                <p class="desc">
                                    {{ Str::limit(strip_tags($item->konten), 100) }}
                                </p>
                            </div>

                            <a class="btn-read-more" href="{{ route('blog.details', $item->slug) }}">
                                <span class="read-more-text">Selengkapnya</span>
                                <span class="read-more-icon"><i class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<style>
.blog-body .title {
    font-size: 18px;
    font-weight: 700;
    color: #000;
    margin-bottom: 8px;
}

.blog-body .desc {
    font-size: 14px;
    color: #666;
    line-height: 1.6;
    margin: 0 0 10px 0;
}

.footer-style-one-wrapper {
    max-width: 100% !important;
    margin: auto;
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
                                <a href="{{ route('blog.details', $recent->slug) }}">
                                    <img src="{{ asset('storage/' . $recent->cover) }}" alt="{{ $recent->judul }}" class="object-cover w-full h-full">
                                </a>
                            </div>
                            <div class="content text-sm">
                                <div class="date text-gray-500 text-xs mb-1">
                                    <i class="fa-light fa-calendar-days"></i>
                                    <span>{{ \Carbon\Carbon::parse($recent->tanggal)->translatedFormat('d M Y') }}</span>
                                </div>
                                <a href="{{ route('blog.details', $recent->slug) }}" class="hover:underline">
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
                        <h5 class="ft-title">Kontak Kami:</h5>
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
@endsection
