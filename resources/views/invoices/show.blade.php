@extends('layouts.app')

@section('title', 'Detail Invoice – ' . $invoice->invoice_number)
@section('page-title', 'Detail Invoice')

@section('content')
<div class="container-fluid p-0">
    <x-breadcrumb :items="['Invoice' => route('invoices.index'), 'Detail: ' . $invoice->invoice_number => null]" />

    <div class="row align-items-center gy-3 mb-4">
        <div class="col-12 col-md">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h4 class="fw-bold text-dark mb-0">{{ $invoice->invoice_number }}</h4>
                @php
                    $stBadge = match($invoice->status) {
                        'Paid'      => 'bg-success text-white',
                        'Unpaid'    => 'bg-warning text-dark',
                        'Cancelled' => 'bg-danger text-white',
                        default     => 'bg-secondary text-white',
                    };
                @endphp
                <span class="badge rounded-pill {{ $stBadge }} px-3 py-1 fs-6">{{ $invoice->status }}</span>
            </div>
            <p class="text-secondary small mb-0 mt-1">Diterbitkan pada {{ format_indonesian_date($invoice->issue_date, 'd F Y') }}</p>
        </div>
        <div class="col-12 col-md-auto">
            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="{{ route('invoices.single-pdf', $invoice->id) }}" target="_blank"
                   class="btn btn-secondary-custom border text-dark bg-white">
                    <i class="bi bi-file-earmark-pdf text-danger me-1"></i> PDF Invoice
                </a>
                <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-secondary-custom">
                    <i class="bi bi-pencil-square me-1"></i> Edit Invoice
                </a>
                <a href="{{ route('invoices.index') }}" class="btn btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Left Column: Details --}}
        <div class="col-12 col-lg-8">

            {{-- 1. Informasi Invoice --}}
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-receipt me-2" style="color:#1E4D3D;"></i> Informasi Invoice
                </h6>
                <div class="row g-3">
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Nomor Invoice</small>
                        <span class="fw-bold text-dark fs-6">{{ $invoice->invoice_number }}</span>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Status</small>
                        <span class="badge rounded-pill {{ $stBadge }} px-3 py-1">{{ $invoice->status }}</span>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Tanggal Invoice</small>
                        <span class="fw-semibold text-dark">{{ format_indonesian_date($invoice->issue_date, 'd F Y') }}</span>
                    </div>
                    <div class="col-12 col-sm-6">
                        <small class="text-muted d-block mb-1">Jatuh Tempo</small>
                        @php
                            $isOverdue = $invoice->due_date && $invoice->due_date->isPast() && $invoice->status !== 'Paid' && $invoice->status !== 'Cancelled';
                        @endphp
                        <span class="fw-semibold {{ $isOverdue ? 'text-danger' : 'text-dark' }}">
                            @if($isOverdue)<i class="bi bi-exclamation-circle me-1"></i>@endif
                            {{ format_indonesian_date($invoice->due_date, 'd F Y') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- 2. Rincian Pembayaran / Nominal --}}
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-cash-stack me-2" style="color:#1E4D3D;"></i> Rincian Pembayaran
                </h6>
                <table class="table table-borderless align-middle mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted ps-0">Nominal Subtotal</td>
                            <td class="text-end fw-semibold text-dark">{{ format_rupiah($invoice->amount) }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">PPN (Pajak Pertambahan Nilai)</td>
                            <td class="text-end fw-semibold text-dark">+ {{ format_rupiah($invoice->ppn) }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">PPh (Pajak Penghasilan)</td>
                            <td class="text-end fw-semibold text-danger">- {{ format_rupiah($invoice->pph) }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="border-top">
                            <td class="ps-0 fw-bold text-dark fs-5 pt-3">Grand Total</td>
                            <td class="text-end fw-bold text-success fs-5 pt-3">{{ format_rupiah($invoice->grand_total) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- 3. Informasi Composer --}}
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-person-badge-fill me-2" style="color:#1E4D3D;"></i> Informasi Composer
                </h6>
                @if($invoice->composer)
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <small class="text-muted d-block mb-1">Nama Lengkap</small>
                            <span class="fw-bold text-dark">{{ $invoice->composer->full_name }}</span>
                        </div>
                        <div class="col-12 col-sm-6">
                            <small class="text-muted d-block mb-1">Nama Panggung / Stage Name</small>
                            <span class="fw-medium text-dark">{{ $invoice->composer->stage_name ?? '-' }}</span>
                        </div>
                        <div class="col-12 col-sm-6">
                            <small class="text-muted d-block mb-1">Email</small>
                            <span class="text-dark">{{ $invoice->composer->email ?? '-' }}</span>
                        </div>
                        <div class="col-12 col-sm-6">
                            <small class="text-muted d-block mb-1">No. Telepon / HP</small>
                            <span class="text-dark">{{ $invoice->composer->phone ?? '-' }}</span>
                        </div>
                    </div>
                @else
                    <p class="text-muted small mb-0">Data composer tidak ditemukan.</p>
                @endif
            </div>

            {{-- 4. Informasi Kontrak --}}
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-file-earmark-text-fill me-2" style="color:#1E4D3D;"></i> Informasi Kontrak Terkait
                </h6>
                @if($invoice->contract)
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <small class="text-muted d-block mb-1">Nomor Kontrak</small>
                            <a href="{{ route('contracts.show', $invoice->contract->id) }}" class="fw-bold text-decoration-none" style="color:#1E4D3D;">
                                {{ $invoice->contract->contract_number }} <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                            </a>
                        </div>
                        <div class="col-12 col-sm-6">
                            <small class="text-muted d-block mb-1">Tipe Kontrak &amp; Royalti %</small>
                            <span class="fw-semibold text-dark">
                                {{ $invoice->contract->contract_type }} ({{ number_format($invoice->contract->royalty_percentage, 2) }}%)
                            </span>
                        </div>
                        @if($invoice->contract->songAsset)
                            <div class="col-12">
                                <small class="text-muted d-block mb-1">Lagu / Asset Terkait</small>
                                <span class="fw-semibold text-dark">
                                    {{ $invoice->contract->songAsset->title }} ({{ $invoice->contract->songAsset->asset_code }})
                                </span>
                            </div>
                        @endif
                    </div>
                @else
                    <p class="text-muted small mb-0">Tidak terhubung dengan kontrak spesifik.</p>
                @endif
            </div>

            {{-- 5. Catatan --}}
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-journal-text me-2" style="color:#1E4D3D;"></i> Catatan Invoice
                </h6>
                <p class="text-dark mb-0 small" style="white-space:pre-line;">
                    {{ $invoice->notes ? $invoice->notes : 'Tidak ada catatan tambahan.' }}
                </p>
            </div>
        </div>

        {{-- Right Column: Timeline & Side Actions --}}
        <div class="col-12 col-lg-4">

            {{-- Timeline & Audit Trail Card --}}
            <div class="card-custom mb-4">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-clock-history me-2" style="color:#1E4D3D;"></i> Audit Trail &amp; Timeline
                </h6>
                <div class="position-relative ps-3 border-start border-2 border-success">
                    <div class="mb-3">
                        <small class="text-muted d-block">Created At (Dibuat)</small>
                        <span class="fw-semibold text-dark small">{{ format_indonesian_date($invoice->created_at, 'd F Y H:i') }}</span>
                        <small class="text-muted d-block" style="font-size:0.75rem;"><i class="bi bi-person-check me-1"></i>Oleh: {{ $invoice->created_by ?? 'Admin' }}</small>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Updated At (Diperbarui)</small>
                        <span class="fw-semibold text-dark small">{{ format_indonesian_date($invoice->updated_at, 'd F Y H:i') }}</span>
                        <small class="text-muted d-block" style="font-size:0.75rem;"><i class="bi bi-person-gear me-1"></i>Oleh: {{ $invoice->updated_by ?? 'Admin' }}</small>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Batas Jatuh Tempo</small>
                        <span class="fw-bold small {{ $isOverdue ? 'text-danger' : 'text-dark' }}">
                            {{ format_indonesian_date($invoice->due_date, 'd F Y') }}
                        </span>
                    </div>
                    @if($invoice->deleted_at)
                    <div class="mb-0">
                        <small class="text-danger d-block">Deleted At (Soft Delete)</small>
                        <span class="fw-bold small text-danger">
                            {{ format_indonesian_date($invoice->deleted_at, 'd F Y H:i') }}
                        </span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Side Action Buttons --}}
            <div class="card-custom p-3">
                <div class="d-grid gap-2">
                    <a href="{{ route('invoices.single-pdf', $invoice->id) }}" target="_blank"
                       class="btn btn-secondary-custom border text-dark bg-white text-center">
                        <i class="bi bi-file-earmark-pdf text-danger me-1"></i> Preview / Cetak PDF
                    </a>
                    <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-secondary-custom text-center">
                        <i class="bi bi-pencil-square me-1"></i> Edit Data
                    </a>
                    <a href="{{ route('invoices.index') }}" class="btn btn-outline-custom text-center">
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
