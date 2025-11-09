@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Edit ArtStyle</h2>
    <form action="{{ route('artstyles.update', $artstyle->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Style</label>
            <input type="text" name="nama_style" value="{{ $artstyle->nama_style }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ $artstyle->deskripsi }}</textarea>
        </div>
        <div class="mb-3">
            <label>Harga Dasar</label>
            <input type="number" name="harga_dasar" value="{{ $artstyle->harga_dasar }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('artstyles.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
