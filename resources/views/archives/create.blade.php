@extends('layouts.app')
@section('title', 'Tambah Arsip Komisi')

@section('content')
<div class="container">
    <br>
    <h4 class="mb-3 text-primary">Tambah Arsip Komisi</h4>

    <form action="{{ route('archives.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Pilih Komisi</label>
            <select name="commission_id" class="form-select" required>
                <option value="">-- Pilih Komisi --</option>
                @foreach ($commissions as $c)
                    <option value="{{ $c->id }}">{{ $c->nama_klien }} - {{ $c->art_style }}</option>
                @endforeach
            </select>
            @error('commission_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">File Karya Akhir (Opsional)</label>
            <input type="file" name="final_artwork" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.zip">
            @error('final_artwork') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('archives.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
