@extends('layouts.app')

@section('title', 'Invoice Management')
@section('page-title', 'Invoice Management')

@section('content')
<div class="container-fluid p-0">
    {{-- Breadcrumb --}}
    <x-breadcrumb :items="['Invoice' => null]" />

    {{-- ── Page Header ── --}}
    <div class="row align-items-center gy-3 mb-4">
        <div class="col-12 col-md">
            <h4 class="fw-bold text-dark mb-1">Invoice Management</h4>
            <p class="text-secondary small mb-0">Kelola seluruh invoice pembayaran royalti composer.</p>
        </div>
        <div class="col-12 col-md-auto">
            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="{{ route('invoices.trash') }}" class="btn btn-secondary-custom">
                    <i class="bi bi-trash3 me-1"></i> Tempat Sampah
                </a>
                <a href="{{ route('invoices.export-pdf', request()->query()) }}" target="_blank"
                   class="btn btn-secondary-custom border text-dark bg-white" title="Export PDF Laporan Invoice">
                    <i class="bi bi-file-earmark-pdf text-danger me-1"></i> Export PDF
                </a>
                <a href="{{ route('invoices.create') }}" class="btn btn-primary-custom">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Invoice
                </a>
            </div>
        </div>
    </div>

    {{-- ── Summary Cards: 5 cards (Desktop: 5 per row or 3+2, Tablet/Mobile responsive) ── --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card title="Total Invoice" :value="number_format($stats['total'])"
                icon="bi-receipt" subtitle="Terdaftar dalam sistem" />
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card title="Draft" :value="number_format($stats['draft'])"
                icon="bi-file-earmark" subtitle="Belum diterbitkan" />
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card title="Unpaid" :value="number_format($stats['unpaid'])"
                icon="bi-exclamation-circle-fill" subtitle="Menunggu pembayaran" />
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card title="Paid" :value="number_format($stats['paid'])"
                icon="bi-check-circle-fill" subtitle="Telah lunas" :accent="true" />
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card title="Cancelled" :value="number_format($stats['cancelled'])"
                icon="bi-x-circle-fill" subtitle="Dibatalkan" />
        </div>
    </div>

    {{-- ── Search & Filter ── --}}
    <div class="card-custom mb-4 p-3">
        <form method="GET" action="{{ route('invoices.index') }}" id="filterForm">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Cari Invoice</label>
                    <div class="search-box-wrapper">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="form-control search-box-input"
                            placeholder="No. Invoice, Composer, No. Kontrak..."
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
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small fw-semibold text-secondary mb-1">Periode Invoice</label>
                    <div class="input-group">
                        <input type="date" name="issue_start" class="form-control px-1" style="height:40px; font-size:0.75rem;"
                            value="{{ request('issue_start') }}" title="Mulai Invoice" onchange="this.form.submit()">
                        <input type="date" name="issue_end" class="form-control px-1" style="height:40px; font-size:0.75rem;"
                            value="{{ request('issue_end') }}" title="Sampai Invoice" onchange="this.form.submit()">
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small fw-semibold text-secondary mb-1">Jatuh Tempo</label>
                    <div class="input-group">
                        <input type="date" name="due_start" class="form-control px-1" style="height:40px; font-size:0.75rem;"
                            value="{{ request('due_start') }}" title="Mulai Due Date" onchange="this.form.submit()">
                        <input type="date" name="due_end" class="form-control px-1" style="height:40px; font-size:0.75rem;"
                            value="{{ request('due_end') }}" title="Sampai Due Date" onchange="this.form.submit()">
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-1 d-flex align-items-end">
                    @if(request()->hasAny(['search','composer_id','status','issue_start','issue_end','due_start','due_end']))
                        <a href="{{ route('invoices.index') }}"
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
                'invoice_number' => 'No. Invoice',
                'issue_date'     => 'Tgl Invoice',
                'due_date'       => 'Jatuh Tempo',
                'amount'         => 'Nominal',
                'grand_total'    => 'Grand Total',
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

    {{-- ── Data Table & Mobile Cards ── --}}
    <x-table-card title="Daftar Invoice"
        :subtitle="'Menampilkan ' . ($invoices->firstItem() ?? 0) . '–' . ($invoices->lastItem() ?? 0) . ' dari ' . $invoices->total() . ' invoice'">

        @if($invoices->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="white-space:nowrap;">No. Invoice</th>
                            <th style="white-space:nowrap;">Composer</th>
                            <th style="white-space:nowrap;">No. Kontrak</th>
                            <th style="white-space:nowrap;">Tgl Invoice</th>
                            <th style="white-space:nowrap;">Jatuh Tempo</th>
                            <th style="white-space:nowrap;" class="text-end">Nominal</th>
                            <th style="white-space:nowrap;" class="text-end">Grand Total</th>
                            <th style="white-space:nowrap;">Status</th>
                            <th class="text-end" style="width:130px; white-space:nowrap;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $inv)
                            <tr>
                                <td style="white-space:nowrap;">
                                    <span class="badge bg-light text-dark border fw-semibold">{{ $inv->invoice_number }}</span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <div class="fw-medium text-dark small">{{ $inv->composer?->full_name ?? '-' }}</div>
                                    @if($inv->composer?->stage_name)
                                        <small class="text-muted"><i class="bi bi-mic me-1"></i>{{ $inv->composer->stage_name }}</small>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;">
                                    @if($inv->contract)
                                        <span class="badge rounded-pill" style="background:#E8F5E9; color:#1E4D3D; font-size:0.75rem;">
                                            {{ $inv->contract->contract_number }}
                                        </span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;" class="small text-muted">
                                    {{ format_indonesian_date($inv->issue_date, 'd M Y') }}
                                </td>
                                <td style="white-space:nowrap;" class="small">
                                    @php
                                        $isOverdue = $inv->due_date && $inv->due_date->isPast() && $inv->status !== 'Paid' && $inv->status !== 'Cancelled';
                                    @endphp
                                    <span class="{{ $isOverdue ? 'text-danger fw-semibold' : 'text-muted' }}">
                                        @if($isOverdue)<i class="bi bi-exclamation-circle me-1"></i>@endif
                                        {{ format_indonesian_date($inv->due_date, 'd M Y') }}
                                    </span>
                                </td>
                                <td style="white-space:nowrap;" class="text-end small">
                                    {{ format_rupiah($inv->amount) }}
                                </td>
                                <td style="white-space:nowrap;" class="text-end fw-bold text-dark">
                                    {{ format_rupiah($inv->grand_total) }}
                                </td>
                                <td>
                                    @php
                                        $stBadge = match($inv->status) {
                                            'Paid'      => 'bg-success text-white',
                                            'Unpaid'    => 'bg-warning text-dark',
                                            'Cancelled' => 'bg-danger text-white',
                                            default     => 'bg-secondary text-white',
                                        };
                                    @endphp
                                    <span class="badge rounded-pill {{ $stBadge }} px-2 py-1" style="font-size:0.75rem;">
                                        {{ $inv->status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('invoices.show', $inv->id) }}"
                                           class="btn btn-sm btn-light border text-primary" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('invoices.edit', $inv->id) }}"
                                           class="btn btn-sm btn-light border text-warning" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="{{ route('invoices.single-pdf', $inv->id) }}" target="_blank"
                                           class="btn btn-sm btn-light border text-danger" title="PDF Invoice">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                        <button type="button"
                                            class="btn btn-sm btn-light border text-danger" title="Hapus"
                                            onclick="confirmDelete({{ $inv->id }}, '{{ addslashes($inv->invoice_number) }}')">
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
                    Showing <span class="fw-semibold text-dark">{{ $invoices->firstItem() ?? 0 }}–{{ $invoices->lastItem() ?? 0 }}</span>
                    of <span class="fw-semibold text-dark">{{ $invoices->total() }}</span> invoice
                    <span class="ms-2 badge bg-light text-secondary border">
                        Page {{ $invoices->currentPage() }} of {{ $invoices->lastPage() }}
                    </span>
                </div>
                <div>{{ $invoices->links('pagination.custom') }}</div>
            </div>
        @else
            <x-empty-state
                title="Belum Ada Invoice"
                message="Belum ada invoice yang dibuat atau tidak ada yang cocok dengan filter aktif."
                icon="bi-receipt"
                actionLabel="Tambah Invoice Baru"
                :actionHref="route('invoices.create')"
            />
        @endif
    </x-table-card>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark">Konfirmasi Hapus Invoice</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger-subtle text-danger p-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:46px; height:46px;">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    </div>
                    <div>
                        <p class="mb-1 fw-medium text-dark">Yakin ingin menghapus invoice ini?</p>
                        <small class="text-muted" id="deleteInvoiceName"></small>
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
    document.getElementById('deleteInvoiceName').textContent = 'Nomor: ' + number;
    document.getElementById('deleteForm').action = '/invoices/' + id;
    modal.show();
}
@if(session('toast'))
document.addEventListener('DOMContentLoaded', function () {
    showToast("{{ session('toast.title') }}", "{{ session('toast.message') }}", "{{ session('toast.variant') }}");
});
@endif
</script>
@endpush
