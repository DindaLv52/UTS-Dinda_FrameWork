@extends('layouts.app')
@section('title', 'Data Artist')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Data Artist</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('artists.create') }}" class="btn btn-primary mb-3" style="background-color:#e84393; color:white; font-weight:bold; border-radius:8px;">+ Tambah Artist</a>

    <table class="table table-bordered table-hover shadow-sm rounded-3">
        <thead class="table-light">
            <tr>
                <th>Nama Artist</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Spesialisasi ArtStyle</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($artists as $a)
                <tr>
                    <td>{{ $a->nama_artist }}</td>
                    <td>{{ $a->email ?? '-' }}</td>
                    <td>{{ $a->telepon ?? '-' }}</td>
                    <td>{{ $a->spesialisasi ?? '-' }}</td>
                    <td>
                        <a href="{{ route('artists.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('artists.destroy', $a->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada data artist.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
