<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Album - {{ $album->nama }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        .media-card { 
            transition: transform 0.25s, box-shadow 0.25s; 
            cursor: pointer; 
            border-radius: 10px; 
            overflow: hidden;
        }
        .media-card:hover { 
            transform: translateY(-6px); 
            box-shadow: 0 6px 16px rgba(0,0,0,0.18); 
        }
        .media-img, .media-video {
            width: 100%; 
            height: 200px; 
            object-fit: cover; 
        }
        .card-body small { 
            color: #6c757d; 
            font-size: 0.85rem;
        }
        .section-title { 
            margin-top: 25px; 
            margin-bottom: 15px; 
            font-weight: 600; 
            font-size: 1.2rem; 
            color: #007bff; 
            border-left: 4px solid #007bff; 
            padding-left: 10px;
        }
        .filter-btn { 
            margin-right: 8px; 
            border-radius: 20px; 
            padding: 6px 16px; 
            font-size: 0.9rem; 
        }
        .album-meta p {
            margin-bottom: 6px;
        }
        .album-meta strong {
            color: #495057;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('albums.index') }}" class="nav-link"><i class="fas fa-arrow-left"></i> Kembali ke Data Album</a>
            </li>
        </ul>
    </nav>

    <!-- Sidebar (sama persis kaya index) -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('admin.dashboard.new') }}" class="brand-link text-center">
            <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.8">
            <span class="brand-text font-weight-light">Triwala Admin</span>
        </a>
        <div class="sidebar">
            <nav>
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item"><a href="{{ route('admin.dashboard.new') }}" class="nav-link"><i class="nav-icon fas fa-home"></i><p>Dashboard</p></a></li>
                    <li class="nav-item"><a href="{{ route('berita.index') }}" class="nav-link"><i class="nav-icon fas fa-newspaper"></i><p>Data Berita</p></a></li>
                    <li class="nav-item"><a href="{{ route('admin.kategori-berita.index') }}" class="nav-link"><i class="nav-icon fas fa-list"></i><p>Kategori Berita</p></a></li>
                    <li class="nav-item"><a href="{{ route('layanans.index') }}" class="nav-link"><i class="nav-icon fas fa-concierge-bell"></i><p>Data Layanan</p></a></li>
                    <li class="nav-item"><a href="{{ route('kegiatan.index') }}" class="nav-link"><i class="nav-icon fas fa-calendar-alt"></i><p>Data Kegiatan</p></a></li>
                    <li class="nav-item"><a href="{{ route('slider.index') }}" class="nav-link"><i class="nav-icon fas fa-images"></i><p>Data Slider</p></a></li>
                     <li class="nav-item"><a href="{{ route('lowongan-pekerjaan.index') }}" class="nav-link"><i class="nav-icon fas fa-briefcase"></i><p>Data Lowongan Kerja</p></a></li>
                    <li class="nav-item"><a href="{{ route('pengalaman.index') }}" class="nav-link"><i class="nav-icon fas fa-briefcase"></i><p>Data Pengalaman</p></a></li>
                    <li class="nav-item"><a href="{{ route('admin.logos.index') }}" class="nav-link"><i class="nav-icon fas fa-handshake"></i><p>Logo Kerja Sama</p></a></li
                   <li class="nav-item"><a href="{{ route('kerjasamaprograms.index') }}" class="nav-link"><i class="nav-icon fas fa-handshake"></i><p>Kerja Sama Kegiatan</p></a></li>
                    <li class="nav-item"><a href="{{ route('galeri_video.index') }}" class="nav-link"><i class="nav-icon fas fa-video"></i><p>Galeri Video</p></a></li>
                    <li class="nav-item"><a href="{{ route('galeri_foto.index') }}" class="nav-link"><i class="nav-icon fas fa-image"></i><p>Galeri Foto</p></a></li>
                    <li class="nav-item"><a href="{{ route('albums.index') }}" class="nav-link active"><i class="nav-icon fas fa-compact-disc"></i><p>Data Album</p></a></li>
                    <li class="nav-item"><a href="{{ route('perizinan.index') }}" class="nav-link"><i class="nav-icon fas fa-id-card"></i><p>Data Perizinan</p></a></li>
                    <li class="nav-item"><a href="{{ route('team-members.index') }}" class="nav-link"><i class="nav-icon fas fa-users"></i><p>Data Team Members</p></a></li>
                    <li class="nav-item"><a href="{{ route('associate-experts.index') }}" class="nav-link"><i class="nav-icon fas fa-user-tie"></i><p>Data Associate Experts</p></a></li>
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

    <!-- Content Wrapper -->
    <div class="content-wrapper p-3">
        <div class="container-fluid">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title"><i class="fas fa-compact-disc"></i> Detail Album: {{ $album->nama }}</h3>
                </div>
                <div class="card-body">
                    
                    <!-- Info Album -->
                    <div class="album-meta mb-4">
                        <p><strong>Nama Album:</strong> {{ $album->nama }}</p>
                        <p><strong>Tahun:</strong> {{ $album->tahun }}</p>
                        <p><strong>Dibuat:</strong> {{ $album->created_at ? $album->created_at->format('d M Y') : '-' }}</p>
                    </div>

                    <!-- Filter Buttons -->
                    <div class="mb-4">
                        <button class="btn btn-primary filter-btn" onclick="filterMedia('all')"><i class="fas fa-th"></i> Semua</button>
                        <button class="btn btn-success filter-btn" onclick="filterMedia('foto')"><i class="fas fa-image"></i> Foto</button>
                        <button class="btn btn-warning filter-btn" onclick="filterMedia('video')"><i class="fas fa-video"></i> Video</button>
                    </div>

                    <!-- Foto -->
                    <h4 class="section-title"><i class="fas fa-image"></i> Foto</h4>
                    <div class="row" id="foto-section">
                        @forelse($fotos as $foto)
                            <div class="col-md-3 col-sm-6 mb-4 media-item foto">
                                <div class="card media-card h-100">
                                    <img src="{{ asset('storage/' . $foto->path_foto) }}" alt="{{ $foto->judul }}" class="media-img">
                                    <div class="card-body text-center"><small>{{ $foto->judul }}</small></div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12"><p class="text-muted">Tidak ada foto di album ini.</p></div>
                        @endforelse
                    </div>

                    <!-- Video -->
                    <h4 class="section-title"><i class="fas fa-video"></i> Video</h4>
                    <div class="row" id="video-section">
                        @forelse($videos as $video)
                            <div class="col-md-3 col-sm-6 mb-4 media-item video">
                                <div class="card media-card h-100">
                                    @if(preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/))([\w-]{11})/', $video->link_video, $matches))
                                        <iframe class="media-video"
                                                src="https://www.youtube.com/embed/{{ $matches[1] }}"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen>
                                        </iframe>
                                    @else
                                        <video class="media-video" controls>
                                            <source src="{{ $video->link_video }}" type="video/mp4">
                                            Browser Anda tidak mendukung video.
                                        </video>
                                    @endif
                                    <div class="card-body text-center">
                                        <small>{{ $video->judul }}</small>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12"><p class="text-muted">Tidak ada video di album ini.</p></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
    function filterMedia(type) {
        if(type === 'all') {
            $('.media-item').show();
        } else if(type === 'foto') {
            $('.media-item').hide();
            $('.media-item.foto').show();
        } else if(type === 'video') {
            $('.media-item').hide();
            $('.media-item.video').show();
        }
    }
</script>

</body>
</html>
