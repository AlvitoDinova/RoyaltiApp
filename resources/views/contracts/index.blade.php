@extends('layouts.app')

@section('title', 'Manajemen Kontrak')
@section('page-title', 'Contract Management')

@section('content')
<div class="container-fluid p-0">
    {{-- Breadcrumb --}}
    <x-breadcrumb :items="['Kontrak' => null]" />

    {{-- ── Page Header ── --}}
    <div class="row align-items-center gy-3 mb-4">
        <div class="col-12 col-md">
            <h4 class="fw-bold text-dark mb-1">Katalog Kontrak</h4>
            <p class="text-secondary small mb-0">Kelola data kontrak antara Composer dan Asset Lagu.</p>
        </div>
        <div class="col-12 col-md-auto">
            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="{{ route('contracts.trash') }}" class="btn btn-secondary-custom">
                    <i class="bi bi-trash3 me-1"></i> Tempat Sampah
                </a>
                <a href="{{ route('contracts.export-pdf', request()->query()) }}" target="_blank" class="btn btn-secondary-custom border text-dark bg-white" title="Export PDF Laporan Kontrak">
                    <i class="bi bi-file-earmark-pdf text-danger me-1"></i> Export PDF
                </a>
                <a href="{{ route('contracts.create') }}" class="btn btn-primary-custom">
                    <i class="bi bi-file-earmark-plus me-1"></i> Buat Kontrak
                </a>
            </div>
        </div>
    </div>

    {{-- ── Summary Cards: 4 per row Desktop, 2 per row Tablet, 1 per row Mobile ── --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card title="Total Kontrak" :value="number_format($stats['total'])"
                icon="bi-file-earmark-text" subtitle="Terdaftar dalam sistem" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card title="Active" :value="number_format($stats['active'])"
                icon="bi-check-circle-fill" subtitle="Kontrak berjalan" :accent="true" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card title="Expired" :value="number_format($stats['expired'])"
                icon="bi-clock-history" subtitle="Kontrak berakhir" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card title="Draft" :value="number_format($stats['draft'])"
                icon="bi-file-earmark" subtitle="Belum aktif" />
        </div>
    </div>

    {{-- ── Search & Filter ── --}}
    <div class="card-custom mb-4 p-3">
        <form method="GET" action="{{ route('contracts.index') }}" id="filterForm">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Cari Kontrak</label>
                    <div class="search-box-wrapper">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="form-control search-box-input"
                            placeholder="No. Kontrak, Composer, Judul, Tipe..."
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
                    <label class="form-label small fw-semibold text-secondary mb-1">Tipe Kontrak</label>
                    <select name="contract_type" class="form-select" style="height:40px;" onchange="this.form.submit()">
                        <option value="">-- Tipe --</option>
                        @foreach($contractTypes as $t)
                            <option value="{{ $t }}" {{ request('contract_type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small fw-semibold text-secondary mb-1">Status</label>
                    <select name="status" class="form-select" style="height:40px;" onchange="this.form.submit()">
                        <option value="">-- Status --</option>
                        @foreach(\App\Models\Contract::statusOptions() as $s)
                            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small fw-semibold text-secondary mb-1">Tgl Mulai Dari / Sampai</label>
                    <div class="input-group">
                        <input type="date" name="start_date" class="form-control px-1" style="height:40px; font-size:0.75rem;" value="{{ request('start_date') }}" title="Mulai Dari" onchange="this.form.submit()">
                        <input type="date" name="end_date" class="form-control px-1" style="height:40px; font-size:0.75rem;" value="{{ request('end_date') }}" title="Mulai Sampai" onchange="this.form.submit()">
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-1 d-flex align-items-end">
                    @if(request()->hasAny(['search','composer_id','contract_type','status','start_date','end_date']))
                        <a href="{{ route('contracts.index') }}"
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
                'created_at'      => 'Terbaru',
                'contract_number' => 'No. Kontrak',
                'start_date'      => 'Tgl Mulai',
                'end_date'        => 'Tgl Berakhir',
                'status'          => 'Status',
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
    <x-table-card title="Daftar Kontrak"
        :subtitle="'Menampilkan ' . ($contracts->firstItem() ?? 0) . '–' . ($contracts->lastItem() ?? 0) . ' dari ' . $contracts->total() . ' kontrak'">

        @if($contracts->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="white-space:nowrap;">No. Kontrak</th>
                            <th style="white-space:nowrap;">Composer</th>
                            <th>Judul Lagu</th>
                            <th style="white-space:nowrap;">Tipe</th>
                            <th style="white-space:nowrap;">Royalti %</th>
                            <th style="white-space:nowrap;">Tgl Mulai</th>
                            <th style="white-space:nowrap;">Tgl Berakhir</th>
                            <th style="white-space:nowrap;">Status</th>
                            <th class="text-end" style="width:110px; white-space:nowrap;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contracts as $c)
                            <tr>
                                <td style="white-space:nowrap;">
                                    <span class="badge bg-light text-dark border fw-semibold">{{ $c->contract_number }}</span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <div class="fw-medium text-dark small">{{ $c->composer?->full_name ?? '-' }}</div>
                                    @if($c->composer?->stage_name)
                                        <small class="text-muted"><i class="bi bi-mic me-1"></i>{{ $c->composer->stage_name }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-medium text-dark">{{ $c->songAsset?->title ?? '-' }}</div>
                                    @if($c->songAsset)
                                        <small class="text-muted">{{ $c->songAsset->asset_code }}</small>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;">
                                    <span class="badge rounded-pill" style="background:#E8F5E9; color:#1E4D3D; font-size:0.75rem; font-weight:600;">
                                        {{ $c->contract_type }}
                                    </span>
                                </td>
                                <td style="white-space:nowrap;" class="fw-semibold text-dark">
                                    {{ number_format($c->royalty_percentage, 1) }}%
                                </td>
                                <td style="white-space:nowrap;" class="small text-muted">
                                    {{ format_indonesian_date($c->start_date, 'd M Y') }}
                                </td>
                                <td style="white-space:nowrap;" class="small">
                                    @php
                                        $isExpiringSoon = $c->end_date && $c->end_date->diffInDays(now()) <= 30 && $c->end_date->isFuture();
                                    @endphp
                                    <span class="{{ $isExpiringSoon ? 'text-warning fw-semibold' : 'text-muted' }}">
                                        @if($isExpiringSoon)<i class="bi bi-exclamation-triangle me-1"></i>@endif
                                        {{ format_indonesian_date($c->end_date, 'd M Y') }}
                                    </span>
                                </td>
                                <td><x-status-badge :status="$c->status" /></td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('contracts.show', $c->id) }}"
                                           class="btn btn-sm btn-light border text-primary" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('contracts.edit', $c->id) }}"
                                           class="btn btn-sm btn-light border text-warning" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="{{ route('contracts.single-pdf', $c->id) }}" target="_blank"
                                           class="btn btn-sm btn-light border text-danger" title="PDF Kontrak">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                        <button type="button"
                                            class="btn btn-sm btn-light border text-danger" title="Hapus"
                                            onclick="confirmDelete({{ $c->id }}, '{{ addslashes($c->contract_number) }}')">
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
                    Showing <span class="fw-semibold text-dark">{{ $contracts->firstItem() ?? 0 }}–{{ $contracts->lastItem() ?? 0 }}</span>
                    of <span class="fw-semibold text-dark">{{ $contracts->total() }}</span> kontrak
                    <span class="ms-2 badge bg-light text-secondary border">
                        Page {{ $contracts->currentPage() }} of {{ $contracts->lastPage() }}
                    </span>
                </div>
                <div>{{ $contracts->links('pagination.custom') }}</div>
            </div>
        @else
            <x-empty-state
                title="Belum Ada Kontrak"
                message="Belum ada kontrak yang dibuat atau tidak ada yang cocok dengan filter aktif."
                icon="bi-file-earmark-text"
                actionLabel="Buat Kontrak Baru"
                :actionHref="route('contracts.create')"
            />
        @endif
    </x-table-card>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark">Konfirmasi Hapus Kontrak</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger-subtle text-danger p-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:46px; height:46px;">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    </div>
                    <div>
                        <p class="mb-1 fw-medium text-dark">Yakin ingin menghapus kontrak ini?</p>
                        <small class="text-muted" id="deleteContractName"></small>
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
    document.getElementById('deleteContractName').textContent = 'Nomor: ' + number;
    document.getElementById('deleteForm').action = '/contracts/' + id;
    modal.show();
}
@if(session('toast'))
document.addEventListener('DOMContentLoaded', function () {
    showToast("{{ session('toast.title') }}", "{{ session('toast.message') }}", "{{ session('toast.variant') }}");
});
@endif
</script>
@endpush
