@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Data ArtStyle</h2>
    <a href="{{ route('artstyles.create') }}" class="btn btn-primary mb-3" style="background-color:#e84393; color:white; font-weight:bold; border-radius:8px;">+ Tambah Gaya Seni</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>Nama Style</th>
                <th>Deskripsi</th>
                <th>Harga Dasar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($artstyles as $as)
            <tr>
                <td>{{ $as->nama_style }}</td>
                <td>{{ $as->deskripsi ?? '-' }}</td>
                <td>Rp {{ number_format($as->harga_dasar, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('artstyles.edit', $as->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('artstyles.destroy', $as->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
