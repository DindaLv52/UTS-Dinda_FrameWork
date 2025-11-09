@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Data Metode Pembayaran</h2>
    <a href="{{ route('paymentmethods.create') }}" class="btn btn-primary mb-3" style="background-color:#e84393; color:white; font-weight:bold; border-radius:8px;">+ Tambah Metode</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>Metode</th>
                <th>Penyedia</th>
                <th>No Rekening</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($paymentmethods as $pm)
            <tr>
                <td>{{ $pm->method_name }}</td>
                <td>{{ $pm->provider ?? '-' }}</td>
                <td>{{ $pm->no_rekening ?? '-' }}</td>
                <td>
                    <a href="{{ route('paymentmethods.edit', $pm->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('paymentmethods.destroy', $pm->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
