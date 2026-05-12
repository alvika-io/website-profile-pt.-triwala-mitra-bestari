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
                    <h1 class="title split-collab"> Kontak </h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Kontak</li>
                    </ul>
                    <div class="circle-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Section 1: Judul Utama -->
<div class="contact-area tmp-section-gap">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="contact-inner">
                    <div class="section-head section-head-one-side text-align-left">
                        <span class="title">Kontak Kami</span>
                        <p class="description">
                            Jangan ragu untuk menghubungi kami jika Anda memiliki pertanyaan atau butuh informasi lebih lanjut.
                        </p>
                    </div>

                    <ul class="ft-link ft-link-style-three">
                        <li>
                            <div class="single-contact background-transparent">
                                <div class="icon text-green-500">
                                    <i class="fa-light fa-phone"></i>
                                </div>
                                <div class="content">
                                    <span>Nomor Kami</span>
                                    <a class="contact-here" href="tel:+628111919711">  0807 - 100 - 1500 </a>
                                </div>
                            </div>
                        </li>
                        


                        <li>
                            <div class="single-contact background-transparent">
                                <div class="icon">
                                    <i class="fa-solid fa-envelope-open-text"></i>
                                </div>

                                <div class="content">
                                    <span>E-mail</span>
                                    <a class="contact-here" href="mailto:admin@triwala.co.id">admin@triwala.co.id</a>
                                </div>

                            </div>
                        </li>

                        <li>
                            <div class="single-contact background-transparent">
                                <div class="icon">
                                    <i class="fa-solid fa-map-location-dot"></i>
                                </div>
                                <div class="content">
                                    <span>Alamat</span>
                                    <a class="contact-here" href="#">Jl. Mercurius No.4 Blk. C, RW.5, Ciherang, Kec. Dramaga, Kabupaten Bogor, Jawa Barat 16680</a>
                                </div>
                            </div>
                        </li>

                    </ul>




                </div>

            </div>
            <div class="col-lg-7">
                <div class="contact-inner">
                    <div class="section-head section-head-one-side text-align-left">
                        <span class="title">Tinggalkan Pesan Untuk Kami</span>
                        <p class="description">
                          Jangan sungkan untuk mengirim pesan kepada kami
                        </p>
                    </div>
            
                    <div class="contact-form style-two">
                        {{-- Pesan notifikasi --}}
                        @if(session('success'))
                        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded border border-green-300">
                            {{ session('success') }}
                        </div>
                        @endif
            
                        @if(session('error'))
                        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded border border-red-300">
                            {{ session('error') }}
                        </div>
                        @endif
            
                        @if($errors->any())
                        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded border border-red-300">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
            
                        {{-- Form Kontak --}}
                        <form action="{{ route('contact.send') }}" method="POST" class="max-w-5xl ml-4">
                            @csrf
            
                            <div class="contact-form-wrapper row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input class="input-field" name="name" placeholder="Nama" id="contact-name" type="text" required>
                                    </div>
                                </div>
            
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input class="input-field" name="email" placeholder="Email" type="email" required>
                                    </div>
                                </div>
            
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input class="input-field" type="text" id="subject" placeholder="Subject" name="subject">
                                    </div>
                                </div>
            
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <textarea class="input-field" placeholder="Pesan Anda" name="message" id="contact-message"></textarea>
                                    </div>
                                </div>
            
                                {{-- CAPTCHA --}}
                                <div class="col-lg-12 mb-4">
                                    {{-- <label for="captcha" class="block text-sm font-medium text-green-700 mb-1">Kode Captcha</label> --}}
                                    
                                    <div class="flex items-center gap-3 mb-2">
                                        <!-- Gambar captcha diperbesar -->
                                        <img src="{{ captcha_src() }}" id="captcha-img" class="h-16 md:h-20 rounded border border-green-300">
                                        
                                        <!-- Tombol refresh -->
                                      <button type="button" class="btn-refresh"
        onclick="document.getElementById('captcha-img').src='{{ url('captcha') }}?t=' + Date.now()">
  ⟳
</button>

                                    </div>
                                
                                    <input type="text" name="captcha" id="captcha"
                                           class="w-full px-4 py-2 border border-green-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-500 text-sm"
                                           placeholder="Masukkan kode di atas" required>
                                    
                                    @error('captcha')
                                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                
            
                            </div>
            
                          <button type="submit" class="btn-kirim">
  Kirim
</button>

<style>
    .contact-area .container {
  padding-left: 2rem;  /* beri jarak kiri */
  padding-right: 2rem; /* beri jarak kanan */
  max-width: 1200px;   /* batasi lebar maksimal agar tidak terlalu melebar */
  margin: 0 auto;      /* center di layar */
}

.single-contact .icon {
  background-color: #16a34a; /* hijau */
  color: #ffffff;            /* ikon putih */
  padding: 0.75rem;           /* ruang di sekitar ikon */
/* bikin bulat */
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.25rem;
}

.contact-inner .ft-link.ft-link-style-three li .single-contact .icon {
    /* background-image: ;  <-- hapus ini */
}

.ft-link li .single-contact.background-transparent .icon {
    background-color: #16a34a; /* hijau (green-600) */
  
}

.contact-inner .ft-link.ft-link-style-three li .single-contact .icon {
    background-image: none
;
}

   .btn-kirim {
  display: block;                /* Biar tombol jadi elemen blok penuh baris */
  width: 100%;                   /* Penuhi lebar parent (form) */
  max-width: 100%;               /* Pastikan tidak menyusut */
  text-align: center;
  background-color: #16a34a;     /* green-600 */
  color: #ffffff;
  font-weight: 600;               /* semibold */
  padding: 0.75rem;               /* py-3 */
  border: none;
  border-radius: 0.375rem;        /* rounded */
  transition: background-color 0.3s ease;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1); /* shadow */
  cursor: pointer;
}

.btn-kirim:hover {
  background-color: #15803d;     /* hijau lebih gelap saat hover */
}


.btn-refresh {
  background-color: #16a34a; /* green-600 */
  color: #ffffff;
  padding: 0.25rem 0.75rem; /* py-1 px-3 */
  border: none;
  border-radius: 0.375rem; /* rounded */
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.btn-refresh:hover {
  background-color: #15803d; /* green-700 */
}




</style>
                        </form>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
<!-- tmp contact area -->

<div class="tmp-map-area" style="margin:0; padding:0;">
    <div class="map-area-flotimg-container" style="margin:0; padding:0;">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1426.5824183263346!2d106.74694961228202!3d-6.5736695950638575!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c573d1f677e9%3A0xab6ed02c021f6d8d!2sPT.%20Triwala%20Mitra%20Bestari!5e0!3m2!1sid!2sid!4v1753843932812!5m2!1sid!2sid" 
            width="100%" 
            height="400" 
            style="border:0; display:block;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>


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
.tmp-section-gap {
    padding: 30px 0px;
}
.g-5, .gy-5 {
    --bs-gutter-y: 8rem;
}
</style>

    <!-- End Section -->
@endsection
