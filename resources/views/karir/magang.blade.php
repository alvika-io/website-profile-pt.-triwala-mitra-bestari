@extends('layouts.layout3')

@section('content')


   <!-- Start Magang Area -->
<div class="breadcrumb-area bg_image tmp-section-gap breadcrumb-bg"
     style="background-image: url('{{ asset('assets/images/breadcrumb/lingkungan1.jpeg') }}'); background-size: cover; background-position: center;">
     
    <div class="absolute inset-0 bg-black/50 z-0"></div>
    <div class="container relative z-10">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-center">
                    <h1 class="title split-collab">Magang</h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Magang</li>
                    </ul>
                    <div class="circle-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Magang Area -->

   
<!-- ================== Section: Program Magang (Full White Theme) ================== -->
<section class="tmp-section-gap" style="padding: 70px 0; background-color: #fff;">
  <div class="container">
    <!-- Judul -->
    <div class="text-center mb-5">
      <h2 class="section-title" style="font-size: 32px; font-weight: 700; color: #1a1a1a;">
        Program Magang
      </h2>
      <div class="title-underline" style="width: 80px; height: 4px; background-color: #28a745; margin: 0 auto; border-radius: 2px;"></div>
      <p style="margin-top:15px; color:#555; font-size:16px;">
        Program pengembangan kompetensi mahasiswa dan siswa bersama Triwala Group.
      </p>
    </div>

    <!-- Timeline Container -->
    <div class="timeline-container">
      <!-- Step 1 -->
      <div class="timeline-item left">
        <div class="timeline-content">
          <div class="title-with-icon">
            <span class="icon">💼</span>
            <h4>Bidang Magang</h4>
          </div>
          <p>Magang untuk bidang <strong>Ilmu Lingkungan</strong>, <strong>IT (Programmer)</strong>, <strong>Komunikasi</strong>, dan <strong>Bahasa Inggris</strong>.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="timeline-item right">
        <div class="timeline-content">
          <div class="title-with-icon">
            <div class="icon">🧩</div>
            <h4>Kualifikasi Peserta</h4>
          </div>
          <ul class="list-green">
            <li>Terdaftar sebagai mahasiswa/siswa aktif.</li>
            <li>Dikhususkan bagi peserta dari program magang kampus/sekolah.</li>
            <li>Terbuka juga bagi mahasiswa/siswa yang ingin mengisi liburan semester.</li>
          </ul>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="timeline-item left">
        <div class="timeline-content">
          <div class="title-with-icon">
            <div class="icon">📄</div>
            <h4>Persyaratan Magang</h4>
          </div>
          <ul class="list-green">
            <li>Surat permohonan pengajuan/pengantar dari kampus/sekolah.</li>
            <li>Surat permohonan magang personal (bagi yang ingin magang mandiri).</li>
            <li>Melampirkan <strong>CV + Foto</strong> dan <strong>KTP</strong>.</li>
          </ul>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="timeline-item right">
        <div class="timeline-content">
          <div class="title-with-icon">
            <div class="icon">📅</div>
            <h4>Batas Waktu Pengajuan</h4>
          </div>
          <p style="margin-bottom:5px;">Permohonan paling lambat masuk pada:</p>
          <ul class="list-green" style="margin-top:5px;">
            <li><strong>10 Maret</strong> (Periode magang <strong>April–Juni</strong>)</li>
            <li><strong>10 September</strong> (Periode magang <strong>Oktober–Desember</strong>)</li>
          </ul>
        </div>
      </div>

      <!-- Step 5 -->
      <div class="timeline-item left">
        <div class="timeline-content">
          <div class="title-with-icon">
            <div class="icon">📬</div>
            <h4>Pengiriman Berkas</h4>
          </div>
          <p style="margin-bottom:5px;">Kelengkapan berkas dapat dikirimkan ke alamat email:</p>
          <a href="mailto:admin@triwala.co.id" style="color:#28a745; font-weight:600;">admin@triwala.co.id</a>
        </div>
      </div>
    </div>

    <!-- Bagian Akhir -->
    <div class="timeline-final-wrapper mt-5">
      <div class="timeline-final text-center">
        <div class="icon">🏫</div>
        <h4 style="font-weight: 700; color: #1a1a1a; margin-bottom: 15px;">
          Beberapa Sekolah/Universitas yang Pernah Magang
        </h4>
        <p style="color:#555; font-size:15px; margin-bottom:30px;">
          Kami telah menerima peserta magang dari berbagai universitas dan sekolah ternama di Indonesia.
        </p>

        <!-- Logo Grid -->
        <div class="logo-grid">
          <img src="{{ asset('assets/images/magang/ipb.png') }}" alt="ipb">
          <img src="{{ asset('assets/images/magang/bsi.png') }}" alt="bsi">
          <img src="{{ asset('assets/images/magang/undip.png') }}" alt="undip">
          <img src="{{ asset('assets/images/magang/skanik.png') }}" alt="skanik">
          <img src="{{ asset('assets/images/magang/skajep.png') }}" alt="skajep">
          <img src="{{ asset('assets/images/magang/as.png') }}" alt="as">
          <img src="{{ asset('assets/images/magang/pesat.png') }}" alt="pesat">
          <img src="{{ asset('assets/images/magang/amaliah.png') }}" alt="amaliah">
        </div>
      </div>
    </div>
  </div>
</section>

<style>
/* Garis Tengah Timeline */
.timeline-container {
  position: relative;
  max-width: 900px;
  margin: 0 auto;
  padding-bottom: 60px;
}
.timeline-container::after {
  content: '';
  position: absolute;
  width: 3px;
  background-color: #28a745;
  top: 0;
  bottom: 0;
  left: 50%;
  margin-left: -1.5px;
}

/* Item Timeline */
.timeline-item {
  position: relative;
  width: 50%;
  padding: 15px 40px;
}
.timeline-item.left { left: 0; }
.timeline-item.right { left: 50%; }

/* Konten Kotak */
.timeline-content {
  background: #fff;
  border: 1px solid #e4e4e4;
  border-radius: 12px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.05);
  padding: 22px 25px;
  transition: all 0.3s ease;
}
.timeline-content:hover {
  transform: translateY(-5px);
}

/* Heading + Icon */
.title-with-icon {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 12px;
}
.title-with-icon .icon {
  font-size: 26px;
  color: #28a745;
}
.title-with-icon h4 {
  font-weight: 700;
  margin: 0;
  color: #1a1a1a;
}

/* Titik Tengah */
.timeline-item::after {
  content: '';
  position: absolute;
  width: 14px;
  height: 14px;
  background-color: #28a745;
  border: 3px solid #fff;
  top: 25px;
  border-radius: 50%;
  z-index: 1;
}
.timeline-item.right::after { left: -7px; }
.timeline-item.left::after { right: -7px; }

/* List Hijau */
.list-green {
  list-style: none;
  padding-left: 0;
}
.list-green li {
  position: relative;
  padding-left: 25px;
  margin-bottom: 8px;
  color: #555;
  font-size: 15px;
}
.list-green li::before {
  content: "✔";
  position: absolute;
  left: 0;
  color: #28a745;
  font-weight: bold;
}

/* Bagian Akhir (Putih Penuh) */
.timeline-final-wrapper {
  max-width: 1000px;
  margin: 0 auto;
}
.timeline-final {
  background: #fff;
  border: 1px solid #e4e4e4;
  padding: 50px 20px;
  border-radius: 14px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.05);
}
.timeline-final .icon {
  font-size: 40px;
  color: #28a745;
  margin-bottom: 10px;
}

/* Logo Grid */
.logo-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  gap: 25px;
  align-items: center;
  justify-items: center;
}
.logo-grid img {
  max-width: 100px;
  width: 100%;
  object-fit: contain;
  filter: grayscale(30%);
  transition: all 0.3s ease;
}
.logo-grid img:hover {
  transform: scale(1.05);
  filter: grayscale(0%);
}

/* Responsif */
@media (max-width: 768px) {
  .timeline-container::after { left: 8px; }
  .timeline-item { width: 100%; left: 0; padding-left: 30px; padding-right: 0; margin-bottom: 30px; }
  .timeline-item::after { left: 0; }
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
