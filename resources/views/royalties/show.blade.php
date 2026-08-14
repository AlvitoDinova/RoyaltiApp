@extends('layouts.app')

@section('title', 'Detail Royalti – ' . $royalty->royalty_number)
@section('page-title', 'Detail Royalti')

@section('content')
<div class="container-fluid p-0">
    <x-breadcrumb :items="['Royalti' => route('royalties.index'), 'Detail: ' . $royalty->royalty_number => null]" />

    <div class="row align-items-center gy-3 mb-4">
        <div class="col-12 col-md">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h4 class="fw-bold text-dark mb-0">{{ $royalty->royalty_number }}</h4>
                @php
                    $stBadge = match($royalty->status) {
                        'Paid'             => 'bg-success text-white',
                        'Pending'          => 'bg-warning text-dark',
                        'Waiting Approval' => 'bg-info text-white',
                        'Cancelled'        => 'bg-danger text-white',
                        default            => 'bg-secondary text-white',
                    };
                @endphp
                <span class="badge rounded-pill {{ $stBadge }} px-3 py-1 fs-6">{{ $royalty->status }}</span>
            </div>
            <p class="text-secondary small mb-0 mt-1">
                Earned: {{ format_indonesian_date($royalty->earned_date, 'd F Y') }}
                @if($royalty->platform)
                    · Platform: {{ $royalty->platform }}
                @endif
            </p>
        </div>
        <div class="col-12 col-md-auto">
            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="{{ route('royalties.single-pdf', $royalty->id) }}" target="_blank"
                   class="btn btn-secondary-custom border text-dark bg-white">
                    <i class="bi bi-file-earmark-pdf text-danger me-1"></i> PDF Royalti
                </a>
                <a href="{{ route('royalties.edit', $royalty->id) }}" class="btn btn-secondary-custom">
                    <i class="bi bi-pencil-square me-1"></i> Edit Royalti
                </a>
                <a href="{{ route('royalties.index') }}" class="btn btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Left Column --}}
        <div class="col-12 col-lg-8">

            {{-- 1. Informasi Royalti --}}
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-cash-stack me-2" style="color:#1E4D3D;"></i> Informasi Royalti
                </h6>
                <div class="row g-3">
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Royalty ID</small>
                        <span class="fw-bold text-dark fs-6">{{ $royalty->royalty_number }}</span>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Status</small>
                        <span class="badge rounded-pill {{ $stBadge }} px-3 py-1">{{ $royalty->status }}</span>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Tanggal Earned</small>
                        <span class="fw-semibold text-dark">{{ format_indonesian_date($royalty->earned_date, 'd F Y') }}</span>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Platform</small>
                        <span class="fw-semibold text-dark">{{ $royalty->platform ?? '-' }}</span>
                    </div>
                    @if($royalty->period_start || $royalty->period_end)
                        <div class="col-12">
                            <small class="text-muted d-block mb-1">Periode</small>
                            <span class="fw-semibold text-dark">
                                {{ format_indonesian_date($royalty->period_start, 'd F Y') }}
                                –
                                {{ format_indonesian_date($royalty->period_end, 'd F Y') }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- 2. Rincian Revenue --}}
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-calculator me-2" style="color:#1E4D3D;"></i> Rincian Revenue & Royalti
                </h6>
                <table class="table table-borderless align-middle mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted ps-0">Gross Revenue</td>
                            <td class="text-end fw-semibold text-dark">{{ format_rupiah($royalty->gross_amount) }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Platform Fee</td>
                            <td class="text-end fw-semibold text-danger">- {{ format_rupiah($royalty->platform_fee) }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="text-muted ps-0 fw-semibold">Net Revenue</td>
                            <td class="text-end fw-bold text-dark">{{ format_rupiah($royalty->net_amount) }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Royalty Percentage</td>
                            <td class="text-end fw-semibold text-dark">{{ number_format($royalty->royalty_percentage, 2) }}%</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="border-top">
                            <td class="ps-0 fw-bold text-dark fs-5 pt-3">Royalty Amount</td>
                            <td class="text-end fw-bold text-success fs-5 pt-3">{{ format_rupiah($royalty->royalty_amount) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- 3. Informasi Composer --}}
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-person-badge-fill me-2" style="color:#1E4D3D;"></i> Informasi Composer
                </h6>
                @if($royalty->composer)
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <small class="text-muted d-block mb-1">Nama Lengkap</small>
                            <span class="fw-bold text-dark">{{ $royalty->composer->full_name }}</span>
                        </div>
                        <div class="col-12 col-sm-6">
                            <small class="text-muted d-block mb-1">Stage Name</small>
                            <span class="fw-medium text-dark">{{ $royalty->composer->stage_name ?? '-' }}</span>
                        </div>
                        <div class="col-12 col-sm-6">
                            <small class="text-muted d-block mb-1">Email</small>
                            <span class="text-dark">{{ $royalty->composer->email ?? '-' }}</span>
                        </div>
                        <div class="col-12 col-sm-6">
                            <small class="text-muted d-block mb-1">No. Telepon</small>
                            <span class="text-dark">{{ $royalty->composer->phone ?? '-' }}</span>
                        </div>
                    </div>
                @else
                    <p class="text-muted small mb-0">Data composer tidak ditemukan.</p>
                @endif
            </div>

            {{-- 4. Asset Lagu --}}
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-music-note-beamed me-2" style="color:#1E4D3D;"></i> Asset Lagu
                </h6>
                @if($royalty->songAsset)
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <small class="text-muted d-block mb-1">Judul</small>
                            <span class="fw-bold text-dark">{{ $royalty->songAsset->title }}</span>
                        </div>
                        <div class="col-12 col-sm-6">
                            <small class="text-muted d-block mb-1">Kode Asset</small>
                            <span class="fw-semibold text-dark">{{ $royalty->songAsset->asset_code }}</span>
                        </div>
                    </div>
                @else
                    <p class="text-muted small mb-0">Data asset tidak ditemukan.</p>
                @endif
            </div>

            {{-- 5. Kontrak & Invoice Terkait --}}
            <div class="row g-4">
                <div class="col-12 col-md-6">
                    <div class="card-custom mb-4">
                        <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                            <i class="bi bi-file-earmark-text-fill me-2" style="color:#1E4D3D;"></i> Kontrak
                        </h6>
                        @if($royalty->contract)
                            <div class="mb-2">
                                <small class="text-muted d-block mb-1">Nomor Kontrak</small>
                                <a href="{{ route('contracts.show', $royalty->contract->id) }}" class="fw-bold text-decoration-none" style="color:#1E4D3D;">
                                    {{ $royalty->contract->contract_number }} <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                                </a>
                            </div>
                            <div>
                                <small class="text-muted d-block mb-1">Tipe & Royalti %</small>
                                <span class="fw-semibold text-dark">
                                    {{ $royalty->contract->contract_type }} ({{ number_format($royalty->contract->royalty_percentage, 2) }}%)
                                </span>
                            </div>
                        @else
                            <p class="text-muted small mb-0">Tidak terhubung dengan kontrak.</p>
                        @endif
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="card-custom mb-4">
                        <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                            <i class="bi bi-receipt me-2" style="color:#1E4D3D;"></i> Invoice
                        </h6>
                        @if($royalty->invoice)
                            <div class="mb-2">
                                <small class="text-muted d-block mb-1">Nomor Invoice</small>
                                <a href="{{ route('invoices.show', $royalty->invoice->id) }}" class="fw-bold text-decoration-none" style="color:#1E4D3D;">
                                    {{ $royalty->invoice->invoice_number }} <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                                </a>
                            </div>
                            <div>
                                <small class="text-muted d-block mb-1">Grand Total</small>
                                <span class="fw-semibold text-dark">{{ format_rupiah($royalty->invoice->grand_total) }}</span>
                            </div>
                        @else
                            <p class="text-muted small mb-0">Tidak terhubung dengan invoice.</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 6. Catatan --}}
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-journal-text me-2" style="color:#1E4D3D;"></i> Catatan
                </h6>
                <p class="text-dark mb-0 small" style="white-space:pre-line;">
                    {{ $royalty->notes ? $royalty->notes : 'Tidak ada catatan tambahan.' }}
                </p>
            </div>
        </div>

        {{-- Right Column: Timeline & Actions --}}
        <div class="col-12 col-lg-4">
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-clock-history me-2" style="color:#1E4D3D;"></i> Audit Trail &amp; Timeline
                </h6>
                <div class="position-relative ps-3 border-start border-2 border-success">
                    <div class="mb-3">
                        <small class="text-muted d-block">Created At (Dibuat)</small>
                        <span class="fw-semibold text-dark small">{{ format_indonesian_date($royalty->created_at, 'd F Y H:i') }}</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Updated At (Diperbarui)</small>
                        <span class="fw-semibold text-dark small">{{ format_indonesian_date($royalty->updated_at, 'd F Y H:i') }}</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Tanggal Earned</small>
                        <span class="fw-bold small text-dark">
                            {{ format_indonesian_date($royalty->earned_date, 'd F Y') }}
                        </span>
                    </div>
                    @if($royalty->deleted_at)
                    <div class="mb-0">
                        <small class="text-danger d-block">Deleted At (Soft Delete)</small>
                        <span class="fw-bold small text-danger">
                            {{ format_indonesian_date($royalty->deleted_at, 'd F Y H:i') }}
                        </span>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card-custom p-3">
                <div class="d-grid gap-2">
                    <a href="{{ route('royalties.single-pdf', $royalty->id) }}" target="_blank"
                       class="btn btn-secondary-custom border text-dark bg-white text-center">
                        <i class="bi bi-file-earmark-pdf text-danger me-1"></i> Preview / Cetak PDF
                    </a>
                    <a href="{{ route('royalties.edit', $royalty->id) }}" class="btn btn-secondary-custom text-center">
                        <i class="bi bi-pencil-square me-1"></i> Edit Data
                    </a>
                    <a href="{{ route('royalties.index') }}" class="btn btn-outline-custom text-center">
                        Kembali ke Daftar
                    </a>
                </div>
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
