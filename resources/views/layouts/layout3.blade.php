<!DOCTYPE html>
<html lang="en">

<x-head/>

<body @php echo (isset($bodyClass) ? 'class="' . $bodyClass .'"': '');@endphp>

    <!-- tpm-header-area start -->
    <!-- tpm-header-area start -->
    <header class="tmp-header-area-start header-two header-four header--sticky">
        <!-- header-top start -->
        
        <!-- header-top end -->
        <!-- header mid area start -->
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-mida-area style-two ">
                        <div class="logo-area-start flex items-center">
                            <a href="/">
                              <img src="{{ asset('assets/images/logo/logo triwala no bg.png') }}" 
     alt="logo" 
     style="width: 80px; height: auto; object-fit: contain; padding-left: 20px;" 
     class="logo-img">

     
<style>
.logo-area-start img {
    max-width: 150px !important;
    width: auto !important;
}
</style>


                            </a>
                        </div>
                        

                        <div class="header-nav main-nav-one">
                            <x-menuList/>
                        </div>
                        <!-- <a href="#" class="tmp-btn btn-primary">Get Consulting</a> -->
                        <div class="actions-area">

                            <a href="/contact" class="tmp-btn btn-primary">Hubungi Kami</a>
                                  <div class="tmp-side-collups-area" id="side-collups">
                                <svg width="20" height="16" viewBox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect y="14" width="20" height="2" fill="#fff"></rect>
                                    <rect y="7" width="20" height="2" fill="#fff"></rect>
                                    <rect width="20" height="2" fill="#fff"></rect>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- header mid area end -->

    </header>
    <!-- tpm-header-area end -->

    <x-sidebar/>
    <!-- tpm-header-area end -->

     <!-- Start Breadcrumb area  -->
     {{-- <div class="breadcrumb-area bg_image tmp-section-gap breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-inner text-center">
                        <h1 class="title split-collab">nothing</h1>
                        <ul class="page-list">
                            <li class="tmp-breadcrumb-item"><a href="/">Home</a></li>
                            <li class="icon"><i class="fa-solid fa-angle-right"></i></li>
                            <li class="tmp-breadcrumb-item active">do not </li>
                        </ul>
                        <div class="circle-1"></div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- End Breadcrumb area  -->
    <!-- End Breadcrumb area  -->

    @yield('content')

    <!-- {{-- <x-footer1/> --}} -->

    <div id="overlay_every-where" data-tmp-cursor="md text-black dark:text-white opacity-10" data-tmp-cursor-icon="fa-regular fa-x fa-fw"></div>

    <x-loader/>

   <x-scripts/>

   @yield('scripts')

       <style>
 .tmp-header-area-start {
    padding: 0 !important;     /* hilangkan padding */
    margin-top: -10px;         /* geser ke atas, atur nilainya sesuai selera */
}
.header-mida-area {
    display: flex;
    align-items: center;     /* biar logo + nav + button sejajar */
    justify-content: space-between;
    padding: 6px 0;          /* atur tinggi total navbar */
}

.tmp-header-area-start.header-two .header-mida-area.style-two {
    display: flex
;
    align-items: center;
    justify-content: space-between;
    padding: 10px 0;
}

       
</style>

<!-- Tambahkan jQuery & DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
  $(document).ready(function() {
    $('#expertsTable').DataTable({
      responsive: true,
      pageLength: 5,         // default tampil 5 data per halaman
      lengthMenu: [5, 10, 25, 50, 100], // pilihan jumlah data
      language: {
        search: "Cari:",
        lengthMenu: "Tampilkan _MENU_ data",
        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
        paginate: {
          first: "Pertama",
          last: "Terakhir",
          next: "›",
          previous: "‹"
        }
      }
    });
  });
</script>

<script>
  $(document).ready(function() {
    $('#TecTable').DataTable({
      responsive: true,
      pageLength: 5,         // default tampil 5 data per halaman
      lengthMenu: [5, 10, 25, 50, 100], // pilihan jumlah data
      language: {
        search: "Cari:",
        lengthMenu: "Tampilkan _MENU_ data",
        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
        paginate: {
          first: "Pertama",
          last: "Terakhir",
          next: "›",
          previous: "‹"
        }
      }
    });
  });
</script>

<!-- SwiperJS -->



<script>
  var swiper = new Swiper(".partnerSwiper", {
    slidesPerView: 1, /* 1 card per kategori */
    spaceBetween: 30,
    loop: true,
    pagination: {
      el: ".partnerSwiper .swiper-pagination", // biar ga bentrok
      clickable: true,
    },
    navigation: {
      nextEl: ".partnerSwiper .swiper-button-next",
      prevEl: ".partnerSwiper .swiper-button-prev",
    },
  });
</script>


</body>

</html>