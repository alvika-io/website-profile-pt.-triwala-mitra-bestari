<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Berita</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Quill CSS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

    <style>
        .bg-primary { background-color: #007bff !important; }
        img.preview-image {
            max-height: 150px;
            margin: 5px 10px 10px 0;
            border-radius: 8px;
            border: 1px solid #ddd;
            transition: transform 0.2s ease-in-out;
        }
        img.preview-image:hover {
            transform: scale(1.05);
            border-color: #007bff;
        }
        #editor { height: 250px; background-color: #fff; }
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
                <a href="{{ route('admin.dashboard.new') }}" class="nav-link">Dashboard Edit Berita</a>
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
                    <!-- Sidebar links sama persis dengan create.blade.php -->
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
                        <h3 class="card-title"><i class="fas fa-edit"></i> Edit Berita</h3>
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

                        <form id="form-edit-berita" action="{{ route('berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label>Judul</label>
                                <input type="text" name="judul" class="form-control" value="{{ old('judul', $berita->judul) }}" required>
                            </div>

                            <div class="form-group">
                                <label>Tags</label>
                                <input type="text" name="tags" class="form-control" value="{{ old('tags', $berita->tags) }}" placeholder="pisahkan dengan koma">
                            </div>

                            <div class="form-group">
                                <label>Subjudul</label>
                                <input type="text" name="subjudul" class="form-control" value="{{ old('subjudul', $berita->subjudul) }}">
                            </div>

                            <div class="form-group">
                                <label>Cover Saat Ini</label><br>
                                @if ($berita->cover)
                                    <img src="{{ asset('storage/' . $berita->cover) }}" class="preview-image">
                                @else
                                    <p class="text-muted">Tidak ada cover</p>
                                @endif
                            </div>

                            <div class="form-group">
                                <label>Ganti Cover (opsional)</label>
                                <input type="file" name="cover" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Gambar Tambahan Saat Ini</label><br>
                                @if($berita->gambar_tambahan && is_array($berita->gambar_tambahan))
                                    @foreach($berita->gambar_tambahan as $gambar)
                                        <img src="{{ asset('storage/' . $gambar) }}" class="preview-image">
                                    @endforeach
                                @else
                                    <p class="text-muted">Tidak ada gambar tambahan</p>
                                @endif
                            </div>

                            <div class="form-group">
                                <label>Ganti Gambar Tambahan (opsional)</label>
                                <input type="file" name="gambar_tambahan[]" class="form-control mb-2" multiple>
                                <div id="new-images"></div>
                                <button type="button" class="btn btn-primary btn-sm mt-2" onclick="addNewImage()">
                                    <i class="fas fa-plus"></i> Tambah Gambar
                                </button>
                            </div>

                            <div class="form-group">
                                <label>Konten</label>
                                <div id="editor"></div>
                                <input type="hidden" name="konten" id="konten">
                            </div>

                            <div class="form-group">
                                <label>Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $berita->tanggal) }}" required>
                            </div>

                            <div class="form-group">
                                <label>Kategori</label>
                                <select name="kategori_id" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($kategori as $k)
                                        <option value="{{ $k->id }}" {{ $berita->kategori_id == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('berita.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- Quill JS -->
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
    var quill = new Quill('#editor', { theme: 'snow' });
    quill.root.innerHTML = `{!! old('konten', $berita->konten ?? '') !!}`;

    function addNewImage() {
        var container = document.getElementById('new-images');
        var input = document.createElement('input');
        input.type = 'file';
        input.name = 'gambar_tambahan[]';
        input.className = 'form-control mb-2';
        container.appendChild(input);
    }

    document.getElementById('form-edit-berita').addEventListener('submit', function(e){
        e.preventDefault();
        document.getElementById('konten').value = quill.root.innerHTML;

        Swal.fire({
            title: 'Yakin ingin memperbarui berita ini?',
            text: "Perubahan akan disimpan permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Update',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#007bff',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if(result.isConfirmed){
                this.submit();
            }
        });
    });
</script>
</body>
</html>
