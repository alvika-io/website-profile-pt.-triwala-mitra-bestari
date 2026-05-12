<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Team Members</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .bg-primary { background-color: #007bff !important; }
        .btn-primary { background-color: #007bff; border-color: #007bff; }
        .btn-primary:hover { background-color: #0069d9; border-color: #0062cc; }
        .aksi { display: flex; gap: 5px; justify-content: center; align-items: center; }
        .aksi .btn { margin: 0; padding: 6px 10px; }
        table.dataTable th { background-color: #007bff; color: white; text-align: center; vertical-align: middle; padding: 10px; }
        table.dataTable td { vertical-align: middle; padding: 8px 12px; }
        table.dataTable tbody tr:hover { background-color: #f1f5ff; }
        .table-responsive { border-radius: 6px; overflow: hidden; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('admin.dashboard.new') }}" class="nav-link">Dashboard Data Team Members</a>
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
                        <h3 class="card-title">Data Team Members</h3>
                    </div>
                    <div class="card-body">

                        <a href="{{ route('team-members.create') }}" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Tambah Member</a>

                        <!-- Tabs -->
                        <ul class="nav nav-tabs mb-3" id="teamTab" role="tablist">
                          <li class="nav-item">
                            <a class="nav-link active" id="all-tab" data-toggle="tab" href="#all" role="tab">All Members</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" id="experts-tab" data-toggle="tab" href="#experts" role="tab">Experts</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" id="technical-tab" data-toggle="tab" href="#technical" role="tab">Technical Team</a>
                          </li>
                        </ul>

                        <div class="tab-content">
                            <!-- All Members Table -->
                            <div class="tab-pane fade show active" id="all" role="tabpanel">
                                <h5>Experts</h5>
                                <div class="table-responsive mb-4">
                                    <table id="table-all-experts" class="table table-bordered table-striped">
                                        <thead class="text-center">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Keahlian</th>
                                                <th>Pengalaman</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($experts as $member)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>{{ $member->nama }}</td>
                                                <td>{{ $member->keahlian }}</td>
                                                <td>{{ \Illuminate\Support\Str::limit($member->pengalaman, 60) }}</td>
                                                <td class="aksi">
                                                    <a href="{{ route('team-members.edit', $member->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                                    <form action="{{ route('team-members.destroy', $member->id) }}" method="POST" class="form-delete d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Belum ada Experts</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <h5>Technical Team</h5>
                                <div class="table-responsive">
                                    <table id="table-all-technical" class="table table-bordered table-striped">
                                        <thead class="text-center">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Keahlian</th>
                                                <th>Pengalaman</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($technicalTeam as $member)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>{{ $member->nama }}</td>
                                                <td>{{ $member->keahlian }}</td>
                                                <td>{{ \Illuminate\Support\Str::limit($member->pengalaman, 60) }}</td>
                                                <td class="aksi">
                                                    <a href="{{ route('team-members.edit', $member->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                                    <form action="{{ route('team-members.destroy', $member->id) }}" method="POST" class="form-delete d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Belum ada Technical Team</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Experts Table -->
                            <div class="tab-pane fade" id="experts" role="tabpanel">
                                <div class="table-responsive">
                                    <table id="table-experts" class="table table-bordered table-striped">
                                        <thead class="text-center">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Keahlian</th>
                                                <th>Pengalaman</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($experts as $member)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>{{ $member->nama }}</td>
                                                <td>{{ $member->keahlian }}</td>
                                                <td>{{ \Illuminate\Support\Str::limit($member->pengalaman, 60) }}</td>
                                                <td class="aksi">
                                                    <a href="{{ route('team-members.edit', $member->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                                    <form action="{{ route('team-members.destroy', $member->id) }}" method="POST" class="form-delete d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Belum ada Experts</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Technical Team Table -->
                            <div class="tab-pane fade" id="technical" role="tabpanel">
                                <div class="table-responsive">
                                    <table id="table-technical" class="table table-bordered table-striped">
                                        <thead class="text-center">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Keahlian</th>
                                                <th>Pengalaman</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($technicalTeam as $member)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>{{ $member->nama }}</td>
                                                <td>{{ $member->keahlian }}</td>
                                                <td>{{ \Illuminate\Support\Str::limit($member->pengalaman, 60) }}</td>
                                                <td class="aksi">
                                                    <a href="{{ route('team-members.edit', $member->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                                    <form action="{{ route('team-members.destroy', $member->id) }}" method="POST" class="form-delete d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Belum ada Technical Team</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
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

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

<script>
    $(function () {
        $('#table-all-experts').DataTable({ responsive: true, autoWidth: false });
        $('#table-all-technical').DataTable({ responsive: true, autoWidth: false });
        $('#table-experts').DataTable({ responsive: true, autoWidth: false });
        $('#table-technical').DataTable({ responsive: true, autoWidth: false });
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
                title: 'Yakin ingin menghapus member ini?',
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
