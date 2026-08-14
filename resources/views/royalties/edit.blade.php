@extends('layouts.app')

@section('title', 'Edit Royalti – ' . $royalty->royalty_number)
@section('page-title', 'Edit Royalti')

@section('content')
<div class="container-fluid p-0">
    <x-breadcrumb :items="['Royalti' => route('royalties.index'), 'Edit: ' . $royalty->royalty_number => null]" />

    <x-page-header title="Edit Royalti" :subtitle="'Perbarui data royalti ' . $royalty->royalty_number">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('royalties.show', $royalty->id)">
            Batal &amp; Kembali
        </x-action-button>
    </x-page-header>

    <form action="{{ route('royalties.update', $royalty->id) }}" method="POST" id="royaltyForm">
        @csrf @method('PUT')
        <div class="row g-4">

            <div class="col-12 col-lg-8">

                {{-- Section 1: Identitas Royalti --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-cash-stack me-2" style="color:#1E4D3D;"></i> Identitas Royalti
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Royalty ID <span class="text-danger">*</span></label>
                            <input type="text" name="royalty_number"
                                class="form-control @error('royalty_number') is-invalid @enderror"
                                value="{{ old('royalty_number', $royalty->royalty_number) }}" required>
                            @error('royalty_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach($statuses as $s)
                                    <option value="{{ $s }}" {{ old('status', $royalty->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Tanggal Earned <span class="text-danger">*</span></label>
                            <input type="date" name="earned_date"
                                class="form-control @error('earned_date') is-invalid @enderror"
                                value="{{ old('earned_date', $royalty->earned_date?->format('Y-m-d')) }}" required>
                            @error('earned_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Periode Awal</label>
                            <input type="date" name="period_start" id="periodStart"
                                class="form-control @error('period_start') is-invalid @enderror"
                                value="{{ old('period_start', $royalty->period_start?->format('Y-m-d')) }}">
                            @error('period_start')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Periode Akhir</label>
                            <input type="date" name="period_end" id="periodEnd"
                                class="form-control @error('period_end') is-invalid @enderror"
                                value="{{ old('period_end', $royalty->period_end?->format('Y-m-d')) }}">
                            @error('period_end')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Platform</label>
                            <input type="text" name="platform"
                                class="form-control @error('platform') is-invalid @enderror"
                                value="{{ old('platform', $royalty->platform) }}" placeholder="Contoh: Spotify">
                            @error('platform')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 2: Relasi --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-people-fill me-2" style="color:#1E4D3D;"></i> Relasi Data
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Composer <span class="text-danger">*</span></label>
                            <select name="composer_id" id="composerSelect"
                                class="form-select @error('composer_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Composer --</option>
                                @foreach($composers as $comp)
                                    <option value="{{ $comp->id }}" {{ old('composer_id', $royalty->composer_id) == $comp->id ? 'selected' : '' }}>
                                        {{ $comp->full_name }}{{ $comp->stage_name ? ' – ' . $comp->stage_name : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('composer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Asset Lagu <span class="text-danger">*</span></label>
                            <select name="song_asset_id" id="assetSelect"
                                class="form-select @error('song_asset_id') is-invalid @enderror" required>
                                @foreach($assets as $a)
                                    <option value="{{ $a->id }}" {{ old('song_asset_id', $royalty->song_asset_id) == $a->id ? 'selected' : '' }}>
                                        {{ $a->title }} ({{ $a->asset_code }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted" id="assetHint">{{ $assets->count() }} asset tersedia.</small>
                            @error('song_asset_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Kontrak <span class="text-muted small">(Opsional)</span></label>
                            <select name="contract_id" id="contractSelect"
                                class="form-select @error('contract_id') is-invalid @enderror">
                                <option value="">-- Tanpa Kontrak --</option>
                                @foreach($contracts as $ct)
                                    <option value="{{ $ct->id }}" {{ old('contract_id', $royalty->contract_id) == $ct->id ? 'selected' : '' }}>
                                        {{ $ct->contract_number }} ({{ $ct->contract_type }} – {{ $ct->royalty_percentage }}%)
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted" id="contractHint">{{ $contracts->count() }} kontrak tersedia.</small>
                            @error('contract_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Invoice <span class="text-muted small">(Opsional)</span></label>
                            <select name="invoice_id" id="invoiceSelect"
                                class="form-select @error('invoice_id') is-invalid @enderror">
                                <option value="">-- Tanpa Invoice --</option>
                                @foreach($invoices as $inv)
                                    <option value="{{ $inv->id }}" {{ old('invoice_id', $royalty->invoice_id) == $inv->id ? 'selected' : '' }}>
                                        {{ $inv->invoice_number }} ({{ $inv->status }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted" id="invoiceHint">{{ $invoices->count() }} invoice tersedia.</small>
                            @error('invoice_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 3: Revenue & Perhitungan --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-calculator me-2" style="color:#1E4D3D;"></i> Revenue & Perhitungan Royalti
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Gross Revenue <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="gross_amount" id="inputGross" step="1000" min="0"
                                    class="form-control @error('gross_amount') is-invalid @enderror"
                                    value="{{ old('gross_amount', $royalty->gross_amount) }}" required>
                            </div>
                            @error('gross_amount')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Platform Fee</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="platform_fee" id="inputFee" step="100" min="0"
                                    class="form-control @error('platform_fee') is-invalid @enderror"
                                    value="{{ old('platform_fee', $royalty->platform_fee) }}">
                            </div>
                            @error('platform_fee')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Royalty Percentage <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="royalty_percentage" id="inputPercentage" step="0.01" min="0" max="100"
                                    class="form-control @error('royalty_percentage') is-invalid @enderror"
                                    value="{{ old('royalty_percentage', $royalty->royalty_percentage) }}" required>
                                <span class="input-group-text">%</span>
                            </div>
                            @error('royalty_percentage')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="p-3 bg-light rounded-3 border">
                                <span class="small fw-semibold text-muted">Net Revenue (Gross – Fee):</span>
                                <span class="fw-bold text-dark d-block fs-6 mt-1" id="netRevenueDisplay">Rp 0</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="p-3 rounded-3 border" style="background: #E8F5E9;">
                                <span class="small fw-semibold" style="color:#1E4D3D;">Royalty Amount (Net × %):</span>
                                <span class="fw-bold d-block fs-5 mt-1" style="color:#1E4D3D;" id="royaltyAmountDisplay">Rp 0</span>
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
                        rows="3" placeholder="Catatan tambahan...">{{ old('notes', $royalty->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Right: Actions --}}
            <div class="col-12 col-lg-4">
                <div class="card-custom mb-4 text-center py-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                         style="width:80px; height:80px; background:var(--accent-lime-light);">
                        <i class="bi bi-pencil-square" style="font-size:2rem; color:#1E4D3D;"></i>
                    </div>
                    <p class="mb-1 fw-semibold text-dark small">Edit Royalti</p>
                    <small class="text-muted">{{ $royalty->royalty_number }}</small>
                </div>

                <div class="card-custom p-3">
                    <div class="d-grid gap-2">
                        <x-action-button variant="primary" icon="bi-check-circle-fill" type="submit">
                            Simpan Perubahan
                        </x-action-button>
                        <a href="{{ route('royalties.show', $royalty->id) }}" class="btn btn-outline-custom text-center">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
const baseUrl = "{{ url('/royalties') }}";

// ── AJAX: Reload Assets, Contracts, Invoices when Composer changes ──
document.getElementById('composerSelect').addEventListener('change', function () {
    const composerId = this.value;
    loadDependentSelect('assetSelect', `${baseUrl}/assets-by-composer/${composerId}`, 'id', item => `${item.title} (${item.asset_code})`, '', 'assetHint', 'asset');
    loadDependentSelect('contractSelect', `${baseUrl}/contracts-by-composer/${composerId}`, 'id', item => `${item.contract_number} (${item.contract_type} – ${item.royalty_percentage}%)`, '', 'contractHint', 'kontrak');
    loadDependentSelect('invoiceSelect', `${baseUrl}/invoices-by-composer/${composerId}`, 'id', item => `${item.invoice_number} (${item.status})`, '', 'invoiceHint', 'invoice');
});

function loadDependentSelect(selectId, url, valueKey, labelFn, preselected, hintId, entityName) {
    const select = document.getElementById(selectId);
    const hint   = document.getElementById(hintId);
    const composerId = document.getElementById('composerSelect').value;

    select.innerHTML = '<option value="">Memuat...</option>';
    select.disabled  = true;

    if (!composerId) {
        select.innerHTML = `<option value="">-- Pilih Composer dahulu --</option>`;
        hint.textContent = 'Pilih composer terlebih dahulu.';
        return;
    }

    fetch(url)
        .then(r => r.json())
        .then(items => {
            const isRequired = selectId === 'assetSelect';
            select.innerHTML = `<option value="">${isRequired ? '-- Pilih ' + entityName + ' --' : '-- Tanpa / Pilih ' + entityName + ' --'}</option>`;
            items.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item[valueKey];
                opt.textContent = labelFn(item);
                if (item[valueKey] == preselected) opt.selected = true;
                select.appendChild(opt);
            });
            hint.textContent = `${items.length} ${entityName} tersedia.`;
            select.disabled = false;
        })
        .catch(() => {
            select.innerHTML = `<option value="">-- Error memuat data --</option>`;
            select.disabled = false;
        });
}

// ── Auto-Calculate ──
function calculateRoyalty() {
    const gross      = parseFloat(document.getElementById('inputGross').value) || 0;
    const fee        = parseFloat(document.getElementById('inputFee').value) || 0;
    const percentage = parseFloat(document.getElementById('inputPercentage').value) || 0;

    const netRevenue    = Math.max(0, gross - fee);
    const royaltyAmount = Math.max(0, netRevenue * (percentage / 100));

    document.getElementById('netRevenueDisplay').textContent = 'Rp ' + netRevenue.toLocaleString('id-ID');
    document.getElementById('royaltyAmountDisplay').textContent = 'Rp ' + Math.round(royaltyAmount).toLocaleString('id-ID');
}

document.getElementById('inputGross').addEventListener('input', calculateRoyalty);
document.getElementById('inputFee').addEventListener('input', calculateRoyalty);
document.getElementById('inputPercentage').addEventListener('input', calculateRoyalty);
calculateRoyalty();

document.getElementById('periodStart').addEventListener('change', function () {
    document.getElementById('periodEnd').min = this.value;
});

@if(session('toast'))
document.addEventListener('DOMContentLoaded', function () {
    showToast("{{ session('toast.title') }}", "{{ session('toast.message') }}", "{{ session('toast.variant') }}");
});
@endif
</script>
@endpush
