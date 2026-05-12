<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Galeri Video - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('galeri_video.index') }}" class="nav-link">Edit Galeri Video</a>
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
                <div class="row">
                    <!-- Form Edit -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h3 class="card-title">Edit Galeri Video</h3>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('galeri_video.update', $galeri_video->id) }}" method="POST" id="formEditVideo">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group mb-3">
                                        <label>Judul Video</label>
                                        <input type="text" name="judul" value="{{ $galeri_video->judul }}" class="form-control" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Link Video (YouTube/Vimeo)</label>
                                        <input type="url" name="link_video" value="{{ $galeri_video->link_video }}" class="form-control" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Album</label>
                                        <select name="album_id" class="form-control">
                                            <option value="">-- Pilih Album --</option>
                                            @foreach($albums as $album)
                                                <option value="{{ $album->id }}" {{ $galeri_video->album_id == $album->id ? 'selected' : '' }}>
                                                    {{ $album->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control">{{ $galeri_video->deskripsi }}</textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Update</button>
                                    <a href="{{ route('galeri_video.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Video -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h3 class="card-title">Preview Video</h3>
                            </div>
                            <div class="card-body text-center">
                                @php
                                    function getYoutubeId($url) {
                                        if (strpos($url, 'youtu.be/') !== false) {
                                            return substr(parse_url($url, PHP_URL_PATH), 1);
                                        }
                                        parse_str(parse_url($url, PHP_URL_QUERY), $query);
                                        return $query['v'] ?? null;
                                    }

                                    function getVimeoId($url) {
                                        if (preg_match('/vimeo\.com\/(\d+)/', $url, $matches)) {
                                            return $matches[1];
                                        }
                                        return null;
                                    }

                                    $youtubeId = getYoutubeId($galeri_video->link_video);
                                    $vimeoId = getVimeoId($galeri_video->link_video);
                                @endphp

                                @if ($youtubeId)
                                    <iframe width="100%" height="200" src="https://www.youtube.com/embed/{{ $youtubeId }}" frameborder="0" allowfullscreen></iframe>
                                @elseif ($vimeoId)
                                    <iframe src="https://player.vimeo.com/video/{{ $vimeoId }}" width="100%" height="200" frameborder="0" allowfullscreen></iframe>
                                @else
                                    <p class="text-muted">Preview tidak tersedia. Pastikan link dari YouTube atau Vimeo.</p>
                                @endif
                            </div>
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
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: {!! json_encode(session('success')) !!},
                confirmButtonColor: '#28a745'
            });
        @endif

        @if($errors->any())
            let errorMessages = '';
            @foreach ($errors->all() as $error)
                errorMessages += "{{ $error }}\n";
            @endforeach
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan!',
                html: errorMessages.replace(/\n/g, '<br>'),
                confirmButtonColor: '#d33'
            });
        @endif

        document.getElementById('formEditVideo').addEventListener('submit', function (e) {
            e.preventDefault();
            const judul = this.judul.value.trim();
            const link = this.link_video.value.trim();
            if (!judul || !link) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi Gagal!',
                    text: 'Judul dan Link Video wajib diisi.',
                    confirmButtonColor: '#ffc107'
                });
                return;
            }
            const youtubeRegex = /^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.be)\/.+$/;
            const vimeoRegex = /^(https?:\/\/)?(www\.)?vimeo\.com\/.+$/;
            if (youtubeRegex.test(link) || vimeoRegex.test(link)) {
                Swal.fire({
                    icon: 'question',
                    title: 'Konfirmasi',
                    text: 'Yakin ingin memperbarui video ini?',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, update',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#d33'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Link Tidak Valid!',
                    text: 'Masukkan link YouTube atau Vimeo yang benar.',
                    confirmButtonColor: '#d33'
                });
            }
        });
    });
</script>
</body>
</html>
