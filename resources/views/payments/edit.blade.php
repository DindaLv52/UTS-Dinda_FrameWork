@extends('layouts.app')
@section('title', 'Edit Pembayaran')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Edit Pembayaran</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('payments.update', $payment->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Pilih Komisi</label>
                    <select name="commission_id" class="form-select" required>
                        @foreach($commissions as $commission)
                            <option value="{{ $commission->id }}" {{ $payment->commission_id == $commission->id ? 'selected' : '' }}>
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
                            <option value="{{ $rev->id }}" {{ $payment->revision_id == $rev->id ? 'selected' : '' }}>
                                Revisi #{{ $rev->id }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilih Arsip (Opsional)</label>
                    <select name="archive_id" class="form-select">
                        <option value="">-- Tidak Ada Arsip --</option>
                        @foreach($archives as $arc)
                            <option value="{{ $arc->id }}" {{ $payment->archive_id == $arc->id ? 'selected' : '' }}>
                                Arsip #{{ $arc->id }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Pembayaran (Rp)</label>
                    <input type="number" name="amount" value="{{ $payment->amount }}" class="form-control" step="0.01" min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="method" class="form-select" required>
                        <option value="transfer" {{ $payment->method == 'transfer' ? 'selected' : '' }}>Transfer</option>
                        <option value="ewallet" {{ $payment->method == 'ewallet' ? 'selected' : '' }}>E-Wallet</option>
                        <option value="cash" {{ $payment->method == 'cash' ? 'selected' : '' }}>Cash</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="pending" {{ $payment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ $payment->status == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="refunded" {{ $payment->status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pembayaran</label>
                    <input type="datetime-local" name="paid_at" value="{{ $payment->paid_at ? date('Y-m-d\TH:i', strtotime($payment->paid_at)) : '' }}" class="form-control">
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('payments.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
