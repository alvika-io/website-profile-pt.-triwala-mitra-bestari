<nav class="main-nav">
  <ul class="parent-nav">
    <!-- HOME -->
    <li>
      <a class="nav-link" href="/">
        <i class="fas fa-home"></i> BERANDA
      </a>
    </li>

    <!-- LAYANAN -->
    <li class="has-dropdown">
      <a class="nav-link">
      <i class="fas fa-hands-helping"></i> LAYANAN


      </a>

      <div class="submenu mega-menu">
        <!-- Kolom 1 -->
        <div class="submenu-left">
          

          <a href="{{ route('layanan.konsultan-lingkungan') }}" class="submenu-item">
             <i class="fas fa-leaf"></i>
            <div class="text">
              <span class="title">Konsultan Lingkungan</span>
              <span class="desc">Pendampingan dan solusi hijau</span>
            </div>
          </a>
        

          <a href="{{ route('layanan.konsultan-perencanaan') }}" class="submenu-item">
           <i class="fas fa-drafting-compass"></i>
            <div class="text">
              <span class="title">Konsultan Perencanaan</span>
              <span class="desc">Perencanaan proyek yang efisien</span>
            </div>
          </a>
        
        </div>

        <!-- Kolom 2 -->
        <div class="submenu-left">
       
          <a href="{{ route('layanan.sampling-laboratorary') }}" class="submenu-item">
           <i class="fas fa-vials"></i>
            <div class="text">
              <span class="title">Sampling Laboratorary</span>
              <span class="desc">Analisis data dan sampel</span>
            </div>
          </a>
         

          <a href="{{ route('layanan.legal-construction') }}" class="submenu-item">
            <i class="fas fa-balance-scale"></i>
            <div class="text">
              <span class="title">Legal Construction</span>
              <span class="desc">Konsultasi hukum dan perizinan</span>
            </div>
          </a>
        
        </div>

        <!-- Kolom 3 -->
        <div class="submenu-left">
         

          <a href="{{ route('layanan.informasi-teknologi') }}" class="submenu-item">
            <i class="fas fa-laptop-code"></i>
            <div class="text">
              <span class="title">Informasi Teknologi</span>
              <span class="desc">Inovasi digital terintegrasi</span>
            </div>
          </a>
          

          <a href="{{ route('layanan.research-training') }}" class="submenu-item">
          <i class="fas fa-flask"></i>
            <div class="text">
              <span class="title">Research Training</span>
              <span class="desc">Pengembangan ilmu dan pelatihan</span>
            </div>
          </a>
         
        </div>

        <!-- Kolom kanan -->
        <div class="submenu-right">
          <div class="illustration">
            <a href="{{ route('layanan.konsultan-lingkungan') }}" class="visit-link">Konsultan Lingkungan</a>
          </div>
        </div>
      </div>
    </li>

    <!-- BERITA -->
    <li class="has-dropdown">
      <a class="nav-link">
       <i class="fas fa-newspaper"></i> BERITA

      </a>

      <div class="submenu mega-menu">
        <div class="submenu-left">
          
          <a href="{{ route('peraturan') }}" class="submenu-item">
           <i class="fas fa-gavel"></i>
            <div class="text">
              <span class="title">Peraturan</span>
              <span class="desc">Panduan dan kebijakan resmi</span>
            </div>
          </a>
          <div class="submenu-card"> Peraturan dan pedoman umum yang kami terapkan.</div>
        </div>

        <div class="submenu-left">
         
          <a href="{{ route('blog') }}" class="submenu-item">
          <i class="fas fa-newspaper"></i>
            <div class="text">
              <span class="title">Berita</span>
              <span class="desc">Informasi dan publikasi terbaru</span>
            </div>
          </a>
          <div class="submenu-card"> Berita dan informasi terkini tentang kegiatan serta pencapaian kami.</div>
        </div>

        <div class="submenu-right">
          <div class="illustration2">
            <a href="{{ route('blog') }}" class="visit-link">Berita</a>
          </div>
        </div>
      </div>
    </li>

    <!-- KARIR -->
    <li class="has-dropdown">
      <a class="nav-link">
      <i class="fas fa-briefcase"></i> KARIR

      </a>

      <div class="submenu mega-menu">
        <div class="submenu-left">
        
          <a href="{{ route('karir.bisnis-triwala') }}" class="submenu-item">
           <i class="fas fa-briefcase"></i>
            <div class="text">
              <span class="title">Bisnis Triwala</span>
              <span class="desc">Kemitraan dan peluang bisnis</span>
            </div>
          </a>
          <div class="submenu-card">Bangun kolaborasi strategis dan kemitraan berkelanjutan bersama kami.</div>
        </div>

        <div class="submenu-left">
          
          <a href="{{ route('karir.lowongan-kerja') }}" class="submenu-item">
            <i class="fas fa-bullseye"></i>
            <div class="text">
              <span class="title">Lowongan Kerja</span>
              <span class="desc">Karir dan peluang kerja</span>
            </div>
          </a>
          <div class="submenu-card"> Temukan peluang karir menarik dan berkembang bersama tim profesional kami.</div>
        </div>

        <div class="submenu-left">
         
          <a href="{{ route('karir.magang') }}" class="submenu-item">
            <i class="fas fa-user-friends"></i>
            <div class="text">
              <span class="title">Magang</span>
              <span class="desc">Pengalaman dan pembelajaran</span>
            </div>
          </a>
          <div class="submenu-card">Raih pengalaman berharga melalui program magang yang inspiratif dan edukatif.</div>
        </div>

        <div class="submenu-right">
          <div class="illustration4">
            <a href="{{ route('karir.bisnis-triwala') }}" class="visit-link">Bisnis Triwala</a>
          </div>
        </div>
      </div>
    </li>

    <!-- CSR -->
    <li class="has-dropdown">
      <a class="nav-link">
      <i class="fas fa-gift"></i> CSR
      </a>

      <div class="submenu mega-menu">
        <div class="submenu-left">
        
          <a href="{{ route('csr.charity') }}" class="submenu-item">
            <i class="fas fa-hand-holding-heart"></i>
            <div class="text">
              <span class="title">Charity</span>
              <span class="desc">Kepedulian dan kontribusi sosial</span>
            </div>
          </a>
          <div class="submenu-card"> Wujudkan kepedulian bersama melalui berbagai kegiatan sosial yang bermakna.</div>
        </div>

        <div class="submenu-left">
         
          <a href="{{ route('csr.beasiswa-penelitian') }}" class="submenu-item">
             <i class="fas fa-graduation-cap"></i>
            <div class="text">
              <span class="title">Beasiswa Penelitian</span>
              <span class="desc">Dukungan untuk riset akademik</span>
            </div>
          </a>
          <div class="submenu-card"> Kami mendukung generasi muda untuk berinovasi melalui program beasiswa riset.</div>
        </div>

        <div class="submenu-left">
          
          <a href="{{ route('csr.beasiswa-anak-petani') }}" class="submenu-item">
           <i class="fas fa-seedling"></i>
            <div class="text">
              <span class="title">Beasiswa Anak Petani</span>
              <span class="desc">Kesempatan belajar bersama</span>
            </div>
          </a>
          <div class="submenu-card">  Memberikan akses pendidikan bagi anak-anak petani untuk masa depan cerah.</div>
        </div>

        <div class="submenu-right">
          <div class="illustration3">
            <a href="{{ route('csr.beasiswa-anak-petani') }}" class="visit-link"> Beasiswa Anak Petani</a>
          </div>
        </div>
      </div>
    </li>

  <!-- TENTANG KAMI -->
<li class="has-dropdown">
  <a class="nav-link">
    <i class="fas fa-info"></i>TENTANG KAMI
  </a>

  <div class="submenu mega-menu">
    <div class="submenu-left">

      <a href="{{ route('about.profiles') }}" class="submenu-item">
        <i class="fas fa-newspaper"></i>
        <div class="text">
          <span class="title">Profile</span>
          <span class="desc">Gambaran umum perusahaan</span>
        </div>
      </a>

      <a href="{{ route('about.experts') }}" class="submenu-item">
        <i class="fas fa-chalkboard-teacher"></i>
        <div class="text">
          <span class="title">Experts</span>
          <span class="desc">Tenaga ahli profesional</span>
        </div>
      </a>

      <a href="{{ route('about.klien') }}" class="submenu-item">
        <i class="fas fa-user-tie"></i>
        <div class="text">
          <span class="title">Klien</span>
          <span class="desc">Mitra kepercayaan kami</span>
        </div>
      </a>
    </div>

    <div class="submenu-left">
      <a href="{{ route('about.associate-experts') }}" class="submenu-item">
        <i class="fas fa-handshake"></i>
        <div class="text">
          <span class="title">Associate Experts</span>
          <span class="desc">Kolaborasi dengan mitra</span>
        </div>
      </a>

      <a href="{{ route('about.user-perizinan') }}" class="submenu-item">
        <i class="fas fa-file-signature"></i>
        <div class="text">
          <span class="title">Perizinan</span>
          <span class="desc">Proses izin dan legalitas</span>
        </div>
      </a>

      <a href="{{ route('about.foto') }}" class="submenu-item">
        <i class="fas fa-images"></i>
        <div class="text">
          <span class="title">Galeri</span>
          <span class="desc">Dokumentasi kegiatan kami</span>
        </div>
      </a>
    </div>

    <div class="submenu-left">
      <a href="{{ route('about.struktur-organisasi') }}" class="submenu-item">
        <i class="fas fa-sitemap"></i>
        <div class="text">
          <span class="title">Struktur Organisasi</span>
          <span class="desc">Tata susunan tim kerja</span>
        </div>
      </a>

      <a href="{{ route('about.kerja-sama-kegiatan') }}" class="submenu-item">
        <i class="fas fa-people-carry"></i>
        <div class="text">
          <span class="title">Kerja Sama Kegiatan</span>
          <span class="desc">Sinergi dalam berbagai program</span>
        </div>
      </a>
    </div>

    <div class="submenu-left">
      <a href="{{ route('about.pelatihan') }}" class="submenu-item">
        <i class="fas fa-chalkboard"></i>
        <div class="text">
          <span class="title">Pelatihan</span>
          <span class="desc">Program peningkatan kemampuan</span>
        </div>
      </a>

      <a href="{{ route('about.pengalaman-perusahaan') }}" class="submenu-item">
        <i class="fas fa-briefcase"></i>
        <div class="text">
          <span class="title">Pengalaman Perusahaan</span>
          <span class="desc">Rekam jejak dan pencapaian</span>
        </div>
      </a>
    </div>
  </div>
</li>


    <!-- GALERI -->
   
  </ul>
</nav>



<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>

<style>
    .gallery-item {
    position: relative;
    display: block;
    width: 180px;      /* bisa kamu sesuaikan */
    height: 150px;     /* bisa kamu sesuaikan */
    border-radius: 12px;
    overflow: hidden;
    cursor: pointer;
}

.submenu-item:hover .submenu-card {
    background: #f0fff0; /* efek hover lebih fresh */
    border-left-color: #22bb2f;
}



.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
}

.gallery-item .overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.5);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 600;
    opacity: 0;
    transition: opacity 0.3s ease;
}

/* Hover effect */
.gallery-item:hover img {
    transform: scale(1.08);
}
.gallery-item:hover .overlay {
    opacity: 1;
}

    </style>
<style>
/* ===== NAVBAR UTAMA ===== */
/* ===== NAVBAR UTAMA ===== */
.main-nav {
    padding: 6px 30px !important; /* lebih tipis dari sebelumnya */
    font-family: 'Segoe UI', sans-serif;
}

.parent-nav {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
    gap: 20px; /* jarak antar menu sedikit dirapatkan */
}

.parent-nav li {
    position: relative;
}

.nav-link {
    font-weight: 600;
    font-size: 14px; /* font sedikit lebih kecil */
    text-decoration: none;
    color: #222;
    padding: 5px 8px; /* tinggi & lebar tombol lebih kecil */
    display: flex;
    align-items: center;
    gap: 6px;
    transition: 0.3s;
}

.nav-link:hover {
    color: #45cf22;
}

.nav-link.active {
    color: #45cf22 !important;
}



/* ===== MEGA MENU CONTAINER ===== */
.submenu.mega-menu {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) auto; /* 3 kolom kiri + 1 kanan */
  column-gap: 5px !important;   /* hanya horizontal */
row-gap: 15px !important;     /* misal tetap 15px antar baris */
    position: fixed !important;
    top: 88px !important;
    left: 0 !important;
    width: 100% !important;
    background: #fff;
    padding: 30px 40px;
    border-radius: 0;
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    z-index: 999;
    display: none;
}

/* tampilkan saat hover */
.has-dropdown:hover .submenu.mega-menu {
    display: grid; /* grid tetap dipakai */
}

/* ===== KIRI ===== */
.submenu-left {
    position: relative; /* penting supaya ::after ikut parent */
    display: flex !important;
    flex-direction: column !important;
    padding-right: 20px !important; /* jarak isi ke garis */
}
.submenu-card {
    position: relative;       
    margin-top: 8px;          
    background: #ffffff;              /* putih bersih */
    border-left: 4px solid #27d935;   /* aksen hijau lebih tegas */
    padding: 10px 14px;              
    border-radius: 10px;              /* radius lebih halus */
    font-size: 13px;                  
    color: #2c2c2c;                   /* teks lebih gelap tapi lembut */
    line-height: 1.4;                 
    box-shadow: 0 4px 12px rgba(0,0,0,0.08); /* bayangan lebih modern */
    width: 100%;
    max-width: 240px;                 
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

/* efek hover modern */
.submenu-card:hover {
    transform: translateY(-3px);               /* sedikit “angkat” */
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);  /* bayangan lebih nyata */
}


/* ===== ITEM SUBMENU ===== */
/* Judul kolom */
.submenu-title {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 12px;
    color: #1c1919;
    padding-left: 0;      /* hapus padding ekstra supaya sejajar */
}

/* Item submenu menonjol tanpa card */
.submenu-item {
    display: flex;
    align-items: flex-start; 
    gap: 14px;                  /* sedikit lebih renggang */
    padding: 14px 16px;          /* lebih besar supaya terasa “besar” */
    border-radius: 12px;         /* sudut lebih halus */
    text-decoration: none;
    color: #333;
     
    transition: all 0.3s ease;
}

/* Icon */
.submenu-item i {
    font-size: 22px;             /* icon lebih besar */
    color: #27d935;
    flex-shrink: 0;
    margin-top: 0;
}

/* Teks di item */
.submenu-item .text {
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    line-height: 1.4;
}
.submenu-item .title {
    font-weight: 600;
    font-size: 15px;            /* teks lebih besar */
}
.submenu-item .desc {
    font-size: 12px;
    color: #555;                /* warna teks lebih gelap */
}

/* Hover efek */
.submenu-item:hover {
    background: #e6ffe6;        /* hijau lebih terang saat hover */
    color: #1a7f1a;
    transform: translateY(-2px); /* sedikit terangkat */
    box-shadow: 0 6px 16px rgba(0,0,0,0.12); /* efek melayang halus */
}


/* ===== KANAN - DUA GAMBAR ===== */
.submenu-right {
    display: flex;
    align-items: flex-start;   /* sejajar atas */
    justify-content: flex-start; /* wrapper di kiri */
    width: auto; /* jangan stretch */
}

.illustration-wrapper {
    display: flex;
    gap: 20px; /* jarak antar gambar */
    width: 100%; /* fleksibel sesuai wrapper */
}

.illustration-wrapper .illustration:last-child {
    margin-left: auto; /* gambar kedua menempel ke kanan jika ada */
}

/* Gambar utama */
.submenu-right .illustration {
    width: 300px;
    height: 200px;
    flex-shrink: 0;
    background-size: cover;
    background-position: center;
    border-radius: 15px;
    overflow: hidden;
    position: relative;
}

.submenu-right .illustration2 {
    width: 300px;
    height: 200px;
    flex-shrink: 0;
    background-size: cover;
    background-position: center;
    border-radius: 15px;
    overflow: hidden;
    position: relative;
    margin-left: 0px !important; /* geser ke kanan 20px */
}

.submenu-right .illustration3 {
    width: 300px;
    height: 200px;
    flex-shrink: 0;
    background-size: cover;
    background-position: center;
    border-radius: 15px;
    overflow: hidden;
    position: relative;
    margin-left: 0px !important; /* geser ke kanan 20px */
}

.submenu-right .illustration4 {
    width: 300px;
    height: 200px;
    flex-shrink: 0;
    background-size: cover;
    background-position: center;
    border-radius: 15px;
    overflow: hidden;
    position: relative;
    margin-left: 0px !important; /* geser ke kanan 20px */
}
/* Gambar spesifik */
.submenu-right .illustration {
    background-image: url('/images/konsultan.jpg');
}
.submenu-right .illustration2 {
    background-image: url('/images/news.jpg');
   
}
.submenu-right .illustration3 {
    background-image: url('/images/bp.jpg');
    
}
.submenu-right .illustration4 {
    background-image: url('/images/hs.jpg');
    
}

/* overlay link di gambar */
.visit-link {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    text-align: center;
    background: rgba(0,0,0,0.6);
    color: #fff;
    padding: 10px 0;
    font-size: 14px;
    text-decoration: none;
    transition: background 0.3s ease;
}
.visit-link:hover {
    background: rgba(0,0,0,0.8);
}

/* ===== ANIMASI GRADIENT (jika ada) ===== */
@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* ===== RESPONSIVE ===== */
@media (max-width: 1024px) {
    .submenu.mega-menu {
        grid-template-columns: 1fr; /* stack kiri-kanan */
        padding: 15px;
    }
    .submenu-right {
        justify-content: flex-start;
        margin-top: 20px;
    }
    .illustration-wrapper {
        flex-direction: column;
        gap: 15px;
    }
}

</style>