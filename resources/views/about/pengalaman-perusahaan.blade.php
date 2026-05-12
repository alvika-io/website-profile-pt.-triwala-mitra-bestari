@extends('layouts.layout3')

@section('content')
   <!-- Start Konsultan Lingkungan Area -->
<div class="breadcrumb-area bg_image tmp-section-gap breadcrumb-bg"
     style="background-image: url('{{ asset('assets/images/breadcrumb/lingkungan1.jpeg') }}'); background-size: cover; background-position: center;">
     
    <!-- Overlay hitam transparan -->
    <div class="absolute inset-0 bg-black/50 z-0"></div>

    <div class="container relative z-10">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-center">
                    <h1 class="title split-collab"
                        style="font-size: 42px; font-weight: 700; color: #fff; text-shadow: 0 2px 6px rgba(0,0,0,0.3); margin-bottom: 15px;">
                        Pengalaman Perusahaan
                    </h1>
                    <ul class="page-list d-inline-flex align-items-center gap-2"
                        style="padding: 0; margin: 0; list-style: none; color: rgba(255,255,255,0.85); font-size: 15px;">
                        <li class="tmp-breadcrumb-item">
                            <a href="/" style="color: rgba(255,255,255,0.85); text-decoration: none;">Beranda</a>
                        </li>
                        <li class="icon" style="color: rgba(255,255,255,0.6);">
                            <i class="fa-solid fa-angle-right"></i>
                        </li>
                        <li class="tmp-breadcrumb-item active" style="color: #fff; font-weight: 500;">
                            Pengalaman Perusahaan
                        </li>
                    </ul>
                    <div class="circle-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Konsultan Lingkungan Area -->


    <!-- Section 1: Judul Utama -->
<!-- Section Pengalaman Perusahaan -->
<section class="tmp-section-gap">
  <div class="container">
    <div class="row">
      <div class="col-12 text-start mb-4">
        <h5 class="section-subtitle">Pengalaman</h5>
        <h2 class="section-title mb-2">Pengalaman Perusahaan</h2>
      </div>
    </div>

    <div class="row">
      <div class="col-12">

        @php
            $kategoriTahun = \App\Models\Pengalaman::select('kategori_tahun')
                              ->distinct()
                              ->orderBy('kategori_tahun', 'desc')
                              ->get();
        @endphp

        <div class="accordion" id="pengalamanAccordion">
          @foreach ($kategoriTahun as $index => $tahun)
            <div class="accordion-item mb-2">
              <h2 class="accordion-header" id="heading{{ $index }}">
                <button class="accordion-button {{ $index != 0 ? 'collapsed' : '' }}" 
                        type="button" 
                        data-bs-toggle="collapse" 
                        data-bs-target="#collapse{{ $index }}" 
                        aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" 
                        aria-controls="collapse{{ $index }}">
                  {{ $tahun->kategori_tahun }}
                </button>
              </h2>
              <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="heading{{ $index }}" data-bs-parent="#pengalamanAccordion">
                <div class="accordion-body">
                  @php
                      $pengalamanPerTahun = \App\Models\Pengalaman::where('kategori_tahun', $tahun->kategori_tahun)
                                                  ->orderBy('id', 'asc')
                                                  ->get();
                  @endphp

                 <ol class="modern-list">
                  @foreach ($pengalamanPerTahun as $item)
                    <li>
                      {{ $item->deskripsi }}
                    </li>
                  @endforeach
                </ol>


                </div>
              </div>
            </div>
          @endforeach
        </div>

      </div>
      
    </div>
  </div>
</section>

<style>
/* Accordion wrapper agar sejajar dengan section-subtitle */
.accordion {
    padding: 0 20px;  /* samakan dengan .section-subtitle */
}

/* Accordion item spacing */
.accordion-item {
    margin-bottom: 12px; /* beri jarak antar tahun */
    border: none;
  
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

/* Accordion button (header) */
.accordion-button {
    background-color: #f8f9fa; /* abu saat tutup */
    font-weight: 600;
    color: #222;
    padding: 12px 20px;
    position: relative;       
    display: flex;            
    align-items: center;      
    transition: background-color 0.3s, color 0.3s, box-shadow 0.3s;
    justify-content: flex-start; 
   
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

/* Hover */
.accordion-button:hover {
    background-color: #e9ecef;
}

/* Icon +/- kiri tahun */
.accordion-button::before {
    content: "+";
    display: inline-block;
    width: 18px;          /* lebih kecil */
    margin-right: 10px;
    text-align: center;
    font-weight: bold;
    color: #222;
    transition: transform 0.3s, color 0.3s;
    font-size: 24px;      /* kecil */
}

/* Saat terbuka */
.accordion-button:not(.collapsed) {
    background-color: #198754; 
    color: #fff;
}

/* Icon jadi - saat terbuka */
.accordion-button:not(.collapsed)::before {
    content: "-";
    color: #fff;
    transform: rotate(0deg);
}

/* Body accordion */
.accordion-body {
    background-color: #fdfdfd;
    padding: 15px 20px;  
    border-top: 1px solid rgba(0,0,0,0.05);
    border-radius: 0 0 8px 8px;
    font-size: 15px;
    color: #444;
    line-height: 1.6;
}

/* List pengalaman modern */
.modern-list {
    counter-reset: pengalaman-counter;
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.modern-list li {
    position: relative;
    padding-left: 30px;        /* space untuk numbering */
    margin-bottom: 10px;
    font-size: 14px;
    color: #333;
    line-height: 1.5;
    transition: transform 0.2s, color 0.2s;
}

/* Custom numbering */
.modern-list li::before {
    counter-increment: pengalaman-counter;
    content: counter(pengalaman-counter);
    position: absolute;
    left: 0;
    top: 0;
    width: 22px;
    height: 22px;
    background-color: #198754;   /* hijau */
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 12px;
}

/* Hover efek */
.modern-list li:hover {
    color: #198754;
    transform: translateX(2px);
}




/* Hilangkan panah default Bootstrap */
.accordion-button::after {
    display: none !important;
}

</style>


<!-- CSS -->
<style>

/* ================== Section Padding ================== */
.tmp-section-gap {
    padding: 60px 60px; /* lebih lega kiri & kanan */
}

.col-lg-5 img {
    background: transparent !important;
    box-shadow: none !important;
    border: none !important;
}
.col-lg-5 {
    background: transparent !important;
    box-shadow: none !important;
    border: none !important;
}

/* ================== Judul ================== */
.section-subtitle {
    font-size: 16px;
    font-weight: 600;
    color: #28a745; 
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
     padding: 0 20px;        /* beri jarak dari container */
}

.section-title {
    font-size: 28px;
    font-weight: 800;
    color: #222;
    margin-bottom: 25px; /* beri jarak lebih ke teks */
     padding: 0 20px;        /* beri jarak dari container */
}

</style>


<script>
  // Ganti ikon plus/minus sesuai state
  document.querySelectorAll('.accordion-button').forEach(btn => {
    btn.addEventListener('click', function () {
      setTimeout(() => {
        const icon = this.querySelector('i');
        const expanded = this.getAttribute('aria-expanded') === 'true';
        if (expanded) {
          icon.classList.remove('fa-plus');
          icon.classList.add('fa-minus');
        } else {
          icon.classList.remove('fa-minus');
          icon.classList.add('fa-plus');
        }
      }, 100);
    });
  });
</script>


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
