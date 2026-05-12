<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Lowongan Pekerjaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .bg-primary { background-color: #007bff !important; }
        .btn-primary { background-color: #007bff; border-color: #007bff; }
        .btn-primary:hover { background-color: #0069d9; border-color: #0062cc; }
        .btn-secondary { background-color: #6c757d; border-color: #6c757d; color: white; }
        .btn-secondary:hover { background-color: #5a6268; border-color: #545b62; }
        .card { border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('lowongan-pekerjaan.index') }}" class="nav-link">Tambah Lowongan Pekerjaan</a>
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

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <section class="content p-3">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title">Tambah Lowongan Pekerjaan</h3>
                    </div>
                    <div class="card-body">
                        <form id="lowonganForm" action="{{ route('lowongan-pekerjaan.store') }}" method="POST">
                            @csrf
                            
                            <div class="form-group">
                                <label for="judul">Judul</label>
                                <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="posisi">Posisi</label>
                                <input type="text" name="posisi" id="posisi" class="form-control" value="{{ old('posisi') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="jenis_pekerjaan">Jenis Pekerjaan</label>
                                <select name="jenis_pekerjaan" id="jenis_pekerjaan" class="form-control" required>
                                    <option value="">-- Pilih Jenis --</option>
                                   <option value="Waktu Penuh" {{ old('jenis_pekerjaan') == 'Waktu Penuh' ? 'selected' : '' }}>Waktu Penuh</option>
<option value="Paruh Waktu" {{ old('jenis_pekerjaan') == 'Paruh Waktu' ? 'selected' : '' }}>Paruh Waktu</option>

                    
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="lokasi">Lokasi</label>
                                <input type="text" name="lokasi" id="lokasi" class="form-control" value="{{ old('lokasi') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="deskripsi">Deskripsi</label>
                                <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi') }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="persyaratan">Persyaratan</label>
                                <textarea name="persyaratan" id="persyaratan" class="form-control" rows="4" required>{{ old('persyaratan') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                            <a href="{{ route('lowongan-pekerjaan.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>

</div>

<script>
document.getElementById('lowonganForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const judul = document.getElementById('judul').value.trim();
    const posisi = document.getElementById('posisi').value.trim();
    const jenis = document.getElementById('jenis_pekerjaan').value.trim();
    const lokasi = document.getElementById('lokasi').value.trim();
    const deskripsi = document.getElementById('deskripsi').value.trim();
    const persyaratan = document.getElementById('persyaratan').value.trim();

    if (!judul || !posisi || !jenis || !lokasi || !deskripsi || !persyaratan) {
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: 'Semua field wajib diisi.',
            confirmButtonColor: '#007bff'
        });
        return;
    }

    Swal.fire({
        title: 'Yakin ingin menambahkan lowongan ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Simpan!',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#007bff',
        cancelButtonColor: '#d33'
    }).then((result) => {
        if (result.isConfirmed) {
            this.submit();
        }
    });
});
</script>

</body>
</html>
