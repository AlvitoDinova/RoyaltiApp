@extends('layouts.app')

@section('title', 'Manajemen Composer')
@section('page-title', 'Composer Management')

@section('content')
<div class="container-fluid p-0">
    {{-- Breadcrumb --}}
    <x-breadcrumb :items="['Composer' => null]" />

    {{-- ── SECTION 1: Page Header ── --}}
    {{-- Desktop: title left, buttons right. Mobile: title top, buttons stacked below --}}
    <div class="row align-items-center gy-3 mb-4">
        <div class="col-12 col-md">
            <h4 class="fw-bold text-dark mb-1">Katalog Composer</h4>
            <p class="text-secondary small mb-0">Kelola data pencipta lagu, lisensi, dan informasi perbankan.</p>
        </div>
        <div class="col-12 col-md-auto">
            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="{{ route('composers.trash') }}" class="btn btn-secondary-custom">
                    <i class="bi bi-trash3 me-1"></i> Tempat Sampah
                </a>
                <a href="{{ route('composers.create') }}" class="btn btn-primary-custom">
                    <i class="bi bi-person-plus-fill me-1"></i> Tambah Composer
                </a>
            </div>
        </div>
    </div>

    {{-- ── SECTION 2: Statistic Cards ── --}}
    {{-- Desktop(≥1200px): 4 per row | Tablet(≥576px): 2 per row | Mobile(<576px): 1 per row --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card
                title="Total Composer"
                :value="number_format($stats['total'])"
                icon="bi-people-fill"
                subtitle="Terdaftar dalam sistem"
            />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card
                title="Active Composer"
                :value="number_format($stats['active'])"
                icon="bi-check-circle-fill"
                subtitle="Status aktif lisensi"
                :accent="true"
            />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card
                title="Inactive Composer"
                :value="number_format($stats['inactive'])"
                icon="bi-dash-circle-fill"
                subtitle="Status tidak aktif"
            />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card
                title="Composer Baru Bulanan"
                :value="number_format($stats['new_this_month'])"
                icon="bi-person-badge-fill"
                subtitle="Bulan {{ now()->format('F Y') }}"
            />
        </div>
    </div>

    {{-- ── SECTION 3: Search & Filter ── --}}
    {{-- Desktop: 1 row | Tablet: wrap | Mobile: 3 separate full-width rows --}}
    <div class="card-custom mb-4 p-3">
        <form method="GET" action="{{ route('composers.index') }}" id="searchFilterForm">
            <div class="row g-3 align-items-center">
                {{-- Search Bar: full width on mobile, 5 cols on large screens --}}
                <div class="col-12 col-lg-5">
                    <div class="search-box-wrapper">
                        <i class="bi bi-search search-icon"></i>
                        <input
                            type="text"
                            name="search"
                            class="form-control search-box-input"
                            placeholder="Cari Kode, Nama, Telepon, Email, Negara..."
                            value="{{ request('search') }}"
                        >
                    </div>
                </div>

                {{-- Status Filter --}}
                <div class="col-12 col-sm-6 col-lg-3">
                    <select name="status" class="form-select" style="height:40px;" onchange="this.form.submit()">
                        <option value="">-- Semua Status --</option>
                        <option value="Active"   {{ request('status') === 'Active'   ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ request('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                {{-- Country Filter --}}
                <div class="col-12 col-sm-6 col-lg-3">
                    <select name="country" class="form-select" style="height:40px;" onchange="this.form.submit()">
                        <option value="">-- Semua Negara --</option>
                        @foreach($countries as $country)
                            <option value="{{ $country }}" {{ request('country') === $country ? 'selected' : '' }}>
                                {{ $country }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Reset button (only when filter is active) --}}
                @if(request()->hasAny(['search', 'status', 'country']))
                    <div class="col-12 col-lg-1 d-flex">
                        <a href="{{ route('composers.index') }}"
                           class="btn btn-light border text-danger d-inline-flex align-items-center justify-content-center flex-grow-1"
                           style="height:40px;"
                           title="Reset Filter">
                            <i class="bi bi-x-circle me-1"></i> Reset
                        </a>
                    </div>
                @endif
            </div>
        </form>
    </div>

    {{-- ── SECTION 4: Composer Table ── --}}
    {{-- Table wrapped in table-responsive: only the table scrolls horizontally, never the page --}}
    <x-table-card
        title="Daftar Composer"
        :subtitle="'Menampilkan ' . ($composers->firstItem() ?? 0) . '–' . ($composers->lastItem() ?? 0) . ' dari ' . $composers->total() . ' composer'"
    >
        @if($composers->count() > 0)

            {{-- IMPORTANT: Only the table is wrapped in table-responsive, never the whole page --}}
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="width:50px;">Foto</th>
                            <th style="white-space:nowrap;">Kode</th>
                            <th>Nama Composer</th>
                            <th style="white-space:nowrap;">Telepon</th>
                            <th>Email</th>
                            <th style="white-space:nowrap;">Negara</th>
                            <th style="white-space:nowrap;">Status</th>
                            <th style="white-space:nowrap;">Tanggal Daftar</th>
                            <th class="text-end" style="width:120px; white-space:nowrap;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($composers as $c)
                            <tr>
                                <td>
                                    <img
                                        src="{{ $c->photo_url }}"
                                        alt="{{ $c->full_name }}"
                                        class="rounded-circle object-fit-cover border"
                                        style="width:36px; height:36px;"
                                    >
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fw-semibold" style="white-space:nowrap;">
                                        {{ $c->composer_code }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $c->full_name }}</div>
                                    @if($c->stage_name)
                                        <small class="text-muted">
                                            <i class="bi bi-mic me-1"></i>{{ $c->stage_name }}
                                        </small>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;">{{ $c->phone }}</td>
                                <td>{{ $c->email ?? '-' }}</td>
                                <td style="white-space:nowrap;">
                                    <span class="small text-secondary">
                                        <i class="bi bi-geo-alt me-1"></i>{{ $c->country }}
                                    </span>
                                </td>
                                <td><x-status-badge :status="$c->status" /></td>
                                <td style="white-space:nowrap;">
                                    <span class="small text-muted">
                                        {{ format_indonesian_date($c->created_at, 'd M Y') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('composers.show', $c->id) }}"
                                           class="btn btn-sm btn-light border text-primary"
                                           title="Detail Profile">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('composers.edit', $c->id) }}"
                                           class="btn btn-sm btn-light border text-warning"
                                           title="Edit Data">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-light border text-danger"
                                            title="Hapus Composer"
                                            onclick="confirmDelete({{ $c->id }}, '{{ addslashes($c->full_name) }}')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- ── SECTION 5: Pagination Footer ── --}}
            {{-- Desktop: info left, links right | Mobile: centered stack --}}
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 mt-3 pt-3 border-top">
                <div class="text-muted small text-center text-md-start">
                    Showing
                    <span class="fw-semibold text-dark">{{ $composers->firstItem() ?? 0 }}–{{ $composers->lastItem() ?? 0 }}</span>
                    of
                    <span class="fw-semibold text-dark">{{ $composers->total() }}</span>
                    composers
                    <span class="ms-2 badge bg-light text-secondary border">
                        Page {{ $composers->currentPage() }} of {{ $composers->lastPage() }}
                    </span>
                </div>
                <div>
                    {{ $composers->links('pagination.custom') }}
                </div>
            </div>

        @else
            <x-empty-state
                title="Tidak Ada Data Composer"
                message="No composer has been added yet or matches your active filter criteria."
                icon="bi-people"
                actionLabel="Tambah Composer Baru"
                :actionHref="route('composers.create')"
            />
        @endif
    </x-table-card>
</div>

{{-- ── Soft Delete Confirmation Modal ── --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="deleteModalLabel">Confirm Soft Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger-subtle text-danger p-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:46px; height:46px;">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    </div>
                    <div>
                        <p class="mb-1 text-dark fw-medium">Are you sure you want to delete this composer?</p>
                        <small class="text-muted" id="deleteComposerName"></small>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-3 px-4">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function confirmDelete(id, name) {
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        document.getElementById('deleteComposerName').textContent = 'Composer: ' + name;
        document.getElementById('deleteForm').action = '/composers/' + id;
        modal.show();
    }

    @if(session('toast'))
        document.addEventListener('DOMContentLoaded', function () {
            showToast(
                "{{ session('toast.title') }}",
                "{{ session('toast.message') }}",
                "{{ session('toast.variant') }}"
            );
        });
    @endif
</script>
@endpush
