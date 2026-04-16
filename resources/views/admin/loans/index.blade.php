@extends('layouts.app')

@section('content')
<style>
    /* Modern Simple Style (konsisten dengan dashboard lain) */
    .page-header {
        background: linear-gradient(135deg, #f8f9fc 0%, #ffffff 100%);
        border-radius: 1.5rem;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02), 0 1px 2px rgba(0,0,0,0.03);
    }
    .page-title {
        font-size: 1.8rem;
        font-weight: 600;
        color: #1e293b;
        letter-spacing: -0.02em;
        margin: 0;
    }
    .badge-soft {
        background-color: #eef2ff;
        color: #1e40af;
        font-weight: 500;
        padding: 0.25rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.75rem;
    }
    .table-card {
        border-radius: 1.25rem;
        border: 1px solid #edf2f7;
        background: #ffffff;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        transition: box-shadow 0.2s;
    }
    .table-card:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.04);
    }
    .table-modern {
        margin-bottom: 0;
    }
    .table-modern th {
        background-color: #f8fafc;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #475569;
        padding: 1rem 1rem;
        border-bottom: 1px solid #e2e8f0;
    }
    .table-modern td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    .table-modern tr:last-child td {
        border-bottom: none;
    }
    .search-box {
        max-width: 400px;
        margin-bottom: 1.5rem;
    }
    .search-box .input-group {
        border-radius: 2rem;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    }
    .search-box .form-control {
        border: 1px solid #e2e8f0;
        border-right: none;
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }
    .search-box .btn {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: none;
        color: #2d3a5e;
    }
    .btn-outline-soft {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #2d3a5e;
        border-radius: 2rem;
        padding: 0.25rem 1rem;
        font-size: 0.8rem;
        transition: all 0.2s;
    }
    .btn-outline-soft:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }
    .status-badge {
        font-weight: 500;
        padding: 0.3rem 0.8rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .status-pending {
        background-color: #fef3c7;
        color: #b45309;
    }
    .status-disetujui {
        background-color: #e0e7ff;
        color: #1e40af;
    }
    .status-kembali {
        background-color: #e6f7e6;
        color: #2e7d32;
    }
    .status-ditolak {
        background-color: #fee2e2;
        color: #b91c1c;
    }
    @media (max-width: 768px) {
        .page-title { font-size: 1.4rem; }
        .page-header { padding: 1rem 1.25rem; }
        .table-modern th, .table-modern td { padding: 0.75rem; }
        .btn-sm { padding: 0.2rem 0.5rem; font-size: 0.7rem; }
    }
</style>

<div class="page-header d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <div class="page-title">
            <i class="bi bi-journal-bookmark-fill me-2"></i> Kelola Data Peminjaman
        </div>
        <p class="text-muted mt-1 mb-0">Pantau, edit, atau hapus data peminjaman alat</p>
    </div>
    <div class="mt-2 mt-sm-0">
        <a href="{{ route('admin.loans.create') }}" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i> Tambah Peminjaman Manual
        </a>
    </div>
</div>

<div class="table-card">
    <div class="p-4">
        <!-- Form Pencarian -->
        <div class="search-box">
            <form action="{{ route('admin.loans.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama peminjam atau alat..." value="{{ request('search') }}">
                    <button class="btn" type="submit">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.loans.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i> Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Peminjaman -->
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th style="width: 5%">No</th>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Jumlah</th>
                        <th>Tanggal Pinjam / Rencana Kembali</th>
                        <th>Status</th>
                        <th style="width: 15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $key => $loan)
                        <tr>
                            <td>{{ $loans->firstItem() + $key }}</td>
                            <td>
                                <div class="fw-semibold">{{ $loan->user->name }}</div>
                                <div class="small text-muted">{{ $loan->user->email }}</div>
                            </td>
                            <td>{{ $loan->tool->nama_alat }}</td>
                            <td>{{ $loan->jumlah ?? 1 }} unit</td>
                            <td>
                                <div>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d-m-Y') }}</div>
                                <small class="text-muted">↳ kembali: {{ \Carbon\Carbon::parse($loan->tanggal_kembali_rencana)->format('d-m-Y') }}</small>
                             </td>
                            <td>
                                @if($loan->status == 'pending')
                                    <span class="status-badge status-pending">
                                        <i class="bi bi-clock-history"></i> Pending
                                    </span>
                                @elseif($loan->status == 'disetujui')
                                    <span class="status-badge status-disetujui">
                                        <i class="bi bi-check-circle"></i> Sedang Dipinjam
                                    </span>
                                @elseif($loan->status == 'kembali')
                                    <span class="status-badge status-kembali">
                                        <i class="bi bi-archive"></i> Sudah Kembali
                                    </span>
                                @elseif($loan->status == 'ditolak')
                                    <span class="status-badge status-ditolak">
                                        <i class="bi bi-x-circle"></i> Ditolak
                                    </span>
                                @endif
                             </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.loans.edit', $loan->id) }}" class="btn btn-warning btn-sm rounded-pill px-3">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.loans.destroy', $loan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data peminjaman {{ $loan->tool->nama_alat }} oleh {{ $loan->user->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                            <i class="bi bi-trash3"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                             </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Tidak ada data peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 d-flex justify-content-end">
            {{ $loans->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection