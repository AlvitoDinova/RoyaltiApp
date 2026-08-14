@extends('layouts.app')

@section('title', $contract->contract_number . ' – Detail Kontrak')
@section('page-title', 'Detail Kontrak')

@section('content')
<div class="container-fluid p-0">
    <x-breadcrumb :items="['Kontrak' => route('contracts.index'), $contract->contract_number => null]" />

    {{-- Page Header --}}
    <div class="row align-items-center gy-3 mb-4">
        <div class="col-12 col-md">
            <h4 class="fw-bold text-dark mb-1">{{ $contract->contract_number }}</h4>
            <p class="text-secondary small mb-0">
                <span class="badge rounded-pill me-2" style="background:#E8F5E9; color:#1E4D3D; font-weight:600;">
                    {{ $contract->contract_type }}
                </span>
                <x-status-badge :status="$contract->status" />
            </p>
        </div>
        <div class="col-12 col-md-auto">
            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="{{ route('contracts.single-pdf', $contract->id) }}" target="_blank" class="btn btn-secondary-custom border text-dark bg-white">
                    <i class="bi bi-file-earmark-pdf text-danger me-1"></i> PDF Kontrak
                </a>
                <a href="{{ route('contracts.edit', $contract->id) }}" class="btn btn-secondary-custom">
                    <i class="bi bi-pencil-square me-1"></i> Edit Kontrak
                </a>
                <a href="{{ route('contracts.index') }}" class="btn btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Left: Main Details --}}
        <div class="col-12 col-lg-8">
            {{-- Contract Details --}}
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-file-earmark-text me-2" style="color:#1E4D3D;"></i> Detail Kontrak
                </h6>
                <div class="row g-3">
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Nomor Kontrak</small>
                        <span class="badge bg-light text-dark border fw-bold" style="font-size:0.9rem;">
                            {{ $contract->contract_number }}
                        </span>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Status</small>
                        <x-status-badge :status="$contract->status" />
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Tipe Kontrak</small>
                        <span class="badge rounded-pill fw-semibold" style="background:#E8F5E9; color:#1E4D3D; font-size:0.85rem;">
                            {{ $contract->contract_type }}
                        </span>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Royalti</small>
                        <p class="fw-bold text-dark mb-0" style="font-size:1.1rem;">
                            {{ number_format($contract->royalty_percentage, 2) }}%
                        </p>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Tanggal Mulai</small>
                        <p class="text-dark mb-0">
                            <i class="bi bi-calendar3 me-1 text-muted"></i>
                            {{ format_indonesian_date($contract->start_date, 'd F Y') }}
                        </p>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Tanggal Berakhir</small>
                        @php
                            $expiringSoon = $contract->end_date && $contract->end_date->diffInDays(now()) <= 30 && $contract->end_date->isFuture();
                        @endphp
                        <p class="mb-0 {{ $expiringSoon ? 'text-warning fw-semibold' : 'text-dark' }}">
                            <i class="bi {{ $expiringSoon ? 'bi-exclamation-triangle' : 'bi-calendar3' }} me-1 {{ $expiringSoon ? '' : 'text-muted' }}"></i>
                            {{ format_indonesian_date($contract->end_date, 'd F Y') }}
                            @if($expiringSoon)
                                <span class="badge bg-warning text-dark ms-1" style="font-size:0.7rem;">Segera Berakhir</span>
                            @endif
                        </p>
                    </div>
                    @if($contract->minimum_guarantee)
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Minimum Guarantee</small>
                        <p class="fw-semibold text-dark mb-0">{{ format_rupiah($contract->minimum_guarantee) }}</p>
                    </div>
                    @endif
                    @if($contract->notes)
                    <div class="col-12">
                        <small class="text-muted d-block mb-1">Catatan</small>
                        <p class="text-dark mb-0">{{ $contract->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right: Relations + Meta --}}
        <div class="col-12 col-lg-4">
            {{-- Composer Card --}}
            @if($contract->composer)
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-person-badge me-2" style="color:#1E4D3D;"></i> Composer
                </h6>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="{{ $contract->composer->photo_url }}"
                         alt="{{ $contract->composer->full_name }}"
                         class="rounded-circle object-fit-cover border"
                         style="width:52px; height:52px;">
                    <div>
                        <div class="fw-bold text-dark">{{ $contract->composer->full_name }}</div>
                        @if($contract->composer->stage_name)
                            <small class="text-muted"><i class="bi bi-mic me-1"></i>{{ $contract->composer->stage_name }}</small>
                        @endif
                    </div>
                </div>
                <table class="table table-sm table-borderless mb-2" style="font-size:0.82rem;">
                    <tr>
                        <td class="text-muted pe-2">Kode</td>
                        <td class="fw-medium">{{ $contract->composer->composer_code }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Negara</td>
                        <td>{{ $contract->composer->country }}</td>
                    </tr>
                </table>
                <a href="{{ route('composers.show', $contract->composer->id) }}" class="btn btn-sm btn-light border w-100">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Profil Composer
                </a>
            </div>
            @endif

            {{-- Asset Card --}}
            @if($contract->songAsset)
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-music-note-beamed me-2" style="color:#1E4D3D;"></i> Asset Lagu
                </h6>
                <table class="table table-sm table-borderless mb-2" style="font-size:0.85rem;">
                    <tr>
                        <td class="text-muted pe-2">Judul</td>
                        <td class="fw-bold text-dark">{{ $contract->songAsset->title }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kode</td>
                        <td>{{ $contract->songAsset->asset_code }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Genre</td>
                        <td>
                            <span class="badge rounded-pill" style="background:#E8F5E9; color:#1E4D3D; font-size:0.75rem;">
                                {{ $contract->songAsset->genre }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Durasi</td>
                        <td>{{ $contract->songAsset->duration ?? '-' }}</td>
                    </tr>
                </table>
                <a href="{{ route('assets.show', $contract->songAsset->id) }}" class="btn btn-sm btn-light border w-100">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Detail Asset
                </a>
            </div>
            @endif

            {{-- Record Meta / Audit Trail --}}
            <div class="card-custom">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-clock-history me-2" style="color:#1E4D3D;"></i> Audit Trail &amp; Riwayat
                </h6>
                <table class="table table-sm table-borderless mb-0" style="font-size:0.82rem;">
                    <tr>
                        <td class="text-muted pe-2">Created At</td>
                        <td class="fw-semibold text-dark">{{ format_indonesian_date($contract->created_at, 'd M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted pe-2">Created By</td>
                        <td><i class="bi bi-person-check me-1"></i>{{ $contract->created_by ?? 'Admin' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted pe-2">Updated At</td>
                        <td class="fw-semibold text-dark">{{ format_indonesian_date($contract->updated_at, 'd M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted pe-2">Updated By</td>
                        <td><i class="bi bi-person-gear me-1"></i>{{ $contract->updated_by ?? 'Admin' }}</td>
                    </tr>
                    @if($contract->deleted_at)
                    <tr>
                        <td class="text-danger pe-2">Deleted At</td>
                        <td class="fw-bold text-danger">{{ format_indonesian_date($contract->deleted_at, 'd M Y H:i') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
@if(session('toast'))
document.addEventListener('DOMContentLoaded', function () {
    showToast("{{ session('toast.title') }}", "{{ session('toast.message') }}", "{{ session('toast.variant') }}");
});
@endif
</script>
@endpush
