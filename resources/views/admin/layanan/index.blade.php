<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Layanan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Tetap tema biru AdminLTE */
        .bg-primary {
            background-color: #007bff !important;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0069d9;
            border-color: #0062cc;
        }

        /* Rapiin tombol aksi */
        .aksi {
            display: flex;
            gap: 5px;
            justify-content: center;
            align-items: center;
        }
        .aksi .btn {
            margin: 0;
            padding: 6px 10px;
        }

        /* Styling tabel Data Layanan */
        table.dataTable th {
            background-color: #007bff;
            color: white;
            text-align: center;
            vertical-align: middle;
            padding: 10px;
        }
        table.dataTable td {
            vertical-align: middle;
            padding: 8px 12px;
        }
        table.dataTable tbody tr:hover {
            background-color: #f1f5ff;
        }
        .table-responsive {
            border-radius: 6px;
            overflow: hidden;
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
                <a href="{{ route('admin.dashboard.new') }}" class="nav-link">Dashboard Data Layanan</a>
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
                        <h3 class="card-title">Data Layanan</h3>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('layanans.create') }}" class="btn btn-primary mb-3">
                            <i class="fas fa-plus"></i> Tambah Layanan
                        </a>
                        <div class="table-responsive">
                            <table id="tabel-layanan" class="table table-bordered table-striped">
                                <thead class="text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Judul</th>
                                        <th>Deskripsi Singkat</th>
                                        <th>Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($layanans as $layanan)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $layanan->judul }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($layanan->deskripsi_singkat, 60) }}</td>
                                        <td class="text-center">{{ $layanan->created_at->format('d M Y') }}</td>
                                        <td class="aksi">
                                            <a href="{{ route('layanans.show', $layanan->id) }}" class="btn btn-info btn-sm" title="Lihat"><i class="fas fa-eye"></i></a>
                                            <a href="{{ route('layanans.edit', $layanan->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                            <form action="{{ route('layanans.destroy', $layanan->id) }}" method="POST" class="form-delete d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Belum ada layanan</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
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

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
    $(function () {
        $('#tabel-layanan').DataTable({
            "responsive": true,
            "autoWidth": false
        });
    });

    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session("success") }}',
        confirmButtonColor: '#007bff'
    });
    @endif

    document.querySelectorAll('.form-delete').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin menghapus layanan ini?',
                text: "Data yang dihapus tidak bisa dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });
</script>

</body>
</html>
