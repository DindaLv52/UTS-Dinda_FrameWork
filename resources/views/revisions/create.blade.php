@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Tambah Revisi Baru</h2>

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

    <form action="{{ route('revisions.store') }}" method="POST" enctype="multipart/form-data" class="shadow p-4 rounded-3">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold">Pilih Komisi</label>
            <select name="commission_id" class="form-select" required>
                <option value="">-- Pilih Komisi --</option>
                @foreach ($commissions as $c)
                    <option value="{{ $c->id }}">{{ $c->nama_klien }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Feedback</label>
            <textarea name="feedback" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">File Revisi (opsional)</label>
            <input type="file" name="revision_file" class="form-control">
            <small class="text-muted">Format diperbolehkan: JPG, PNG, PDF, ZIP (maks 2MB)</small>
        </div>

        <button type="submit" class="btn btn-primary" style="background-color:#e84393; border:none; font-weight:bold;">Simpan</button>
        <a href="{{ route('revisions.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
