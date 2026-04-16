@extends('layouts.app')

@section('content')
    <style>
        .dashboard-header {
            background: linear-gradient(135deg, #f8f9fc 0%, #ffffff 100%);
            border-radius: 1.5rem;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02), 0 1px 2px rgba(0,0,0,0.03);
        }
        .greeting-text {
            font-size: 1.8rem;
            font-weight: 600;
            color: #1e293b;
            letter-spacing: -0.02em;
        }
        .greeting-sub {
            color: #5b6e8c;
            font-size: 0.95rem;
            margin-top: 0.25rem;
        }
        .stat-card-modern {
            border: none;
            border-radius: 1.25rem;
            background: #ffffff;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03), 0 1px 2px rgba(0,0,0,0.05);
            height: 100%;
        }
        .stat-card-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 25px -12px rgba(0,0,0,0.1);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            font-size: 1.6rem;
        }
        .stat-title {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            font-weight: 600;
            color: #5b6e8c;
            margin-bottom: 0.25rem;
        }
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
            margin-bottom: 0.25rem;
        }
        .stat-sub {
            font-size: 0.75rem;
            color: #6c7a91;
        }
        .card-link-stretched::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
        }
        .log-table {
            --bs-table-hover-bg: rgba(0,0,0,0.01);
        }
        .log-table td, .log-table th {
            padding: 1rem 0.75rem;
            border-bottom: 1px solid #eef2f6;
            vertical-align: middle;
        }
        .log-table tr:last-child td {
            border-bottom: none;
        }
        .badge-soft {
            background-color: #eef2ff;
            color: #1e40af;
            font-weight: 500;
            padding: 0.25rem 0.6rem;
            border-radius: 2rem;
            font-size: 0.7rem;
        }
        .activity-card {
            border-radius: 1.5rem;
            border: 1px solid #edf2f7;
            background: #ffffff;
            overflow: hidden;
            transition: box-shadow 0.2s;
        }
        .activity-card:hover {
            box-shadow: 0 8px 20px rgba(0,0,0,0.02), 0 2px 4px rgba(0,0,0,0.05);
        }
        .btn-outline-soft {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #2d3a5e;
            border-radius: 2rem;
            padding: 0.3rem 1rem;
            font-size: 0.8rem;
            transition: all 0.2s;
        }
        .btn-outline-soft:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }
        @media (max-width: 768px) {
            .stat-value { font-size: 1.6rem; }
            .dashboard-header { padding: 1rem 1.25rem; }
            .greeting-text { font-size: 1.4rem; }
        }
    </style>

    <!-- Header Selamat Datang -->
    <div class="dashboard-header d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <div class="greeting-text">Halo, {{ auth()->user()->name }}</div>
            <div class="greeting-sub">Kelola alat, pengguna, dan peminjaman dalam satu tampilan</div>
        </div>
        <div class="mt-2 mt-sm-0">
            <span class="badge-soft">
                <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
            </span>
        </div>
    </div>

    <!-- Statistik Utama (Grid Modern) -->
    <div class="row g-4 mb-5">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card-modern p-3 position-relative">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-title">Total Pengguna</div>
                        <div class="stat-value">{{ number_format($totalUser) }}</div>
                        <div class="stat-sub">user terdaftar</div>
                    </div>
                    
                </div>
                <div class="mt-3">
                    <a href="{{ route('users.index') }}" class="text-decoration-none small fw-semibold text-primary stretched-link">
                        Lihat semua <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card-modern p-3 position-relative">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-title">Data Alat</div>
                        <div class="stat-value">{{ number_format($totalAlat) }}</div>
                        <div class="stat-sub">Total stok: {{ number_format($totalStok) }} unit</div>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('tools.index') }}" class="text-decoration-none small fw-semibold text-success stretched-link">
                        Kelola alat <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card-modern p-3 position-relative">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-title">Kategori</div>
                        <div class="stat-value">{{ number_format($totalKategori) }}</div>
                        <div class="stat-sub">jenis alat</div>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('categories.index') }}" class="text-decoration-none small fw-semibold text-warning stretched-link">
                        Atur kategori <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card-modern p-3 position-relative">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-title">Status Peminjaman</div>
                        <div class="stat-value">{{ number_format($sedangDipinjam) }}</div>
                        <div class="stat-sub">sedang dipinjam</div>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('admin.loans.index') }}" class="text-decoration-none small fw-semibold text-danger stretched-link">
                        Pantau pinjaman <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris kedua statistik (Dikembalikan & Aktivitas ringkas) -->
    <div class="row g-4 mb-5">
        <div class="col-md-5">
            <div class="stat-card-modern p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <div class="stat-title">Transaksi Selesai</div>
                        <div class="stat-value">{{ number_format($sedangDikembalikan) }}</div>
                        <div class="stat-sub">sudah dikembalikan</div>
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <a href="{{ route('admin.returns.index') }}" class="text-decoration-none small fw-semibold text-info">
                        Riwayat pengembalian <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Ringkasan cepat: bisa ditambah info kecil lain -->
        <div class="col-md-7">
            <div class="stat-card-modern p-3 h-100 d-flex flex-column justify-content-center">
                <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center">
                    <div>
                        <span class="badge-soft"><i class="bi bi-box-seam me-1"></i> Sistem siap</span>
                        <div class="mt-2 small text-secondary">Pantau aktivitas terbaru di bawah</div>
                    </div>
                    <div class="text-primary">
                        <i class="bi bi-activity fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Aktivitas Sistem Terakhir (Card Modern) -->
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="activity-card">
                <div class="px-4 pt-4 pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom border-light">
                    <h2 class="h6 fw-semibold mb-0">
                        <i class="bi bi-rss-fill me-2 text-primary"></i> Aktivitas sistem terakhir
                    </h2>
                    <a href="{{ url('/admin/logs') }}" class="btn-outline-soft text-decoration-none">
                        Arsip lengkap <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table log-table mb-0">
                        <thead class="bg-light bg-opacity-25">
                            <tr>
                                <th style="width: 18%">Waktu</th>
                                <th style="width: 22%">Pengguna</th>
                                <th style="width: 20%">Aksi</th>
                                <th style="width: 40%">Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLogs as $log)
                                <tr>
                                    <td class="text-muted small">
                                        <i class="bi bi-clock me-1"></i> {{ $log->created_at->diffForHumans() }}
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $log->user->name }}</div>
                                        <span class="badge-soft">{{ ucfirst($log->user->role) }}</span>
                                    </td>
                                    <td>
                                        <span class="small">{{ $log->action }}</span>
                                    </td>
                                    <td class="text-secondary small">{{ Str::limit($log->description, 70) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        Belum ada aktivitas tercatat
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($recentLogs->count() > 0)
                    <div class="card-footer bg-transparent border-0 text-end pt-2 pb-3">
                        <small class="text-muted">Menampilkan {{ $recentLogs->count() }} aktivitas terbaru</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection