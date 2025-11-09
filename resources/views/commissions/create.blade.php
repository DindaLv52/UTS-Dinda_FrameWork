@extends('layouts.app')
@section('title', 'Tambah Komisi')

@section('content')
<div class="container">
    <br>
    <h4 class="mb-3" style="color:#8e44ad;">Tambah Pesanan</h4>

    <form action="{{ route('commissions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Klien</label>
            <input type="text" name="nama_klien" class="form-control" value="{{ old('nama_klien') }}" required>
            @error('nama_klien') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Art Style</label>
            <select name="art_style" class="form-select" required>
                <option value="">-- Pilih Art Style --</option>
                @foreach (['Realistic', 'Anime', 'Chibi', 'Semi-Realistic', 'Fantasy'] as $style)
                    <option value="{{ $style }}" {{ old('art_style') == $style ? 'selected' : '' }}>
                        {{ $style }}
                    </option>
                @endforeach
            </select>
            @error('art_style') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Kontak (WhatsApp / Email)</label>
            <input type="text" name="kontak" class="form-control" value="{{ old('kontak') }}" required>
            @error('kontak') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Harga Komisi</label>
            <input type="number" name="price" class="form-control" value="{{ old('price') }}" required>
            @error('price') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi / Catatan</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            @error('description') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                @foreach (['pending', 'in_progress', 'completed', 'cancelled'] as $status)
                    <option value="{{ $status }}" {{ old('status') == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
            @error('status') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Unggah Referensi Gambar (Opsional)</label>
            <input type="file" name="reference_image" class="form-control" accept="image/*">
            @error('reference_image') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('commissions.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
