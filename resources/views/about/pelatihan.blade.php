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
                    <h1 class="title split-collab">Pelatihan</h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Pelatihan</li>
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
<section class="tmp-section-gap">
    <div class="container">
        <div class="row align-items-center">

            <!-- Judul -->
            <div class="col-12 text-center mb-4">
                <h2 class="section-title mb-2">Pelatihan</h2>
                <div class="title-underline"></div>
            </div>

            <!-- Grid Pamflet -->
            @foreach ($pamflets as $pamflet)
                @if (\Carbon\Carbon::parse($pamflet->tanggal_berakhir)->isFuture())
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                        <div class="pamflet-card" data-bs-toggle="modal" data-bs-target="#pamfletModal{{ $pamflet->id }}">
                            <img src="{{ asset('storage/' . $pamflet->gambar) }}" alt="{{ $pamflet->judul }}">
                            <div class="pamflet-overlay">
                                <h5>{{ $pamflet->judul }}</h5>
                                <p>{{ \Carbon\Carbon::parse($pamflet->tanggal_mulai)->translatedFormat('d M Y') }} - 
                                   {{ \Carbon\Carbon::parse($pamflet->tanggal_berakhir)->translatedFormat('d M Y') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Popup -->
                    <div class="modal fade" id="pamfletModal{{ $pamflet->id }}" tabindex="-1" aria-labelledby="pamfletModalLabel{{ $pamflet->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-centered">
                            <div class="modal-content pamflet-modal">
                                <button type="button" class="btn-close ms-auto me-3 mt-3" data-bs-dismiss="modal" aria-label="Close"></button>
                                
                                <div class="modal-body">
                                    <div class="row g-4 align-items-center">
                                        <!-- Gambar di kiri -->
                                        <div class="col-md-6 text-center">
                                            <div class="pamflet-img-wrapper">
                                                <img src="{{ asset('storage/' . $pamflet->gambar) }}" 
                                                     alt="{{ $pamflet->judul }}" 
                                                     class="pamflet-img">
                                            </div>
                                        </div>

                                        <!-- Konten di kanan -->
                                        <div class="col-md-6 pamflet-content">
                                            <h2 class="pamflet-title">{{ $pamflet->judul }}</h2>
                                            
                                            <p class="pamflet-desc">{{ $pamflet->deskripsi }}</p>

                                            <div class="pamflet-date">
                                                <i class="far fa-calendar-alt me-2"></i>
                                                {{ \Carbon\Carbon::parse($pamflet->tanggal_mulai)->translatedFormat('d F Y') }}
                                                &nbsp;—&nbsp;
                                                {{ \Carbon\Carbon::parse($pamflet->tanggal_berakhir)->translatedFormat('d F Y') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach

            <!-- Pagination -->
            <div class="col-12 d-flex justify-content-center mt-4">
                {{ $pamflets->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</section>
<style>
    .pagination {
        justify-content: center;
        margin-top: 30px;
    }
    .pamflet-card img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 8px;
    }
    .pamflet-modal .pamflet-img {
        width: 100%;
        max-height: 500px;
        object-fit: contain;
        border-radius: 10px;
    }
</style>


<style>
    /* ===== PAMFLET MODAL STYLE ===== */
.pamflet-modal {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    background-color: #fff;
    box-shadow: 0 8px 40px rgba(0, 0, 0, 0.2);
}

/* Bungkus gambar agar selalu proporsional */
.pamflet-img-wrapper {
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden; /* cegah meluber */
    background: #f9f9f9; /* fallback background */
    border-radius: 12px;
}

/* Gambar tampil penuh tanpa kepotong */
.pamflet-img {
    width: 100%;
    height: auto;
    max-height: 600px; /* biar tinggi ideal */
    object-fit: contain !important; /* ⬅️ ini kuncinya biar gak kepotong */
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
}


/* Posisi konten sejajar atas dengan gambar */
.pamflet-content {
    align-self: flex-start;
    padding-left: 50px; /* jarak dari gambar */
}

/* Judul lebih besar dan tegas */
.pamflet-title {
    font-size: 3rem; /* lebih besar */
    font-weight: 700;
    margin-bottom: 20px;
    color: #222;
    line-height: 1.3;
}

/* Deskripsi elegan dan nyaman dibaca */
.pamflet-desc {
    font-size: 2rem;
    line-height: 1.8;
    color: #555;
    margin-bottom: 25px;
}

/* Tanggal dengan ikon */
.pamflet-date {
    font-size: 1.5rem;
    color: #28a745; /* hijau biar senada sama tema hover kamu */
    font-weight: 500;
}

/* Responsif untuk layar kecil */
@media (max-width: 768px) {
    .pamflet-content {
        padding-left: 0;
        margin-top: 30px;
        text-align: center;
    }

    .pamflet-title {
        font-size: 1.6rem;
    }

    .pamflet-desc {
        font-size: 1rem;
    }
}


  .pamflet-card {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    cursor: pointer;
    background-color: #f8f9fa;
    height: 380px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.pamflet-card img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: transform 0.4s ease;
}

/* Hover efek zoom gambar */
.pamflet-card:hover img {
    transform: scale(1.05);
}

/* Overlay hijau transparan */
.pamflet-overlay {
    position: absolute;
    inset: 0;
    background: rgba(40, 167, 69, 0.8); /* hijau lembut transparan */
    color: #fff;
    opacity: 0;
    transition: opacity 0.4s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 20px;
}

/* Muncul saat hover */
.pamflet-card:hover .pamflet-overlay {
    opacity: 1;
}

/* Judul */
.pamflet-overlay h5 {
    font-size: 1.25rem; /* diperbesar */
    font-weight: 700;
    color: #fff;
    margin-bottom: 8px;
}

/* Tanggal */
.pamflet-overlay p {
    font-size: 1rem; /* sedikit lebih besar */
    color: #fff;
    margin: 0;
    opacity: 0.95;
}


</style>
<!-- End Section 1 -->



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
    /* Section Padding */
.tmp-section-gap {
    padding: 60px 60px !important;
}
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
