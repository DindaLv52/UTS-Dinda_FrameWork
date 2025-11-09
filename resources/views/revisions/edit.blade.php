@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Edit Data Revisi</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('revisions.update', $revision->id) }}" method="POST" enctype="multipart/form-data" class="shadow p-4 rounded-3">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-bold">Komisi</label>
            <select name="commission_id" class="form-select" required>
                @foreach ($commissions as $c)
                    <option value="{{ $c->id }}" {{ $revision->commission_id == $c->id ? 'selected' : '' }}>
                        {{ $c->nama_klien }} ({{ $c->judul ?? 'Tanpa Judul' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Feedback</label>
            <textarea name="feedback" class="form-control" rows="4" required>{{ $revision->feedback }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">File Revisi Saat Ini</label><br>
            @if($revision->revision_file)
                <a href="{{ asset('storage/' . $revision->revision_file) }}" target="_blank" class="btn btn-outline-secondary btn-sm">Lihat File</a>
            @else
                <span class="text-muted">Tidak ada file</span>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Ganti File Revisi (opsional)</label>
            <input type="file" name="revision_file" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Status</label>
            <select name="status" class="form-select" required>
                <option value="requested" {{ $revision->status == 'requested' ? 'selected' : '' }}>Requested</option>
                <option value="approved" {{ $revision->status == 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ $revision->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary" style="background-color:#e84393; border:none; font-weight:bold;">Update</button>
        <a href="{{ route('revisions.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
