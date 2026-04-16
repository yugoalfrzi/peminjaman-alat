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
    .thumbnail-img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 0.5rem;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .category-badge {
        background-color: #e6f7e6;
        color: #2e7d32;
        font-weight: 500;
        padding: 0.3rem 0.8rem;
        border-radius: 2rem;
        font-size: 0.75rem;
    }
    @media (max-width: 768px) {
        .page-title { font-size: 1.4rem; }
        .page-header { padding: 1rem 1.25rem; }
        .table-modern th, .table-modern td { padding: 0.75rem; }
        .btn-sm { padding: 0.2rem 0.5rem; font-size: 0.7rem; }
        .thumbnail-img { width: 40px; height: 40px; }
    }
</style>

<div class="page-header d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <div class="page-title">
            <i class="bi bi-tools me-2"></i> Kelola Data Alat
        </div>
        <p class="text-muted mt-1 mb-0">Kelola inventaris alat, stok, dan informasi detail</p>
    </div>
    <div class="mt-2 mt-sm-0">
        <a href="{{ route('tools.create') }}" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i> Tambah Alat Baru
        </a>
    </div>
</div>

<div class="table-card">
    <div class="p-4">
        <!-- Form Pencarian -->
        <div class="search-box">
            <form action="{{ route('tools.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari alat..." value="{{ request('search') }}">
                    <button class="btn" type="submit">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('tools.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i> Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Alat -->
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 12%">Gambar</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th style="width: 15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tools as $key => $tool)
                        <tr>
                            <td>{{ $tools->firstItem() + $key }}</td>
                            <td>
                                @if($tool->gambar)
                                    <img src="{{ asset('storage/' . $tool->gambar) }}" alt="{{ $tool->nama_alat }}" class="thumbnail-img">
                                @else
                                    <div class="thumbnail-img d-flex align-items-center justify-content-center bg-light text-muted">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $tool->nama_alat }}</div>
                                <div class="small text-muted text-truncate" style="max-width: 220px;">
                                    {{ Str::limit($tool->deskripsi, 60) }}
                                </div>
                            </td>
                            <td>
                                <span class="category-badge">
                                    <i class="bi bi-tag me-1"></i> {{ $tool->category->nama_kategori ?? 'Tanpa Kategori' }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-semibold {{ $tool->stok <= 0 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($tool->stok) }} unit
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('tools.edit', $tool->id) }}" class="btn btn-warning btn-sm rounded-pill px-3">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('tools.destroy', $tool->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus alat {{ $tool->nama_alat }}? Data peminjaman terkait mungkin akan error.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                            <i class="bi bi-trash3"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-box-seam fs-3 d-block mb-2"></i>
                                Belum ada data alat. Klik "Tambah Alat Baru" untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 d-flex justify-content-end">
            {{ $tools->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection