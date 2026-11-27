<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman Alat | SIPINJAM</title>
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            padding: 2rem;
        }

        /* Container utama */
        .report-container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            overflow: hidden;
            padding: 1.5rem 2rem;
        }

        /* Header */
        .report-header {
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .report-title h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.25rem;
        }
        .report-title p {
            color: #475569;
            font-size: 0.85rem;
            margin: 0;
        }
        .badge-soft {
            background: #eef2ff;
            color: #1e40af;
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 500;
        }

        /* Kartu statistik */
        .stat-card {
            background: #f8fafc;
            border-radius: 1rem;
            padding: 1rem;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
        }
        .stat-card:hover {
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .stat-icon {
            width: 40px;
            height: 40px;
            background: #eef2ff;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563eb;
            font-size: 1.2rem;
        }
        .stat-value {
            font-size: 1.6rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
        }

        /* Filter form */
        .filter-form {
            background: #f8fafc;
            padding: 1rem 1.2rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
            border: 1px solid #e2e8f0;
        }
        .form-control-sm-custom {
            border-radius: 2rem;
            border: 1px solid #cbd5e1;
            padding: 0.4rem 1rem;
            font-size: 0.85rem;
        }
        .btn-filter {
            background: #2563eb;
            border: none;
            border-radius: 2rem;
            padding: 0.4rem 1.2rem;
            font-size: 0.85rem;
            font-weight: 500;
            color: white;
        }
        .btn-filter:hover {
            background: #1d4ed8;
        }

        /* Tabel modern */
        .table-modern {
            width: 100%;
            border-collapse: collapse;
        }
        .table-modern th {
            background: #f1f5f9;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #475569;
            padding: 0.8rem 0.75rem;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-modern td {
            padding: 0.8rem 0.75rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.85rem;
            vertical-align: middle;
        }
        .table-modern tr:last-child td {
            border-bottom: none;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.2rem 0.6rem;
            border-radius: 2rem;
            font-size: 0.7rem;
            font-weight: 500;
        }
        .status-pending { background: #fef3c7; color: #b45309; }
        .status-disetujui { background: #e0e7ff; color: #1e40af; }
        .status-kembali { background: #e6f7e6; color: #2e7d32; }
        .status-ditolak { background: #fee2e2; color: #b91c1c; }

        /* Tombol aksi */
        .btn-print, .btn-back {
            border-radius: 2rem;
            padding: 0.4rem 1rem;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .btn-print {
            background: #2563eb;
            color: white;
            border: none;
        }
        .btn-print:hover {
            background: #1d4ed8;
        }
        .btn-back {
            background: transparent;
            border: 1px solid #cbd5e1;
            color: #334155;
        }
        .btn-back:hover {
            background: #f1f5f9;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .report-container {
                box-shadow: none;
                padding: 0;
            }
            .filter-form, .stat-card {
                break-inside: avoid;
            }
            .table-modern th, .table-modern td {
                border: 1px solid #ddd !important;
            }
        }

        @media (max-width: 768px) {
            body { padding: 1rem; }
            .report-container { padding: 1rem; }
            .report-header { flex-direction: column; align-items: start; }
            .stat-value { font-size: 1.2rem; }
        }
    </style>
</head>
<body>

<div class="report-container">
    <!-- Header Laporan -->
    <div class="report-header">
        <div class="report-title">
            <h2><i class="fas fa-chart-line me-2" style="color: #2563eb;"></i> Laporan Peminjaman Alat</h2>
        </div>
        <div class="d-flex gap-2 no-print">
            <button onclick="window.location.href='{{ url('/petugas/dashboard') }}'" class="btn-back">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </button>
            <button onclick="window.print()" class="btn-print">
                <i class="fas fa-print me-1"></i> Cetak / PDF
            </button>
        </div>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Total Peminjaman</div>
                    <div class="stat-value">{{ $totalLoans ?? $loans->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Sedang Dipinjam</div>
                    <div class="stat-value">{{ $activeLoans ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Sudah Kembali</div>
                    <div class="stat-value">{{ $returnedLoans ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Total Denda</div>
                    <div class="stat-value text-danger">Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="table-responsive">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Alat</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Rencana Kembali</th>
                    <th>Tgl Kembali Aktual</th>
                    <th>Status</th>
                    <th>Denda (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $index => $loan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $loan->user->name ?? '-' }}</td>
                    <td>{{ $loan->tool->nama_alat ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d-m-Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($loan->tanggal_kembali_rencana)->format('d-m-Y') }}</td>
                    <td>{{ $loan->tanggal_kembali_aktual ? \Carbon\Carbon::parse($loan->tanggal_kembali_aktual)->format('d-m-Y') : '-' }}</td>
                    <td>
                        @php
                            $status = $loan->status;
                            $badgeClass = 'status-'.$status;
                            if($status == 'pending') $badgeClass = 'status-pending';
                            elseif($status == 'disetujui') $badgeClass = 'status-disetujui';
                            elseif($status == 'kembali') $badgeClass = 'status-kembali';
                            elseif($status == 'ditolak') $badgeClass = 'status-ditolak';
                        @endphp
                        <span class="status-badge {{ $badgeClass }}">
                            @if($status == 'pending') <i class="fas fa-clock"></i> Pending
                            @elseif($status == 'disetujui') <i class="fas fa-check-circle"></i> Dipinjam
                            @elseif($status == 'kembali') <i class="fas fa-archive"></i> Kembali
                            @else <i class="fas fa-times-circle"></i> Ditolak
                            @endif
                        </span>
                     </td>
                    <td>
                        @if($loan->denda > 0)
                            <span class="fw-semibold text-danger">Rp {{ number_format($loan->denda, 0, ',', '.') }}</span>
                        @else
                            Rp 0
                        @endif
                     </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fs-4 mb-2 d-block"></i> Tidak ada data peminjaman
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Footer Laporan (untuk print) -->
    <div class="mt-5 text-end" style="font-size: 0.8rem; color: #475569;">
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
        <p class="mt-4">Mengetahui,<br><br><br>Petugas Lab</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>