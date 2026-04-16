@extends('layouts.app')

@section('content')
<style>
    /* Modern Simple Style (konsisten dengan dashboard admin) */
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
    .section-card {
        border-radius: 1.25rem;
        border: 1px solid #edf2f7;
        background: #ffffff;
        overflow: hidden;
        margin-bottom: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        transition: box-shadow 0.2s;
    }
    .section-card:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.04);
    }
    .section-header {
        padding: 1rem 1.5rem;
        background: #ffffff;
        border-bottom: 1px solid #eef2f6;
    }
    .section-header h3 {
        font-size: 1.25rem;
        font-weight: 600;
        margin: 0;
        color: #0f172a;
    }
    .badge-soft {
        background-color: #eef2ff;
        color: #1e40af;
        font-weight: 500;
        padding: 0.25rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.75rem;
    }
    .badge-status {
        background-color: #e6f7e6;
        color: #2e7d32;
        font-weight: 500;
        padding: 0.3rem 0.8rem;
        border-radius: 2rem;
        font-size: 0.75rem;
    }
    .tool-list-item {
        padding: 0.5rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .tool-list-item:last-child {
        border-bottom: none;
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
        padding: 1rem 0.75rem;
        border-bottom: 1px solid #e2e8f0;
    }
    .table-modern td {
        padding: 1rem 0.75rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    .table-modern tr:last-child td {
        border-bottom: none;
    }
    .form-control-sm-custom {
        height: calc(1.8rem + 2px);
        font-size: 0.8rem;
        border-radius: 0.5rem;
    }
    @media (max-width: 768px) {
        .greeting-text { font-size: 1.4rem; }
        .dashboard-header { padding: 1rem 1.25rem; }
        .section-header { padding: 0.75rem 1rem; }
        .table-modern td, .table-modern th { padding: 0.75rem 0.5rem; }
    }
</style>

<!-- Header Selamat Datang -->
<div class="dashboard-header d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <div class="greeting-text">Halo, {{ auth()->user()->name }}</div>
        <div class="greeting-sub">Kelola peminjaman, persetujuan, dan pengembalian alat</div>
    </div>
    <div class="mt-2 mt-sm-0">
        <span class="badge-soft">
            <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
        </span>
    </div>
</div>

<!-- 1. Permintaan Peminjaman Masuk -->
<div class="section-card">
    <div class="section-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3><i class="bi bi-inbox me-2 text-primary"></i> Permintaan Peminjaman</h3>
        <span class="badge-soft">Menunggu persetujuan</span>
    </div>
    <div class="p-0">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat & Jumlah</th>
                        <th>Tgl Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $groupedPendingLoans = $loans->groupBy('user_id'); @endphp
                    @forelse($groupedPendingLoans as $userLoans)
                        <tr>
                            <td class="fw-semibold">{{ $userLoans->first()->user->name }}</td>
                            <td>
                                @foreach($userLoans as $loan)
                                    <div class="tool-list-item">
                                        <span class="fw-medium">{{ $loan->tool->nama_alat }}</span>
                                        <span class="badge bg-secondary bg-opacity-10 text-dark ms-2">{{ $loan->jumlah ?? 1 }} unit</span>
                                    </div>
                                @endforeach
                            </td>
                            <td>
                                @foreach($userLoans as $loan)
                                    <div class="tool-list-item">{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d-m-Y') }}</div>
                                @endforeach
                            </td>
                            <td>
                                @foreach($userLoans as $loan)
                                    <div class="tool-list-item">{{ \Carbon\Carbon::parse($loan->tanggal_kembali_rencana)->format('d-m-Y') }}</div>
                                @endforeach
                            </td>
                            <td>
                                @foreach($userLoans as $loan)
                                    <div class="tool-list-item d-flex gap-2">
                                        <button type="button"
                                            class="btn btn-sm btn-success btn-open-approve-modal"
                                            data-bs-toggle="modal"
                                            data-bs-target="#approveModal"
                                            data-loan-id="{{ $loan->id }}"
                                            data-tool-name="{{ $loan->tool->nama_alat }}">
                                            <i class="bi bi-check-lg"></i> Setujui
                                        </button>
                                        <form action="{{ url('/petugas/reject/' .$loan->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i> Tolak</button>
                                        </form>
                                    </div>
                                @endforeach
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted"><i class="bi bi-check-circle me-2"></i>Tidak ada permintaan baru</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 2. Sedang Dipinjam -->
<div class="section-card">
    <div class="section-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3><i class="bi bi-clock-history me-2 text-warning"></i> Sedang Dipinjam</h3>
        <span class="badge-soft">Aktif / Belum dikembalikan</span>
    </div>
    <div class="p-0">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Status</th>
                        <th>Rencana Kembali</th>
                        <th>Tgl Kembali (Aktual)</th>
                        <th>Jumlah</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $groupedActiveLoans = $activeLoans->groupBy('user_id'); @endphp
                    @forelse($groupedActiveLoans as $userActiveLoans)
                        <tr>
                            <td class="fw-semibold">{{ $userActiveLoans->first()->user->name }}</td>
                            <td>
                                @foreach($userActiveLoans as $active)
                                    <div class="tool-list-item">{{ $active->tool->nama_alat }}</div>
                                @endforeach
                            </td>
                            <td><span class="badge-status"><i class="bi bi-arrow-repeat me-1"></i>Dipinjam</span></td>
                            <td>
                                @foreach($userActiveLoans as $active)
                                    <div class="tool-list-item">{{ $active->tanggal_kembali_rencana->format('d-m-Y') }}</div>
                                @endforeach
                            </td>
                            <td>
                                @foreach($userActiveLoans as $active)
                                    <div class="tool-list-item">
                                        <input type="date" name="tanggal_kembali_aktual" class="form-control form-control-sm form-control-sm-custom tgl-aktual"
                                            data-id="{{ $active->id }}"
                                            data-rencana="{{ $active->tanggal_kembali_rencana->format('Y-m-d') }}"
                                            value="{{ date('Y-m-d') }}">
                                    </div>
                                @endforeach
                            </td>
                            <td>
                                @foreach($userActiveLoans as $active)
                                    <div class="tool-list-item">{{ $active->jumlah }}</div>
                                @endforeach
                            </td>
                            <td>
                                @foreach($userActiveLoans as $active)
                                    <div class="tool-list-item denda-display" id="denda-{{ $active->id }}">
                                        <span class="text-muted">Rp 0</span>
                                    </div>
                                @endforeach
                            </td>
                            <td>
                                @foreach($userActiveLoans as $active)
                                    <div class="tool-list-item">
                                        <div class="mb-2">
                                            @if($active->initial_photo)
                                                <a href="{{ asset('storage/' . $active->initial_photo) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                    <i class="bi bi-camera"></i> Foto awal
                                                </a>
                                            @else
                                                <small class="text-muted">Tidak ada foto</small>
                                            @endif
                                        </div>
                                        <div class="mb-2">
                                            <select name="kerusakan" class="form-select form-select-sm select-kerusakan" data-id="{{ $active->id }}" style="font-size:0.75rem;">
                                                <option value="tidak_rusak">Tidak rusak (Rp 0)</option>
                                                <option value="ringan">Rusak ringan (Rp 5.000)</option>
                                                <option value="sedang">Rusak sedang (Rp 10.000)</option>
                                                <option value="berat">Rusak berat (Rp 20.000)</option>
                                            </select>
                                        </div>
                                        <button type="button"
                                            class="btn btn-sm btn-primary btn-open-return-modal"
                                            data-bs-toggle="modal"
                                            data-bs-target="#returnModal"
                                            data-loan-id="{{ $active->id }}"
                                            data-tool-name="{{ $active->tool->nama_alat }}">
                                            <i class="bi bi-upload"></i> Proses kembali
                                        </button>
                                    </div>
                                @endforeach
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada peminjaman aktif</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 3. Sudah Dikembalikan -->
<div class="section-card">
    <div class="section-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3><i class="bi bi-archive me-2 text-success"></i> Sudah Dikembalikan</h3>
        <span class="badge-soft">Riwayat selesai</span>
    </div>
    <div class="p-0">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Status</th>
                        <th>Tgl Kembali Aktual</th>
                        <th>Jumlah</th>
                        <th>Denda</th>
                        <th>Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @php $groupedReturnedLoans = $sudahDikembalikan->groupBy('user_id'); @endphp
                    @forelse($groupedReturnedLoans as $userReturnedLoans)
                        <tr>
                            <td class="fw-semibold">{{ $userReturnedLoans->first()->user->name }}</td>
                            <td>
                                @foreach($userReturnedLoans as $sudah)
                                    <div class="tool-list-item">{{ $sudah->tool->nama_alat }}</div>
                                @endforeach
                            </td>
                            <td><span class="badge bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle"></i> Kembali</span></td>
                            <td>
                                @foreach($userReturnedLoans as $sudah)
                                    <div class="tool-list-item">{{ $sudah->tanggal_kembali_aktual ? $sudah->tanggal_kembali_aktual->format('d-m-Y') : '-' }}</div>
                                @endforeach
                            </td>
                            <td>
                                @foreach($userReturnedLoans as $sudah)
                                    <div class="tool-list-item">{{ $sudah->jumlah }}</div>
                                @endforeach
                            </td>
                            <td>
                                @foreach($userReturnedLoans as $sudah)
                                    <div class="tool-list-item">
                                        @if($sudah->denda > 0)
                                            <span class="text-danger fw-bold">Rp {{ number_format($sudah->denda, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-muted">Rp 0</span>
                                        @endif
                                    </div>
                                @endforeach
                            </td>
                            <td>
                                @foreach($userReturnedLoans as $sudah)
                                    <div class="tool-list-item">
                                        @if($sudah->proof_photo)
                                            <a href="{{ asset('storage/' . $sudah->proof_photo) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-image"></i> Lihat
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                @endforeach
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada pengembalian tercatat</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Persetujuan (foto awal) -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <form id="approveModalForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Setujui Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Upload foto kondisi awal untuk alat: <strong id="approveToolName">-</strong></p>
                    <input type="file" name="initial_photo" accept="image/*" required class="form-control">
                    <small class="text-muted mt-1 d-block">Format JPG/PNG, maks 2MB.</small>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Setujui</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Pengembalian (foto akhir) -->
<div class="modal fade" id="returnModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <form id="returnModalForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="tanggal_kembali_aktual" id="modalTanggalKembaliAktual">
                <input type="hidden" name="kerusakan" id="modalKerusakan">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Proses Pengembalian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Upload foto kondisi akhir untuk alat: <strong id="returnToolName">-</strong></p>
                    <input type="file" name="proof_photo" accept="image/*" required class="form-control">
                    <small class="text-muted mt-1 d-block">Tanggal kembali & kerusakan mengikuti pilihan di tabel.</small>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Proses Kembali</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script (fungsi denda dan modal tetap sama seperti semula, hanya penyesuaian selector) -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function hitungDendaKeterlambatan(tglRencana, tglAktual) {
            if (!tglRencana || !tglAktual) return 0;
            const rencana = new Date(tglRencana);
            const aktual = new Date(tglAktual);
            rencana.setHours(0,0,0,0);
            aktual.setHours(0,0,0,0);
            if (aktual <= rencana) return 0;
            const diffDays = Math.ceil((aktual - rencana) / (1000*60*60*24));
            return diffDays * 5000;
        }
        function getDendaKerusakan(value) {
            switch(value) {
                case 'ringan': return 5000;
                case 'sedang': return 10000;
                case 'berat': return 20000;
                default: return 0;
            }
        }
        function updateTotalDenda(loanId) {
            const tglInput = document.querySelector(`.tgl-aktual[data-id="${loanId}"]`);
            const selectKerusakan = document.querySelector(`.select-kerusakan[data-id="${loanId}"]`);
            const dendaSpan = document.getElementById(`denda-${loanId}`);
            if (!tglInput || !selectKerusakan || !dendaSpan) return;
            const tglRencana = tglInput.getAttribute('data-rencana');
            const tglAktual = tglInput.value;
            const kerusakan = selectKerusakan.value;
            const dendaTelat = hitungDendaKeterlambatan(tglRencana, tglAktual);
            const dendaRusak = getDendaKerusakan(kerusakan);
            const total = dendaTelat + dendaRusak;
            dendaSpan.innerHTML = total > 0 ? `<span class="text-danger fw-bold">Rp ${total.toLocaleString('id-ID')}</span>` : `<span class="text-muted">Rp 0</span>`;
        }
        // Pasang event
        document.querySelectorAll('.tgl-aktual').forEach(input => {
            const id = input.dataset.id;
            updateTotalDenda(id);
            input.addEventListener('change', () => updateTotalDenda(id));
        });
        document.querySelectorAll('.select-kerusakan').forEach(select => {
            const id = select.dataset.id;
            select.addEventListener('change', () => updateTotalDenda(id));
        });
        // Modal approve
        const approveModalForm = document.getElementById('approveModalForm');
        const approveToolName = document.getElementById('approveToolName');
        document.querySelectorAll('.btn-open-approve-modal').forEach(btn => {
            btn.addEventListener('click', function() {
                const loanId = this.dataset.loanId;
                const toolName = this.dataset.toolName;
                approveModalForm.action = `/petugas/approve/${loanId}`;
                approveToolName.textContent = toolName || '-';
            });
        });
        // Modal return
        const returnModalForm = document.getElementById('returnModalForm');
        const returnToolName = document.getElementById('returnToolName');
        const modalTanggal = document.getElementById('modalTanggalKembaliAktual');
        const modalKerusakan = document.getElementById('modalKerusakan');
        document.querySelectorAll('.btn-open-return-modal').forEach(btn => {
            btn.addEventListener('click', function() {
                const loanId = this.dataset.loanId;
                const toolName = this.dataset.toolName;
                const tglInput = document.querySelector(`.tgl-aktual[data-id="${loanId}"]`);
                const kerusakanSelect = document.querySelector(`.select-kerusakan[data-id="${loanId}"]`);
                returnModalForm.action = `/petugas/return/${loanId}`;
                returnToolName.textContent = toolName || '-';
                modalTanggal.value = tglInput ? tglInput.value : '';
                modalKerusakan.value = kerusakanSelect ? kerusakanSelect.value : 'tidak_rusak';
            });
        });
    });
</script>
@endsection