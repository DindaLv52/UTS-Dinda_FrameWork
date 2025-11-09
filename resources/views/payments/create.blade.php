@extends('layouts.app')
@section('title', 'Tambah Pembayaran')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Tambah Pembayaran</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('payments.store') }}" method='POST'>
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Komisi</label>
                    <select name="commission_id" class="form-select" required>
                        <option value="">-- Pilih Komisi --</option>
                        @foreach($commissions as $commission)
                            <option value="{{ $commission->id }}">
                                {{ $commission->id }} - {{ $commission->nama_klien ?? 'Tanpa Nama' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilih Revisi (Opsional)</label>
                    <select name="revision_id" class="form-select">
                        <option value="">-- Tidak Ada Revisi --</option>
                        @foreach($revisions as $rev)
                            <option value="{{ $rev->id }}">Revisi #{{ $rev->id }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilih Arsip (Opsional)</label>
                    <select name="archive_id" class="form-select">
                        <option value="">-- Tidak Ada Arsip --</option>
                        @foreach($archives as $arc)
                            <option value="{{ $arc->id }}">Arsip #{{ $arc->id }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Pembayaran (Rp)</label>
                    <input type="number" name="amount" class="form-control" step="0.01" min="0" required>
                </div>

                <div class="mb-3">
                    <label for="method" class="form-label">Metode Pembayaran</label>
                    <select name="method" id="method" class="form-select" required>
                        <option value="transfer">Transfer</option>
                        <option value="ewallet">E-Wallet</option>
                        <option value="cash">Cash</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="pending">Pending</option>
                        <option value="paid">Paid</option>
                        <option value="refunded">Refunded</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pembayaran</label>
                    <input type="datetime-local" name="paid_at" class="form-control">
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="{{ route('payments.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
