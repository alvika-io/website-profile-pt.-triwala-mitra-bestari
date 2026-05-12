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
                    <h1 class="title split-collab">Beasiswa Bagi Anak Petani</h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Beasiswa Bagi Anak Petani</li>
                    </ul>
                    <div class="circle-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Konsultan Lingkungan Area -->
<!-- ================== Section: Beasiswa Bagi Anak Petani ================== -->
<section class="beasiswa-section" style="padding: 80px 0; background-color: #fff;">
  <div class="container text-center">

    <!-- Judul -->
    <h2 style="font-size: 32px; font-weight: 700; color: #1a1a1a; margin-bottom: 10px;">
      Beasiswa Bagi Anak Petani
    </h2>
    <div style="width: 80px; height: 4px; background-color: #28a745; border-radius: 2px; margin: 12px auto 40px;"></div>

    <!-- Konten -->
    <div style="background: #fff; padding: 40px 45px; border-radius: 14px; 
                box-shadow: 0 6px 24px rgba(0,0,0,0.08); max-width: 1100px; margin: 0 auto; text-align: left;">

      <!-- Gambar di kiri + teks -->
      <img src="/images/beasiswa.jpg" alt="Beasiswa" 
           style="width: 280px; float: left; margin: 5px 25px 15px 0; border-radius: 10px; 
                  box-shadow: 0 4px 12px rgba(0,0,0,0.08);">

      <p style="font-size: 16px; color: #444; line-height: 1.9; text-align: justify; margin-bottom: 20px;">
        Berdasarkan hasil seleksi yang telah dilakukan secara selektif dengan mempertimbangkan berbagai kriteria yang telah ditentukan 
        (kelengkapan administrasi, pekerjaan orang tua KTP/KK, nilai siswa, dan beberapa kriteria lainnya) serta penilaian pada setiap 
        tahapan dilakukan oleh tim penyeleksi yang berbeda. Maka terpilih nama siswa/siswi berprestasi 5 (lima) besar yang meraih 
        beasiswa Triwala Scholar, adalah sebagai berikut :
      </p>

      <!-- Daftar -->
      <ul style="padding-left: 0; list-style: none; font-size: 16px; line-height: 1.8; color: #444; margin-bottom: 25px;">
        <li style="display: flex; align-items: flex-start; margin-bottom: 12px;">
          <span style="min-width: 32px; height: 32px; border-radius: 50%; background: #28a745; color: #fff; 
                       display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px; margin-right: 12px;">1</span>
          Anis Rahmawati Nugroho (SD Muhammadiyah Tegallayang II-Bantul DIY). <strong>Nilai Rata-rata 80,13</strong>.
        </li>
        <li style="display: flex; align-items: flex-start; margin-bottom: 12px;">
          <span style="min-width: 32px; height: 32px; border-radius: 50%; background: #28a745; color: #fff; 
                       display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px; margin-right: 12px;">2</span>
          Yunus D.J. Arif (SMPN 5 Satap Tolangohula-Kab. Gorontalo). <strong>Nilai Rata-rata 82,54</strong>.
        </li>
        <li style="display: flex; align-items: flex-start; margin-bottom: 12px;">
          <span style="min-width: 32px; height: 32px; border-radius: 50%; background: #28a745; color: #fff; 
                       display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px; margin-right: 12px;">3</span>
          Ibrahim (SMAN 1 Sekincau-Kabupaten Lampung Barat). <strong>Nilai Rata-rata 85,42</strong>.
        </li>
      </ul>

      <!-- Benefit -->
      <div style="background: #eaf9f0; border-left: 4px solid #28a745; padding: 18px 20px; border-radius: 8px; margin-bottom: 20px;">
        <p style="font-size: 16px; margin: 0; color: #444;">
          Peraih beasiswa mendapatkan <strong>Biaya Pendidikan</strong>, <strong>Biaya SPP</strong>, dan <strong>Perlengkapan sekolah</strong> selama studi.
        </p>
      </div>

      <!-- Info kunjungan -->
      <p style="font-size: 16px; color: #555; line-height: 1.8; text-align: justify; margin-bottom: 20px;">
        Kunjungan akan dilakukan oleh Tim CSR Triwala, yang akan mendatangi secara langsung ke sekolah bersangkutan dan melakukan verifikasi lapang 
        terkait pekerjaan orang tua sebagai petani, verifikasi di sekolah, dan lainnya. <br>
        <strong>Waktu kunjungan:</strong> 23 Januari – 4 Februari 2017.
      </p>

      <!-- Warning -->
      <div style="background: #fff0f0; border-left: 4px solid #dc3545; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px;">
        <p style="font-size: 15px; color: #b02a37; margin: 0; line-height: 1.6;">
          ⚠️ <strong>Hati-hati terhadap penipuan!</strong> Peraih beasiswa akan dihubungi langsung oleh tim CSR Triwala dengan nomor resmi 
          <strong>0811 19 19 711</strong>. Jika ada nomor lain, harap diabaikan. Kami tidak bertanggung jawab atas hal tersebut.
        </p>
      </div>

      <!-- Pengumuman -->
      <p style="font-size: 16px; color: #444; margin-bottom: 20px;">
        Peraih beasiswa akan dihubungi secara langsung pada <strong>Hari Selasa, 27 Desember 2016</strong>. <br>
        <em>Keputusan panitia Triwala Scholar tidak dapat diganggu gugat.</em>
      </p>

      <p style="font-size: 16px; color: #444; margin-bottom: 6px;">Terima kasih atas semua pihak yang telah partisipasi dalam program Triwala Scholar.</p>
      <p style="font-size: 16px; color: #444; margin-bottom: 0;"><strong>Best Regards</strong></p>
      <p style="font-size: 15px; color: #777; font-style: italic; margin-bottom: 0;">Charity of Triwala</p>
      <p style="font-size: 15px; color: #28a745; font-style: italic; margin: 5px 0 0;">“Tumbuh untuk Peduli Bersama” – Triwala</p>
    </div>
  </div>

  <!-- Subjudul Download -->
  <div style="text-align: left; margin: 60px auto 15px; max-width: 1100px;">
    <h4 style="font-size: 20px; font-weight: 700; color: #1a1a1a; margin-bottom: 8px;">
      Formulir Pendaftaran Beasiswa
    </h4>
    <div style="width: 60px; height: 3px; background-color: #28a745; border-radius: 2px; margin-bottom: 15px;"></div>
  </div>

  <!-- Tombol Download -->
  <div style="text-align: left; max-width: 1100px; margin: 0 auto;">
    <a href="{{ asset('files/Beasiswa.doc') }}" download 
       style="display: inline-flex; align-items: center; gap: 8px; background: #28a745; color: #fff; padding: 12px 22px; 
              border-radius: 8px; font-size: 15px; font-weight: 600; text-decoration: none; 
              box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: all 0.3s ease;">
      <i class="fa fa-download"></i> Download Formulir Pendaftaran
    </a>
  </div>
</section>

<style>
.beasiswa-section a:hover {
  background: #e6fff0 !important;
  color: #1c873f !important;
  box-shadow: 0 6px 15px rgba(0,0,0,0.12);
  transform: translateY(-2px);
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
