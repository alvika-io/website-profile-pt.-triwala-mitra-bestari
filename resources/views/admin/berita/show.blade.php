<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Berita</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .bg-primary { background-color: #007bff !important; }
        .card { border-top: 3px solid #007bff; border-radius: 8px; }
        img.preview-image, .img-fluid, .img-thumbnail { border-radius: 6px; }
        .btn-secondary { background-color: #6c757d; border-color: #6c757d; }
        .btn-secondary:hover { background-color: #5a6268; border-color: #545b62; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('admin.dashboard.new') }}" class="nav-link">Dashboard Detail Berita</a>
            </li>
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
                    <li class="nav-item"><a href="{{ route('admin.dashboard.new') }}" class="nav-link"><i class="nav-icon fas fa-home"></i><p>Dashboard</p></a></li>
                    <li class="nav-item"><a href="{{ route('berita.index') }}" class="nav-link active"><i class="nav-icon fas fa-newspaper"></i><p>Data Berita</p></a></li>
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
                            <button type="submit" class="nav-link btn btn-link text-left text-white"><i class="nav-icon fas fa-sign-out-alt"></i><p>Logout</p></button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <section class="content p-3">
            <div class="container-fluid">
                <div class="card shadow-sm mt-4">
                    <div class="card-body">

                        <div class="mb-3">
                            <strong>Judul:</strong>
                            <p>{{ $berita->judul }}</p>
                        </div>

                        @if ($berita->tags)
                        <div class="mb-3">
                            <strong>Tags:</strong>
                            <p>{{ $berita->tags }}</p>
                        </div>
                        @endif

                        @if ($berita->subjudul)
                        <div class="mb-3">
                            <strong>Sub Judul:</strong>
                            <p>{{ $berita->subjudul }}</p>
                        </div>
                        @endif

                        @if($berita->kategori)
                        <div class="mb-3">
                            <strong>Kategori:</strong>
                            <p>{{ $berita->kategori->nama }}</p>
                        </div>
                        @endif

                        <div class="mb-3">
                            <strong>Tanggal:</strong>
                            <p>{{ \Carbon\Carbon::parse($berita->tanggal)->format('d M Y') }}</p>
                        </div>

                        <div class="mb-3">
                            <strong>Cover:</strong><br>
                            @if ($berita->cover)
                                <img src="{{ asset('storage/' . $berita->cover) }}" alt="Cover" class="img-fluid mt-2" style="max-width: 250px;">
                            @else
                                <p class="text-muted">Tidak ada cover</p>
                            @endif
                        </div>

                        <div class="mb-3">
                            <strong>Gambar Tambahan:</strong><br>
                            @php
                                $gambarTambahan = is_array($berita->gambar_tambahan) 
                                    ? $berita->gambar_tambahan 
                                    : json_decode($berita->gambar_tambahan, true);
                            @endphp
                            @if (!empty($gambarTambahan))
                                @foreach ($gambarTambahan as $gambar)
                                    <img src="{{ asset('storage/' . $gambar) }}" alt="Gambar Tambahan" class="img-thumbnail me-2 mt-2" style="max-width: 150px;">
                                @endforeach
                            @else
                                <p class="text-muted">Tidak ada gambar tambahan</p>
                            @endif
                        </div>

                        <div class="mb-3">
                            <strong>Konten:</strong>
                            <p>{!! nl2br(e($berita->konten)) !!}</p>
                        </div>

                        <a href="{{ route('berita.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>

                    </div>
                </div>
            </div>
        </section>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
