@extends('layouts.app')

@section('title', 'Manajemen Asset Lagu')
@section('page-title', 'Asset Lagu Management')

@section('content')
<div class="container-fluid p-0">
    {{-- Breadcrumb --}}
    <x-breadcrumb :items="['Asset Lagu' => null]" />

    {{-- ── SECTION 1: Page Header ── --}}
    <div class="row align-items-center gy-3 mb-4">
        <div class="col-12 col-md">
            <h4 class="fw-bold text-dark mb-1">Katalog Asset Lagu</h4>
            <p class="text-secondary small mb-0">Kelola data aset karya musik, genre, durasi, dan informasi rilis.</p>
        </div>
        <div class="col-12 col-md-auto">
            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="{{ route('assets.trash') }}" class="btn btn-secondary-custom">
                    <i class="bi bi-trash3 me-1"></i> Tempat Sampah
                </a>
                <a href="{{ route('assets.create') }}" class="btn btn-primary-custom">
                    <i class="bi bi-music-note-beamed me-1"></i> Tambah Asset
                </a>
            </div>
        </div>
    </div>

    {{-- ── SECTION 2: Statistic Cards ── --}}
    {{-- Desktop(≥1200px): 4 per row | Tablet(≥576px): 2 per row | Mobile(<576px): 1 per row --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card
                title="Total Asset"
                :value="number_format($stats['total'])"
                icon="bi-music-note-list"
                subtitle="Terdaftar dalam sistem"
            />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card
                title="Active Asset"
                :value="number_format($stats['active'])"
                icon="bi-check-circle-fill"
                subtitle="Status aktif"
                :accent="true"
            />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card
                title="Inactive Asset"
                :value="number_format($stats['inactive'])"
                icon="bi-dash-circle-fill"
                subtitle="Status tidak aktif"
            />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card
                title="Total Genre"
                :value="number_format($stats['genre_count'])"
                icon="bi-vinyl-fill"
                subtitle="Genre berbeda terdaftar"
            />
        </div>
    </div>

    {{-- ── SECTION 3: Search & Filter ── --}}
    <div class="card-custom mb-4 p-3">
        <form method="GET" action="{{ route('assets.index') }}" id="filterForm">
            <div class="row g-3 align-items-end">
                {{-- Search --}}
                <div class="col-12 col-lg-4">
                    <label class="form-label small fw-semibold text-secondary mb-1">Cari Asset</label>
                    <div class="search-box-wrapper">
                        <i class="bi bi-search search-icon"></i>
                        <input
                            type="text"
                            name="search"
                            class="form-control search-box-input"
                            placeholder="Kode, Judul, Composer, Genre..."
                            value="{{ request('search') }}"
                        >
                    </div>
                </div>

                {{-- Composer Filter --}}
                <div class="col-12 col-sm-6 col-lg-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Composer</label>
                    <select name="composer_id" class="form-select" style="height:40px;" onchange="this.form.submit()">
                        <option value="">-- Semua Composer --</option>
                        @foreach($composers as $c)
                            <option value="{{ $c->id }}" {{ request('composer_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->full_name }}{{ $c->stage_name ? ' (' . $c->stage_name . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Genre Filter --}}
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small fw-semibold text-secondary mb-1">Genre</label>
                    <select name="genre" class="form-select" style="height:40px;" onchange="this.form.submit()">
                        <option value="">-- Genre --</option>
                        @foreach($genres as $genre)
                            <option value="{{ $genre }}" {{ request('genre') === $genre ? 'selected' : '' }}>
                                {{ $genre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status Filter --}}
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small fw-semibold text-secondary mb-1">Status</label>
                    <select name="status" class="form-select" style="height:40px;" onchange="this.form.submit()">
                        <option value="">-- Status --</option>
                        <option value="Active"   {{ request('status') === 'Active'   ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ request('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                {{-- Reset --}}
                <div class="col-12 col-sm-6 col-lg-1 d-flex align-items-end">
                    @if(request()->hasAny(['search','composer_id','genre','status']))
                        <a href="{{ route('assets.index') }}"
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

    {{-- ── SECTION 4: Sort Bar ── --}}
    <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
        <small class="text-muted fw-semibold me-1">Urut:</small>
        @php
            $currentSort = request('sort_by', 'created_at');
            $currentDir  = request('sort_dir', 'desc');
            $sorts = [
                'created_at'   => 'Terbaru',
                'asset_code'   => 'Kode',
                'title'        => 'Judul',
                'release_date' => 'Tgl Rilis',
                'genre'        => 'Genre',
            ];
        @endphp
        @foreach($sorts as $key => $label)
            @php
                $dir  = ($currentSort === $key && $currentDir === 'asc') ? 'desc' : 'asc';
                $icon = $currentSort === $key
                    ? ($currentDir === 'asc' ? 'bi-sort-up' : 'bi-sort-down')
                    : '';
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


    {{-- ── SECTION 5: Data Table ── --}}
    <x-table-card
        title="Daftar Asset Lagu"
        :subtitle="'Menampilkan ' . ($assets->firstItem() ?? 0) . '–' . ($assets->lastItem() ?? 0) . ' dari ' . $assets->total() . ' asset'"
    >
        @if($assets->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="white-space:nowrap;">Kode Asset</th>
                            <th>Judul Lagu</th>
                            <th style="white-space:nowrap;">Composer</th>
                            <th style="white-space:nowrap;">Genre</th>
                            <th style="white-space:nowrap;">Durasi</th>
                            <th style="white-space:nowrap;">Tgl Rilis</th>
                            <th style="white-space:nowrap;">Status</th>
                            <th class="text-end" style="width:110px; white-space:nowrap;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assets as $asset)
                            <tr>
                                <td style="white-space:nowrap;">
                                    <span class="badge bg-light text-dark border fw-semibold">
                                        {{ $asset->asset_code }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $asset->title }}</div>
                                    @if($asset->isrc)
                                        <small class="text-muted"><i class="bi bi-upc me-1"></i>{{ $asset->isrc }}</small>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;">
                                    @if($asset->composer)
                                        <div class="fw-medium text-dark small">{{ $asset->composer->full_name }}</div>
                                        @if($asset->composer->stage_name)
                                            <small class="text-muted"><i class="bi bi-mic me-1"></i>{{ $asset->composer->stage_name }}</small>
                                        @endif
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;">
                                    <span class="badge rounded-pill" style="background:#E8F5E9; color:#1E4D3D; font-weight:600; font-size:0.75rem;">
                                        {{ $asset->genre }}
                                    </span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <span class="small"><i class="bi bi-clock me-1 text-muted"></i>{{ $asset->duration ?? '-' }}</span>
                                </td>
                                <td style="white-space:nowrap;">
                                    <span class="small text-muted">
                                        {{ $asset->release_date ? format_indonesian_date($asset->release_date, 'd M Y') : '-' }}
                                    </span>
                                </td>
                                <td><x-status-badge :status="$asset->status" /></td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('assets.show', $asset->id) }}"
                                           class="btn btn-sm btn-light border text-primary"
                                           title="Detail Asset">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('assets.edit', $asset->id) }}"
                                           class="btn btn-sm btn-light border text-warning"
                                           title="Edit Asset">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <button type="button"
                                            class="btn btn-sm btn-light border text-danger"
                                            title="Hapus Asset"
                                            onclick="confirmDelete({{ $asset->id }}, '{{ addslashes($asset->title) }}')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination Footer --}}
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 mt-3 pt-3 border-top">
                <div class="text-muted small text-center text-md-start">
                    Showing
                    <span class="fw-semibold text-dark">{{ $assets->firstItem() ?? 0 }}–{{ $assets->lastItem() ?? 0 }}</span>
                    of
                    <span class="fw-semibold text-dark">{{ $assets->total() }}</span>
                    assets
                    <span class="ms-2 badge bg-light text-secondary border">
                        Page {{ $assets->currentPage() }} of {{ $assets->lastPage() }}
                    </span>
                </div>
                <div>
                    {{ $assets->links('pagination.custom') }}
                </div>
            </div>

        @else
            <x-empty-state
                title="Belum Ada Asset Lagu"
                message="Belum ada asset lagu yang ditambahkan atau tidak ada yang cocok dengan filter yang aktif."
                icon="bi-music-note-list"
                actionLabel="Tambah Asset Lagu Baru"
                :actionHref="route('assets.create')"
            />
        @endif
    </x-table-card>
</div>

{{-- Soft Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="deleteModalLabel">Konfirmasi Hapus Asset</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger-subtle text-danger p-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:46px; height:46px;">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    </div>
                    <div>
                        <p class="mb-1 text-dark fw-medium">Yakin ingin menghapus asset ini?</p>
                        <small class="text-muted" id="deleteAssetName"></small>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-3 px-4">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function confirmDelete(id, title) {
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        document.getElementById('deleteAssetName').textContent = 'Judul: ' + title;
        document.getElementById('deleteForm').action = '/assets/' + id;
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
