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
                    <h1 class="title split-collab">Galeri Video</h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Galeri Video</li>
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

            <!-- Judul di atas -->
            <div class="col-12 text-center mb-4">
                <h2 class="section-title mb-2">Layanan Konsultan Lingkungan</h2>
                <div class="title-underline"></div>
            </div>

          <!-- Kolom kiri: Gambar -->
<div class="col-lg-4 col-md-12 mb-4 mb-lg-0 text-center">
    <div class="p-2 bg-dark rounded shadow-sm d-inline-block" 
         style="border: 2px solid orange; overflow: hidden; max-width: 320px;">
        <img src="{{ asset('assets/images/about/konsultan.jpg') }}"
             alt="Konsultan Lingkungan" 
             class="img-fluid rounded shadow"
             style="transition: transform 0.4s ease;">
    </div>
</div>

<!-- Tambahkan CSS -->
<style>
    .col-lg-4 img:hover {
        transform: scale(1.08);
    }
</style>

            <!-- Kolom tengah: Deskripsi -->
          <!-- Kolom tengah: Deskripsi -->
<div class="col-lg-4 col-md-12 mb-4 mb-lg-0">
    <p class="service-desc">
        TRIWALA CONSULTANT dengan lingkup pelayanan jasa konsultan di bidang lingkungan dan kehutanan,
        perencanaan umum termasuk perencanaan wilayah kota, bisnis dan manajemen, pemetaan atau GIS, 
        pertambangan dan energi, pertanian umum, perikanan dan pesisir, transportasi, mitigasi bencana,
        kajian sosial budaya dan corporate social responsibility, keselamatan dan kesehatan kerja (K3), 
        sistem manajemen/ISO, jasa sampling dan laboratorium, jasa pengurusan perizinan pembangunan.
    </p>
</div>

<!-- Kolom kanan: Download & Hubungi -->
<div class="col-lg-4 col-md-12">
    <!-- Tombol Download Company Profile -->
  <div class="p-4 bg-dark rounded shadow-sm text-center mx-auto mb-4" 
     style="max-width: 280px; border: 1px solid orange;">
    <a href="{{ asset('files/company-profile.pdf') }}" 
       target="_blank"
       class="btn w-100 fw-bold d-flex align-items-center justify-content-center"
       style="color: white;">
        <i class="fa-solid fa-file-pdf me-2" style="color: orange; font-size: 20px;"></i> 
        <span style="font-size: 16px;">Company Profile</span>
    </a>
</div>


    <!-- Box Hubungi Kami -->
    <div class="p-4 bg-dark rounded shadow-sm text-center mx-auto" 
         style="max-width: 280px; border: 1px solid orange;">
        <h5 class="fw-bold mb-2 text-white">Butuh Bantuan?</h5>
        <p class="text-light small mb-3">Hubungi kami untuk solusi yang Anda butuhkan!</p>
        <a href="/kontak" class="btn btn-outline-light w-100 fw-bold" 
           style="border-color: orange; color: orange;">
            <i class="fa-solid fa-phone me-2"></i> Hubungi Kami
        </a>
    </div>
</div>



        </div>
    </div>
</section>
<!-- End Section 1 -->
<!-- Section 2: Kajian Lingkungan Hidup & Kehutanan -->
<!-- Section 2: Kajian Lingkungan Hidup & Kehutanan -->
<section class="tmp-section-gap pt-3 pb-5 bg-light">
    <div class="container">
        <!-- Judul -->
        <div class="row">
            <div class="col-12 text-center mb-4">
                <h2 class="section-title mb-2">Kajian Lingkungan Hidup & Kehutanan</h2>
                <div class="title-underline"></div>
            </div>
        </div>

        <!-- Isi List -->
      <div class="row g-3">
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-leaf text-success"></i>
            <span>AMDAL (Analisis Mengenai Dampak Lingkungan Hidup)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-seedling text-success"></i>
            <span>UKL/UPL (Upaya Pengelolaan dan Upaya Pemantauan Lingkungan)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-droplet text-primary"></i>
            <span>Pemantauan Lingkungan / Implementasi RKL-RPL</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-globe text-info"></i>
            <span>KLHS (Kajian Lingkungan Hidup Strategis)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-flask text-danger"></i>
            <span>Persetujuan Teknik (Pertek) - Air Limbah, Emisi</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-recycle text-success"></i>
            <span>Rincian Teknis (Rintek) Limbah B3</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-mountain text-secondary"></i>
            <span>Daya Dukung Daya Tampung Lingkungan Hidup (DDDT LH)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-car-side text-dark"></i>
            <span>Analisis Dampak Lalu Lintas (Andalalin)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-paw text-success"></i>
            <span>Profil & Rencana Induk Keanekaragaman Hayati</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-scale-balanced text-warning"></i>
            <span>Kajian Kompensasi Dampak</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-file-lines text-info"></i>
            <span>Studi Kelayakan (FS)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-industry text-secondary"></i>
            <span>IPAL Design / Pembangunan IPAL</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-fish text-primary"></i>
            <span>ERA (Ecological Risk Assessment)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-tree text-success"></i>
            <span>HCV (High Conservation Value)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-database text-dark"></i>
            <span>IKPLHD (Informasi Kinerja Lingkungan Hidup Daerah)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-book text-primary"></i>
            <span>RPPLH (Rencana Perlindungan & Pengelolaan Lingkungan Hidup)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-magnifying-glass text-warning"></i>
            <span>Audit Lingkungan</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-solar-panel text-warning"></i>
            <span>Kajian Energi Terbarukan</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-chart-line text-info"></i>
            <span>Baseline Studi</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-water text-primary"></i>
            <span>Blue Economy</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-leaf text-success"></i>
            <span>Green PDB</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-tree-city text-success"></i>
            <span>IUPHHK-HTI (Izin Usaha Pemanfaatan Hasil Hutan Kayu pada HTI)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-map text-secondary"></i>
            <span>Pengukuhan Kawasan (Tata Batas)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-draw-polygon text-danger"></i>
            <span>Deliniasi Makro & Mikro</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-seedling text-success"></i>
            <span>IHB - Restorasi Ekosistem</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-hand-holding-water text-primary"></i>
            <span>Kajian Jasa Lingkungan</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-tree text-success"></i>
            <span>Inventarisasi Hutan Rakyat (IHR)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-recycle text-success"></i>
            <span>Kajian Pemanfaatan Limbah Industri Sawit</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-gavel text-dark"></i>
            <span>FLEGT (Forest Law Enforcement, Governance and Trade)</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-box">
            <i class="fa-solid fa-people-group text-info"></i>
            <span>Social Forestry</span>
        </div>
    </div>
</div>

    </div>
</section>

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
                                        <a href="mailto:sixgaming16@gmail.com">admin@triwala.com</a>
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
                    <p>© Copyright 2012 - 2025. All Rights Reserved by <a href="#">TRIWALA</a></p>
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
