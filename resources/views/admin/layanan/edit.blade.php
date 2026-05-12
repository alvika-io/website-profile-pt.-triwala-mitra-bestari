<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Layanan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .bg-primary {
            background-color: #007bff !important;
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
                <a href="{{ route('admin.dashboard.new') }}" class="nav-link">Dashboard Edit Layanan</a>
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
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard.new') }}" class="nav-link">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('berita.index') }}" class="nav-link active">
                            <i class="nav-icon fas fa-newspaper"></i>
                            <p>Data Berita</p>
                        </a>
                    </li>
                     <li class="nav-item">
                        <a href="{{ route('admin.kategori-berita.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-list"></i>
                            <p>Kategori Berita</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('layanans.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-concierge-bell"></i>
                            <p>Data Layanan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kegiatan.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>Data Kegiatan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('slider.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-images"></i>
                            <p>Data Slider</p>
                        </a>
                    </li>
                     <li class="nav-item">
                        <a href="{{ route('lowongan-pekerjaan.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-briefcase"></i>
                            <p>Data Lowongan Kerja</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pengalaman.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-briefcase"></i>
                            <p>Data Pengalaman</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.logos.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-handshake"></i>
                            <p>Logo Kerja Sama</p>
                        </a>
                    </li>
                                        
                    <li class="nav-item">
                        <a href="{{ route('kerjasamaprograms.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-handshake"></i>
                            <p>Kerja Sama Kegiatan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('galeri_video.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-video"></i>
                            <p>Galeri Video</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('galeri_foto.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-image"></i>
                            <p>Galeri Foto</p>
                        </a>
                    </li> 
                    <li class="nav-item">
                        <a href="{{ route('albums.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-compact-disc"></i>
                            <p>Data Album</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('perizinan.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-id-card"></i>
                            <p>Data Perizinan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('team-members.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Data Team Members</p>
                        </a>
                    </li>
                    <li class="nav-item">
                       <a href="{{ route('associate-experts.index') }}" class="nav-link">
                           <i class="nav-icon fas fa-user-tie"></i>
                           <p>Data Associate Experts</p>
                      </a>
                    </li>
                     <li class="nav-item">
                        <a href="{{ route('data_pelatihans.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-chalkboard-teacher"></i>
                            <p>Data Pelatihan</p>
                        </a>
                    </li>
                     <li class="nav-item">
                        <a href="{{ route('admin.pamflets.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-file"></i>
                            <p>Data Pamflet Pelatihan</p>
                        </a>
                    </li>
                      <li class="nav-item">
                        <a href="{{ route('admin.admins.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-user-shield"></i>
                            <p>Kelola Admin</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link text-left text-white">
                                <i class="nav-icon fas fa-sign-out-alt"></i>
                                <p>Logout</p>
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
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title">Edit Layanan</h3>
                    </div>
                    <div class="card-body">

                        {{-- TAMPILKAN ERROR VALIDASI --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form id="form-edit-layanan" action="{{ route('layanans.update', $layanan->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label>Judul</label>
                                <input type="text" name="judul" class="form-control" value="{{ $layanan->judul }}" required>
                            </div>

                            <div class="mb-3">
                                <label>Deskripsi Singkat</label>
                                <textarea name="deskripsi_singkat" class="form-control">{{ $layanan->deskripsi_singkat }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label>Cover Lama</label><br>
                                @if ($layanan->cover)
                                    <img src="{{ asset('storage/' . $layanan->cover) }}" class="img-fluid mb-2" style="max-width:150px;"><br>
                                @endif
                                <label>Cover Baru (jika ingin ganti)</label>
                                <input type="file" name="cover" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('layanans.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>

                    </div>
                </div>
            </div>
        </section>
    </div>

</div>

<script>
    document.getElementById('form-edit-layanan').addEventListener('submit', function(e) {
        e.preventDefault(); // Hindari submit langsung

        Swal.fire({
            title: 'Yakin ingin mengupdate layanan ini?',
            text: "Perubahan akan disimpan permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, update!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit(); // Submit form jika dikonfirmasi
            }
        });
    });
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
