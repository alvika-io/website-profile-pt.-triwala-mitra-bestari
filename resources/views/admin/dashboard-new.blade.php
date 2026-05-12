<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- AdminLTE CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { font-family: 'Segoe UI', sans-serif; }
    .navbar { box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
    .time-box { font-weight: 500; font-size: 0.95rem; color: #444; background: #f8f9fa; padding: 6px 14px; border-radius: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); margin-left: 15px; }
    .card-box { border-radius: 16px; padding: 22px; color: white; min-height: 180px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 4px 12px rgba(0,0,0,0.15); transition: all 0.3s ease; margin-bottom: 20px; position: relative; overflow: hidden; }
    .card-box::after { content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.05); pointer-events: none; }
    .card-box:hover { transform: translateY(-6px) scale(1.03); box-shadow: 0 10px 25px rgba(0,0,0,0.25); }
    .card-box h3 { font-size: 2.4rem; font-weight: 800; margin-bottom: 6px; }
    .card-box p { margin: 0; font-size: 1rem; opacity: 0.95; }
    .card-box .icon { font-size: 4rem; opacity: 0.15; position: absolute; right: 20px; bottom: 20px; filter: drop-shadow(0 0 6px rgba(255,255,255,0.2)); }
    .bg-berita { background: linear-gradient(135deg, #007bff, #0056b3); }
    .bg-layanan { background: linear-gradient(135deg, #28a745, #1e7e34); }
    .bg-kegiatan { background: linear-gradient(135deg, #ffc107, #d39e00); color: #212529; }
    .bg-slider { background: linear-gradient(135deg, #17a2b8, #117a8b); }
    .bg-pengalaman { background: linear-gradient(135deg, #6f42c1, #4e2a87); }
    .bg-logo { background: linear-gradient(135deg, #fd7e14, #cc650f); }
    .bg-video { background: linear-gradient(135deg, #20c997, #198f6e); }
    .bg-foto { background: linear-gradient(135deg, #e83e8c, #ad2464); }
    .bg-team { background: linear-gradient(135deg, #ff4d4d, #cc0000); }
    .bg-associate { background: linear-gradient(135deg, #00c6ff, #0072ff); }
    .bg-perizinan { background: linear-gradient(135deg, #8e44ad, #5e3370); }
    .bg-admin { background: linear-gradient(135deg, #2c3e50, #34495e); }
    .bg-lowongan { background: linear-gradient(135deg, #ff9f1c, #ff6f00); }
    .bg-pelatihan { background: linear-gradient(135deg, #16a085, #0e6655); }
    .card-box a { font-weight: bold; text-decoration: none; transition: 0.2s; }
    .card-box a:hover { text-decoration: underline; opacity: 0.9; }
    .logo-table { background-color: rgba(255,255,255,0.12); border-radius: 8px; overflow: hidden; }
    .logo-table table { width: 100%; margin: 0; color: white; font-size: 0.9rem; }
    .logo-table td { padding: 4px 10px; }
    .logo-table tr:nth-child(even) { background-color: rgba(255,255,255,0.08); }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
      <li class="nav-item d-none d-sm-inline-block"><a href="{{ route('admin.dashboard.new') }}" class="nav-link font-weight-bold">Dashboard Admin</a></li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><div class="time-box" id="clockBox"><i class="fas fa-clock mr-1"></i>Loading...</div></li>
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.dashboard.new') }}" class="brand-link text-center">
      <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.8">
      <span class="brand-text font-weight-light">Triwala Admin</span>
    </a>
    <div class="sidebar">
      <nav>
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item"><a href="{{ route('admin.dashboard.new') }}" class="nav-link active"><i class="nav-icon fas fa-home"></i><p>Dashboard</p></a></li>
          <li class="nav-item"><a href="{{ route('berita.index') }}" class="nav-link"><i class="nav-icon fas fa-newspaper"></i><p>Data Berita</p></a></li>
          <li class="nav-item"><a href="{{ route('admin.kategori-berita.index') }}" class="nav-link"><i class="nav-icon fas fa-list"></i><p>Kategori Berita</p></a></li>
          <li class="nav-item"><a href="{{ route('layanans.index') }}" class="nav-link"><i class="nav-icon fas fa-concierge-bell"></i><p>Data Layanan</p></a></li>
          <li class="nav-item"><a href="{{ route('kegiatan.index') }}" class="nav-link"><i class="nav-icon fas fa-calendar-alt"></i><p>Data Kegiatan</p></a></li>
          <li class="nav-item"><a href="{{ route('slider.index') }}" class="nav-link"><i class="nav-icon fas fa-images"></i><p>Data Slider</p></a></li>
          <li class="nav-item"><a href="{{ route('lowongan-pekerjaan.index') }}" class="nav-link"><i class="nav-icon fas fa-briefcase"></i><p>Data Lowongan Kerja</p></a></li>
          <li class="nav-item"><a href="{{ route('pengalaman.index') }}" class="nav-link"><i class="nav-icon fas fa-briefcase"></i><p>Data Pengalaman</p></a></li>
          <li class="nav-item"><a href="{{ route('admin.logos.index') }}" class="nav-link"><i class="nav-icon fas fa-handshake"></i><p>Logo Kerja Sama</p></a></li>
          <li class="nav-item"><a href="{{ route('kerjasamaprograms.index') }}" class="nav-link"><i class="nav-icon fas fa-handshake"></i><p>Kerja Sama Kegiatan</p></a></li>
          <li class="nav-item"><a href="{{ route('galeri_video.index') }}" class="nav-link"><i class="nav-icon fas fa-video"></i><p>Galeri Video</p></a></li>
          <li class="nav-item"><a href="{{ route('galeri_foto.index') }}" class="nav-link"><i class="nav-icon fas fa-image"></i><p>Galeri Foto</p></a></li>
          <li class="nav-item"><a href="{{ route('albums.index') }}" class="nav-link"><i class="nav-icon fas fa-compact-disc"></i><p>Data Album</p></a></li>
          <li class="nav-item"><a href="{{ route('perizinan.index') }}" class="nav-link"><i class="nav-icon fas fa-id-card"></i><p>Data Perizinan</p></a></li>
          <li class="nav-item"><a href="{{ route('team-members.index') }}" class="nav-link"><i class="nav-icon fas fa-users"></i><p>Data Team Members</p></a></li>
          <li class="nav-item"><a href="{{ route('associate-experts.index') }}" class="nav-link"><i class="nav-icon fas fa-user-tie"></i><p>Data Associate Experts</p></a></li>
          <li class="nav-item"><a href="{{ route('data_pelatihans.index') }}" class="nav-link"><i class="nav-icon fas fa-chalkboard-teacher"></i><p>Data Pelatihan</p></a></li>
          <li class="nav-item"><a href="{{ route('admin.pamflets.index') }}" class="nav-link"><i class="nav-icon fas fa-file"></i><p>Data Pamflet Pelatihan</p></a></li>
          <li class="nav-item"><a href="{{ route('admin.admins.index') }}" class="nav-link"><i class="nav-icon fas fa-user-shield"></i><p>Kelola Admin</p></a></li>
          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="nav-link btn btn-link text-left text-white">
                <i class="nav-icon fas fa-sign-out-alt"></i><p>Logout</p>
              </button>
            </form>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content -->
  <div class="content-wrapper">
    <section class="content p-3">
      <div class="container-fluid">
        <h1 class="mb-4 font-weight-bold">Selamat Datang Di Dashboard Admin</h1>

        <div class="row">
          @php
            $cards = [
              ['total'=>$total_berita,'label'=>'Data Berita','icon'=>'fa-newspaper','color'=>'bg-berita','route'=>'berita.index'],
              ['total'=>$total_kategori,'label'=>'Kategori Berita','icon'=>'fa-list','color'=>'bg-kegiatan','route'=>'admin.kategori-berita.index'],
              ['total'=>$total_layanan,'label'=>'Data Layanan','icon'=>'fa-concierge-bell','color'=>'bg-layanan','route'=>'layanans.index'],
              ['total'=>$total_kegiatan,'label'=>'Data Kegiatan','icon'=>'fa-calendar-alt','color'=>'bg-kegiatan','route'=>'kegiatan.index'],
              ['total'=>$total_slider,'label'=>'Data Slider','icon'=>'fa-images','color'=>'bg-slider','route'=>'slider.index'],
              ['total'=>$total_lowongan,'label'=>'Lowongan Kerja','icon'=>'fa-briefcase','color'=>'bg-lowongan','route'=>'lowongan-pekerjaan.index'],
              ['total'=>$total_pengalaman,'label'=>'Data Pengalaman','icon'=>'fa-briefcase','color'=>'bg-pengalaman','route'=>'pengalaman.index'],
              ['total'=>$total_logo,'label'=>'Logo Kerja Sama','icon'=>'fa-handshake','color'=>'bg-logo','route'=>'admin.logos.index'],              
              ['total'=>$total_kerjasama_program,'label'=>'Kerja Sama Kegiatan','icon'=>'fa-handshake','color'=>'bg-logo','route'=>'kerjasamaprograms.index'],
              ['total'=>$total_video,'label'=>'Galeri Video','icon'=>'fa-video','color'=>'bg-video','route'=>'galeri_video.index'],
              ['total'=>$total_foto,'label'=>'Galeri Foto','icon'=>'fa-image','color'=>'bg-foto','route'=>'galeri_foto.index'],
              ['total'=>$total_album,'label'=>'Data Album','icon'=>'fa-compact-disc','color'=>'bg-dark','route'=>'albums.index'],
              ['total'=>$total_perizinan,'label'=>'Data Perizinan','icon'=>'fa-id-card','color'=>'bg-perizinan','route'=>'perizinan.index'],
              [
                'total'=>$total_team,'label'=>'Team Members','icon'=>'fa-users','color'=>'bg-team','route'=>'team-members.index',
                'sub'=>['Experts'=>$total_team_experts,'Technical Team'=>$total_team_technical]
              ],
              ['total'=>$total_associate_experts,'label'=>'Associate Experts','icon'=>'fa-user-tie','color'=>'bg-associate','route'=>'associate-experts.index'],
              ['total'=>$total_pelatihan,'label'=>'Data Pelatihan','icon'=>'fa-chalkboard-teacher','color'=>'bg-pelatihan','route'=>'data_pelatihans.index'],
              ['total'=>$total_admin,'label'=>'Data Admin','icon'=>'fa-user-shield','color'=>'bg-admin','route'=>'admin.admins.index'],
            ];
          @endphp

          @foreach($cards as $card)
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
              <div class="card-box {{ $card['color'] }}">
                <div>
                  <h3 class="counter" data-target="{{ $card['total'] }}">{{ $card['total'] }}</h3>
                  <p>{{ $card['label'] }}</p>
                  @if(isset($card['sub']))
                    <small>Experts: {{ $card['sub']['Experts'] }} | Technical Team: {{ $card['sub']['Technical Team'] }}</small>
                  @endif
                </div>
                <div class="icon"><i class="fas {{ $card['icon'] }}"></i></div>
                <a href="{{ route($card['route']) }}" class="text-white d-block mt-3">Lihat Semua <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
          @endforeach
        </div>

        <!-- Logo Kerja Sama breakdown -->
        <div class="row mt-4">
          <div class="col-md-6">
            <div class="card-box bg-logo">
              <h4>Logo Kerja Sama</h4>
              <div class="logo-table mt-3">
                <table>
                  <tr><td>Universitas</td><td>{{ $total_logo_universitas }}</td></tr>
                  <tr><td>Pemerintah</td><td>{{ $total_logo_pemerintah }}</td></tr>
                  <tr><td>Pelatihan</td><td>{{ $total_logo_pelatihan }}</td></tr>
                  <tr><td>Perusahaan</td><td>{{ $total_logo_perusahaan }}</td></tr>
                </table>
              </div>
              <a href="{{ route('admin.logos.index') }}" class="text-white d-block mt-3">Kelola Logo <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        </div>

      </div>
    </section>
  </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
  function updateClock() {
    const now = new Date();
    const days = ["Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"];
    const months = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];
    const dayName = days[now.getDay()];
    const day = now.getDate();
    const month = months[now.getMonth()];
    const year = now.getFullYear();
    const time = now.toLocaleTimeString("id-ID");
    document.getElementById("clockBox").innerHTML = `<i class="fas fa-clock mr-1"></i> ${dayName}, ${day} ${month} ${year} - ${time}`;
  }
  setInterval(updateClock, 1000);
  updateClock();

  document.querySelectorAll('.counter').forEach(el => {
    let target = +el.getAttribute('data-target');
    let count = 0;
    let step = target / 40;
    let counter = setInterval(() => {
      count += step;
      if (count >= target) {
        el.innerText = target;
        clearInterval(counter);
      } else {
        el.innerText = Math.floor(count);
      }
    }, 30);
  });
</script>
</body>
</html>
