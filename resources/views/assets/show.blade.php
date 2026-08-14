@extends('layouts.app')

@section('title', $asset->title . ' – Detail Asset')
@section('page-title', 'Detail Asset Lagu')

@section('content')
<div class="container-fluid p-0">
    {{-- Breadcrumb --}}
    <x-breadcrumb :items="['Asset Lagu' => route('assets.index'), $asset->asset_code => null]" />

    {{-- Page Header --}}
    <div class="row align-items-center gy-3 mb-4">
        <div class="col-12 col-md">
            <h4 class="fw-bold text-dark mb-1">{{ $asset->title }}</h4>
            <p class="text-secondary small mb-0">
                <span class="badge bg-light text-dark border fw-semibold me-2">{{ $asset->asset_code }}</span>
                {{ $asset->genre }} &bull; {{ $asset->duration ?? '-' }}
            </p>
        </div>
        <div class="col-12 col-md-auto">
            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="{{ route('assets.edit', $asset->id) }}" class="btn btn-secondary-custom">
                    <i class="bi bi-pencil-square me-1"></i> Edit Asset
                </a>
                <a href="{{ route('assets.index') }}" class="btn btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Left Column: Main Details --}}
        <div class="col-12 col-lg-8">

            {{-- Song Details Card --}}
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-music-note-beamed me-2" style="color:#1E4D3D;"></i> Detail Lagu
                </h6>
                <div class="row g-3">
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Kode Asset</small>
                        <span class="badge bg-light text-dark border fw-bold" style="font-size:0.9rem;">{{ $asset->asset_code }}</span>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Status</small>
                        <x-status-badge :status="$asset->status" />
                    </div>
                    <div class="col-12">
                        <small class="text-muted d-block mb-1">Judul Lagu</small>
                        <p class="fw-bold text-dark mb-0" style="font-size:1.1rem;">{{ $asset->title }}</p>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Genre</small>
                        <span class="badge rounded-pill fw-semibold" style="background:#E8F5E9; color:#1E4D3D; font-size:0.85rem;">
                            {{ $asset->genre }}
                        </span>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Durasi</small>
                        <p class="text-dark mb-0"><i class="bi bi-clock me-1 text-muted"></i>{{ $asset->duration ?? '-' }}</p>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Tanggal Rilis</small>
                        <p class="text-dark mb-0">
                            <i class="bi bi-calendar3 me-1 text-muted"></i>
                            {{ $asset->release_date ? format_indonesian_date($asset->release_date, 'd F Y') : '-' }}
                        </p>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">ISRC Code</small>
                        <p class="text-dark mb-0">
                            <i class="bi bi-upc me-1 text-muted"></i>
                            {{ $asset->isrc ?? '-' }}
                        </p>
                    </div>
                    @if($asset->description)
                    <div class="col-12">
                        <small class="text-muted d-block mb-1">Keterangan</small>
                        <p class="text-dark mb-0">{{ $asset->description }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Royalty History (if any) --}}
            @if($asset->royalties && $asset->royalties->count() > 0)
            <div class="card-custom">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-cash-stack me-2" style="color:#1E4D3D;"></i> Riwayat Royalti
                    <span class="badge ms-1" style="background:#E8F5E9; color:#1E4D3D;">{{ $asset->royalties->count() }}</span>
                </h6>
                <div class="table-responsive">
                    <table class="table table-sm table-custom align-middle">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($asset->royalties->take(5) as $royalty)
                            <tr>
                                <td class="small">{{ $royalty->period ?? '-' }}</td>
                                <td class="small fw-semibold">{{ format_rupiah($royalty->amount ?? 0) }}</td>
                                <td><x-status-badge :status="$royalty->status ?? 'Active'" /></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

        {{-- Right Column: Composer & Meta --}}
        <div class="col-12 col-lg-4">

            {{-- Composer Card --}}
            @if($asset->composer)
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-person-badge me-2" style="color:#1E4D3D;"></i> Composer
                </h6>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="{{ $asset->composer->photo_url }}"
                         alt="{{ $asset->composer->full_name }}"
                         class="rounded-circle object-fit-cover border"
                         style="width:52px; height:52px;">
                    <div>
                        <div class="fw-bold text-dark">{{ $asset->composer->full_name }}</div>
                        @if($asset->composer->stage_name)
                            <small class="text-muted"><i class="bi bi-mic me-1"></i>{{ $asset->composer->stage_name }}</small>
                        @endif
                    </div>
                </div>
                <table class="table table-sm table-borderless mb-0" style="font-size:0.82rem;">
                    <tr>
                        <td class="text-muted pe-2">Kode</td>
                        <td class="fw-medium">{{ $asset->composer->composer_code }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Negara</td>
                        <td>{{ $asset->composer->country }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td><x-status-badge :status="$asset->composer->status" /></td>
                    </tr>
                </table>
                <a href="{{ route('composers.show', $asset->composer->id) }}" class="btn btn-sm btn-light border w-100 mt-2">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Profil Composer
                </a>
            </div>
            @endif

            {{-- Record Meta Card / Audit Trail --}}
            <div class="card-custom">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-clock-history me-2" style="color:#1E4D3D;"></i> Audit Trail &amp; Riwayat
                </h6>
                <table class="table table-sm table-borderless mb-0" style="font-size:0.82rem;">
                    <tr>
                        <td class="text-muted pe-2">Created At</td>
                        <td class="fw-semibold text-dark">{{ format_indonesian_date($asset->created_at, 'd M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted pe-2">Created By</td>
                        <td><i class="bi bi-person-check me-1"></i>{{ $asset->created_by ?? 'Admin' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted pe-2">Updated At</td>
                        <td class="fw-semibold text-dark">{{ format_indonesian_date($asset->updated_at, 'd M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted pe-2">Updated By</td>
                        <td><i class="bi bi-person-gear me-1"></i>{{ $asset->updated_by ?? 'Admin' }}</td>
                    </tr>
                    @if($asset->deleted_at)
                    <tr>
                        <td class="text-danger pe-2">Deleted At</td>
                        <td class="fw-bold text-danger">{{ format_indonesian_date($asset->deleted_at, 'd M Y H:i') }}</td>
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
            showToast(
                "{{ session('toast.title') }}",
                "{{ session('toast.message') }}",
                "{{ session('toast.variant') }}"
            );
        });
    @endif
</script>
@endpush
