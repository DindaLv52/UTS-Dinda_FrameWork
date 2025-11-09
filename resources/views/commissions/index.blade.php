@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Daftar Pesanan Komisi</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('commissions.create') }}" class="btn btn-primary mb-3" style="background-color:#e84393; color:white; font-weight:bold; border-radius:8px;">+ Tambah Pesanan</a>

    <table class="table table-bordered table-responsive shadow-sm rounded-3" style="overflow:hidden;">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Nama Klien</th>
                <th>Art Style</th>
                <th>Kontak</th>
                <th>Status</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($commissions as $commission)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $commission->nama_klien }}</td>
                    <td>{{ $commission->art_style }}</td>
                    <td>{{ $commission->kontak ?? '-' }}</td>
                    <td>{{ ucfirst($commission->status) }}</td>
                    <td>Rp{{ number_format($commission->price, 0, ',', '.') }}</td>
                    <td>{{ $commission->description }}</td>
                    <td>
                        <a href="{{ route('commissions.edit', $commission->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('commissions.destroy', $commission->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus pesanan komisi ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Belum ada pesanan komisi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#tabel-akun').DataTable({
            columnDefs: [
                { orderable: false, targets: 6 } // kolom aksi tidak bisa diurutkan
            ]
        });
    });
</script>
@endpush
