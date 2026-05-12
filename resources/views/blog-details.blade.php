
<style>
    .single-blog-recent-post-sidebar a.thumbnail {
        display: flex;
        align-items: center;
        gap: 10px; /* jarak antara gambar & teks */
        margin-bottom: 20px; /* jarak antar posting */
    }
    
    .single-blog-recent-post-sidebar a.thumbnail img {
        display: block;
        border-radius: 6px; /* opsional, biar sudut agak tumpul */
    }
    </style>

<style>
    .single-blog-recent-post-sidebar img {
        filter: brightness(0.65); /* 1 = normal, semakin kecil semakin gelap */
        transition: filter 0.3s ease;
    }
    
    .single-blog-recent-post-sidebar img:hover {
        filter: brightness(1); /* kembali normal saat hover */
    }
    </style>

    <style>
    /* ===============================
       Perkecil tanggal & judul recent post
    =============================== */
    .single-blog-recent-post-sidebar .post-time {
  font-size: 12px; /* kecil dan halus */
  color: #ffffffff;
  display: flex;
  align-items: center;
  margin-bottom: 4px;
}

.single-blog-recent-post-sidebar .post-time i {
  margin-right: 5px;
  font-size: 12px;
  color: #aaa;
}


    .single-blog-recent-post-sidebar .title {
        font-size: 14px; /* ✅ judul lebih kecil */
        line-height: 1.4;
        font-weight: 600;
        color: #333;
        margin: 0;
    }

    .single-blog-recent-post-sidebar .title:hover {
        color: #007bff;
    }
</style>

    
    
        
    <style>
/* Section Padding */
.tmp-section-gap {
    padding: 60px 60px !important;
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

@extends('layouts.layout3')


@section('content')

<div class="breadcrumb-area bg_image tmp-section-gap breadcrumb-bg"
     style="background-image: url('{{ asset('storage/' . $berita->cover) }}'); background-size: cover; background-position: center; position: relative;">

    <!-- 🔹 Overlay hitam transparan -->
    <div style="position: absolute; inset: 0; background-color: rgba(0, 0, 0, 0.55); z-index: 1;"></div>

    <!-- 🔹 Konten di atas overlay -->
    <div class="container relative" style="position: relative; z-index: 2;">
        <!-- isi kontenmu di sini -->


        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-center">
                    <h1 class="title split-collab">Detail-Berita</h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Detail-Berita</li>
                    </ul>
                    <div class="circle-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- tmp service section -->
<div class="tmp-service-section tmp-section-gap">
<div class="container">
<div class="row">
    <div class="col-lg-8">
        
        <div class="blog-details-left-area border-bottom">
            {{-- Gambar utama --}}
            <div class="thumbnail-top">
                <img src="{{ asset('storage/' . $berita->cover) }}" alt="{{ $berita->judul }}"
                    class="rounded-xl shadow-lg mb-6 w-full object-cover max-h-[450px]">
            </div>
        
            <div class="blog-details-discription">
                {{-- Penulis & kategori --}}
                <div class="category-area">
                    {{ $berita->penulis }}
                </div>
        
                {{-- Tanggal singkat dengan ikon kalender --}}
                <div class="text-gray-600 text-lg font-medium mb-4 flex items-center gap-2">
                    <i class="fa-regular fa-calendar text-primary"></i>
                    {{ \Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d M Y') }}
                </div>
        
                {{-- Judul berita --}}
                <h3 class="title split-collab mb-6">{{ $berita->judul }}</h3>
        
                {{-- Pecah konten jadi paragraf --}}
                @foreach (preg_split("/\r\n|\n|\r/", $berita->konten) as $paragraf)
                    @if (trim($paragraf) !== '')
                        <p class="disc mb-4 leading-relaxed">{!! $paragraf !!}</p>
                    @endif
                @endforeach
        
                {{-- Gambar tambahan jika ada --}}
                {{-- Gambar tambahan --}}
    @php
        $gambarTambahan = json_decode($berita->gambar_tambahan, true) ?? [];
    @endphp
    @foreach ($gambarTambahan as $img)
        <div class="col-lg-6">
            <div class="thumbnail-50">
                <img src="{{ asset('storage/' . $img) }}" alt="Foto Tambahan"
                    class="rounded-lg shadow-md w-full object-cover">
            </div>
        </div>
    @endforeach
            </div>
        </div>
                
        
        <div class="blog-details-bottom-area mt--40">
            <div class="tag-socila-area-blgo-details">
                <div class="left-tag">
                   
                     <div class="tag-wrapper">
                @foreach($berita->tags_array as $tag)
                    <div class="signle-wrapper">{{ trim($tag) }}</div>
                @endforeach
            </div>
                </div>
               
            </div>

          

        </div>
    </div>
    <div class="col-lg-4 pl--50 pl_md--10 pl_sm--10 mt_md--50 mt_sm--50">
        <div class="side-bar-details-page">
            <!-- single bar -->
            
            <!-- single bar end -->
            <!-- single bar -->
            <div class="signle-side-bar category-area">
                <div class="header">
                    <h3 class="title">Daftar Kategori</h3>
                </div>
                <div class="body">
                    @foreach($categories as $kategori)
                    <a href="{{ route('berita.kategori', urlencode($kategori->nama)) }}" class="single-category">
                        <p>{{ $kategori->nama }}</p>
                        <i class="fa-light fa-arrow-right"></i>
                    </a>
                @endforeach
                
                </div>
            </div>

            
            
            <!-- single bar end -->
            <div class="signle-side-bar recent-post">
                <div class="header">
                    <h3 class="title">Berita Terbaru</h3>
                </div>
                <div class="body mt--50">
                    <!-- single blog-post sidevar -->
                    <div class="single-blog-recent-post-sidebar">
                        @foreach ($recentPosts->take(3)  as $recent)
                        <a href="{{ route('blog-details', $recent->slug) }}" class="thumbnail">
                            <img src="{{ asset('storage/' . $recent->cover) }}" alt="blog-Post">
                            <div class="inner">
                                 <div class="post-time">
            <i class="fa-regular fa-clock"></i>
            {{ \Carbon\Carbon::parse($recent->tanggal)->translatedFormat('d M Y') }}
        </div>
                                <h6 class="title">
                                    {{ $recent->judul }}

                                </h6>
                            </div>
                        </a>
                        @endforeach
                    </div>
            </div>
            </div>
            <!-- single bar end -->
       <div class="signle-side-bar tags">
    <div class="header">
        <h3 class="title">Tag Populer</h3>
    </div>
    <div class="body mt--50">
        <div class="tags-wrapper-side-bar">
            @foreach($tags as $tag)
                <div class="signle-tag-side-bar">
                    <button>{{ $tag }}</button>
                </div>
            @endforeach
        </div>
    </div>
</div>

            <!-- single bar -->
          
            <!-- single bar end -->
        </div>
    </div>
</div>
</div>
</div>
<!-- tmp service section end -->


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


