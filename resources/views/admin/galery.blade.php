@extends('admin.app')
@section('title', 'Galeri Jeep')
@section('content')

    <!-- Add Button -->
    <div class="row mb-3">
        <div class="col-12">
            <button class="btn btn-primary" data-toggle="modal" data-target="#addFotoModal">
                <i class="fas fa-plus"></i> Add Foto
            </button>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                @foreach ($galeries as $g)
                    <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                        <div class="card gallery-card">
                            <a href="{{ asset($g->foto) }}" data-toggle="lightbox" data-title="Foto Jeep"
                                data-gallery="gallery">
                                <img src="{{ asset($g->foto) }}" class="card-img-top" alt="Foto Jeep">
                            </a>
                            <div class="card-body text-center">
                                <form action="{{ route('galery.destroy', $g->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Modal Tambah Foto -->
    <div class="modal fade" id="addFotoModal" tabindex="-1" role="dialog" aria-labelledby="addFotoModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form action="{{ route('galery.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Foto</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <label for="foto">Pilih Gambar</label>
                    <input type="file" name="foto" id="foto" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

@endsection