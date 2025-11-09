@extends('layouts.app')
@section('title', 'Edit Arsip Komisi')

@section('content')
<div class="container">
    <br>
    <h4 class="mb-3">Edit Arsip Komisi</h4>

    <form action="{{ route('archives.update', $archive->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Pilih Komisi</label>
            <select name="commission_id" class="form-select" required>
                <option value="">-- Pilih Komisi --</option>
                @foreach ($commissions as $c)
                    <option value="{{ $c->id }}" {{ $archive->commission_id == $c->id ? 'selected' : '' }}>
                        {{ $c->nama_klien }} - {{ $c->art_style }}
                    </option>
                @endforeach
            </select>
            @error('commission_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">File Karya Akhir (Opsional)</label>
            <input type="file" name="final_artwork" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.zip">
            @if ($archive->final_artwork)
                <div class="mt-2">
                    <small>File saat ini: </small>
                    <a href="{{ asset('storage/' . $archive->final_artwork) }}" target="_blank">Lihat File</a>
                </div>
            @endif
            @error('final_artwork') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('archives.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
