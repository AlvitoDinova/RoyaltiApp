@extends('layouts.app')

@section('title', 'Royalty Calculator & Financial Simulation')
@section('page-title', 'Royalty Calculator')

@section('content')
<div class="container-fluid p-0">
    {{-- Breadcrumb --}}
    <x-breadcrumb :items="['Royalty Calculator' => null]" />

    {{-- Page Header --}}
    <div class="row align-items-center gy-3 mb-4">
        <div class="col-12 col-md">
            <h4 class="fw-bold text-dark mb-1">Royalty Calculator &amp; Financial Simulation</h4>
            <p class="text-secondary small mb-0">Alat simulasi keuangan royalti pencipta lagu sebelum penerbitan pencatatan resmi.</p>
        </div>
    </div>

    {{-- Main Calculator Layout: Form (Left) & Live Result (Right) --}}
    <div class="row g-4 mb-4">

        {{-- Left Column: Calculator Form --}}
        <div class="col-12 col-lg-7">
            <div class="card-custom h-100">
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="bi bi-calculator-fill me-2" style="color: #1E4D3D;"></i> Parameter Input Simulasi
                    </h6>
                    <span class="badge bg-light text-success border">Live Simulation</span>
                </div>

                <form action="{{ route('calculator.store') }}" method="POST" id="calculatorForm">
                    @csrf

                    <div class="row g-3">
                        {{-- Composer --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Composer <span class="text-danger">*</span></label>
                            <select name="composer_id" id="calcComposerSelect" class="form-select @error('composer_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Composer --</option>
                                @foreach($composers as $comp)
                                    <option value="{{ $comp->id }}"
                                        {{ old('composer_id', $selectedSimulation?->composer_id) == $comp->id ? 'selected' : '' }}>
                                        {{ $comp->full_name }}{{ $comp->stage_name ? ' – ' . $comp->stage_name : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('composer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Asset Lagu --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Asset Lagu <span class="text-danger">*</span></label>
                            <select name="song_asset_id" id="calcAssetSelect" class="form-select @error('song_asset_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Composer dahulu --</option>
                            </select>
                            <small class="text-muted" id="calcAssetHint">Filter otomatis berdasarkan composer.</small>
                            @error('song_asset_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Contract --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Kontrak Lisensi <span class="text-muted small">(Opsional)</span></label>
                            <select name="contract_id" id="calcContractSelect" class="form-select @error('contract_id') is-invalid @enderror">
                                <option value="">-- Pilih Composer dahulu --</option>
                            </select>
                            <small class="text-muted" id="calcContractHint">Filter otomatis &amp; auto-fill % royalti.</small>
                            @error('contract_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Platform --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Platform Digital <span class="text-danger">*</span></label>
                            <select name="platform" id="calcPlatformSelect" class="form-select @error('platform') is-invalid @enderror" required>
                                @foreach($platformFees as $pName => $pFee)
                                    <option value="{{ $pName }}" data-fee="{{ $pFee }}"
                                        {{ old('platform', $selectedSimulation?->platform ?? 'Spotify') === $pName ? 'selected' : '' }}>
                                        {{ $pName }} (Default Fee: {{ $pFee }}%)
                                    </option>
                                @endforeach
                            </select>
                            @error('platform')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Gross Revenue --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Gross Revenue <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="gross_amount" id="calcGrossInput" step="1000" min="0"
                                    class="form-control @error('gross_amount') is-invalid @enderror"
                                    value="{{ old('gross_amount', $selectedSimulation?->gross_amount ?? 10000000) }}" placeholder="10.000.000" required>
                            </div>
                            @error('gross_amount')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Platform Fee % --}}
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-dark">Platform Fee (%) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="platform_fee_percentage" id="calcFeePctInput" step="0.01" min="0" max="100"
                                    class="form-control @error('platform_fee_percentage') is-invalid @enderror"
                                    value="{{ old('platform_fee_percentage', $selectedSimulation?->platform_fee_percentage ?? 15) }}" required>
                                <span class="input-group-text">%</span>
                            </div>
                            @error('platform_fee_percentage')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Royalty Percentage % --}}
                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold text-dark">Royalty Share (%) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="royalty_percentage" id="calcRoyaltyPctInput" step="0.01" min="0" max="100"
                                    class="form-control @error('royalty_percentage') is-invalid @enderror"
                                    value="{{ old('royalty_percentage', $selectedSimulation?->royalty_percentage ?? 50) }}" required>
                                <span class="input-group-text">%</span>
                            </div>
                            @error('royalty_percentage')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Simulation Date --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Tanggal Simulasi <span class="text-danger">*</span></label>
                            <input type="date" name="simulation_date" class="form-control @error('simulation_date') is-invalid @enderror"
                                value="{{ old('simulation_date', $selectedSimulation?->simulation_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
                            @error('simulation_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Notes --}}
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-dark">Catatan Simulasi <span class="text-muted small">(Opsional)</span></label>
                            <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="2"
                                placeholder="Catatan atau keterangan proyeksi keuangan...">{{ old('notes', $selectedSimulation?->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mt-4 pt-3 border-top gap-2 flex-wrap">
                        <button type="reset" class="btn btn-outline-custom border" id="resetCalcBtn">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Input
                        </button>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-save-fill me-1"></i> Simpan Simulasi Ke Riwayat
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Right Column: Financial Simulation Result Panel & Visual Breakdown --}}
        <div class="col-12 col-lg-5">
            <div class="card-custom h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="bi bi-pie-chart-fill me-2" style="color: #7ED957;"></i> Hasil Simulasi Keuangan
                        </h6>
                        <span class="badge bg-success text-white">Live Calculation</span>
                    </div>

                    {{-- Highlighted Estimated Royalty Card --}}
                    <div class="p-3 mb-3 rounded-4 border text-center" style="background: linear-gradient(135deg, #1E4D3D 0%, #0F3025 100%); color: white;">
                        <small class="text-uppercase tracking-wider opacity-75" style="letter-spacing: 1px; font-size: 0.75rem;">
                            <i class="bi bi-cash-coin me-1"></i> Estimated Royalty Amount
                        </small>
                        <h2 class="fw-bold mb-1 mt-1 text-white" id="liveEstimatedRoyaltyDisplay" style="font-size: 1.85rem;">
                            Rp 0
                        </h2>
                        <small class="opacity-75" style="font-size: 0.75rem;">Hak bagian royalti bersih composer</small>
                    </div>

                    {{-- Numerical Breakdown Rows --}}
                    <div class="p-3 bg-light rounded-3 border mb-3">
                        <div class="d-flex align-items-center justify-content-between py-1 border-bottom">
                            <span class="small text-secondary">Gross Revenue</span>
                            <span class="fw-semibold text-dark small" id="liveGrossDisplay">Rp 0</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between py-1 border-bottom">
                            <span class="small text-secondary">Platform Fee (<span id="liveFeePctLabel">0</span>%)</span>
                            <span class="fw-semibold text-danger small" id="liveFeeAmountDisplay">- Rp 0</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between py-1 border-bottom fw-semibold">
                            <span class="small text-dark">Net Revenue</span>
                            <span class="fw-bold text-dark small" id="liveNetDisplay">Rp 0</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between py-1">
                            <span class="small text-secondary">Royalty Share (<span id="liveRoyaltyPctLabel">0</span>%)</span>
                            <span class="fw-bold text-success small" id="liveShareAmountDisplay">Rp 0</span>
                        </div>
                    </div>

                    {{-- Visual Flow Breakdown --}}
                    <div class="mb-3">
                        <small class="fw-semibold text-muted d-block mb-2"><i class="bi bi-diagram-3-fill me-1"></i> Visual Calculation Flow</small>
                        <div class="d-flex align-items-center justify-content-between text-center small p-2 bg-white rounded-3 border" style="font-size: 0.72rem;">
                            <div class="flex-fill">
                                <span class="d-block text-muted">Gross</span>
                                <strong class="text-dark d-block" id="flowGross">Rp 0</strong>
                            </div>
                            <i class="bi bi-arrow-right text-muted mx-1"></i>
                            <div class="flex-fill">
                                <span class="d-block text-danger">Fee (<span id="flowFeePct">0</span>%)</span>
                                <strong class="text-danger d-block" id="flowFee">-Rp 0</strong>
                            </div>
                            <i class="bi bi-arrow-right text-muted mx-1"></i>
                            <div class="flex-fill">
                                <span class="d-block text-muted">Net</span>
                                <strong class="text-dark d-block" id="flowNet">Rp 0</strong>
                            </div>
                            <i class="bi bi-arrow-right text-muted mx-1"></i>
                            <div class="flex-fill p-1 rounded" style="background:#E8F5E9;">
                                <span class="d-block text-success fw-bold">Royalty</span>
                                <strong class="text-success d-block" id="flowRoyalty">Rp 0</strong>
                            </div>
                        </div>
                    </div>

                    {{-- Summary Box --}}
                    <div class="p-3 bg-white rounded-3 border mb-3" style="font-size: 0.78rem;">
                        <div class="row g-2">
                            <div class="col-6">
                                <span class="text-muted d-block">Composer:</span>
                                <strong class="text-dark d-block truncate" id="summaryComposerName">-</strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Asset Lagu:</span>
                                <strong class="text-dark d-block truncate" id="summaryAssetName">-</strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Platform:</span>
                                <strong class="text-dark d-block" id="summaryPlatform">-</strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Kontrak:</span>
                                <strong class="text-dark d-block" id="summaryContract">-</strong>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons (Save as Royalty & Export PDF) --}}
                <div class="d-grid gap-2 pt-2 border-top">
                    @if($selectedSimulation)
                        <form action="{{ route('calculator.save-as-royalty', $selectedSimulation->id) }}" method="POST" class="d-grid">
                            @csrf
                            <button type="submit" class="btn btn-primary-custom w-100">
                                <i class="bi bi-cash-stack me-1"></i> Save as Royalty (Resmi)
                            </button>
                        </form>
                        <a href="{{ route('calculator.export-pdf', $selectedSimulation->id) }}" target="_blank"
                           class="btn btn-secondary-custom border text-dark bg-white text-center">
                            <i class="bi bi-file-earmark-pdf text-danger me-1"></i> Export Simulation PDF
                        </a>
                    @else
                        <button type="button" class="btn btn-secondary-custom w-100 border text-muted" disabled id="saveAsRoyaltyBtn">
                            <i class="bi bi-cash-stack me-1"></i> Save as Royalty (Simpan Dulu)
                        </button>
                        <button type="button" class="btn btn-light w-100 border text-muted" disabled id="exportPdfBtn">
                            <i class="bi bi-file-earmark-pdf text-danger me-1"></i> Export Simulation PDF (Simpan Dulu)
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ── Simulation History Panel ── --}}
    <x-table-card title="Riwayat Simulasi Royalti" subtitle="Daftar 10 hasil kalkulasi & simulasi keuangan terakhir">

        {{-- History Search & Filter --}}
        <div class="mb-3">
            <form method="GET" action="{{ route('calculator.index') }}" id="historyFilterForm">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-4">
                        <div class="search-box-wrapper">
                            <i class="bi bi-search search-icon"></i>
                            <input type="text" name="search" class="form-control search-box-input"
                                placeholder="Cari simulasi, composer, asset..."
                                value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <select name="composer_id" class="form-select" style="height:40px;" onchange="this.form.submit()">
                            <option value="">-- Semua Composer --</option>
                            @foreach($composers as $c)
                                <option value="{{ $c->id }}" {{ request('composer_id') == $c->id ? 'selected' : '' }}>{{ $c->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <select name="platform" class="form-select" style="height:40px;" onchange="this.form.submit()">
                            <option value="">-- Semua Platform --</option>
                            @foreach($platformFees as $pName => $pF)
                                <option value="{{ $pName }}" {{ request('platform') === $pName ? 'selected' : '' }}>{{ $pName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        @if(request()->hasAny(['search','composer_id','platform']))
                            <a href="{{ route('calculator.index') }}" class="btn btn-light border text-danger w-100" style="height:40px;">Reset</a>
                        @else
                            <button type="submit" class="btn btn-primary-custom w-100" style="height:40px;">Filter</button>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        @if($simulations->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th style="white-space:nowrap;">No. Simulasi</th>
                            <th style="white-space:nowrap;">Tanggal</th>
                            <th style="white-space:nowrap;">Composer</th>
                            <th style="white-space:nowrap;">Asset Lagu</th>
                            <th style="white-space:nowrap;">Platform</th>
                            <th style="white-space:nowrap;" class="text-end">Gross Revenue</th>
                            <th style="white-space:nowrap;" class="text-end">Est. Royalti</th>
                            <th class="text-end" style="width:140px; white-space:nowrap;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($simulations as $s)
                            <tr class="{{ $selectedSimulation?->id == $s->id ? 'table-success' : '' }}">
                                <td style="white-space:nowrap;">
                                    <span class="badge bg-light text-dark border fw-semibold">{{ $s->simulation_number }}</span>
                                </td>
                                <td style="white-space:nowrap;" class="small text-muted">
                                    {{ format_indonesian_date($s->simulation_date, 'd M Y') }}
                                </td>
                                <td style="white-space:nowrap;">
                                    <div class="small fw-semibold text-dark">{{ $s->composer?->full_name ?? '-' }}</div>
                                </td>
                                <td style="white-space:nowrap;">
                                    <div class="small text-dark">{{ $s->songAsset?->title ?? '-' }}</div>
                                </td>
                                <td style="white-space:nowrap;">
                                    <span class="badge bg-light text-dark border">{{ $s->platform }}</span>
                                </td>
                                <td class="text-end small fw-semibold text-dark" style="white-space:nowrap;">
                                    {{ format_rupiah($s->gross_amount) }}
                                </td>
                                <td class="text-end fw-bold text-success" style="white-space:nowrap;">
                                    {{ format_rupiah($s->estimated_royalty) }}
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('calculator.index', ['open_id' => $s->id]) }}"
                                           class="btn btn-sm btn-light border text-primary" title="Buka Simulasi Ini">
                                            <i class="bi bi-folder2-open"></i>
                                        </a>
                                        <form action="{{ route('calculator.save-as-royalty', $s->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-light border text-success" title="Save as Royalty">
                                                <i class="bi bi-cash-stack"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('calculator.export-pdf', $s->id) }}" target="_blank"
                                           class="btn btn-sm btn-light border text-danger" title="Export PDF">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-light border text-danger" title="Hapus"
                                                onclick="confirmDeleteSim({{ $s->id }}, '{{ addslashes($s->simulation_number) }}')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 mt-3 pt-3 border-top">
                <small class="text-muted">
                    Menampilkan <span class="fw-semibold text-dark">{{ $simulations->firstItem() ?? 0 }}–{{ $simulations->lastItem() ?? 0 }}</span>
                    dari <span class="fw-semibold text-dark">{{ $simulations->total() }}</span> simulasi
                </small>
                <div>{{ $simulations->links('pagination.custom') }}</div>
            </div>
        @else
            <x-empty-state
                title="Belum Ada Riwayat Simulasi"
                message="Isi formulir kalkulator di atas untuk membuat simulasi royalti baru."
                icon="bi-calculator"
            />
        @endif
    </x-table-card>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteSimModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark">Hapus Simulasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-3">
                <p class="mb-1 text-dark">Yakin ingin menghapus simulasi ini dari riwayat?</p>
                <small class="text-muted" id="deleteSimName"></small>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                <form id="deleteSimForm" method="POST" action="">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-3 px-4">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const royaltiesUrl = "{{ url('/royalties') }}";
const preselectedAsset    = "{{ old('song_asset_id', $selectedSimulation?->song_asset_id) }}";
const preselectedContract = "{{ old('contract_id', $selectedSimulation?->contract_id) }}";

// ── Smart Auto-Fill: Load Assets & Contracts by Composer via AJAX ──
document.getElementById('calcComposerSelect').addEventListener('change', function () {
    const composerId = this.value;
    const composerName = this.options[this.selectedIndex]?.textContent || '-';
    document.getElementById('summaryComposerName').textContent = composerId ? composerName.trim() : '-';

    loadCalcDependentSelect('calcAssetSelect', `${royaltiesUrl}/assets-by-composer/${composerId}`, 'id', item => `${item.title} (${item.asset_code})`, preselectedAsset, 'calcAssetHint', 'asset');
    loadCalcDependentSelect('calcContractSelect', `${royaltiesUrl}/contracts-by-composer/${composerId}`, 'id', item => `${item.contract_number} (${item.contract_type} – ${item.royalty_percentage}%)`, preselectedContract, 'calcContractHint', 'kontrak');
});

function loadCalcDependentSelect(selectId, url, valueKey, labelFn, preselected, hintId, entityName) {
    const select = document.getElementById(selectId);
    const hint   = document.getElementById(hintId);
    const composerId = document.getElementById('calcComposerSelect').value;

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
            const isAsset = selectId === 'calcAssetSelect';
            select.innerHTML = `<option value="">${isAsset ? '-- Pilih ' + entityName + ' --' : '-- Tanpa / Pilih ' + entityName + ' --'}</option>`;
            if (items.length === 0) {
                hint.textContent = `Composer ini tidak memiliki ${entityName}.`;
            } else {
                items.forEach(item => {
                    const opt = document.createElement('option');
                    opt.value = item[valueKey];
                    opt.textContent = labelFn(item);
                    if (item[valueKey] == preselected) opt.selected = true;
                    select.appendChild(opt);
                });
                hint.textContent = `${items.length} ${entityName} tersedia.`;
            }
            select.disabled = false;
        })
        .catch(() => {
            select.innerHTML = `<option value="">-- Error memuat data --</option>`;
            select.disabled = false;
        });
}

// ── Smart Auto-Fill: Platform Default Fee ──
document.getElementById('calcPlatformSelect').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const defaultFee = selected.getAttribute('data-fee') || 0;
    document.getElementById('calcFeePctInput').value = defaultFee;
    document.getElementById('summaryPlatform').textContent = this.value;
    calculateLiveSimulation();
});

// ── Smart Auto-Fill: Contract Royalty Percentage ──
document.getElementById('calcContractSelect').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const contractText = selected ? selected.textContent : '-';
    document.getElementById('summaryContract').textContent = selected.value ? contractText : 'Tanpa Kontrak';

    if (selected && selected.textContent) {
        const match = selected.textContent.match(/(\d+(?:\.\d+)?)%/);
        if (match) {
            document.getElementById('calcRoyaltyPctInput').value = match[1];
            calculateLiveSimulation();
        }
    }
});

document.getElementById('calcAssetSelect').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    document.getElementById('summaryAssetName').textContent = selected && selected.value ? selected.textContent : '-';
});

// ── Live Calculation Formulas ──
function calculateLiveSimulation() {
    const gross      = parseFloat(document.getElementById('calcGrossInput').value) || 0;
    const feePct     = parseFloat(document.getElementById('calcFeePctInput').value) || 0;
    const royaltyPct = parseFloat(document.getElementById('calcRoyaltyPctInput').value) || 0;

    const feeAmount        = Math.max(0, gross * (feePct / 100));
    const netAmount        = Math.max(0, gross - feeAmount);
    const estimatedRoyalty = Math.max(0, netAmount * (royaltyPct / 100));

    // Update Result Panel Displays
    document.getElementById('liveEstimatedRoyaltyDisplay').textContent = 'Rp ' + Math.round(estimatedRoyalty).toLocaleString('id-ID');
    document.getElementById('liveGrossDisplay').textContent = 'Rp ' + Math.round(gross).toLocaleString('id-ID');
    document.getElementById('liveFeePctLabel').textContent = feePct.toFixed(1);
    document.getElementById('liveFeeAmountDisplay').textContent = '- Rp ' + Math.round(feeAmount).toLocaleString('id-ID');
    document.getElementById('liveNetDisplay').textContent = 'Rp ' + Math.round(netAmount).toLocaleString('id-ID');
    document.getElementById('liveRoyaltyPctLabel').textContent = royaltyPct.toFixed(1);
    document.getElementById('liveShareAmountDisplay').textContent = 'Rp ' + Math.round(estimatedRoyalty).toLocaleString('id-ID');

    // Update Visual Flow Breakdown
    document.getElementById('flowGross').textContent = 'Rp ' + (gross / 1000000).toFixed(1) + 'M';
    document.getElementById('flowFeePct').textContent = feePct.toFixed(0);
    document.getElementById('flowFee').textContent = '-Rp ' + (feeAmount / 1000000).toFixed(1) + 'M';
    document.getElementById('flowNet').textContent = 'Rp ' + (netAmount / 1000000).toFixed(1) + 'M';
    document.getElementById('flowRoyalty').textContent = 'Rp ' + (estimatedRoyalty / 1000000).toFixed(1) + 'M';
}

document.getElementById('calcGrossInput').addEventListener('input', calculateLiveSimulation);
document.getElementById('calcFeePctInput').addEventListener('input', calculateLiveSimulation);
document.getElementById('calcRoyaltyPctInput').addEventListener('input', calculateLiveSimulation);

// Auto-trigger on page load
if (document.getElementById('calcComposerSelect').value) {
    document.getElementById('calcComposerSelect').dispatchEvent(new Event('change'));
}
document.getElementById('summaryPlatform').textContent = document.getElementById('calcPlatformSelect').value;
calculateLiveSimulation();

function confirmDeleteSim(id, num) {
    const modal = new bootstrap.Modal(document.getElementById('deleteSimModal'));
    document.getElementById('deleteSimName').textContent = 'Simulasi No: ' + num;
    document.getElementById('deleteSimForm').action = '/calculator/' + id;
    modal.show();
}

@if(session('toast'))
document.addEventListener('DOMContentLoaded', function () {
    showToast("{{ session('toast.title') }}", "{{ session('toast.message') }}", "{{ session('toast.variant') }}");
});
@endif
</script>
@endpush
