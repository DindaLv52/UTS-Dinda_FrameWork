@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Tambah Metode Pembayaran</h2>
    <form action="{{ route('paymentmethods.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Metode</label>
            <input type="text" name="method_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Penyedia (Opsional)</label>
            <input type="text" name="provider" class="form-control">
        </div>
        <div class="mb-3">
            <label>No Rekening (Opsional)</label>
            <input type="text" name="no_rekening" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('paymentmethods.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
