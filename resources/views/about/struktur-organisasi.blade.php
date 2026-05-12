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
                    <h1 class="title split-collab">Struktur Organisasi</h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Struktur Organisasi</li>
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
<section class="tmp-section-gap" style="padding: 60px 0; background-color: #f0f2f5;">
  <div class="container">
    <div class="row justify-content-center">

  <!-- Judul -->
<div class="col-12 text-center mb-5">
  <h2 class="section-title mb-3" style="font-size: 32px; font-weight: 700; color: #1a1a1a;">
    Struktur Organisasi Perusahaan
  </h2>
  <div class="title-underline" style="width: 80px; height: 4px; background-color: #28a745; margin: 0 auto; border-radius: 2px;"></div>
</div>

<!-- Konten -->
<div class="col-lg-10 col-md-12">
  <div class="shadow-lg border-0 rounded-4 p-4 bg-white text-center">
    <img src="/images/struktur2.png" 
         alt="Struktur Organisasi" 
         class="img-fluid rounded-3" 
         style="max-height: 800px; object-fit: contain;">
  </div>
</div>

<!-- Susunan Direksi -->
<div class="col-lg-10 col-md-12 col-sm-12 mx-auto mt-5" style="max-width: 1000px;">
  <h3 class="text-center mb-4" style="font-weight:700; font-size:24px; color:#1a1a1a;">
    Susunan Direksi
  </h3>

  <div class="row g-4 justify-content-center">
    <!-- Direktur Utama -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card shadow-sm border-0 rounded-4 h-100 text-center p-4 hover-up">
        <h5 style="font-size:15px; font-weight:600; color:#0a7b5a; margin-bottom:6px;">Direktur Utama</h5>
        <p style="margin:0; font-size:16px; font-weight:700; color:#111;">Dr. Ir. Irman Firmansyah, S.Hut, M.Si</p>
      </div>
    </div>

    <!-- Direktur Operasional -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card shadow-sm border-0 rounded-4 h-100 text-center p-4 hover-up">
        <h5 style="font-size:15px; font-weight:600; color:#0a7b5a; margin-bottom:6px;">Direktur Operasional</h5>
        <p style="margin:0; font-size:16px; font-weight:700; color:#111;">Dini Hawariy</p>
      </div>
    </div>

    <!-- Direktur Litbang -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card shadow-sm border-0 rounded-4 h-100 text-center p-4 hover-up">
        <h5 style="font-size:15px; font-weight:600; color:#0a7b5a; margin-bottom:6px;">Direktur Litbang</h5>
        <p style="margin:0; font-size:16px; font-weight:700; color:#111;">Dr. Casnan, S.Si, M.Si</p>
      </div>
    </div>

    <!-- Direktur Perizinan -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card shadow-sm border-0 rounded-4 h-100 text-center p-4 hover-up">
        <h5 style="font-size:15px; font-weight:600; color:#0a7b5a; margin-bottom:6px;">Direktur Perizinan</h5>
        <p style="margin:0; font-size:16px; font-weight:700; color:#111;">Ir. Anwar Sanusi</p>
      </div>
    </div>

    <!-- Direktur Administrasi & Finansial -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card shadow-sm border-0 rounded-4 h-100 text-center p-4 hover-up">
        <h5 style="font-size:15px; font-weight:600; color:#0a7b5a; margin-bottom:6px;">Direktur Administrasi & Finansial</h5>
        <p style="margin:0; font-size:16px; font-weight:700; color:#111;">Wida Wirdaniati, SE</p>
      </div>
    </div>

    <!-- Direktur Kontruksi -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card shadow-sm border-0 rounded-4 h-100 text-center p-4 hover-up">
        <h5 style="font-size:15px; font-weight:600; color:#0a7b5a; margin-bottom:6px;">Direktur Kontruksi</h5>
        <p style="margin:0; font-size:16px; font-weight:700; color:#111;">Taufik Hidayat, Amd</p>
      </div>
    </div>

    <!-- Direktur Produk & Bisnis -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card shadow-sm border-0 rounded-4 h-100 text-center p-4 hover-up">
        <h5 style="font-size:15px; font-weight:600; color:#0a7b5a; margin-bottom:6px;">Direktur Produk & Bisnis</h5>
        <p style="margin:0; font-size:16px; font-weight:700; color:#111;">Rini Dwi Kusumawati, SP.</p>
      </div>
    </div>

    <!-- Direktur Pengembangan Kelembagaan -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card shadow-sm border-0 rounded-4 h-100 text-center p-4 hover-up">
        <h5 style="font-size:15px; font-weight:600; color:#0a7b5a; margin-bottom:6px;">Direktur Pengembangan Kelembagaan</h5>
        <p style="margin:0; font-size:16px; font-weight:700; color:#111;">Dr (Cand) Idham Khalik, M.Si</p>
      </div>
    </div>

    <!-- Kepala Div. Lingkungan -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card shadow-sm border-0 rounded-4 h-100 text-center p-4 hover-up">
        <h5 style="font-size:15px; font-weight:600; color:#0a7b5a; margin-bottom:6px;">Kepala Div. Lingkungan</h5>
        <p style="margin:0; font-size:16px; font-weight:700; color:#111;">Endang Mulyadi A.K, S.Hut, M.Si</p>
      </div>
    </div>
  </div>
</div>

<!-- Hover effect tambahan -->
<style>
  .hover-up {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .hover-up:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 24px rgba(0,0,0,0.15);
  }
</style>


<!-- Judul Direksi -->
<div class="col-12 text-center mb-4" style="margin-top: 60px;">
  <h2 class="section-title mb-2" style="font-size: 32px; font-weight: 700; color: #1a1a1a;">Direksi Triwala</h2>
  <div class="title-underline" style="width: 80px; height: 4px; background-color: #28a745; margin: 0 auto; border-radius: 2px;"></div>
</div>

<!-- Konten Tengah -->
<div class="col-lg-8 col-md-10 col-sm-12 mx-auto" style="max-width: 900px;">
  <!-- Subjudul -->
  <h4 class="d-flex align-items-center mb-4" style="font-weight: 600; color:#1a1a1a; font-size: 22px;">
    <span style="width: 14px; height: 14px; background-color: #28a745; border-radius: 50%; display:inline-block; margin-right:12px;"></span>
    Triwala Group
  </h4>
  <!-- Isi -->
  <p style="font-size: 17px; color:#444; line-height: 1.9; margin:0;">
    Triwala Group saat ini telah berada di lokasi Bogor dan Magelang sebagai Kantor Wilayah dan Regional, 
    dengan 16 divisi bidang usaha yang tersebar di Bogor, Jakarta, Magelang, dan Sukabumi.
  </p>
</div>
    </div>
  </div>
</section>


<!-- Kotak Alamat Kantor -->
<div class="row justify-content-center mt-5">
  
  <!-- Kantor Bogor -->
  <div class="col-lg-5 col-md-6 mb-4">
    <div class="address-box shadow rounded-4 p-4 bg-white h-100">
      <h4 class="mb-3" style="font-weight:700; font-size:20px; color:#1a1a1a;">
        <i class="fa-solid fa-building me-2" style="color:#28a745;"></i>
        Kantor Bogor
      </h4>
      <p style="font-size:15px; color:#444; line-height:1.7; margin-bottom:12px;">
        <strong>Kantor Representatif - Bogor :</strong><br>
        IPB University - Baranangsiang,<br>
        Gedung Alumni Lt 1 (R105) - Bogor 16128
      </p>
      <p style="font-size:15px; color:#444; line-height:1.7; margin:0;">
        <strong>Kantor Administrasi - Bogor :</strong><br>
        Komplek IPB 2, Jl. Mercurius C4<br>
        Bubulak, Bogor 16117 - Indonesia
      </p>
    </div>
  </div>

  <!-- Kantor Kuningan -->
  <div class="col-lg-5 col-md-6 mb-4">
    <div class="address-box shadow rounded-4 p-4 bg-white h-100">
      <h4 class="mb-3" style="font-weight:700; font-size:20px; color:#1a1a1a;">
        <i class="fa-solid fa-building me-2" style="color:#28a745;"></i>
        Kantor Kuningan
      </h4>
      <p style="font-size:15px; color:#444; line-height:1.7; margin-bottom:12px;">
        <strong>Kantor Regional - Kuningan :</strong><br>
        Komplek Pesona Ancaran B10<br>
        Ancaran, Kuningan - Jawa Barat
      </p>
      <p style="font-size:15px; color:#444; line-height:1.7; margin-bottom:8px;">
        <strong>Phone :</strong> +62 813 8904 0141
      </p>
      <p style="font-size:15px; color:#444; line-height:1.7; margin:0;">
        <strong>E-Mail :</strong> kuningan@triwala.co.id
      </p>
    </div>
  </div>

</div>

<style>
.address-box {
  transition: all 0.3s ease;
}
.address-box:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 18px rgba(0,0,0,0.12);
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
