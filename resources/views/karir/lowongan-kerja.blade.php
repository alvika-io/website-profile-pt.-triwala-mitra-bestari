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
                    <h1 class="title split-collab">Lowongan Kerja</h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Lowongan Kerja</li>
                    </ul>
                    <div class="circle-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Konsultan Lingkungan Area -->


    <!-- Section 1: Judul Utama -->
<!-- ================== Lowongan Kerja Section ================== -->
<!-- ================== Lowongan Kerja Section ================== -->
<section class="lowongan-section tmp-section-gap">
  <div class="container">
    <div class="row justify-content-center">

      <!-- Judul -->
      <div class="col-12 text-center mb-5">
        <h2 class="section-title">Lowongan Kerja</h2>
        <div class="title-underline"></div>
        <p class="section-subtitle">Temukan peluang karir menarik dan bergabung bersama tim kami.</p>
      </div>

      <!-- Cek apakah ada lowongan -->
      @if ($lowongans->count() > 0)
        <!-- Daftar Lowongan -->
        @foreach ($lowongans as $lowongan)
        <div class="col-lg-10 col-md-12 mb-4">
          <div class="lowongan-card h-100">
            <div class="row g-4 align-items-stretch">
              <!-- Kolom Kiri -->
              <div class="col-md-5">
                <div class="lowongan-info-box h-100">
                  <h4 class="lowongan-title">{{ $lowongan->judul }}</h4>

                  <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                      <span class="info-label">Lokasi</span>
                      <p class="info-text">{{ $lowongan->lokasi }}</p>
                    </div>
                  </div>

                  <div class="info-item">
                    <i class="fas fa-briefcase"></i>
                    <div>
                      <span class="info-label">Jenis Pekerjaan</span>
                      <p class="info-text">{{ ucfirst($lowongan->jenis_pekerjaan) }}</p>
                    </div>
                  </div>

                  <div class="info-item">
                    <i class="fas fa-user-tie"></i>
                    <div>
                      <span class="info-label">Posisi</span>
                      <p class="info-text">{{ $lowongan->posisi }}</p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Kolom Kanan -->
              <div class="col-md-7">
                <div class="lowongan-desc mb-3">
                  <h6>Deskripsi Pekerjaan</h6>
                  <p>{!! nl2br(e($lowongan->deskripsi)) !!}</p>
                </div>

                <div class="lowongan-req">
                  <h6>Persyaratan</h6>
                  <p>{!! nl2br(e($lowongan->persyaratan)) !!}</p>
                </div>
              </div>
            </div>

            <!-- Tombol Hubungi -->
            <div class="text-center mt-4">
              <a href="mailto:admin@triwala.com" class="btn btn-contact">
                <i class="fas fa-envelope me-2"></i>Hubungi Admin Kami
              </a>
            </div>
          </div>
        </div>
        @endforeach

        <!-- Pagination -->
        <div class="col-12 d-flex justify-content-center mt-4">
          {{ $lowongans->links('pagination::bootstrap-5') }}
        </div>

      @else
        <!-- Jika Belum Ada Lowongan -->
        <div class="col-lg-8 col-md-10">
          <div class="no-lowongan-card">
            <i class="fas fa-search"></i>
            <p>Belum ada lowongan tersedia saat ini.</p>
          </div>
        </div>
      @endif

    </div>
  </div>
</section>


<style>
  .no-lowongan-card {
  background: #fff;
  border-radius: 20px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  transition: all 0.35s ease;
  overflow: hidden;
  padding: 80px 50px;
  text-align: center;
  color: #555;
  margin-bottom: 60px;
}

.no-lowongan-card i {
  font-size: 70px;
  color: #28a745;
  margin-bottom: 20px;
}

.no-lowongan-card p {
  font-size: 18px;
  font-weight: 500;
  color: #777;
}

/* ==================== Lowongan Kerja Styling ==================== */
.lowongan-section {
  background-color: #f0f2f5;
  padding: 80px 0;
}

.section-title {
  font-size: 34px;
  font-weight: 700;
  color: #1a1a1a;
  margin-bottom: 10px;
}

.title-underline {
  width: 90px;
  height: 4px;
  background-color: #28a745;
  margin: 0 auto 15px;
  border-radius: 2px;
}

.section-subtitle {
  font-size: 16px;
  color: #6c757d;
}

/* ==================== Card Styling ==================== */
.lowongan-card {
  background: #fff;
  border-radius: 20px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  transition: all 0.35s ease;
  overflow: hidden;
  padding: 45px 50px 40px;
  margin-bottom: 30px; /* ✅ Tambahin jarak antar card */
}


.lowongan-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 26px rgba(0, 0, 0, 0.12);
}

/* ==================== KIRI ==================== */
.lowongan-info-box {
  background: #f9fafb;
  border-radius: 14px;
  padding: 25px;
  height: 100%;
  box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.03);
}

.lowongan-title {
  font-size: 24px;
  font-weight: 700;
  color: #28a745;
  margin-bottom: 20px;
}

.info-item {
  display: flex;
  align-items: flex-start;
  gap: 15px;
  margin-bottom: 18px;
}

.info-item i {
  font-size: 20px;
  color: #28a745;
  margin-top: 3px;
}

.info-label {
  font-weight: 600;
  color: #1a1a1a;
  display: block;
  font-size: 15px;
}

.info-text {
  font-size: 15px;
  color: #555;
  margin: 0;
}

/* ==================== KANAN ==================== */
.lowongan-desc,
.lowongan-req {
  background: #f9fafb;
  border-radius: 14px;
  padding: 20px 25px;
  height: 100%;
  box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.03);
}

.lowongan-desc h6,
.lowongan-req h6 {
  font-weight: 600;
  color: #1a1a1a;
  margin-bottom: 10px;
  font-size: 16px;
  border-left: 4px solid #28a745;
  padding-left: 10px;
}

.lowongan-desc p,
.lowongan-req p {
  font-size: 15px;
  color: #555;
  line-height: 1.7;
  margin-bottom: 0;
}

/* ==================== Tombol Hubungi ==================== */
.btn-contact {
  background-color: #28a745;
  color: #fff;
  font-weight: 600;
  font-size: 13px; /* ✅ font lebih besar */
  padding: 14px 42px;
  border-radius: 50px;
  transition: all 0.3s ease;
  text-decoration: none;
  display: inline-block;
  text-align: center;
  margin-top: 35px; /* ✅ jarak atas ditambah */
}

.btn-contact:hover {
  background-color: #218838;
  transform: translateY(-3px);
  color: #fff;
}


/* Pastikan layout fleksibel dan tinggi dinamis */
.lowongan-card .row {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-start; /* sejajarkan ke atas */
}

/* Kolom kanan menyesuaikan isi */
.lowongan-card .col-md-7,
.lowongan-card .col-md-5 {
  display: flex;
  flex-direction: column;
  height: auto; /* biar dinamis */
}

/* Pastikan box kanan-kiri ikut tinggi otomatis */
.lowongan-info-box,
.lowongan-desc,
.lowongan-req {
  height: auto !important;
}

/* Supaya jarak antar box kanan gak terlalu rapat */
.lowongan-desc {
  margin-bottom: 20px;
}

/* Card utama ikut memanjang sesuai isi */
.lowongan-card {
  height: auto !important;
}


/* ==================== Responsive ==================== */
@media (max-width: 991px) {
  .lowongan-card {
    padding: 35px 25px;
  }
  .lowongan-title {
    font-size: 22px;
  }
  .lowongan-card .row {
    flex-direction: column;
    gap: 20px;
  }
}

@media (max-width: 767px) {
  .lowongan-card {
    padding: 25px 20px;
  }
  .btn-contact {
    width: 100%;
  }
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
</style>

    <!-- End Section -->
@endsection
