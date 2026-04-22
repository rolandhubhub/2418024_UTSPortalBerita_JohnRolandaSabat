<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tambah Berita - SB Admin 2</title>

    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
</head>

<body id="page-top">

    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/welcome') }}">
                <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-laugh-wink"></i></div>
                <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
            </a>
            <hr class="sidebar-divider my-0">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/welcome') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/manage-categories') }}">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Categories</span></a>
            </li>
            <hr class="sidebar-divider d-none d-md-block">
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid mt-4">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Berita Baru</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/berita/store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                
                                <div class="form-group">
                                    <label class="font-weight-bold">Judul Berita</label>
                                    <input type="text" class="form-control" name="judul" placeholder="Masukkan judul..." required>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold">Kategori Berita</label>
                                    <select class="form-control" name="kategori" required>
                                        <option value="" disabled selected>-- Pilih Kategori dari Database --</option>
                                        @foreach($data_kategori as $kat)
                                            <option value="{{ $kat->namakategori }}">{{ $kat->namakategori }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Kategori ini dikelola di menu Categories.</small>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold">Gambar Berita</label>
                                    <input type="file" class="form-control-file" name="image" accept="image/*" required>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold">Isi Berita</label>
                                    <textarea class="form-control" id="summernote" name="isi_berita" rows="5" placeholder="Tuliskan berita lengkap di sini..." required></textarea>
                                </div>

                                <hr>
                                <button type="submit" class="btn btn-primary shadow-sm">
                                    <i class="fas fa-save"></i> Simpan Berita
                                </button>
                                <a href="{{ url('/welcome') }}" class="btn btn-secondary shadow-sm">Batal</a>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; John Rolanda Sabat 2026</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#summernote').summernote({
                placeholder: 'Tuliskan berita lengkap di sini...',
                tabsize: 2,
                height: 300, // Kamu bisa atur tinggi editornya
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });
    </script>

</body>
</html>