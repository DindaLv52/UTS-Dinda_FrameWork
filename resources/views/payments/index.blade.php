@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Riwayat Pembayaran</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('payments.create') }}" 
       class="btn btn-primary mb-3" 
       style="background-color:#e84393; color:white; font-weight:bold; border-radius:8px;">
       + Tambah Pembayaran
    </a>

    <table class="table table-bordered table-responsive shadow-sm rounded-3" style="overflow:hidden;">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Nama Klien</th>
                <th>Artstyle</th>
                <th>Nominal</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Revisi</th>
                <th>Arsip</th>
                <th>Tanggal Pembayaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->commission->nama_klien ?? '-' }}</td>
                    <td>{{ $p->commission->art_style ?? '-' }}</td>
                    <td>Rp{{ number_format($p->amount, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($p->method) }}</td>
                    <td>
                        @if($p->status === 'paid')
                            <span class="badge bg-success">Dibayar</span>
                        @elseif($p->status === 'pending')
                            <span class="badge bg-warning text-dark">Menunggu</span>
                        @else
                            <span class="badge bg-secondary">Dikembalikan</span>
                        @endif
                    </td>
                    <td>
                        @if($p->revision)
                            <a href="{{ asset('storage/' . $p->revision->revision_file) }}" target="_blank">Lihat Revisi</a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($p->archive)
                            <a href="{{ asset('storage/' . $p->archive->final_artwork) }}" target="_blank">Lihat Arsip</a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $p->paid_at ? \Carbon\Carbon::parse($p->paid_at)->format('d M Y') : '-' }}</td>
                    <td>
                        <a href="{{ route('payments.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('payments.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pembayaran ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="10" class="text-center">Belum ada data pembayaran.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $payments->links() }}
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('.table').DataTable({
            columnDefs: [
                { orderable: false, targets: 9 } // kolom aksi tidak bisa diurutkan
            ]
        });
    });
</script>
@endpush
