@extends('admin.app') {{-- Pastikan file layout utama sudah menggunakan AdminLTE 3 --}}
@section('title', 'Konfigurasi Page')

@section('content')
    <div class="modal-dialog modal-xl">
        <form action="{{ route('konfigurasi.update', $konfigurasi->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{ $konfigurasi->id }}">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="judul" class="form-control" value="{{ $konfigurasi->judul ?? '' }}">
                    </div>
                    <label>Foto</label>
                    @if(!empty($konfigurasi->foto))
                        <img src="{{ asset('assets/upload/konfigurasi/' . $konfigurasi->foto) }}" width="150" class="mb-2"><br>
                    @endif
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" name="foto" class="custom-file-input" id="exampleInputFile">
                            <label class="custom-file-label" for="exampleInputFile">{{ $konfigurasi->foto ?? '' }}</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control">{{ $konfigurasi->deskripsi ?? '' }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>slogan</label>
                        <input type="text" name="slogan" class="form-control" value="{{ $konfigurasi->slogan ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label>Instagram</label>
                        <input type="text" name="instagram" class="form-control"
                            value="{{ $konfigurasi->instagram ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label>Tiktok</label>
                        <input type="text" name="tiktok" class="form-control" value="{{ $konfigurasi->tiktok ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label>WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control" value="{{ $konfigurasi->whatsapp ?? '' }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </form>
    </div>

    @endsection