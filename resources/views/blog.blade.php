@extends('layouts.layout3')

@section('content')


<!-- Start Berita Area -->
<div class="breadcrumb-area bg_image tmp-section-gap breadcrumb-bg"
     style="background-image: url('{{ asset('assets/images/breadcrumb/lingkungan1.jpeg') }}'); background-size: cover; background-position: center;">
     
    <div class="absolute inset-0 bg-black/50 z-0"></div>
    <div class="container relative z-10">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-center">
                    <h1 class="title split-collab">Berita</h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Berita</li>
                    </ul>
                    <div class="circle-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Berita Area -->

<!-- ================== Search Section ================== -->
<div class="blog-search-area" style="background-color:#ffffff; padding:60px 0 30px; text-align:center;">
  <div class="container">
    <h2 style="font-size:28px; font-weight:700; color:#1a1a1a; margin-bottom:15px;">Cari Berita</h2>
    <p style="color:#6c757d; margin-bottom:30px;">Temukan berita terbaru dan informasi menarik dari kami.</p>

    <form action="{{ route('blog') }}" method="GET" style="max-width:600px; margin:0 auto; position:relative;">
      <input 
        type="text" 
        name="search" 
        value="{{ request('search') }}"
        placeholder="Ketik judul atau kata kunci..." 
        style="width:100%; padding:14px 55px 14px 20px; border-radius:50px; border:1px solid #ccc; font-size:16px; transition:0.3s; outline:none;"
        onfocus="this.style.borderColor='#28a745'" 
        onblur="this.style.borderColor='#ccc'"
      >

      <button 
        type="submit" 
        style="position:absolute; right:8px; top:50%; transform:translateY(-50%); background:#ffffff; color:#28a745; border:none; border-radius:50%; width:42px; height:42px; cursor:pointer; transition:0.3s;"
      >
        <i class="fa-solid fa-magnifying-glass" style="color:#28a745;"></i>
      </button>
    </form>
  </div>
</div>

<!-- ================== Blog List ================== -->
<div class="altest-blog-area tmp-section-gap">
  <div class="container">
    <div class="row g-5">
      @if($berita->count() > 0)
        @foreach($berita as $item)
        <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
          <div class="single-blog">
            <div class="blog-inner">
              <div class="thumbnail">
                <a href="{{ route('blog.details', $item->slug) }}">
                  <img 
                    src="{{ asset('storage/' . $item->cover) }}" 
                    alt="Cover Berita"
                    style="width:100%; height:230px; object-fit:contain; background-color:#f8f9fa; border-radius:10px; padding:8px;"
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
                  <p class="desc">{{ Str::limit(strip_tags($item->konten), 100) }}</p>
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



    {{-- Hanya tampilkan tombol "Kembali ke Blog" jika ini hasil pencarian --}}
    @if(request()->has('search') && request('search') != '')
        <div class="col-12 text-center mt-4">
          <a href="{{ route('blog') }}" class="btn" 
   style="background:#28a745; color:#fff; padding:12px 30px; border-radius:50px; font-weight:800; font-size:14px; text-decoration:none;">
    Kembali ke Berita
</a>

        </div>
    @endif

@else
    <!-- Tidak ada berita -->
    <div class="col-12 text-center" style="padding:50px 0;">
      <i class="fa-solid fa-magnifying-glass" style="font-size:60px; color:#28a745; margin-bottom:20px;"></i>
      <p style="font-size:28px; color:#6c757d;">Maaf, berita dengan kata kunci yang Anda cari tidak ditemukan.</p>
     <a href="{{ route('blog') }}" class="btn" 
   style="background:#28a745; color:#fff; padding:12px 30px; border-radius:50px; font-weight:800; font-size:14px; text-decoration:none;">
    Kembali ke Berita
</a>
    </div>
@endif

    </div>
  </div>
</div>





<style>
.tmp-section-gap {
    padding: 30px 0px !important; /* dikurangi dari 120px */
}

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




