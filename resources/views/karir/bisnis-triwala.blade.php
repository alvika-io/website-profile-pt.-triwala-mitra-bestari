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
                    <h1 class="title split-collab">Triwala Business</h1>
                    <ul class="page-list">
                        <li class="tmp-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                        <li class="tmp-breadcrumb-item active">Triwala Business Development</li>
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
<!-- Section 1: Deskripsi Konsultan Lingkungan -->
<section class="tmp-section-gap">
  <div class="container">
    <div class="row">
      <!-- Judul -->
      <div class="col-12 text-center mb-4">
        <h2 class="section-title mb-2">TRIWALA BUSINESS DEVELOPMENT</h2>
        <div class="title-underline"></div>
      </div>
    </div>

   <div class="row align-items-center" style="padding-left: 30px; padding-right: 30px;">

  <!-- Kolom Kiri: Teks -->
  <div class="col-lg-6 col-md-12 mb-4">
    <div class="content-wrap" style="max-width: 90%; margin: 0 auto;">
      <p class="service-desc" style="text-align: justify; font-size: 15px; color: #444;">
        TRIWALA BUSINESS DEVELOPMENT merupakan pengembangan bisnis dari Triwala Group. Berbagai anak perusahaan yang menjalankan bisnis tersebut antara lain pembangunan Property Perumahan, Triwala Filter Industri, Corporate Farming, Peternakan, Perikanan, Homestay, Travel dan Pabrik Instruments.
      </p>
      <p class="service-desc" style="text-align: justify; font-size: 15px; color: #444;">
        Triwala Bisnis Development, selain dari program pengembangan anak perusahaan, terdapat juga beberapa pengembangan bisnis dari basis Community Development, serta pemberian beasiswa riset untuk bisnis.
      </p>
      <p class="service-desc" style="text-align: justify; font-size: 15px; color: #444;">
        Beasiswa penelitian rutin diberikan kepada mahasiswa untuk melakukan riset bisnis setiap tahunnya, dikembangkan sebagai embrio untuk menjadi anak perusahaan baru. Hasil riset yang diarahkan untuk terus dikembangkan menjadi anak perusahaan, sehingga menciptakan enterpreneur-enterpreneur muda untuk membuka lapangan kerja baru.
      </p>
      <p class="service-desc" style="text-align: justify; font-size: 15px; color: #444;">
        <strong>Triwala Bisnis (Core Business):</strong> Property, Filter Industri, Hotel/Homestay
      </p>
      <p class="service-desc" style="text-align: justify; font-size: 15px; color: #444;">
        <strong>Basis CSR:</strong> Peternakan, Corporate Farming
      </p>
      <p class="service-desc" style="text-align: justify; font-size: 15px; color: #444;">
        <strong>Basis Riset Mahasiswa:</strong> Triwala Post, Instrument Factory, Budidaya Ikan, Travel
      </p>
    </div>
  </div>

  <!-- Kolom Kanan: Gambar -->
  <div class="col-lg-6 col-md-12 text-center">
    <img src="{{ asset('assets/images/about/busines.png') }}"  alt="Triwala Business" 
         class="img-fluid rounded shadow-sm" 
         style="max-width: 85%; height: auto; background: transparent !important; box-shadow: none !important; border: none !important;">">
  </div>



        <!-- Accordion (pindah ke col kiri saja) -->
   <!-- Pastikan Font Awesome sudah dipanggil di <head> -->
<!-- Pastikan Font Awesome sudah ada -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
  /* Biar judul ga ke kanan */
  .accordion-button {
    justify-content: flex-start !important;
  }
</style>


<div class="row" style="padding-top: 40px;">
  <!-- Judul -->
  <div class="col-12 mb-4 text-start">
    <h2 class="section-title mb-2">Bisnis Triwala</h2>
    <div class="title-underline" style="margin-left: 0;"></div>
  </div>
</div>

<div class="accordion-wrapper p-3 rounded shadow-sm mt-4">
  <div class="accordion" id="researchAccordion">

    <!-- Item 1 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingOne">
        <button class="accordion-button bg-light d-flex align-items-center" 
                type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"
                 style="padding-left: 25px;"> <!-- Atur sesuai kebutuhan -->
          <i class="fa-solid fa-minus me-2"></i>
        Triwala Hill Residence
        </button>
      </h2>
      <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
           data-bs-parent="#researchAccordion">
       <div class="accordion-body" style="padding-left: 25px; padding-top: 15px;">
  <p style="font-size:17px; line-height:1.6; text-align:justify;">
    Pengembangan property/perumahan merupakan bidang utama dalam Bisnis Triwala. Tahap I dengan skala kecil (1,5 ha), 
    rencana usaha mencapai  100 unit (tipe 36 dan 54), yang berlokasi di Sukabumi pada lahan terbuka bekas kebun jeunjing milik Triwala.
     Desain dari perumahan berwawasan lingkungan dengan konsep jaringan listrik/telephone dan jaringan lainnya berada di dalam tanah.
</p>


</div>

      </div>
    </div>

    <!-- Item 2 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button class="accordion-button bg-light collapsed d-flex align-items-center" 
                type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo"
                 style="padding-left: 25px;"> <!-- Atur sesuai kebutuhan -->
          <i class="fa-solid fa-plus me-2"></i>
      Filter Industri
        </button>
      </h2>
      <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
           data-bs-parent="#researchAccordion">
     <div class="accordion-body" style="padding-left: 25px; padding-top: 15px;">
  <div class="row mb-4">
    <div class="col-12">
      <div style="display: flex; gap: 20px; align-items: flex-start;">
  <!-- Gambar di kiri -->
  <div style="flex: 0 0 25%;">
    <img src="/images/filein.jpg" alt="TRIWALA FILTER" 
         style="width: 100%; height: auto; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
  </div>

  <!-- Teks di kanan -->
  <div style="flex: 1;">
    <p style="font-size: 14px; color: #555; line-height: 1.7; text-align: justify; margin:0;">
      <strong>TRIWALA FILTER</strong>, dengan lingkup dalam penyediaan peralatan filter industry, Air Dryer dan Chiller yang digunakan oleh setiap industri agar dapat memperlancar jalannya produksi dan untuk kebutuhan filter OEM (Original Equipment Manufacturer). Rekondisi peralatan, serta sparepart original.
    </p>
  </div>
</div>

    </div>
  </div>
</div>





      </div>
    </div>


<!-- Item 3 -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingThree">
    <button class="accordion-button bg-light d-flex align-items-center" 
            type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree"
             style="padding-left: 25px;"> <!-- Atur sesuai kebutuhan -->
     <i class="fa-solid fa-plus me-2"></i>

      Peternakan
    </button>
  </h2>

  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
       data-bs-parent="#researchAccordion">
    <div class="accordion-body" style="padding-left: 25px; padding-top: 15px;">
      <div style="display: flex; gap: 20px; align-items: flex-start; flex-wrap: wrap;">
        <!-- Gambar di kiri -->
      <div style="flex: 0 0 20%;"> <!-- dikurangi dari 45% menjadi 35% -->
  <img src="/images/kut.jpg" alt="Kut-Kut Inti Farm" 
       style="width: 100%; height: auto; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
</div>


        <!-- Teks di kanan -->
        <div style="flex: 1;">
          <p style="font-size: 14px; color: #555; line-height: 1.7; text-align: justify; margin:0;">
            <strong>Kut-Kut Inti Farm</strong> merupakan pengembangan bisnis peternakan ayam, diutamakan adalah ayam lokal untuk didistribusikan ke pasar-pasar tradisional.
          </p>
          <p style="font-size: 14px; color: #555; line-height: 1.7; text-align: justify; margin-top:10px;">
            Sedangkan peternakan kambing yang berawal dari program CSR kepada masyarakat, dengan menggulirkan bantuan dan bagi hasil, yang saat ini berkembang menjadi anak perusahaan sendiri dalam peternakan kambing, untuk memenuhi kebutuhan masyarakat.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Item 4 -->
<div class="accordion-item">
 <h2 class="accordion-header" id="headingFour">
  <button class="accordion-button bg-light d-flex align-items-center" 
          type="button" data-bs-toggle="collapse"
          data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour"
          style="padding-left: 25px;"> <!-- Atur sesuai kebutuhan -->
    <i class="fa-solid fa-plus me-2"></i>

    Sentra Penggilingan (Corporate Farming & Rice Mill)
  </button>
</h2>


  <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
       data-bs-parent="#researchAccordion">
    <div class="accordion-body" style="padding-left: 25px; padding-top: 15px;">
      <div style="display: flex; gap: 20px; align-items: flex-start; flex-wrap: wrap;">
        <!-- Gambar di kiri -->
        <div style="flex: 0 0 50%;">
          <img src="/images/senra.jpeg" alt="Sentra Penggilingan" 
               style="width: 100%; height: auto; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
        </div>

        <!-- Teks di kanan -->
        <div style="flex: 1;">
          
          <p style="font-size: 14px; color: #555; line-height: 1.7; text-align: justify; margin:0;">
            Merupakan bidang usaha yang dikembangkan untuk membantu petani dalam menampung hasil produksi, saat harga panen jatuh. Sentra Triwala memberikan jaminan harga moderat saat kondisi tersebut. Penggilingan ini juga sedang dikembangkan kearah pemanfaatan limbah sekam padi untuk pembuatan papan partikel untuk design interior.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Item 5 -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingFour">
    <button class="accordion-button bg-light d-flex align-items-center" 
            type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour"
              style="padding-left: 25px;">
 <i class="fa-solid fa-plus me-2"></i>

      Media Berita Nasional (Berita Lingkungan)
    </button>
  </h2>

  <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
       data-bs-parent="#researchAccordion">
    <div class="accordion-body" style="padding-left: 25px; padding-top: 15px;">
      <p style="font-size: 14px; color: #555; line-height: 1.7; text-align: justify; margin-bottom: 10px;">
        TRIWALAPOST.COM merupakan divisi berita dan informasi terupdate yang dikhususkan pada perkembangan-perkembangan Lingkungan Hidup disekitar kita. Media berita untuk informasi lingkungan secara umum. Situs berita ini menyajikan berita lingkungan hidup nasional, regional maupun internasional.
      </p>

      <p style="font-size: 14px; color: #555; font-weight: 600; margin:0;">
        Kunjungi kami di <a href="http://www.triwalapost.com" target="_blank" style="color:#28a745; text-decoration:underline;">www.triwalapost.com</a> (Under Construction 2017)
      </p>
    </div>
  </div>
</div>


<!-- Item 6 -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingSix">
    <button class="accordion-button bg-light d-flex align-items-center" 
            type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix"
            style="padding-left: 25px;">
     <i class="fa-solid fa-plus me-2"></i>

      Multimedia
    </button>
  </h2>

  <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix"
       data-bs-parent="#researchAccordion">
    <div class="accordion-body" style="padding-left: 25px; padding-top: 15px;">

      <div style="display: flex; gap: 40px; flex-wrap: wrap; align-items: flex-start;">

        <!-- Gambar di kiri (2 atas, 2 bawah) -->
        <div style="flex: 0 0 30%; display: flex; flex-direction: column; gap: 10px;">

          <!-- Baris atas -->
          <div style="display: flex; gap: 10px;">
            <img src="/images/pic.jpg" alt="Multimedia Utama" 
                 style="width: 100%; height: auto; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
            <img src="/images/pan.jpg" alt="Multimedia 1" 
                 style="width: 100%; height: auto; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
          </div>

          <!-- Baris bawah -->
          <div style="display: flex; gap: 10px;">
            <img src="/images/px.jpg" alt="Multimedia 2" 
                 style="width: 100%; height: auto; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
            <img src="/images/cam.jpg" alt="Multimedia 3" 
                 style="width: 100%; height: auto; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
          </div>

        </div>

        <!-- List di kanan -->
<div style="display: block; margin-left: 35%; min-width: 200px;">
          <ul style="list-style: none; padding-left: 25px; font-size: 14px; color: #555; line-height: 1.7;">
            <li style="position: relative; padding-left: 25px; margin-bottom: 8px;">
              <span style="position: absolute; left:0; top:6px; width:8px; height:8px; background-color:#28a745; clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);"></span>
              Video Dokumenter
            </li>
            <li style="position: relative; padding-left: 25px; margin-bottom: 8px;">
              <span style="position: absolute; left:0; top:6px; width:8px; height:8px; background-color:#28a745; clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);"></span>
              Profile Perusahaan
            </li>
            <li style="position: relative; padding-left: 25px; margin-bottom: 8px;">
              <span style="position: absolute; left:0; top:6px; width:8px; height:8px; background-color:#28a745; clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);"></span>
              Video Profile
            </li>
            <li style="position: relative; padding-left: 25px; margin-bottom: 8px;">
              <span style="position: absolute; left:0; top:6px; width:8px; height:8px; background-color:#28a745; clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);"></span>
              Infographic
            </li>
            <li style="position: relative; padding-left: 25px; margin-bottom: 8px;">
              <span style="position: absolute; left:0; top:6px; width:8px; height:8px; background-color:#28a745; clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);"></span>
              Iklan Komersil
            </li>
            <li style="position: relative; padding-left: 25px; margin-bottom: 8px;">
              <span style="position: absolute; left:0; top:6px; width:8px; height:8px; background-color:#28a745; clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);"></span>
              Video Promosi
            </li>
            <li style="position: relative; padding-left: 25px; margin-bottom: 8px;">
              <span style="position: absolute; left:0; top:6px; width:8px; height:8px; background-color:#28a745; clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);"></span>
              Film Fiksi
            </li>
            <li style="position: relative; padding-left: 25px;">
              <span style="position: absolute; left:0; top:6px; width:8px; height:8px; background-color:#28a745; clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);"></span>
              Video Animasi
            </li>
          </ul>
        </div>

      </div>
    </div>
  </div>
</div>


<!-- Item 7 -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingSeven">
    <button class="accordion-button bg-light d-flex align-items-center" 
            type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven"
            style="padding-left: 25px;">
      <i class="fa-solid fa-plus me-2"></i>

     Pabrik Instruments
    </button>
  </h2>

  <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven"
       data-bs-parent="#researchAccordion">
    <div class="accordion-body" style="padding-left: 25px; padding-top: 15px;">
      <div style="display: flex; gap: 20px; align-items: flex-start; flex-wrap: wrap;">
        <!-- Gambar di kiri -->
        <div style="flex: 0 0 30%;">
          <img src="/images/derbuk.jpg" alt="Pusat Marawis & Darbuka" 
               style="width: 100%; height: auto; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
        </div>

        <!-- Teks di kanan -->
        <div style="flex: 1;">
          <p style="font-size: 14px; color: #555; line-height: 1.7; text-align: justify; margin-bottom:10px;">
            Pengembangan bisnis untuk pembuatan, penyediaan, penjualan alat instrumen. Pabrik instrumen telah rutin menjadi pemasok/distributor ke beberapa kota, serta penyediaan dan pengadaan produk import, yang saat ini telah bekerjasama dengan Mesir dan Turki.
          </p>

          <p style="font-size: 14px; color: #555; font-weight: 600; margin:0;">
            Visit us on 
            <a href="http://www.pusatmarawis.com" target="_blank" style="color:#28a745; text-decoration:underline;">www.pusatmarawis.com</a> 
            and 
            <a href="http://www.darbuka.co.id" target="_blank" style="color:#28a745; text-decoration:underline;">www.darbuka.co.id</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Item 8 -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingEight">
    <button class="accordion-button bg-light d-flex align-items-center" 
            type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight"
            style="padding-left: 25px;">
    <i class="fa-solid fa-plus me-2"></i>

      Perikanan
    </button>
  </h2>

  <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight"
       data-bs-parent="#researchAccordion">
    <div class="accordion-body" style="padding-left: 25px; padding-top: 15px;">
      <div style="display: flex; gap: 20px; align-items: flex-start; flex-wrap: wrap;">
        <!-- Gambar di kiri -->
        <div style="flex: 0 0 30%;">
          <img src="/images/cupang.jpg" alt="Perikanan" 
               style="width: 100%; height: auto; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
        </div>

        <!-- Teks di kanan -->
        <div style="flex: 1;">
          <p style="font-size: 14px; color: #555; line-height: 1.7; text-align: justify; margin-bottom:10px;">
            Bidang bisnis perikanan secara umum, baik untuk penyediaan, pengadaan, penjualan dan pembudidayaan ikan. Termasuk permintaan penyediaan pengadaan benih dan pengembangan bisnis peralatan perikanan.
          </p>

          <p style="font-size: 14px; color: #555; font-weight: 600; margin:0;">
            Visit us on 
            <a href="http://www.betta.co.id" target="_blank" style="color:#28a745; text-decoration:underline;">www.betta.co.id</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Item 9 -->
<div class="accordion-item">
  <h2 class="accordion-header" id="headingNine">
    <button class="accordion-button bg-light d-flex align-items-center" 
            type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine"
            style="padding-left: 25px;">
     <i class="fa-solid fa-plus me-2"></i>

      Travel
    </button>
  </h2>

  <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine"
       data-bs-parent="#researchAccordion">
    <div class="accordion-body" style="padding-left: 25px; padding-top: 15px;">
      <div style="display: flex; gap: 20px; flex-wrap: wrap; align-items: flex-start;">
        
        <!-- Gambar di kiri -->
        <div style="flex: 0 0 30%; display: flex; flex-direction: column; gap: 10px;">
          <img src="/images/travel1.jpg" alt="Travel 1" 
               style="width: 100%; height: auto; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
         
        </div>

        <!-- Teks di kanan -->
        <div style="flex: 1;">
          <p style="font-size: 14px; color: #555; line-height: 1.7; text-align: justify; margin-bottom:10px;">
            Merupakan pengembangan bisnis untuk penyediaan perjalanan wisata baik domestik, internasional, study tour, Visit to University serta umroh. Perjalanan anda tak hanya terdokumentasikan tetapi selalu dijadikan video dokumenter wisata.
          </p>

          <p style="font-size: 14px; color: #555; font-weight: 600; margin:0;">
            Visit us on 
            <a href="http://www.batourtravel.com" target="_blank" style="color:#28a745; text-decoration:underline;">www.batourtravel.com</a>
          </p>
        </div>

      </div>
    </div>
  </div>
</div>


  </div>
</div>

<script>
  // Ambil semua accordion
  document.querySelectorAll('.accordion').forEach(accordion => {
    accordion.querySelectorAll('.accordion-item').forEach(item => {
      const button = item.querySelector('.accordion-button');
      const collapse = item.querySelector('.accordion-collapse');
      const icon = button.querySelector('i');

      // Saat collapse dibuka
      collapse.addEventListener('shown.bs.collapse', () => {
        icon.classList.remove('fa-plus');
        icon.classList.add('fa-minus');
      });

      // Saat collapse ditutup
      collapse.addEventListener('hidden.bs.collapse', () => {
        icon.classList.remove('fa-minus');
        icon.classList.add('fa-plus');
      });
    });
  });
</script>



        <!-- End Accordion -->
      </div>

      <!-- Kolom Kanan: Sidebar -->

    </div>
  </div>
</section>


<!-- CSS -->
<style>
  .content-wrap img:hover {
    transform: scale(1.08);
  }

  .tmp-section-gap {
    padding: 60px 0px;
}
.service-desc {
  font-size: 14px;
  line-height: 1.2; /* tidak terlalu rapat, tidak juga renggang */
  text-align: justify;
  color: #444;
  margin-bottom: 20px;
}
 .accordion-button {
        background-color: #f0f0f0 !important; 
        color: #333333ff !important;
        font-weight: 600;
    }

    .accordion {
    padding: 0px;
    background-color: none;
}
.accordion-body ul {
  margin-top: 5px;
  padding-left: 20px;
  font-size: 14px;
  line-height: 1.5;
  list-style: none; /* hapus bullet default */
}

.accordion-body ul li {
  position: relative;
  margin-bottom: 5px;
  padding-left: 18px; /* kasih ruang buat icon */
}

.accordion-body ul li::before {
  content: "\f111"; /* fa-circle (kode unicode) */
  font-family: "Font Awesome 5 Free"; /* pastikan pakai versi FA yang kamu load */
  font-weight: 900; /* solid */
  font-size: 6px;
  color: #41ee3cff;
  position: absolute;
  left: 0;
  top: 6px;
}

.accordion-body p:last-of-type {
  font-size: 14px;
  line-height: 1.5;
  color: #444;
  margin-top: 10px;
}
.accordion-body {
  font-size: 15px;
  line-height: 1.6;
  text-align: justify;
  color: #444;
}

.accordion-body p {
  margin-bottom: 10px;
}

.shadow-sm {
    -webkit-box-shadow:none !important; 
     box-shadow: none !important;
}


</style>

<!-- End Section 1 -->
<!-- Section 2: Kajian Lingkungan Hidup & Kehutanan -->
<!-- Section 2: Kajian Lingkungan Hidup & Kehutanan -->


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
