@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Edit Metode Pembayaran</h2>
    <form action="{{ route('paymentmethods.update', $paymentmethod->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Metode</label>
            <input type="text" name="method_name" value="{{ $paymentmethod->method_name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Penyedia</label>
            <input type="text" name="provider" value="{{ $paymentmethod->provider }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>No Rekening</label>
            <input type="text" name="no_rekening" value="{{ $paymentmethod->no_rekening }}" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('paymentmethods.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
