@extends('layouts.app')
@section('title', 'Edit Artist')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Edit Artist</h2>
    <form action="{{ route('artists.update', $artist->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Artist</label>
            <input type="text" name="nama_artist" value="{{ $artist->nama_artist }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $artist->email }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="telepon" value="{{ $artist->telepon }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ $artist->alamat }}</textarea>
        </div>
        <div class="mb-3">
            <label>Spesialisasi ArtStyle</label>
            <input type="text" name="spesialisasi" value="{{ $artist->spesialisasi }}" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('artists.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
