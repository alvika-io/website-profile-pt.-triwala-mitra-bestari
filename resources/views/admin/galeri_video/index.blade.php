@php
function getYoutubeId($url) {
    if (strpos($url, 'youtu.be/') !== false) {
        return substr(parse_url($url, PHP_URL_PATH), 1);
    }
    parse_str(parse_url($url, PHP_URL_QUERY), $query);
    return $query['v'] ?? null;
}
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Galeri Video</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Warna utama */
        .bg-primary { background-color: #007bff !important; }
        .btn-primary { background-color: #007bff; border-color: #007bff; }
        .btn-primary:hover { background-color: #0069d9; border-color: #0062cc; }

        /* Card video */
        .card-video { 
            transition: transform .2s, box-shadow .2s; 
            border-radius: 8px; 
            overflow: hidden; 
        }
        .card-video:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 6px 16px rgba(0,0,0,0.15); 
        }

        /* Judul video */
        .card-header h5 { 
            font-size: 1rem; 
            font-weight: 600; 
            color: #333; 
        }

        /* Konten video */
        .video-thumb, .video-iframe { 
            width: 100%; 
            height: 200px; 
            border-radius: 6px; 
            object-fit: cover;
        }

        /* Footer tombol */
        .card-footer .btn { 
            border-radius: 6px; 
            padding: 4px 10px; 
        }
        .card-footer { 
            background: #f8f9fa; 
        }

        /* Teks tanggal */
        .card-body p { 
            font-size: 0.85rem; 
            color: #666; 
        }

        /* Tombol tambah */
        .btn-primary.mb-3 { 
            border-radius: 6px; 
            font-weight: 500; 
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('galeri_video.index') }}" class="nav-link font-weight-bold">Dashboard Data Galeri Video</a>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('admin.dashboard.new') }}" class="brand-link text-center">
            <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" 
                 alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.8">
            <span class="brand-text font-weight-light">Triwala Admin</span>
        </a>
        <div class="sidebar">
            <nav>
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <!-- Sidebar urutannya tetap -->
                    <li class="nav-item"><a href="{{ route('admin.dashboard.new') }}" class="nav-link"><i class="nav-icon fas fa-home"></i><p>Dashboard</p></a></li>
                    <li class="nav-item"><a href="{{ route('berita.index') }}" class="nav-link"><i class="nav-icon fas fa-newspaper"></i><p>Data Berita</p></a></li>
                    <li class="nav-item"><a href="{{ route('admin.kategori-berita.index') }}" class="nav-link"><i class="nav-icon fas fa-list"></i><p>Kategori Berita</p></a></li>
                    <li class="nav-item"><a href="{{ route('layanans.index') }}" class="nav-link"><i class="nav-icon fas fa-concierge-bell"></i><p>Data Layanan</p></a></li>
                    <li class="nav-item"><a href="{{ route('kegiatan.index') }}" class="nav-link"><i class="nav-icon fas fa-calendar-alt"></i><p>Data Kegiatan</p></a></li>
                    <li class="nav-item"><a href="{{ route('slider.index') }}" class="nav-link"><i class="nav-icon fas fa-images"></i><p>Data Slider</p></a></li>
                    <li class="nav-item"><a href="{{ route('lowongan-pekerjaan.index') }}" class="nav-link"><i class="nav-icon fas fa-briefcase"></i><p>Data Lowongan Kerja</p></a></li>
                    <li class="nav-item"><a href="{{ route('pengalaman.index') }}" class="nav-link"><i class="nav-icon fas fa-briefcase"></i><p>Data Pengalaman</p></a></li>
                    <li class="nav-item"><a href="{{ route('admin.logos.index') }}" class="nav-link"><i class="nav-icon fas fa-handshake"></i><p>Logo Kerja Sama</p></a></li>
                     <li class="nav-item"><a href="{{ route('kerjasamaprograms.index') }}" class="nav-link"><i class="nav-icon fas fa-handshake"></i><p>Kerja Sama Kegiatan</p></a></li>
                    <li class="nav-item"><a href="{{ route('galeri_video.index') }}" class="nav-link active"><i class="nav-icon fas fa-video"></i><p>Galeri Video</p></a></li>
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

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <section class="content p-3">
            <div class="container-fluid">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title"><i class="fas fa-video me-2"></i> Data Galeri Video</h3>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('galeri_video.create') }}" class="btn btn-primary mb-3">
                            <i class="fas fa-plus"></i> Tambah Video
                        </a>
                        <div class="row">
                            @forelse($videos as $video)
                                @php $youtubeId = getYoutubeId($video->link_video); @endphp
                                <div class="col-md-4 col-sm-6 mb-4">
                                    <div class="card card-video h-100">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0 text-truncate" title="{{ $video->judul }}">{{ $video->judul }}</h5>
                                        </div>
                                        <div class="card-body text-center">
                                            @if($youtubeId)
                                                <iframe class="video-iframe" 
                                                    src="https://www.youtube.com/embed/{{ $youtubeId }}" 
                                                    frameborder="0" 
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                                    allowfullscreen>
                                                </iframe>
                                            @else
                                                <video class="video-thumb" controls 
                                                    @if($video->thumbnail) poster="{{ asset('storage/'.$video->thumbnail) }}" @endif>
                                                    <source src="{{ asset('storage/'.$video->path_video) }}" type="video/mp4">
                                                    Browser Anda tidak mendukung video.
                                                </video>
                                            @endif
                                            <p class="mt-2"><i class="fas fa-calendar-alt"></i> {{ $video->created_at->format('d M Y') }}</p>
                                        </div>
                                        <div class="card-footer d-flex justify-content-between">
                                            <a href="{{ route('galeri_video.show', $video->id) }}" class="btn btn-info btn-sm" title="Detail"><i class="fas fa-eye"></i></a>
                                            <a href="{{ route('galeri_video.edit', $video->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                            <form action="{{ route('galeri_video.destroy', $video->id) }}" method="POST" class="form-delete d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-info text-center">Belum ada video</div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
@if(session('success'))
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '{{ session("success") }}',
    confirmButtonColor: '#007bff'
});
@endif

// Konfirmasi hapus
document.querySelectorAll('.form-delete').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Yakin ingin menghapus video ini?',
            text: "Data yang dihapus tidak bisa dikembalikan.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => { if (result.isConfirmed) this.submit(); });
    });
});
</script>

</body>
</html>
