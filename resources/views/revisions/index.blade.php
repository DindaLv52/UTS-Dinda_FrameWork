@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Status Revisi Komisi</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('revisions.create') }}" class="btn btn-primary mb-3" style="background-color:#e84393; color:white; font-weight:bold; border-radius:8px;">
        + Tambah Revisi
    </a>

    <table class="table table-bordered table-responsive shadow-sm rounded-3" style="overflow:hidden;">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Nama Klien</th>
                <th>Feedback</th>
                <th>Berkas Revisi</th>
                <th>Status</th>
                <th>Dibuat Pada</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($revisions as $r)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $r->commission->nama_klien ?? '-' }}</td>
                    <td>{{ Str::limit($r->feedback, 50) }}</td>
                    <td>
                        @if($r->revision_file)
                            <a href="{{ asset('storage/' . $r->revision_file) }}" target="_blank" class="btn btn-outline-secondary btn-sm">Lihat</a>
                        @else
                            <span class="text-muted">Tidak ada file</span>
                        @endif
                    </td>
                    <td>
                        @if($r->status === 'requested')
                            <span class="badge bg-warning text-dark">Requested</span>
                        @elseif($r->status === 'approved')
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-danger">Rejected</span>
                        @endif
                    </td>
                    <td>{{ $r->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('revisions.edit', $r->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('revisions.destroy', $r->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus revisi ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Belum ada revisi.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $revisions->links() }}
</div>
@endsection
