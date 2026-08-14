@extends('layouts.app')

@section('title', 'Executive Reporting Center')
@section('page-title', 'Executive Reporting Center')

@push('styles')
<style>
    @media print {
        #sidebar-wrapper,
        .top-navbar,
        .footer-custom,
        .no-print,
        .btn,
        .breadcrumb {
            display: none !important;
        }
        #page-content-wrapper {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
        .main-content {
            padding: 0 !important;
        }
        .card-custom {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
            break-inside: avoid;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    {{-- Breadcrumb --}}
    <x-breadcrumb :items="['Laporan' => null]" />

    {{-- Page Header --}}
    <div class="welcome-hero-card mb-4 no-print">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <x-status-badge status="active" label="Executive Reporting Center" />
                </div>
                <h4 class="fw-bold mb-1 text-dark">Executive Reporting &amp; Business Intelligence Center</h4>
                <p class="mb-0 text-secondary small">Pusat pelaporan manajemen, agregasi data lintas modul, analisis bisnis, dan cetak PDF.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button type="button" onclick="window.print()" class="btn btn-secondary-custom border text-dark bg-white">
                    <i class="bi bi-printer me-1"></i> Print Report
                </button>
                <div class="dropdown">
                    <button class="btn btn-primary-custom dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Export Reports PDF
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li><a class="dropdown-item small py-2" href="{{ route('reports.export-pdf', ['type' => 'executive']) }}" target="_blank"><i class="bi bi-grid-1x2 text-success me-2"></i> Executive Summary PDF</a></li>
                        <li><a class="dropdown-item small py-2" href="{{ route('reports.export-pdf', ['type' => 'composer']) }}" target="_blank"><i class="bi bi-people text-primary me-2"></i> Composer Performance PDF</a></li>
                        <li><a class="dropdown-item small py-2" href="{{ route('reports.export-pdf', ['type' => 'asset']) }}" target="_blank"><i class="bi bi-music-note-list text-info me-2"></i> Song Asset Performance PDF</a></li>
                        <li><a class="dropdown-item small py-2" href="{{ route('reports.export-pdf', ['type' => 'contract']) }}" target="_blank"><i class="bi bi-file-earmark-text text-warning me-2"></i> Contract Report PDF</a></li>
                        <li><a class="dropdown-item small py-2" href="{{ route('reports.export-pdf', ['type' => 'invoice']) }}" target="_blank"><i class="bi bi-receipt text-secondary me-2"></i> Invoice Report PDF</a></li>
                        <li><a class="dropdown-item small py-2" href="{{ route('reports.export-pdf', ['type' => 'royalty']) }}" target="_blank"><i class="bi bi-cash-stack text-success me-2"></i> Royalty Report PDF</a></li>
                        <li><a class="dropdown-item small py-2" href="{{ route('reports.export-pdf', ['type' => 'annual']) }}" target="_blank"><i class="bi bi-calendar-check text-danger me-2"></i> Annual Executive PDF</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- ── SECTION 1: EXECUTIVE SUMMARY (8 Summary Cards) ── --}}
    <div class="mb-4">
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-grid-1x2-fill me-2" style="color:#1E4D3D;"></i> Section 1: Executive Summary</h6>
        <div class="row g-3">
            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                <x-summary-card title="Total Composer" :value="number_format($execSummary['total_composers'])" icon="bi-people-fill" subtitle="Composer terdaftar" />
            </div>
            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                <x-summary-card title="Total Song Assets" :value="number_format($execSummary['total_assets'])" icon="bi-music-note-list" subtitle="Katalog lagu aktif" />
            </div>
            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                <x-summary-card title="Total Contracts" :value="number_format($execSummary['total_contracts'])" icon="bi-file-earmark-text-fill" subtitle="Kontrak terbit" />
            </div>
            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                <x-summary-card title="Total Invoices" :value="number_format($execSummary['total_invoices'])" icon="bi-receipt-cutoff" subtitle="Faktur diterbitkan" />
            </div>
            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                <x-summary-card title="Total Royalties" :value="number_format($execSummary['total_royalties'])" icon="bi-database-fill-check" subtitle="Data pencatatan" />
            </div>
            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                <x-summary-card title="Total Revenue" :value="format_rupiah($execSummary['total_revenue'])" icon="bi-cash-coin" :accent="true" subtitle="Gross revenue royalti" />
            </div>
            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                <x-summary-card title="Total Paid Royalty" :value="format_rupiah($execSummary['total_paid_royalty'])" icon="bi-check-circle-fill" subtitle="Telah terbayar" />
            </div>
            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                <x-summary-card title="Pending Royalty" :value="format_rupiah($execSummary['pending_royalty'])" icon="bi-hourglass-split" subtitle="Menunggu proses" />
            </div>
        </div>
    </div>

    {{-- ── SECTION 2: REPORT FILTER ── --}}
    <div class="card-custom mb-4 p-3 no-print">
        <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
            <i class="bi bi-funnel-fill me-2" style="color:#1E4D3D;"></i> Section 2: Executive Report Filter Panel
        </h6>
        <form method="GET" action="{{ route('reports.index') }}" id="reportFilterForm">
            <div class="row g-3">
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Mulai Tanggal</label>
                    <input type="date" name="start_date" class="form-control" style="height:40px;" value="{{ request('start_date') }}">
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" style="height:40px;" value="{{ request('end_date') }}">
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Composer</label>
                    <select name="composer_id" class="form-select" style="height:40px;">
                        <option value="">-- Semua Composer --</option>
                        @foreach($composers as $c)
                            <option value="{{ $c->id }}" {{ request('composer_id') == $c->id ? 'selected' : '' }}>{{ $c->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Platform</label>
                    <select name="platform" class="form-select" style="height:40px;">
                        <option value="">-- Semua Platform --</option>
                        @foreach($platforms as $p)
                            <option value="{{ $p }}" {{ request('platform') === $p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label small fw-semibold text-secondary mb-1">Tipe Kontrak</label>
                    <select name="contract_type" class="form-select" style="height:40px;">
                        <option value="">-- Semua Tipe Kontrak --</option>
                        @foreach($contractTypes as $ct)
                            <option value="{{ $ct }}" {{ request('contract_type') === $ct ? 'selected' : '' }}>{{ $ct }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label small fw-semibold text-secondary mb-1">Status Invoice</label>
                    <select name="invoice_status" class="form-select" style="height:40px;">
                        <option value="">-- Semua Status Invoice --</option>
                        @foreach($invoiceStatuses as $is)
                            <option value="{{ $is }}" {{ request('invoice_status') === $is ? 'selected' : '' }}>{{ $is }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label small fw-semibold text-secondary mb-1">Status Royalti</label>
                    <select name="royalty_status" class="form-select" style="height:40px;">
                        <option value="">-- Semua Status Royalti --</option>
                        @foreach($royaltyStatuses as $rs)
                            <option value="{{ $rs }}" {{ request('royalty_status') === $rs ? 'selected' : '' }}>{{ $rs }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-end gap-2 mt-3 pt-2 border-top">
                <a href="{{ route('reports.index') }}" class="btn btn-outline-custom border">
                    <i class="bi bi-x-circle me-1"></i> Reset Filter
                </a>
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-funnel me-1"></i> Generate Report
                </button>
            </div>
        </form>
    </div>

    {{-- ── SECTION 3: REVENUE REPORT & CHART ── --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-5">
            <div class="card-custom h-100 p-3">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-graph-up-arrow me-2" style="color:#1E4D3D;"></i> Section 3: Revenue Report Metrics
                </h6>
                <div class="p-3 bg-light rounded-3 border mb-3">
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                        <span class="small text-secondary">Total Gross Revenue</span>
                        <span class="fw-bold text-dark small">{{ format_rupiah($revenueReport['gross']) }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                        <span class="small text-secondary">Total Platform Fee</span>
                        <span class="fw-semibold text-danger small">- {{ format_rupiah($revenueReport['fee']) }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                        <span class="small text-dark font-weight-bold">Total Net Revenue</span>
                        <span class="fw-bold text-dark small">{{ format_rupiah($revenueReport['net']) }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                        <span class="small text-success fw-bold">Total Royalty Share</span>
                        <span class="fw-bold text-success small">{{ format_rupiah($revenueReport['royalty']) }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-2">
                        <span class="small text-secondary">Average Royalty / Record</span>
                        <span class="fw-semibold text-dark small">{{ format_rupiah($revenueReport['avg']) }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-7">
            <div class="card-custom h-100 p-3">
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="bi bi-graph-up-arrow me-2" style="color:#1E4D3D;"></i> Monthly Revenue Trend (12 Bulan)
                    </h6>
                    <x-status-badge status="active" label="Monthly Trend" />
                </div>
                <div style="position:relative; height:240px;">
                    <canvas id="revenueTrendChartCanvas"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- ── SECTION 4 & 5: COMPOSER & SONG ASSET PERFORMANCE ── --}}
    <div class="row g-4 mb-4">
        {{-- Section 4: Composer Performance --}}
        <div class="col-12 col-lg-6">
            <x-table-card title="Section 4: Top 10 Composer Performance" subtitle="Peringkat composer royalti tertinggi">
                <div class="table-responsive">
                    <table class="table table-custom align-middle">
                        <thead>
                            <tr>
                                <th>Composer</th>
                                <th class="text-center">Assets</th>
                                <th class="text-center">Contracts</th>
                                <th class="text-end">Gross</th>
                                <th class="text-end">Royalty Share</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topComposers as $tc)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark small">{{ $tc->full_name }}</div>
                                    </td>
                                    <td class="text-center"><span class="badge bg-light text-dark border">{{ $tc->song_assets_count }}</span></td>
                                    <td class="text-center"><span class="badge bg-light text-dark border">{{ $tc->contracts_count }}</span></td>
                                    <td class="text-end small">{{ format_rupiah($tc->total_gross ?? 0) }}</td>
                                    <td class="text-end fw-bold text-success" style="white-space:nowrap;">
                                        {{ format_rupiah($tc->total_royalty ?? 0) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-table-card>
        </div>

        {{-- Section 5: Song Asset Performance --}}
        <div class="col-12 col-lg-6">
            <x-table-card title="Section 5: Top 10 Song Asset Performance" subtitle="Peringkat lagu royalti tertinggi">
                <div class="table-responsive">
                    <table class="table table-custom align-middle">
                        <thead>
                            <tr>
                                <th>Asset Lagu</th>
                                <th>Composer</th>
                                <th class="text-end">Gross Revenue</th>
                                <th class="text-end">Royalty Share</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topAssets as $ta)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark small">{{ $ta->title }}</div>
                                        <small class="text-muted" style="font-size:0.72rem;">{{ $ta->asset_code }}</small>
                                    </td>
                                    <td class="small">{{ $ta->composer?->full_name ?? '-' }}</td>
                                    <td class="text-end small">{{ format_rupiah($ta->total_gross ?? 0) }}</td>
                                    <td class="text-end fw-bold text-success" style="white-space:nowrap;">
                                        {{ format_rupiah($ta->total_royalty ?? 0) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-table-card>
        </div>
    </div>

    {{-- ── SECTION 6 & 7: CONTRACT & INVOICE REPORTS ── --}}
    <div class="row g-4 mb-4">
        {{-- Section 6: Contract Report --}}
        <div class="col-12 col-lg-6">
            <div class="card-custom h-100 p-3">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-file-earmark-text me-2" style="color:#1E4D3D;"></i> Section 6: Contract Report Breakdown
                </h6>
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <div class="p-2 bg-success-subtle text-success rounded text-center border border-success">
                            <small class="d-block fw-bold" style="font-size:0.75rem;">Active</small>
                            <span class="fs-5 fw-bold">{{ $contractStats['active'] }}</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 bg-danger-subtle text-danger rounded text-center border border-danger">
                            <small class="d-block fw-bold" style="font-size:0.75rem;">Expired</small>
                            <span class="fs-5 fw-bold">{{ $contractStats['expired'] }}</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 bg-secondary-subtle text-secondary rounded text-center border">
                            <small class="d-block fw-bold" style="font-size:0.75rem;">Draft</small>
                            <span class="fs-5 fw-bold">{{ $contractStats['draft'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No. Kontrak</th>
                                <th>Composer</th>
                                <th>Type</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($latestContractsList as $lc)
                                <tr>
                                    <td class="fw-semibold text-dark small">{{ $lc->contract_number }}</td>
                                    <td class="small">{{ $lc->composer?->full_name ?? '-' }}</td>
                                    <td class="small">{{ $lc->contract_type }}</td>
                                    <td><x-status-badge :status="$lc->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Section 7: Invoice Report --}}
        <div class="col-12 col-lg-6">
            <div class="card-custom h-100 p-3">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                    <i class="bi bi-receipt me-2" style="color:#1E4D3D;"></i> Section 7: Invoice Report Summary
                </h6>
                <div class="row g-2 mb-3">
                    <div class="col-3">
                        <div class="p-2 bg-success-subtle text-success rounded text-center border border-success">
                            <small class="d-block fw-bold" style="font-size:0.7rem;">Paid</small>
                            <span class="fs-5 fw-bold">{{ $invoiceStats['paid'] }}</span>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-warning-subtle text-warning rounded text-center border border-warning">
                            <small class="d-block fw-bold" style="font-size:0.7rem;">Pending</small>
                            <span class="fs-5 fw-bold">{{ $invoiceStats['pending'] }}</span>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-danger-subtle text-danger rounded text-center border border-danger">
                            <small class="d-block fw-bold" style="font-size:0.7rem;">Overdue</small>
                            <span class="fs-5 fw-bold">{{ $invoiceStats['overdue'] }}</span>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-secondary-subtle text-secondary rounded text-center border">
                            <small class="d-block fw-bold" style="font-size:0.7rem;">Cancelled</small>
                            <span class="fs-5 fw-bold">{{ $invoiceStats['cancelled'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="p-3 bg-light rounded border">
                    <div class="d-flex align-items-center justify-content-between py-1 border-bottom">
                        <span class="small text-secondary">Total Nominal Lunas (Paid)</span>
                        <span class="fw-bold text-success small">{{ format_rupiah($invoiceStats['paid_total']) }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-1 border-bottom">
                        <span class="small text-secondary">Total Nominal Pending / Unpaid</span>
                        <span class="fw-semibold text-warning small">{{ format_rupiah($invoiceStats['unpaid_total']) }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-1">
                        <span class="small text-secondary">Total Nominal Overdue (Jatuh Tempo)</span>
                        <span class="fw-bold text-danger small">{{ format_rupiah($invoiceStats['overdue_total']) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── SECTION 8: ROYALTY REPORT ── --}}
    <div class="card-custom mb-4 p-3">
        <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
            <i class="bi bi-cash-stack me-2" style="color:#1E4D3D;"></i> Section 8: Royalty Report Breakdown
        </h6>
        <div class="row g-3 align-items-center">
            <div class="col-12 col-md-6 col-lg-3">
                <div class="p-3 bg-light rounded border">
                    <small class="text-muted d-block mb-1">Gross Revenue Total</small>
                    <h6 class="fw-bold text-dark mb-0">{{ format_rupiah($royaltyStats['gross_total']) }}</h6>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="p-3 bg-light rounded border">
                    <small class="text-muted d-block mb-1">Platform Fee Total</small>
                    <h6 class="fw-bold text-danger mb-0">- {{ format_rupiah($royaltyStats['fee_total']) }}</h6>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="p-3 bg-light rounded border">
                    <small class="text-muted d-block mb-1">Net Revenue Total</small>
                    <h6 class="fw-bold text-dark mb-0">{{ format_rupiah($royaltyStats['net_total']) }}</h6>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="p-3 rounded border text-white" style="background:#1E4D3D;">
                    <small class="text-white-50 d-block mb-1">Royalty Share Total</small>
                    <h6 class="fw-bold text-white mb-0">{{ format_rupiah($royaltyStats['amount_total']) }}</h6>
                </div>
            </div>
        </div>
    </div>

    {{-- ── SECTION 9: BUSINESS INSIGHT CARDS ── --}}
    <div class="mb-4">
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-lightbulb-fill me-2" style="color:#7ED957;"></i> Section 9: Business Insight Cards</h6>
        <div class="row g-3">
            <div class="col-12 col-sm-6 col-md-4 col-lg">
                <div class="card-custom h-100 p-3">
                    <small class="text-muted d-block mb-1"><i class="bi bi-trophy me-1" style="color:#1E4D3D;"></i> Highest Revenue Composer</small>
                    <div class="fw-bold text-dark small truncate">{{ $insights['top_composer']['name'] }}</div>
                    <div class="fw-bold mt-1" style="color:#1E4D3D;">{{ $insights['top_composer']['value'] }}</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg">
                <div class="card-custom h-100 p-3">
                    <small class="text-muted d-block mb-1"><i class="bi bi-music-note-beamed me-1" style="color:#1E4D3D;"></i> Highest Revenue Asset</small>
                    <div class="fw-bold text-dark small truncate">{{ $insights['top_asset']['name'] }}</div>
                    <div class="fw-bold mt-1" style="color:#1E4D3D;">{{ $insights['top_asset']['value'] }}</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg">
                <div class="card-custom h-100 p-3">
                    <small class="text-muted d-block mb-1"><i class="bi bi-phone me-1" style="color:#1E4D3D;"></i> Best Performing Platform</small>
                    <div class="fw-bold text-dark small truncate">{{ $insights['best_platform']['name'] }}</div>
                    <div class="fw-bold mt-1" style="color:#1E4D3D;">{{ $insights['best_platform']['value'] }}</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg">
                <div class="card-custom h-100 p-3">
                    <small class="text-muted d-block mb-1"><i class="bi bi-calendar-event me-1" style="color:#1E4D3D;"></i> Highest Royalty Month</small>
                    <div class="fw-bold text-dark small truncate">{{ $insights['highest_month']['name'] }}</div>
                    <div class="fw-bold mt-1" style="color:#1E4D3D;">{{ $insights['highest_month']['value'] }}</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg">
                <div class="card-custom h-100 p-3">
                    <small class="text-muted d-block mb-1"><i class="bi bi-file-earmark-check me-1" style="color:#1E4D3D;"></i> Most Active Contract</small>
                    <div class="fw-bold text-dark small truncate">{{ $insights['top_contract_type']['name'] }}</div>
                    <div class="fw-bold text-dark mt-1">{{ $insights['top_contract_type']['value'] }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── SECTION 10: EXPORT CENTER ── --}}
    <div class="card-custom mb-4 p-3 no-print">
        <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
            <i class="bi bi-file-earmark-arrow-down-fill me-2" style="color:#1E4D3D;"></i> Section 10: Export Center (Cetak PDF Laporan Lintas Modul)
        </h6>
        <div class="row g-2">
            <div class="col-12 col-sm-6 col-md-3">
                <a href="{{ route('reports.export-pdf', ['type' => 'executive']) }}" target="_blank" class="btn btn-outline-custom border w-100 text-start p-2">
                    <i class="bi bi-grid-1x2 text-success me-2"></i> Executive Summary PDF
                </a>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <a href="{{ route('reports.export-pdf', ['type' => 'composer']) }}" target="_blank" class="btn btn-outline-custom border w-100 text-start p-2">
                    <i class="bi bi-people text-primary me-2"></i> Composer Performance PDF
                </a>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <a href="{{ route('reports.export-pdf', ['type' => 'asset']) }}" target="_blank" class="btn btn-outline-custom border w-100 text-start p-2">
                    <i class="bi bi-music-note-list text-info me-2"></i> Asset Performance PDF
                </a>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <a href="{{ route('reports.export-pdf', ['type' => 'contract']) }}" target="_blank" class="btn btn-outline-custom border w-100 text-start p-2">
                    <i class="bi bi-file-earmark-text text-warning me-2"></i> Contract Report PDF
                </a>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <a href="{{ route('reports.export-pdf', ['type' => 'invoice']) }}" target="_blank" class="btn btn-outline-custom border w-100 text-start p-2">
                    <i class="bi bi-receipt text-secondary me-2"></i> Invoice Report PDF
                </a>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <a href="{{ route('reports.export-pdf', ['type' => 'royalty']) }}" target="_blank" class="btn btn-outline-custom border w-100 text-start p-2">
                    <i class="bi bi-cash-stack text-success me-2"></i> Royalty Report PDF
                </a>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <a href="{{ route('reports.export-pdf', ['type' => 'annual']) }}" target="_blank" class="btn btn-outline-custom border w-100 text-start p-2">
                    <i class="bi bi-calendar-check text-danger me-2"></i> Annual Executive PDF
                </a>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <a href="{{ route('reports.export-pdf', ['type' => 'custom']) }}" target="_blank" class="btn btn-outline-custom border w-100 text-start p-2">
                    <i class="bi bi-funnel text-dark me-2"></i> Custom Filtered PDF
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Render Monthly Revenue Trend Line Chart
    const trendCtx = document.getElementById('revenueTrendChartCanvas').getContext('2d');
    const trendLabels = @json($revenueTrendChart['labels']);
    const trendValues = @json($revenueTrendChart['values']);

    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Gross Revenue (Rp)',
                data: trendValues,
                borderColor: '#1E4D3D',
                backgroundColor: 'rgba(30, 77, 61, 0.08)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#7ED957',
                pointBorderColor: '#1E4D3D',
                pointRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#F1F5F9' },
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + (value / 1000000).toFixed(0) + ' Jt';
                        }
                    }
                },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>
@endpush
