@extends('layouts.app')

@section('title', 'Edit Kontrak – ' . $contract->contract_number)
@section('page-title', 'Edit Kontrak')

@section('content')
<div class="container-fluid p-0">
    <x-breadcrumb :items="['Kontrak' => route('contracts.index'), 'Edit: ' . $contract->contract_number => null]" />

    <x-page-header title="Edit Kontrak" subtitle="Perbarui informasi kontrak yang sudah ada.">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('contracts.index')">
            Batal &amp; Kembali
        </x-action-button>
    </x-page-header>

    <form action="{{ route('contracts.update', $contract->id) }}" method="POST" id="contractForm">
        @csrf @method('PUT')
        <div class="row g-4">

            {{-- Left: Main Form --}}
            <div class="col-12 col-lg-8">

                {{-- Section 1: Contract Identity --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-file-earmark-text me-2" style="color:#1E4D3D;"></i> Identitas Kontrak
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nomor Kontrak <span class="text-danger">*</span></label>
                            <input type="text" name="contract_number"
                                class="form-control @error('contract_number') is-invalid @enderror"
                                value="{{ old('contract_number', $contract->contract_number) }}" required>
                            @error('contract_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Tipe Kontrak <span class="text-danger">*</span></label>
                            <select name="contract_type" class="form-select @error('contract_type') is-invalid @enderror" required>
                                <option value="">-- Pilih Tipe --</option>
                                @foreach($contractTypes as $t)
                                    <option value="{{ $t }}" {{ old('contract_type', $contract->contract_type) === $t ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                            @error('contract_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach($statuses as $s)
                                    <option value="{{ $s }}" {{ old('status', $contract->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 2: Composer & Asset --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-people-fill me-2" style="color:#1E4D3D;"></i> Composer &amp; Asset Lagu
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Composer <span class="text-danger">*</span></label>
                            <select name="composer_id" id="composerSelect"
                                class="form-select @error('composer_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Composer --</option>
                                @foreach($composers as $comp)
                                    <option value="{{ $comp->id }}" {{ old('composer_id', $contract->composer_id) == $comp->id ? 'selected' : '' }}>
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
                            <select name="asset_id" id="assetSelect"
                                class="form-select @error('asset_id') is-invalid @enderror" required>
                                {{-- Pre-filled by JS on page load --}}
                                @if($contract->songAsset)
                                    <option value="{{ $contract->songAsset->id }}" selected>
                                        {{ $contract->songAsset->title }} ({{ $contract->songAsset->asset_code }})
                                    </option>
                                @else
                                    <option value="">-- Pilih Composer dahulu --</option>
                                @endif
                            </select>
                            <small class="text-muted" id="assetHint">Ubah composer untuk memuat ulang daftar aset.</small>
                            @error('asset_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 3: Financial Terms --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-cash-coin me-2" style="color:#1E4D3D;"></i> Ketentuan Finansial
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Royalti (%) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="royalty_percentage" step="0.01" min="0" max="100"
                                    class="form-control @error('royalty_percentage') is-invalid @enderror"
                                    value="{{ old('royalty_percentage', $contract->royalty_percentage) }}" required>
                                <span class="input-group-text">%</span>
                                @error('royalty_percentage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" id="startDate"
                                class="form-control @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date', $contract->start_date?->format('Y-m-d')) }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Tanggal Berakhir <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" id="endDate"
                                class="form-control @error('end_date') is-invalid @enderror"
                                value="{{ old('end_date', $contract->end_date?->format('Y-m-d')) }}"
                                min="{{ $contract->start_date?->format('Y-m-d') }}" required>
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Minimum Guarantee <span class="text-muted small">(Opsional)</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="minimum_guarantee" step="1000" min="0"
                                    class="form-control @error('minimum_guarantee') is-invalid @enderror"
                                    value="{{ old('minimum_guarantee', $contract->minimum_guarantee) }}"
                                    placeholder="0">
                                @error('minimum_guarantee')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 4: Notes --}}
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-journal-text me-2" style="color:#1E4D3D;"></i> Catatan
                    </h6>
                    <textarea name="notes" class="form-control @error('notes') is-invalid @enderror"
                        rows="3" placeholder="Catatan tambahan...">{{ old('notes', $contract->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Right: Meta Info + Actions --}}
            <div class="col-12 col-lg-4">
                <div class="card-custom mb-4">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="bi bi-info-circle me-2" style="color:#1E4D3D;"></i> Informasi Kontrak
                    </h6>
                    <table class="table table-sm table-borderless mb-0" style="font-size:0.85rem;">
                        <tr>
                            <td class="text-muted pe-2">Nomor</td>
                            <td class="fw-bold text-dark">{{ $contract->contract_number }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status</td>
                            <td><x-status-badge :status="$contract->status" /></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Dibuat</td>
                            <td>{{ format_indonesian_date($contract->created_at, 'd M Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Diperbarui</td>
                            <td>{{ format_indonesian_date($contract->updated_at, 'd M Y') }}</td>
                        </tr>
                    </table>
                </div>

                <div class="card-custom p-3">
                    <div class="d-grid gap-2">
                        <x-action-button variant="primary" icon="bi-check-circle-fill" type="submit">
                            Simpan Perubahan
                        </x-action-button>
                        <a href="{{ route('contracts.show', $contract->id) }}" class="btn btn-secondary-custom text-center">
                            <i class="bi bi-eye me-1"></i> Lihat Detail
                        </a>
                        <a href="{{ route('contracts.index') }}" class="btn btn-outline-custom text-center">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
const assetsByComposerUrl = "{{ url('/contracts/assets-by-composer') }}";
const preselectedAssetId  = "{{ old('asset_id', $contract->asset_id) }}";

function loadAssets(composerId, selectedId) {
    const assetSelect = document.getElementById('assetSelect');
    const assetHint   = document.getElementById('assetHint');

    if (!composerId) {
        assetSelect.innerHTML = '<option value="">-- Pilih Composer dahulu --</option>';
        assetSelect.disabled = true;
        return;
    }

    assetSelect.innerHTML = '<option value="">Memuat...</option>';
    assetSelect.disabled  = true;

    fetch(`${assetsByComposerUrl}/${composerId}`)
        .then(r => r.json())
        .then(assets => {
            assetSelect.innerHTML = '<option value="">-- Pilih Asset Lagu --</option>';
            assets.forEach(a => {
                const opt = document.createElement('option');
                opt.value = a.id;
                opt.textContent = `${a.title} (${a.asset_code}) – ${a.genre}`;
                if (a.id == selectedId) opt.selected = true;
                assetSelect.appendChild(opt);
            });
            if (assets.length === 0) {
                assetHint.textContent = 'Composer ini belum memiliki asset lagu aktif.';
            } else {
                assetHint.textContent = `${assets.length} asset tersedia.`;
            }
            assetSelect.disabled = false;
        });
}

// Load on page ready
document.addEventListener('DOMContentLoaded', function () {
    const composerId = document.getElementById('composerSelect').value;
    if (composerId) {
        loadAssets(composerId, preselectedAssetId);
    }
});

document.getElementById('composerSelect').addEventListener('change', function () {
    loadAssets(this.value, null);
});

document.getElementById('startDate').addEventListener('change', function () {
    document.getElementById('endDate').min = this.value;
});

@if(session('toast'))
document.addEventListener('DOMContentLoaded', function () {
    showToast("{{ session('toast.title') }}", "{{ session('toast.message') }}", "{{ session('toast.variant') }}");
});
@endif
</script>
@endpush
