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
    .action-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.25rem 0.7rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 500;
    }
    .action-create {
        background-color: #e6f7e6;
        color: #2e7d32;
    }
    .action-update {
        background-color: #e0e7ff;
        color: #1e40af;
    }
    .action-delete {
        background-color: #fee2e2;
        color: #b91c1c;
    }
    .action-login {
        background-color: #fef3c7;
        color: #b45309;
    }
    .action-default {
        background-color: #f1f5f9;
        color: #475569;
    }
    @media (max-width: 768px) {
        .page-title { font-size: 1.4rem; }
        .page-header { padding: 1rem 1.25rem; }
        .table-modern th, .table-modern td { padding: 0.75rem; }
    }
</style>

<div class="page-header d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <div class="page-title">
            <i class="bi bi-activity me-2"></i> Aktivitas Sistem
        </div>
        <p class="text-muted mt-1 mb-0">Catatan semua aktivitas pengguna dalam sistem</p>
    </div>
</div>

<div class="table-card">
    <div class="p-4">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 20%">Pengguna</th>
                        <th style="width: 45%">Aktivitas</th>
                        <th style="width: 30%">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $index => $log)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $log->user->name ?? 'Sistem' }}</div>
                                @if($log->user && $log->user->role)
                                    <div class="small text-muted">{{ ucfirst($log->user->role) }}</div>
                                @endif
                            </td>
                            <td>
                                @php
                                    $action = strtolower($log->action);
                                    $badgeClass = 'action-default';
                                    if (str_contains($action, 'tambah') || str_contains($action, 'create') || str_contains($action, 'menambahkan')) {
                                        $badgeClass = 'action-create';
                                    } elseif (str_contains($action, 'ubah') || str_contains($action, 'update') || str_contains($action, 'mengubah')) {
                                        $badgeClass = 'action-update';
                                    } elseif (str_contains($action, 'hapus') || str_contains($action, 'delete') || str_contains($action, 'menghapus')) {
                                        $badgeClass = 'action-delete';
                                    } elseif (str_contains($action, 'login') || str_contains($action, 'logout')) {
                                        $badgeClass = 'action-login';
                                    }
                                @endphp
                                <span class="action-badge {{ $badgeClass }}">
                                    <i class="bi bi-{{ 
                                        str_contains($action, 'tambah') ? 'plus-circle' : 
                                        (str_contains($action, 'ubah') ? 'pencil-square' : 
                                        (str_contains($action, 'hapus') ? 'trash' : 
                                        (str_contains($action, 'login') ? 'box-arrow-in-right' : 'dot'))) 
                                    }}"></i>
                                    {{ $log->action }}
                                </span>
                                @if($log->description)
                                    <div class="small text-muted mt-1">{{ Str::limit($log->description, 80) }}</div>
                                @endif
                            </td>
                            <td>
                                <div title="{{ $log->created_at->format('d-m-Y H:i:s') }}">
                                    <i class="bi bi-clock me-1"></i> {{ $log->created_at->diffForHumans() }}
                                </div>
                                <div class="small text-muted">{{ $log->created_at->format('d-m-Y H:i') }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada aktivitas tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($logs, 'links'))
            <div class="mt-4 d-flex justify-content-end">
                {{ $logs->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection