@extends('layouts.app')

@section('title', 'Buat Kontrak Baru')
@section('page-title', 'Create Kontrak')

@section('content')
<div class="container-fluid p-0">
    <x-breadcrumb :items="['Kontrak' => route('contracts.index'), 'Buat Baru' => null]" />

    <x-page-header title="Buat Kontrak Baru" subtitle="Isi formulir untuk membuat kontrak antara Composer dan Asset Lagu.">
        <x-action-button variant="secondary" icon="bi-arrow-left" :href="route('contracts.index')">
            Batal &amp; Kembali
        </x-action-button>
    </x-page-header>

    <form action="{{ route('contracts.store') }}" method="POST" id="contractForm">
        @csrf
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
                                value="{{ old('contract_number', $suggestedNumber) }}"
                                placeholder="Contoh: CTR-2026-001" required>
                            <small class="text-muted">Unik dan tidak boleh duplikat.</small>
                            @error('contract_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Tipe Kontrak <span class="text-danger">*</span></label>
                            <select name="contract_type" class="form-select @error('contract_type') is-invalid @enderror" required>
                                <option value="">-- Pilih Tipe --</option>
                                @foreach($contractTypes as $t)
                                    <option value="{{ $t }}" {{ old('contract_type') === $t ? 'selected' : '' }}>{{ $t }}</option>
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
                                    <option value="{{ $s }}" {{ old('status', 'Draft') === $s ? 'selected' : '' }}>{{ $s }}</option>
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
                                    <option value="{{ $comp->id }}" {{ old('composer_id') == $comp->id ? 'selected' : '' }}>
                                        {{ $comp->full_name }}{{ $comp->stage_name ? ' – ' . $comp->stage_name : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Memilih composer akan memuat daftar asetnya.</small>
                            @error('composer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Asset Lagu <span class="text-danger">*</span></label>
                            <select name="asset_id" id="assetSelect"
                                class="form-select @error('asset_id') is-invalid @enderror" required disabled>
                                <option value="">-- Pilih Composer dahulu --</option>
                            </select>
                            <small class="text-muted" id="assetHint">Pilih composer terlebih dahulu.</small>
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
                                    value="{{ old('royalty_percentage', '0.00') }}"
                                    placeholder="0.00" required>
                                <span class="input-group-text">%</span>
                                @error('royalty_percentage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="start_date"
                                class="form-control @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date') }}" id="startDate" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-dark">Tanggal Berakhir <span class="text-danger">*</span></label>
                            <input type="date" name="end_date"
                                class="form-control @error('end_date') is-invalid @enderror"
                                value="{{ old('end_date') }}" id="endDate" required>
                            <small class="text-muted">Tidak boleh lebih awal dari Tgl Mulai.</small>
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
                                    value="{{ old('minimum_guarantee') }}"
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
                        rows="3" placeholder="Catatan tambahan mengenai kontrak ini...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Right: Info + Actions --}}
            <div class="col-12 col-lg-4">
                {{-- Visual Card --}}
                <div class="card-custom mb-4 text-center py-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                         style="width:80px; height:80px; background:var(--accent-lime-light);">
                        <i class="bi bi-file-earmark-text" style="font-size:2rem; color:#1E4D3D;"></i>
                    </div>
                    <p class="mb-1 fw-semibold text-dark small">Kontrak Baru</p>
                    <small class="text-muted">Nomor akan di-generate sesuai input</small>
                </div>

                {{-- Actions --}}
                <div class="card-custom p-3">
                    <div class="d-grid gap-2">
                        <x-action-button variant="primary" icon="bi-check-circle-fill" type="submit">
                            Simpan Kontrak
                        </x-action-button>
                        <a href="{{ route('contracts.index') }}" class="btn btn-outline-custom text-center">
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
const assetsByComposerUrl = "{{ url('/contracts/assets-by-composer') }}";
const preselectedAssetId  = "{{ old('asset_id') }}";

document.getElementById('composerSelect').addEventListener('change', function () {
    const composerId = this.value;
    const assetSelect = document.getElementById('assetSelect');
    const assetHint   = document.getElementById('assetHint');

    assetSelect.innerHTML = '<option value="">Memuat...</option>';
    assetSelect.disabled  = true;

    if (!composerId) {
        assetSelect.innerHTML = '<option value="">-- Pilih Composer dahulu --</option>';
        assetHint.textContent = 'Pilih composer terlebih dahulu.';
        return;
    }

    fetch(`${assetsByComposerUrl}/${composerId}`)
        .then(r => r.json())
        .then(assets => {
            assetSelect.innerHTML = '<option value="">-- Pilih Asset Lagu --</option>';
            if (assets.length === 0) {
                assetSelect.innerHTML += '<option value="" disabled>Tidak ada asset untuk composer ini</option>';
                assetHint.textContent = 'Composer ini belum memiliki asset lagu.';
            } else {
                assets.forEach(a => {
                    const opt = document.createElement('option');
                    opt.value = a.id;
                    opt.textContent = `${a.title} (${a.asset_code}) – ${a.genre}`;
                    if (a.id == preselectedAssetId) opt.selected = true;
                    assetSelect.appendChild(opt);
                });
                assetHint.textContent = `${assets.length} asset tersedia.`;
            }
            assetSelect.disabled = false;
        })
        .catch(() => {
            assetSelect.innerHTML = '<option value="">Gagal memuat asset</option>';
            assetSelect.disabled = false;
        });
});

// Auto-trigger if composer was already selected (old input on validation fail)
if (document.getElementById('composerSelect').value) {
    document.getElementById('composerSelect').dispatchEvent(new Event('change'));
}

// End date min constraint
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
