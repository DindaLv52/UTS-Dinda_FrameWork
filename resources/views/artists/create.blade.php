@extends('layouts.app')
@section('title', 'Tambah Artist')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Tambah Artist</h2>
    <form action="{{ route('artists.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Artist</label>
            <input type="text" name="nama_artist" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="telepon" class="form-control">
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Spesialisasi ArtStyle</label>
            <input type="text" name="spesialisasi" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('artists.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
