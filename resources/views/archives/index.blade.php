@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3" style="color:#8e44ad;">Arsip Komisi</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('archives.create') }}" class="btn btn-primary mb-3" 
       style="background-color:#e84393; color:white; font-weight:bold; border-radius:8px;">
       + Tambah Arsip
    </a>

    <div class="table-responsive shadow-sm rounded-3">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:5%">#</th>
                    <th>Nama Klien</th>
                    <th>Artstyle</th>
                    <th>File Akhir</th>
                    <th>Tanggal Arsip</th>
                    <th style="width:15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($archives as $a)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $a->commission->nama_klien ?? '-' }}</td>
                        <td>{{ $a->commission->art_style ?? '-' }}</td>
                        <td>
                            @if ($a->final_artwork)
                                <a href="{{ asset('storage/' . $a->final_artwork) }}" 
                                   target="_blank" class="text-decoration-none text-primary fw-semibold">
                                   Lihat File
                                </a>
                            @else
                                <span class="text-muted fst-italic">Belum ada</span>
                            @endif
                        </td>
                        <td>{{ $a->archived_at ? \Carbon\Carbon::parse($a->archived_at)->format('d M Y') : '-' }}</td>
                        <td>
                            <a href="{{ route('archives.edit', $a->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>
                            <form action="{{ route('archives.destroy', $a->id) }}" 
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus arsip ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted fst-italic">Belum ada data arsip.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $archives->links() }}
    </div>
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
                { orderable: false, targets: 5 } // kolom aksi tidak bisa diurutkan
            ],
            pageLength: 10,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                zeroRecords: "Tidak ada data ditemukan",
                infoEmpty: "Tidak ada data tersedia"
            }
        });
    });
</script>
@endpush
