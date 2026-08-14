@extends('layouts.app')

@section('title', 'Royalty Management')
@section('page-title', 'Royalty Management')

@section('content')
<div class="container-fluid p-0">
    {{-- Breadcrumb --}}
    <x-breadcrumb :items="['Royalti' => null]" />

    {{-- ── Page Header ── --}}
    <div class="row align-items-center gy-3 mb-4">
        <div class="col-12 col-md">
            <h4 class="fw-bold text-dark mb-1">Royalty Management</h4>
            <p class="text-secondary small mb-0">Kelola pembayaran royalti seluruh composer.</p>
        </div>
        <div class="col-12 col-md-auto">
            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="{{ route('royalties.trash') }}" class="btn btn-secondary-custom">
                    <i class="bi bi-trash3 me-1"></i> Tempat Sampah
                </a>
                <a href="{{ route('royalties.export-pdf', request()->query()) }}" target="_blank"
                   class="btn btn-secondary-custom border text-dark bg-white" title="Export PDF Laporan Royalti">
                    <i class="bi bi-file-earmark-pdf text-danger me-1"></i> Export PDF
                </a>
                <a href="{{ route('royalties.create') }}" class="btn btn-primary-custom">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Royalti
                </a>
            </div>
        </div>
    </div>

    {{-- ── Summary Cards ── --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card title="Total Royalti" :value="number_format($stats['total'])"
                icon="bi-cash-stack" subtitle="Terdaftar dalam sistem" />
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card title="Pending" :value="number_format($stats['pending'])"
                icon="bi-hourglass-split" subtitle="Menunggu proses" />
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card title="Waiting Approval" :value="number_format($stats['waiting_approval'])"
                icon="bi-clock-history" subtitle="Menunggu persetujuan" />
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card title="Paid" :value="number_format($stats['paid'])"
                icon="bi-check-circle-fill" subtitle="Telah dibayar" :accent="true" />
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card title="Cancelled" :value="number_format($stats['cancelled'])"
                icon="bi-x-circle-fill" subtitle="Dibatalkan" />
        </div>
    </div>

    {{-- ── Search & Filter ── --}}
    <div class="card-custom mb-4 p-3">
        <form method="GET" action="{{ route('royalties.index') }}" id="filterForm">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Cari Royalti</label>
                    <div class="search-box-wrapper">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="form-control search-box-input"
                            placeholder="Royalty ID, Composer, Asset, Invoice..."
                            value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small fw-semibold text-secondary mb-1">Composer</label>
                    <select name="composer_id" class="form-select" style="height:40px;" onchange="this.form.submit()">
                        <option value="">-- Semua Composer --</option>
                        @foreach($composers as $c)
                            <option value="{{ $c->id }}" {{ request('composer_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small fw-semibold text-secondary mb-1">Status</label>
                    <select name="status" class="form-select" style="height:40px;" onchange="this.form.submit()">
                        <option value="">-- Semua Status --</option>
                        @foreach($statuses as $s)
                            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Periode</label>
                    <div class="input-group">
                        <input type="date" name="period_start" class="form-control px-1" style="height:40px; font-size:0.75rem;"
                            value="{{ request('period_start') }}" title="Mulai Periode" onchange="this.form.submit()">
                        <input type="date" name="period_end" class="form-control px-1" style="height:40px; font-size:0.75rem;"
                            value="{{ request('period_end') }}" title="Sampai Periode" onchange="this.form.submit()">
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-2 d-flex align-items-end">
                    @if(request()->hasAny(['search','composer_id','status','period_start','period_end']))
                        <a href="{{ route('royalties.index') }}"
                           class="btn btn-light border text-danger d-flex align-items-center justify-content-center w-100"
                           style="height:40px;" title="Reset Filter">
                            <i class="bi bi-x-circle me-1"></i> Reset
                        </a>
                    @else
                        <button type="submit"
                            class="btn btn-primary-custom d-flex align-items-center justify-content-center w-100"
                            style="height:40px;">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- ── Sort Bar ── --}}
    <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
        <small class="text-muted fw-semibold me-1">Urut:</small>
        @php
            $currentSort = request('sort_by', 'created_at');
            $currentDir  = request('sort_dir', 'desc');
            $sorts = [
                'created_at'     => 'Terbaru',
                'royalty_number' => 'Royalty ID',
                'earned_date'    => 'Tanggal',
                'royalty_amount' => 'Nominal',
                'gross_amount'   => 'Gross Revenue',
                'status'         => 'Status',
            ];
        @endphp
        @foreach($sorts as $key => $label)
            @php
                $dir      = ($currentSort === $key && $currentDir === 'asc') ? 'desc' : 'asc';
                $icon     = $currentSort === $key ? ($currentDir === 'asc' ? 'bi-sort-up' : 'bi-sort-down') : '';
                $isActive = $currentSort === $key;
            @endphp
            <a href="{{ request()->fullUrlWithQuery(['sort_by' => $key, 'sort_dir' => $dir]) }}"
               class="btn d-inline-flex align-items-center justify-content-center gap-1 {{ $isActive ? 'btn-primary-custom' : 'btn-light border' }}"
               style="height:32px; padding:0 0.75rem; border-radius:8px; font-size:0.78rem; line-height:1; white-space:nowrap;">
                @if($icon)<i class="bi {{ $icon }}" style="font-size:0.78rem;"></i>@endif
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- ── Data Table ── --}}
    <x-table-card title="Daftar Royalti"
        :subtitle="'Menampilkan ' . ($royalties->firstItem() ?? 0) . '–' . ($royalties->lastItem() ?? 0) . ' dari ' . $royalties->total() . ' royalti'">

        @if($royalties->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="white-space:nowrap;">Royalty ID</th>
                            <th style="white-space:nowrap;">Composer</th>
                            <th style="white-space:nowrap;">Asset Lagu</th>
                            <th style="white-space:nowrap;">No. Kontrak</th>
                            <th style="white-space:nowrap;">No. Invoice</th>
                            <th style="white-space:nowrap;">Periode</th>
                            <th style="white-space:nowrap;" class="text-end">Nominal Royalti</th>
                            <th style="white-space:nowrap;">Status</th>
                            <th class="text-end" style="width:130px; white-space:nowrap;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($royalties as $r)
                            <tr>
                                <td style="white-space:nowrap;">
                                    <span class="badge bg-light text-dark border fw-semibold">{{ $r->royalty_number }}</span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <div class="fw-medium text-dark small">{{ $r->composer?->full_name ?? '-' }}</div>
                                    @if($r->composer?->stage_name)
                                        <small class="text-muted"><i class="bi bi-mic me-1"></i>{{ $r->composer->stage_name }}</small>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;">
                                    <div class="small text-dark">{{ $r->songAsset?->title ?? '-' }}</div>
                                    @if($r->songAsset?->asset_code)
                                        <small class="text-muted">{{ $r->songAsset->asset_code }}</small>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;">
                                    @if($r->contract)
                                        <span class="badge rounded-pill" style="background:#E8F5E9; color:#1E4D3D; font-size:0.75rem;">
                                            {{ $r->contract->contract_number }}
                                        </span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;">
                                    @if($r->invoice)
                                        <span class="badge rounded-pill" style="background:#E3F2FD; color:#1565C0; font-size:0.75rem;">
                                            {{ $r->invoice->invoice_number }}
                                        </span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;" class="small text-muted">
                                    @if($r->period_start && $r->period_end)
                                        {{ format_indonesian_date($r->period_start, 'd M Y') }} –
                                        {{ format_indonesian_date($r->period_end, 'd M Y') }}
                                    @elseif($r->earned_date)
                                        {{ format_indonesian_date($r->earned_date, 'd M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td style="white-space:nowrap;" class="text-end fw-bold text-dark">
                                    {{ format_rupiah($r->royalty_amount) }}
                                </td>
                                <td>
                                    @php
                                        $stBadge = match($r->status) {
                                            'Paid'             => 'bg-success text-white',
                                            'Pending'          => 'bg-warning text-dark',
                                            'Waiting Approval' => 'bg-info text-white',
                                            'Cancelled'        => 'bg-danger text-white',
                                            default            => 'bg-secondary text-white',
                                        };
                                    @endphp
                                    <span class="badge rounded-pill {{ $stBadge }} px-2 py-1" style="font-size:0.75rem;">
                                        {{ $r->status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('royalties.show', $r->id) }}"
                                           class="btn btn-sm btn-light border text-primary" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('royalties.edit', $r->id) }}"
                                           class="btn btn-sm btn-light border text-warning" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="{{ route('royalties.single-pdf', $r->id) }}" target="_blank"
                                           class="btn btn-sm btn-light border text-danger" title="PDF Royalti">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                        <button type="button"
                                            class="btn btn-sm btn-light border text-danger" title="Hapus"
                                            onclick="confirmDelete({{ $r->id }}, '{{ addslashes($r->royalty_number) }}')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 mt-3 pt-3 border-top">
                <div class="text-muted small text-center text-md-start">
                    Showing <span class="fw-semibold text-dark">{{ $royalties->firstItem() ?? 0 }}–{{ $royalties->lastItem() ?? 0 }}</span>
                    of <span class="fw-semibold text-dark">{{ $royalties->total() }}</span> royalti
                    <span class="ms-2 badge bg-light text-secondary border">
                        Page {{ $royalties->currentPage() }} of {{ $royalties->lastPage() }}
                    </span>
                </div>
                <div>{{ $royalties->links('pagination.custom') }}</div>
            </div>
        @else
            <x-empty-state
                title="Belum Ada Royalti"
                message="Belum ada data royalti atau tidak ada yang cocok dengan filter aktif."
                icon="bi-cash-stack"
                actionLabel="Tambah Royalti Baru"
                :actionHref="route('royalties.create')"
            />
        @endif
    </x-table-card>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark">Konfirmasi Hapus Royalti</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger-subtle text-danger p-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:46px; height:46px;">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    </div>
                    <div>
                        <p class="mb-1 fw-medium text-dark">Yakin ingin menghapus royalti ini?</p>
                        <small class="text-muted" id="deleteRoyaltyName"></small>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" action="">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-3 px-4">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(id, number) {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    document.getElementById('deleteRoyaltyName').textContent = 'Nomor: ' + number;
    document.getElementById('deleteForm').action = '/royalties/' + id;
    modal.show();
}
@if(session('toast'))
document.addEventListener('DOMContentLoaded', function () {
    showToast("{{ session('toast.title') }}", "{{ session('toast.message') }}", "{{ session('toast.variant') }}");
});
@endif
</script>
@endpush
