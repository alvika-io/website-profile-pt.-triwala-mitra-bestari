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
                    <h1 class="title split-collab">Albums</h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Albums</li>
                    </ul>
                    <div class="circle-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Konsultan Lingkungan Area -->


    <!-- Section 1: Judul Utama -->

<section class="tmp-section-gap" style="padding: 60px 0; background-color: #ffffffff;">
  <div class="container">
    <div class="row justify-content-center">

      <!-- Judul -->
      <div class="col-12 text-center mb-4">
        <h2 class="section-title mb-2" style="font-size: 32px; font-weight: 700; color: #1a1a1a;">Foto & Video</h2>
        <div class="title-underline" style="width: 80px; height: 4px; background-color: #28a745; margin: 0 auto; border-radius: 2px;"></div>
      </div>

    <!-- Foto -->
@if($fotos->count())
<div class="title-modern">
  <h4><i class="fas fa-image me-2"></i> Foto</h4>
</div>

<div class="foto-grid">
  @foreach($fotos as $foto)
    <div class="media-card">
      <a href="javascript:void(0);" 
         class="preview-trigger" 
         data-img="{{ asset('storage/'.$foto->path_foto) }}" 
         data-judul="{{ $foto->judul }}" 
         data-deskripsi="{{ $foto->deskripsi }}">
        <img src="{{ asset('storage/'.$foto->path_foto) }}" 
             alt="Foto Album {{ $album->nama }}">
      </a>
    </div>
  @endforeach
</div>

<!-- Modal Preview -->
<div id="previewModal" class="preview-modal">
  <div class="preview-content">
    <span class="close-btn">&times;</span>
    <img id="previewImage" src="" alt="">
    <h4 id="previewJudul"></h4>
    <p id="previewDeskripsi"></p>
  </div>
</div>

@endif

<!-- Video -->
@if($videos->count())
<div class="title-modern">
    <h4><i class="fas fa-video me-2"></i> Video</h4>
  </div>
  <div class="video-grid">
    @foreach($videos as $video)
      <div class="media-card video-wrapper">
        <iframe src="{{ $video->embed_url }}" 
                title="Video Album {{ $album->nama }}" 
                allowfullscreen></iframe>
      </div>
    @endforeach
  </div>
@endif

<!-- Kalau kosong -->
@if(!$fotos->count() && !$videos->count())
  <div class="empty-alert">
    <i class="fas fa-folder-open"></i>
    <p>Belum ada foto atau video pada album ini.</p>
  </div>
@endif

<!-- Tombol Kembali -->
<div class="back-wrapper">
  <a href="{{ route('about.foto') }}" class="btn-back">
    <i class="fas fa-arrow-left"></i> Kembali ke Album
  </a>
</div>


<style>
    .media-card img {
  mix-blend-mode: multiply; /* atau darken */
  background: transparent;
}

    .preview-modal {
  display: none;
  position: fixed;
  z-index: 9999;
  inset: 0;
  background: rgba(0,0,0,0.7);
  backdrop-filter: blur(3px);
  justify-content: center;
  align-items: center;
}

.preview-content {
  background: #fff;
  padding: 20px;
  border-radius: 12px;
  max-width: 700px;
  width: 90%;
  text-align: center;
  animation: fadeIn 0.3s ease;
}

.preview-content img {
  max-width: 100%;
  max-height: 400px;
  border-radius: 10px;
  margin-bottom: 15px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);

  /* trik hapus/nyamain background putih */
  mix-blend-mode: multiply; /* coba juga 'darken' kalau kurang pas */
  background: transparent;
}


.close-btn {
  position: absolute;
  top: 20px;
  right: 30px;
  font-size: 28px;
  color: #fff;
  cursor: pointer;
}

@keyframes fadeIn {
  from {opacity: 0; transform: scale(0.95);}
  to {opacity: 1; transform: scale(1);}
}

/* Title Modern Slim */
.title-modern {
  text-align: center;
  margin: 30px 0 25px;
}

.title-modern h4 {
  font-size: 20px;
  font-weight: 700;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 16px;
  color: #28a745;
  background: #f8f9fa;
  border: 2px solid #28a745;
  border-radius: 8px;
  position: relative;
  letter-spacing: 0.3px;
  transition: all 0.3s ease;
}

.title-modern h4:hover {
  background: #28a745;
  color: #fff;
}

.title-modern h4 i {
  font-size: 16px;
  color: inherit;
}





/* Foto Grid (4 kolom) */
.foto-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
   padding: 0 40px; /* biar ga mepet ke kiri/kanan */
}
.foto-grid img {
  width: 100%;
  height: 220px;
  object-fit: contain; /* gambar utuh tidak kepotong */
background: #e9ecef; /* lebih jelas beda dengan putih */
  border-radius: 12px;
  padding: 10px;
}

/* Video Grid (3 kolom) */
.video-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
   padding: 0 40px; /* biar ga mepet ke kiri/kanan */
}
.video-wrapper {
  aspect-ratio: 16 / 9;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 6px 16px rgba(0,0,0,0.08);
}
.video-wrapper iframe {
  width: 100%;
  height: 100%;
  border: none;
}

/* Kartu media (efek hover) */
.media-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  overflow: hidden;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.media-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 24px rgba(0,0,0,0.15);
}

/* Empty state */
.empty-alert {
  background: #f8f9fa;
  border: 2px dashed #ced4da;
  padding: 40px 20px;
  border-radius: 12px;
  text-align: center;
  color: #6c757d;
  font-size: 16px;
  margin: 40px 0;
}
.empty-alert i {
  font-size: 36px;
  color: #adb5bd;
  margin-bottom: 12px;
  display: block;
}

/* Tombol kembali */
.back-wrapper {
  text-align: center;
  margin-top: 40px;
}
.btn-back {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 28px;
  background: #28a745;
  color: #fff;
  border-radius: 8px;
  font-weight: 600;
  transition: background 0.3s ease, transform 0.2s ease;
  text-decoration: none;
}
.btn-back:hover {
  background: #218838;
  transform: translateY(-3px);
}

/* Responsive */
@media (max-width: 992px) {
  .foto-grid { grid-template-columns: repeat(3, 1fr); }
  .video-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 600px) {
  .foto-grid { grid-template-columns: repeat(2, 1fr); }
  .video-grid { grid-template-columns: 1fr; }
}

</style>

    </div>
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

<script>
    document.addEventListener("DOMContentLoaded", () => {
  const modal = document.getElementById("previewModal");
  const previewImg = document.getElementById("previewImage");
  const previewJudul = document.getElementById("previewJudul");
  const previewDeskripsi = document.getElementById("previewDeskripsi");
  const closeBtn = document.querySelector(".close-btn");

  document.querySelectorAll(".preview-trigger").forEach(item => {
    item.addEventListener("click", () => {
      previewImg.src = item.dataset.img;
      previewJudul.textContent = item.dataset.judul || "Tanpa Judul";
      previewDeskripsi.textContent = item.dataset.deskripsi || "Tidak ada deskripsi.";
      modal.style.display = "flex";
    });
  });

  closeBtn.addEventListener("click", () => modal.style.display = "none");
  modal.addEventListener("click", e => {
    if (e.target === modal) modal.style.display = "none";
  });
});
</script>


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
