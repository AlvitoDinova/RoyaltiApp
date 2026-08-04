@extends('layouts.app')

@section('title', 'Edit Invoice – ' . $invoice->invoice_number)
@section('page-title', 'Edit Invoice')

@section('content')
<div class="container-fluid p-0">
    <x-breadcrumb :items="['Invoice' => route('invoices.index'), 'Edit: ' . $invoice->invoice_number => null]" />

    <x-page-header title="Edit Invoice" subtitle="Perbarui informasi data invoice.">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('invoices.index')">
            Batal &amp; Kembali
        </x-action-button>
    </x-page-header>

    <form action="{{ route('invoices.update', $invoice->id) }}" method="POST" id="invoiceForm">
        @csrf @method('PUT')
        <div class="row g-4">

            {{-- Left: Form Inputs --}}
            <div class="col-12 col-lg-8">

                {{-- Section 1: Identitas Invoice --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-receipt me-2" style="color:#1E4D3D;"></i> Identitas Invoice
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nomor Invoice <span class="text-danger">*</span></label>
                            <input type="text" name="invoice_number"
                                class="form-control @error('invoice_number') is-invalid @enderror"
                                value="{{ old('invoice_number', $invoice->invoice_number) }}" required>
                            @error('invoice_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Status Invoice <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach($statuses as $s)
                                    <option value="{{ $s }}" {{ old('status', $invoice->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Tanggal Invoice <span class="text-danger">*</span></label>
                            <input type="date" name="issue_date" id="issueDate"
                                class="form-control @error('issue_date') is-invalid @enderror"
                                value="{{ old('issue_date', $invoice->issue_date?->format('Y-m-d')) }}" required>
                            @error('issue_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Jatuh Tempo <span class="text-danger">*</span></label>
                            <input type="date" name="due_date" id="dueDate"
                                class="form-control @error('due_date') is-invalid @enderror"
                                value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}"
                                min="{{ $invoice->issue_date?->format('Y-m-d') }}" required>
                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 2: Composer & Kontrak --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-people-fill me-2" style="color:#1E4D3D;"></i> Relasi Composer &amp; Kontrak
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Composer <span class="text-danger">*</span></label>
                            <select name="composer_id" id="composerSelect"
                                class="form-select @error('composer_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Composer --</option>
                                @foreach($composers as $comp)
                                    <option value="{{ $comp->id }}" {{ old('composer_id', $invoice->composer_id) == $comp->id ? 'selected' : '' }}>
                                        {{ $comp->full_name }}{{ $comp->stage_name ? ' – ' . $comp->stage_name : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('composer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nomor Kontrak <span class="text-muted small">(Opsional)</span></label>
                            <select name="contract_id" id="contractSelect"
                                class="form-select @error('contract_id') is-invalid @enderror">
                                <option value="">-- Tanpa / Pilih Kontrak --</option>
                                @foreach($contracts as $c)
                                    <option value="{{ $c->id }}" {{ old('contract_id', $invoice->contract_id) == $c->id ? 'selected' : '' }}>
                                        {{ $c->contract_number }} ({{ $c->contract_type }})
                                    </option>
                                @endforeach
                            </select>
                            @error('contract_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 3: Rincian Nominal --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-cash-coin me-2" style="color:#1E4D3D;"></i> Rincian Nominal Invoice
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Nominal Subtotal <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="amount" id="inputAmount" step="1000" min="0"
                                    class="form-control @error('amount') is-invalid @enderror"
                                    value="{{ old('amount', $invoice->amount) }}" required>
                            </div>
                            @error('amount')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">PPN (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="ppn" id="inputPpn" step="100" min="0"
                                    class="form-control @error('ppn') is-invalid @enderror"
                                    value="{{ old('ppn', $invoice->ppn) }}">
                            </div>
                            @error('ppn')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">PPh (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="pph" id="inputPph" step="100" min="0"
                                    class="form-control @error('pph') is-invalid @enderror"
                                    value="{{ old('pph', $invoice->pph) }}">
                            </div>
                            @error('pph')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between">
                                <span class="fw-bold text-dark">Grand Total (Subtotal + PPN - PPh):</span>
                                <span class="fw-bold text-success fs-5" id="grandTotalDisplay">
                                    {{ format_rupiah($invoice->grand_total) }}
                                </span>
                                <input type="hidden" name="grand_total" id="inputGrandTotal" value="{{ old('grand_total', $invoice->grand_total) }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 4: Catatan --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-journal-text me-2" style="color:#1E4D3D;"></i> Catatan
                    </h6>
                    <textarea name="notes" class="form-control @error('notes') is-invalid @enderror"
                        rows="3" placeholder="Catatan tambahan...">{{ old('notes', $invoice->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Right: Actions Card --}}
            <div class="col-12 col-lg-4">
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-info-circle me-2" style="color:#1E4D3D;"></i> Informasi Record
                    </h6>
                    <table class="table table-sm table-borderless mb-0" style="font-size:0.85rem;">
                        <tr>
                            <td class="text-muted pe-2">No. Invoice</td>
                            <td class="fw-bold text-dark">{{ $invoice->invoice_number }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status</td>
                            <td>
                                @php
                                    $stBadge = match($invoice->status) {
                                        'Paid'      => 'bg-success text-white',
                                        'Unpaid'    => 'bg-warning text-dark',
                                        'Cancelled' => 'bg-danger text-white',
                                        default     => 'bg-secondary text-white',
                                    };
                                @endphp
                                <span class="badge rounded-pill {{ $stBadge }} px-2 py-1" style="font-size:0.75rem;">
                                    {{ $invoice->status }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Dibuat</td>
                            <td>{{ format_indonesian_date($invoice->created_at, 'd M Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Diperbarui</td>
                            <td>{{ format_indonesian_date($invoice->updated_at, 'd M Y') }}</td>
                        </tr>
                    </table>
                </div>

                <div class="card-custom p-3">
                    <div class="d-grid gap-2">
                        <x-action-button variant="primary" icon="bi-check-circle-fill" type="submit">
                            Simpan Perubahan
                        </x-action-button>
                        <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-secondary-custom text-center">
                            <i class="bi bi-eye me-1"></i> Lihat Detail
                        </a>
                        <a href="{{ route('invoices.index') }}" class="btn btn-outline-custom text-center">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function calculateGrandTotal() {
    const amount = parseFloat(document.getElementById('inputAmount').value) || 0;
    const ppn    = parseFloat(document.getElementById('inputPpn').value) || 0;
    const pph    = parseFloat(document.getElementById('inputPph').value) || 0;

    const grandTotal = Math.max(0, amount + ppn - pph);
    document.getElementById('inputGrandTotal').value = grandTotal;
    document.getElementById('grandTotalDisplay').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
}

document.getElementById('inputAmount').addEventListener('input', calculateGrandTotal);
document.getElementById('inputPpn').addEventListener('input', calculateGrandTotal);
document.getElementById('inputPph').addEventListener('input', calculateGrandTotal);

document.getElementById('issueDate').addEventListener('change', function () {
    document.getElementById('dueDate').min = this.value;
});

@if(session('toast'))
document.addEventListener('DOMContentLoaded', function () {
    showToast("{{ session('toast.title') }}", "{{ session('toast.message') }}", "{{ session('toast.variant') }}");
});
@endif
</script>
@endpush
