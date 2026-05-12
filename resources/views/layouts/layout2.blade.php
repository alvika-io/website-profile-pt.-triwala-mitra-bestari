<!DOCTYPE html>
<html lang="en">
    

<x-head/>

<body @php echo (isset($bodyClass) ? 'class="' . $bodyClass .'"': '');@endphp>

    <!-- tpm-header-area start -->

    <header class="tmp-header-area-start header-two header-four header--sticky"id="mainHeader">
        <!-- header mid area start -->
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-mida-area style-two ">
                        <div class="logo-area-start flex items-center">
                            <a href="/">
                              
                              <img src="{{ asset('assets/images/logo/logo triwala no bg.png') }}" 
     alt="logo" 
     style="width: 80px; height: auto; object-fit: contain; padding-left: 22px;" 
     class="logo-img">



                            </a>
                        </div>
                     
                        <div class="header-nav main-nav-one">
                            <x-menuList/>
                        </div>
                 

                     
                     <div class="actions-area" style="display: flex; align-items: center; gap: 12px; padding-right: 12px;">

  <a href="/kontak" class="tmp-btn btn-primary" 
     style="font-size: 15px; padding: 8px 18px; border-radius: 8px;">
     Hubungi Kami
  </a>

  <div class="tmp-side-collups-area" id="side-collups" style="padding: 6px;">
    <svg width="19" height="15" viewBox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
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
 

    </header>
 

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
    <x-sidebar/>
    

    @yield('content')

   

    <div id="overlay_every-where" data-tmp-cursor="md text-black dark:text-white opacity-10" data-tmp-cursor-icon="fa-regular fa-x fa-fw"></div>

    <x-loader/>

   <x-scripts/>

   @yield('scripts')


   <script>
    let lastScrollTop = 0;
    const header = document.getElementById('mainHeader');
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    
        if(scrollTop > lastScrollTop){
            // scroll ke bawah → sembunyikan
            header.style.transform = 'translateY(-100%)';
            header.style.transition = 'transform 0.3s ease';
        } else {
            // scroll ke atas → munculkan
            header.style.transform = 'translateY(0)';
            header.style.transition = 'transform 0.3s ease';
        }
    
        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; // untuk mobile
    });
    </script>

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