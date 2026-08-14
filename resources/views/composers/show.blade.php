@extends('layouts.app')

@section('title', 'Detail Composer - ' . $composer->full_name)
@section('page-title', 'Composer Details')

@section('content')
<div class="container-fluid p-0">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="['Composer' => route('composers.index'), $composer->composer_code => null]" />

    <!-- Page Header -->
    <x-page-header :title="$composer->display_name" :subtitle="'Profile composer #' . $composer->composer_code . ' terdaftar dalam sistem.'">
        <div class="d-flex align-items-center gap-2">
            <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('composers.index')">
                Kembali
            </x-action-button>
            <x-action-button variant="accent" icon="bi-pencil-square" :href="route('composers.edit', $composer->id)">
                Edit Composer
            </x-action-button>
        </div>
    </x-page-header>

    <div class="row g-4">
        <!-- Left Profile Card -->
        <div class="col-12 col-lg-4">
            <div class="card-custom text-center p-4 mb-4">
                <div class="position-relative d-inline-block mb-3">
                    <img src="{{ $composer->photo_url }}" alt="{{ $composer->full_name }}" class="rounded-circle object-fit-cover border shadow" style="width: 120px; height: 120px;">
                    <span class="position-absolute bottom-0 end-0 p-1 bg-white rounded-circle shadow-sm">
                        <x-status-badge :status="$composer->status" />
                    </span>
                </div>
                
                <h5 class="fw-bold text-dark mb-1">{{ $composer->full_name }}</h5>
                @if($composer->stage_name)
                    <div class="badge bg-light text-dark border px-3 py-1 mb-3">
                        <i class="bi bi-mic text-success me-1" style="color: #1E4D3D !important;"></i> {{ $composer->stage_name }}
                    </div>
                @endif

                <div class="p-3 bg-light rounded-3 text-start small">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Kode Composer:</span>
                        <strong class="text-dark">{{ $composer->composer_code }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Domisili:</span>
                        <strong class="text-dark">{{ $composer->city }}, {{ $composer->country }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Terdaftar Sejak:</span>
                        <strong class="text-dark">{{ format_indonesian_date($composer->created_at, 'd M Y') }}</strong>
                    </div>
                </div>
            </div>

            <!-- Timestamps Info Card -->
            <div class="card-custom p-3">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-clock-history text-success me-2" style="color: #1E4D3D !important;"></i> System Activity
                </h6>
                <div class="small">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Created At:</span>
                        <span class="text-dark">{{ $composer->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Last Updated:</span>
                        <span class="text-dark">{{ $composer->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Profile Details Tabs & Sections -->
        <div class="col-12 col-lg-8">
            <!-- Contact & Address Section -->
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-telephone-fill text-success me-2" style="color: #1E4D3D !important;"></i> Informational Details & Contacts
                </h6>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <small class="text-muted d-block mb-1">Nomor Telepon / WA</small>
                        <div class="fw-semibold text-dark"><i class="bi bi-whatsapp text-success me-2"></i>{{ $composer->phone }}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <small class="text-muted d-block mb-1">Email Address</small>
                        <div class="fw-semibold text-dark"><i class="bi bi-envelope me-2 text-secondary"></i>{{ $composer->email ?? 'Tidak dicantumkan' }}</div>
                    </div>
                    <div class="col-12">
                        <small class="text-muted d-block mb-1">Alamat Lengkap</small>
                        <div class="fw-semibold text-dark bg-light p-3 rounded-3">{{ $composer->address ?? 'Belum ada data alamat lengkap.' }}</div>
                    </div>
                </div>
            </div>

            <!-- Bank Information Section -->
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-bank2 text-success me-2" style="color: #1E4D3D !important;"></i> Informational Bank Account Details
                </h6>
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <small class="text-muted d-block mb-1">Nama Bank</small>
                        <div class="fw-bold text-dark fs-6">{{ $composer->bank_name ?? '-' }}</div>
                    </div>
                    <div class="col-12 col-md-4">
                        <small class="text-muted d-block mb-1">Nomor Rekening</small>
                        <div class="fw-bold text-dark fs-6 font-monospace">{{ $composer->bank_account_number ?? '-' }}</div>
                    </div>
                    <div class="col-12 col-md-4">
                        <small class="text-muted d-block mb-1">Pemilik Rekening</small>
                        <div class="fw-bold text-dark fs-6">{{ $composer->bank_account_holder ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <!-- Notes Section -->
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-card-text text-success me-2" style="color: #1E4D3D !important;"></i> Catatan Internal
                </h6>
                <p class="text-secondary mb-0">{{ $composer->notes ?? 'Tidak ada catatan tambahan untuk composer ini.' }}</p>
            </div>

            <!-- Audit Trail & Timeline Card -->
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-clock-history text-success me-2" style="color: #1E4D3D !important;"></i> Audit Trail &amp; Timeline
                </h6>
                <div class="row g-3">
                    <div class="col-12 col-sm-6 col-md-3">
                        <small class="text-muted d-block mb-1">Created At (Dibuat)</small>
                        <span class="fw-semibold text-dark small">{{ format_indonesian_date($composer->created_at, 'd F Y H:i') }}</span>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <small class="text-muted d-block mb-1">Created By</small>
                        <span class="fw-semibold text-dark small"><i class="bi bi-person-check me-1"></i>{{ $composer->created_by ?? 'Admin' }}</span>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <small class="text-muted d-block mb-1">Updated At (Diperbarui)</small>
                        <span class="fw-semibold text-dark small">{{ format_indonesian_date($composer->updated_at, 'd F Y H:i') }}</span>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <small class="text-muted d-block mb-1">Updated By</small>
                        <span class="fw-semibold text-dark small"><i class="bi bi-person-gear me-1"></i>{{ $composer->updated_by ?? 'Admin' }}</span>
                    </div>
                    @if($composer->deleted_at)
                        <div class="col-12 border-top pt-2">
                            <small class="text-danger d-block mb-1">Deleted At (Soft Delete)</small>
                            <span class="fw-bold text-danger small"><i class="bi bi-trash3 me-1"></i>{{ format_indonesian_date($composer->deleted_at, 'd F Y H:i') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
