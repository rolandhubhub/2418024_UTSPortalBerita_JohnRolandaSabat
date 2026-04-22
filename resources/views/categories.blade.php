@extends('template')

@section('isi_konten')
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Kategori</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary">
            <h6 class="m-0 font-weight-bold text-white">Tambah Kategori Baru</h6>
        </div>
        <div class="card-body">
            <form action="{{ url('/category-store') }}" method="POST">
                @csrf
                <div class="input-group">
                    <input type="text" name="kategori" class="form-control" placeholder="Input nama kategori (contoh: Politik, Olahraga)..." required>
                    <div class="input-group-append">
                        <button class="btn btn-success" type="submit">
                            <i class="fas fa-save"></i> Simpan Kategori
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Kategori Terdaftar</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Kategori</th>
                            <th>Slug (URL)</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data_kategori as $kat)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $kat->namakategori }}</td>
                            <td class="text-danger">{{ $kat->Slug }}</td>
                            <td>
                                <div class="d-flex" style="gap: 5px;">
                                    <button class="btn btn-warning btn-sm btn-edit-kategori" 
                                            data-toggle="modal" 
                                            data-target="#editModalKategori"
                                            data-id="{{ $kat->id }}"
                                            data-nama="{{ $kat->namakategori }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>

                                    <form action="{{ url('/category-delete/'.$kat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori {{ $kat->namakategori }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="editModalKategori" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title text-white font-weight-bold">Edit Kategori</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form id="editFormKategori" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Kategori Baru</label>
                        <input type="text" class="form-control" name="kategori" id="modal-kategori-input" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.btn-edit-kategori').on('click', function() {
        var id = $(this).data('id');
        var nama = $(this).data('nama');

        $('#modal-kategori-input').val(nama);
        $('#editFormKategori').attr('action', '{{ url("/category-update") }}/' + id);
    });
});
</script>
@endsection