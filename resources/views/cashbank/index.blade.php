@extends('layouts.app')
@section('title', 'Kas & Pembayaran')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Kas & Pembayaran</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover shadow-sm rounded-3" style="overflow:hidden;">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Tanggal Transaksi</th>
                <th>Nama Klien</th>
                <th>Deskripsi</th>
                <th>Jumlah</th>
                <th>Jenis Transaksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cashbanks as $cb)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ \Carbon\Carbon::parse($cb->transaction_date)->format('d M Y H:i') }}</td>
                    <td>{{ $cb->commission->nama_klien ?? '-' }}</td>
                    <td>{{ $cb->description ?? '-' }}</td>
                    <td>Rp {{ number_format($cb->amount, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $cb->type === 'cash_in' ? 'bg-success' : 'bg-danger' }}">
                            {{ $cb->type === 'cash_in' ? 'Kas Masuk' : 'Kas Keluar' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada transaksi kas.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $cashbanks->links() }}
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('.table').DataTable({
            order: [[1, 'desc']],
            columnDefs: [
                { orderable: false, targets: 0 }
            ]
        });
    });
</script>
@endpush
