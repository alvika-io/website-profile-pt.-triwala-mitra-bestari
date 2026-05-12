 <!-- tpm-header-area end -->

 <div id="side-hide">
        <div class="top-area">
            <a href="{{ route('index') }}" class="logo-area">
        <img src="{{ asset('assets/images/logo/logo triwala no bg.png') }}" 
     alt="logo">
            </a>
            <div class="close-icon-area">
                <div id="close-slide__main">
                    <i class="fa-solid fa-x"></i>
                </div>
            </div>
        </div>
        <div class="body">

            <div class="image-area-feature">
 <img src="{{ asset('assets/images/logo/logo triwala no bg.png') }}" 
      alt="sidebar">
            </div>
            <h5 class="title mt--30">Transforming your ideas into digital reality</h5>
            <p class="disc">
                Sed ut perspiciatis unde omnis natus error voluptatem santium doloremque laudantium, totam rem aperiam, eaque.
            </p>
            <div class="short-contact-area-side-collups">
                <!-- single contact information -->
                <div class="single-contact-information-side">
                    <i class="fa-solid fa-phone"></i>
                    <div class="information">
                        <span>Call Now</span>
                        <a href="#" class="number">+92 (8800) - 98670</a>
                    </div>
                </div>
                <!-- single contact information end -->
                <!-- single contact information -->
                <div class="single-contact-information-side">
                    <i class="fa-light fa-envelope"></i>
                    <div class="information">
                        <span>Mail Us</span>
                        <a href="#" class="number">example@info.com</a>
                    </div>
                </div>
                <!-- single contact information end -->
                <!-- single contact information -->
                <div class="single-contact-information-side">
                    <i class="fa-sharp fa-light fa-location-dot"></i>
                    <div class="information">
                        <span>Our Address</span>
                        <a href="#" class="number">66 Broklyant, New York 3269</a>
                    </div>
                </div>
                <!-- single contact information end -->
            </div>
            <!-- social area start -->
            <ul class="social-icons solid-social-icons rounded-social-icons">
                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
            </ul>
            <!-- social area end -->
        </div>
        <!-- mobile menu area start -->
        <div class="mobile-menu-main">
            <nav class="nav-main mainmenu-nav mt--30">
                <ul class="mainmenu metismenu" id="mobile-menu-active">
                    

                    <li>
                        <a href="/" class="main">BERANDA</a>
                    </li>
                    <li class="has-droupdown">
                        <a href="#" class="main">LAYANAN</a>
                        <ul class="submenu mm-collapse">
                            <li><a class="mobile-menu-link" href="{{ route('layanan.konsultan-lingkungan') }}">Konsultan Lingkungan</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('layanan.konsultan-perencanaan') }}">Konsultan Perencanaan</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('layanan.sampling-laboratorary') }}">Sampling Laboratorary</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('layanan.legal-construction') }}">Legal Contruction</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('layanan.informasi-teknologi') }}">Informasi Teknologi</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('layanan.research-training') }}">Research Training</a></li>
                        </ul>
                    </li>
                    <li class="has-droupdown">
                        <a href="#" class="main">BERITA</a>
                        <ul class="submenu mm-collapse">
                            <li><a class="mobile-menu-link" href="{{ route('peraturan') }}">Peraturan</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('blog') }}">Berita</a></li>
                        </ul>
                    </li>
                    <li class="has-droupdown">
                        <a href="#" class="main">KARIR</a>
                        <ul class="submenu mm-collapse">
                            <li><a class="mobile-menu-link" href="{{ route('karir.bisnis-triwala') }}">Bisnis Triwala</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('karir.lowongan-kerja') }}">Lowongan Kerja</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('karir.magang') }}">Magang</a></li>
                            
                            <!-- <li class="has-droupdown third-lvl">
                            <a class="main" href="#">Team</a>
                            <ul class="submenu-third-lvl mm-collapse">
                                <li><a href="{{ route('team-1') }}"></a>Team One</li>
                                <li><a href="{{ route('team-2') }}"></a>Team Two</li>
                                <li><a href="{{ route('team-details') }}"></a>Team Details</li>
                            </ul>
                        </li> -->
                        </ul>
                    </li>
                    <li>
                         <li class="has-droupdown">
                        <a href="#" class="main">CSR</a>
                        <ul class="submenu mm-collapse">
                            <li><a class="mobile-menu-link" href="{{ route('csr.charity') }}">Charity</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('csr.beasiswa-penelitian') }}">Beasiswa Penelitian</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('csr.beasiswa-anak-petani') }}">Beasiswa Anak Petani</a></li>
                            
                        </ul>
                    </li>
                     <li class="has-droupdown">
                        <a href="#" class="main">TENTANG KAMI</a>
                        <ul class="submenu mm-collapse">
                            <li><a class="mobile-menu-link"  href="{{ route('about.profiles') }}">Profile</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('about.experts') }}">Experts</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('about.klien') }}">Klien</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('about.associate-experts') }}">Associate Experts</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('about.user-perizinan') }}">Perizinan</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('about.foto') }}">Galeri</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('about.struktur-organisasi') }}">Struktur Organisasi</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('about.kerja-sama-kegiatan') }}">Kerja Sama Kegiatan</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('about.pelatihan') }}">Pelatihan</a></li>
                            <li><a class="mobile-menu-link" href="{{ route('about.pengalaman-perusahaan') }}">Pengalaman Perusahaan</a></li>
                            
                            <!-- <li class="has-droupdown third-lvl">
                            <a class="main" href="#">Team</a>
                            <ul class="submenu-third-lvl mm-collapse">
                                <li><a href="{{ route('team-1') }}"></a>Team One</li>
                                <li><a href="{{ route('team-2') }}"></a>Team Two</li>
                                <li><a href="{{ route('team-details') }}"></a>Team Details</li>
                            </ul>
                        </li> -->
                        </ul>
                    </li>
                        <a href="{{ route('contact') }}" class="main">HUBUNGI KAMI</a>
                    </li>
                </ul>
            </nav>

        </div>
        <!-- mobile menu area end -->
    </div>
    <!-- tpm-header-area end -->