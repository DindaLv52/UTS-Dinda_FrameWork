@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Tambah ArtStyle</h2>
    <form action="{{ route('artstyles.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Style</label>
            <input type="text" name="nama_style" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Harga Dasar</label>
            <input type="number" name="harga_dasar" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('artstyles.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
