@extends('layouts.app')

@section('content')
<style>
    /* Modern Simple Style (konsisten dengan dashboard lain) */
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
    .badge-soft {
        background-color: #eef2ff;
        color: #1e40af;
        font-weight: 500;
        padding: 0.25rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.75rem;
    }
    .tool-card {
        border: 1px solid #edf2f7;
        border-radius: 1.25rem;
        transition: all 0.25s ease;
        cursor: pointer;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.02);
    }
    .tool-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 20px rgba(0,0,0,0.08);
        border-color: #cbd5e1;
    }
    .tool-card.selected {
        border: 2px solid #0d6efd;
        box-shadow: 0 8px 16px rgba(13,110,253,0.12);
    }
    .tool-card img {
        height: 180px;
        object-fit: cover;
        background-color: #f8fafc;
    }
    .category-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: #0f172a;
        border-left: 4px solid #0d6efd;
        padding-left: 0.75rem;
        margin: 1.5rem 0 1rem 0;
    }
    .search-box {
        max-width: 400px;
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
    .form-card {
        border-radius: 1.25rem;
        border: 1px solid #edf2f7;
        background: #ffffff;
        overflow: hidden;
        margin-top: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
    }
    .form-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #eef2f6;
        padding: 1rem 1.5rem;
        font-weight: 600;
        font-size: 1.1rem;
    }
    .form-card .card-body {
        padding: 1.5rem;
    }
    .item-card {
        background: #f9fafb;
        border-radius: 1rem;
        border: 1px solid #eef2f6;
        transition: all 0.2s;
    }
    .item-card:hover {
        background: #ffffff;
        border-color: #cbd5e1;
    }
    .btn-remove-item {
        background: none;
        border: 1px solid #e2e8f0;
        border-radius: 2rem;
        padding: 0.25rem 0.8rem;
        font-size: 0.75rem;
        transition: all 0.2s;
    }
    .btn-remove-item:hover {
        background: #fee2e2;
        border-color: #fecaca;
        color: #dc2626;
    }
    .stok-badge {
        font-size: 0.75rem;
        background: #e6f7e6;
        color: #2e7d32;
        padding: 0.2rem 0.6rem;
        border-radius: 2rem;
    }
    @media (max-width: 768px) {
        .greeting-text { font-size: 1.4rem; }
        .dashboard-header { padding: 1rem 1.25rem; }
        .tool-card img { height: 140px; }
        .category-title { font-size: 1.1rem; }
    }
</style>

<!-- Header Selamat Datang -->
<div class="dashboard-header d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <div class="greeting-text">Halo, {{ auth()->user()->name }}</div>
        <div class="greeting-sub">Silakan pilih alat yang ingin dipinjam</div>
    </div>
    <div class="mt-2 mt-sm-0">
        <span class="badge-soft">
            <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
        </span>
    </div>
</div>

<!-- Form Pencarian -->
<div class="mb-4 search-box">
    <form action="{{ url('/peminjam/dashboard') }}" method="GET">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Cari nama alat..." value="{{ request('search') }}">
            <button class="btn" type="submit">
                <i class="bi bi-search"></i> Cari
            </button>
            @if(request('search'))
                <a href="{{ route('peminjam.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i> Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Daftar Alat Berdasarkan Kategori -->
@php
    $groupedTools = $tools->groupBy(function($tool) {
        return $tool->category->nama_kategori ?? 'Tanpa Kategori';
    });
@endphp

@forelse($groupedTools as $kategori => $kategoriTools)
    <div class="category-title">
        <i class="bi bi-tag me-2"></i> {{ $kategori }}
    </div>
    <div class="row g-4">
        @foreach($kategoriTools as $tool)
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="tool-card h-100"
                     role="button"
                     tabindex="0"
                     data-tool-id="{{ $tool->id }}"
                     data-tool-nama="{{ $tool->nama_alat }}"
                     data-tool-stok="{{ $tool->stok }}">
                    @if($tool->gambar)
                        <img src="{{ asset('storage/' . $tool->gambar) }}" class="card-img-top" alt="{{ $tool->nama_alat }}">
                    @else
                        <img src="{{ asset('images/default-tool.png') }}" class="card-img-top" alt="Default">
                    @endif
                    <div class="p-3">
                        <h5 class="card-title fw-semibold mb-1">{{ $tool->nama_alat }}</h5>
                        <p class="card-text small text-muted mb-2">{{ Str::limit($tool->deskripsi, 70) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="stok-badge"><i class="bi bi-box-seam me-1"></i> Stok: {{ $tool->stok }}</span>
                            @if($tool->stok <= 0)
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">Habis</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@empty
    <div class="alert alert-warning text-center py-4 rounded-4">
        <i class="bi bi-exclamation-triangle fs-3 d-block mb-2"></i>
        Tidak ada alat yang tersedia sesuai pencarian.
    </div>
@endforelse

<!-- Form Peminjaman Multi Alat -->
<div class="form-card">
    <div class="card-header">
        <i class="bi bi-cart-plus me-2"></i> Form Peminjaman Multi Alat
    </div>
    <div class="card-body">
        <form action="{{ url('/peminjam/ajukan') }}" method="POST" id="multiPinjamForm">
            @csrf
            <div class="alert alert-info py-2 mb-4 rounded-pill d-flex align-items-center gap-2" style="background: #eef2ff; border: none;">
                <i class="bi bi-info-circle-fill"></i>
                <span>Klik kartu alat di katalog untuk menambahkan ke daftar peminjaman.</span>
            </div>

            <div id="itemsContainer" class="d-flex flex-column gap-3 mb-3"></div>
            <p id="emptyItemsMessage" class="text-muted mb-3 fst-italic">
                <i class="bi bi-hand-index-thumb"></i> Belum ada alat dipilih.
            </p>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-send-check"></i> Ajukan Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const today = "{{ date('Y-m-d') }}";
    const cards = document.querySelectorAll('.tool-card');
    const container = document.getElementById('itemsContainer');
    const emptyMessage = document.getElementById('emptyItemsMessage');
    const form = document.getElementById('multiPinjamForm');

    let itemCount = 0;
    const selectedToolIds = new Set();

    function toggleEmptyMessage() {
        emptyMessage.style.display = container.children.length ? 'none' : 'block';
    }

    function createItemCard(toolId, toolNama, toolStok) {
        const index = itemCount++;
        const wrapper = document.createElement('div');
        wrapper.className = 'item-card p-3';
        wrapper.dataset.toolId = toolId;
        wrapper.innerHTML = `
            <input type="hidden" name="items[${index}][tool_id]" value="${toolId}">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Nama Alat</label>
                    <input type="text" class="form-control form-control-sm bg-light" value="${toolNama}" readonly>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold small">Jumlah</label>
                    <input type="number" name="items[${index}][jumlah]" class="form-control form-control-sm jumlah-input" min="1" max="${toolStok}" value="1" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Tanggal Pinjam</label>
                    <input type="date" name="items[${index}][tanggal_pinjam]" class="form-control form-control-sm date-pinjam" min="${today}" value="${today}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Rencana Kembali</label>
                    <div class="d-flex gap-2">
                        <input type="date" name="items[${index}][tanggal_kembali_rencana]" class="form-control form-control-sm date-kembali" min="${today}" required>
                        <button type="button" class="btn btn-remove-item"><i class="bi bi-trash3"></i> Hapus</button>
                    </div>
                </div>
            </div>
        `;

        const jumlahInput = wrapper.querySelector('.jumlah-input');
        const pinjamInput = wrapper.querySelector('.date-pinjam');
        const kembaliInput = wrapper.querySelector('.date-kembali');
        const removeBtn = wrapper.querySelector('.btn-remove-item');

        jumlahInput.addEventListener('input', function () {
            const jumlah = parseInt(this.value || '0', 10);
            if (jumlah > toolStok) {
                this.setCustomValidity(`Maksimal ${toolStok}`);
                this.reportValidity();
            } else if (jumlah < 1) {
                this.setCustomValidity('Minimal 1');
                this.reportValidity();
            } else {
                this.setCustomValidity('');
            }
        });

        pinjamInput.addEventListener('change', function () {
            kembaliInput.min = this.value || today;
            if (kembaliInput.value && kembaliInput.value < this.value) {
                kembaliInput.value = this.value;
            }
        });

        removeBtn.addEventListener('click', function () {
            selectedToolIds.delete(toolId);
            cards.forEach((card) => {
                if (card.getAttribute('data-tool-id') === String(toolId)) {
                    card.classList.remove('selected');
                }
            });
            wrapper.remove();
            toggleEmptyMessage();
        });

        return wrapper;
    }

    cards.forEach((card) => {
        card.addEventListener('click', function () {
            const toolId = this.getAttribute('data-tool-id');
            const toolNama = this.getAttribute('data-tool-nama');
            const toolStok = parseInt(this.getAttribute('data-tool-stok') || '0', 10);

            if (selectedToolIds.has(toolId)) {
                return;
            }

            if (toolStok <= 0) {
                alert('Stok alat habis, tidak dapat dipilih.');
                return;
            }

            selectedToolIds.add(toolId);
            this.classList.add('selected');
            container.appendChild(createItemCard(toolId, toolNama, toolStok));
            toggleEmptyMessage();
        });
        card.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    });

    form.addEventListener('submit', function (e) {
        if (!container.children.length) {
            e.preventDefault();
            alert('Pilih minimal satu alat dari katalog.');
        }
    });

    toggleEmptyMessage();
});
</script>
@endpush