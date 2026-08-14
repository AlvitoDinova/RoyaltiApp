@extends('layouts.app')

@section('title', 'Executive BI Dashboard')

@section('content')
<div class="container-fluid p-0">
    {{-- Breadcrumb --}}
    <x-breadcrumb :items="['Dashboard' => url('/')]" />

    {{-- Executive Header / Hero Banner --}}
    <div class="welcome-hero-card mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <x-status-badge status="active" label="Executive BI Dashboard" />
                </div>
                <h4 class="fw-bold mb-1 text-dark">Executive Business Intelligence Dashboard</h4>
                <p class="mb-0 text-secondary small">Ringkasan eksekutif &amp; monitoring terintegrasi seluruh data Royalti App.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge badge-custom badge-custom-active fs-6 px-3 py-2">
                    <i class="bi bi-clock-history me-1"></i> Live Data MySQL
                </span>
            </div>
        </div>
    </div>

    {{-- ── 8 Summary Cards Grid ── --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-md-3 col-xl-3">
            <x-summary-card
                title="Total Composer"
                :value="number_format($summary['total_composers'])"
                icon="bi-people-fill"
                subtitle="Pencipta terdaftar"
            />
        </div>
        <div class="col-12 col-sm-6 col-md-3 col-xl-3">
            <x-summary-card
                title="Total Song Assets"
                :value="number_format($summary['total_assets'])"
                icon="bi-music-note-list"
                subtitle="Katalog lagu aktif"
            />
        </div>
        <div class="col-12 col-sm-6 col-md-3 col-xl-3">
            <x-summary-card
                title="Active Contracts"
                :value="number_format($summary['active_contracts'])"
                icon="bi-file-earmark-check-fill"
                subtitle="Kontrak aktif"
            />
        </div>
        <div class="col-12 col-sm-6 col-md-3 col-xl-3">
            <x-summary-card
                title="Total Invoices"
                :value="number_format($summary['total_invoices'])"
                icon="bi-receipt-cutoff"
                subtitle="Faktur diterbitkan"
            />
        </div>
        <div class="col-12 col-sm-6 col-md-3 col-xl-3">
            <x-summary-card
                title="Total Royalti"
                :value="number_format($summary['total_royalties'])"
                icon="bi-database-fill-check"
                subtitle="Data pencatatan"
            />
        </div>
        <div class="col-12 col-sm-6 col-md-3 col-xl-3">
            <x-summary-card
                title="Total Revenue"
                :value="format_rupiah($summary['total_revenue'])"
                icon="bi-cash-coin"
                :accent="true"
                subtitle="Gross revenue royalti"
            />
        </div>
        <div class="col-12 col-sm-6 col-md-3 col-xl-3">
            <x-summary-card
                title="Total Royalty Paid"
                :value="format_rupiah($summary['royalty_paid'])"
                icon="bi-check-circle-fill"
                subtitle="Telah dibayar"
            />
        </div>
        <div class="col-12 col-sm-6 col-md-3 col-xl-3">
            <x-summary-card
                title="Pending Royalty"
                :value="format_rupiah($summary['royalty_pending'])"
                icon="bi-hourglass-split"
                subtitle="Menunggu proses"
            />
        </div>
    </div>

    {{-- ── Quick Actions Panel ── --}}
    <div class="card-custom mb-4 p-3">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div>
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-lightning-charge-fill me-2" style="color: #7ED957;"></i> Quick Actions (Pintasan Aksi Cepat)
                </h6>
                <small class="text-muted">Akses langsung tambah data &amp; cetak laporan</small>
            </div>
            <div class="dropdown">
                <button class="btn btn-sm btn-secondary-custom border text-dark bg-white dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-file-earmark-pdf text-danger me-1"></i> Export Reports
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    <li><a class="dropdown-item small py-2" href="{{ route('royalties.export-pdf') }}" target="_blank"><i class="bi bi-cash-stack me-2 text-success"></i> Laporan Royalti (PDF)</a></li>
                    <li><a class="dropdown-item small py-2" href="{{ route('invoices.export-pdf') }}" target="_blank"><i class="bi bi-receipt me-2 text-primary"></i> Laporan Invoice (PDF)</a></li>
                    <li><a class="dropdown-item small py-2" href="{{ route('contracts.export-pdf') }}" target="_blank"><i class="bi bi-file-earmark-text me-2 text-warning"></i> Laporan Kontrak (PDF)</a></li>
                </ul>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <x-action-button variant="primary" icon="bi-person-plus-fill" :href="route('composers.create')">
                + New Composer
            </x-action-button>
            <x-action-button variant="secondary" icon="bi-music-note-beamed" :href="route('assets.create')">
                + New Asset
            </x-action-button>
            <x-action-button variant="secondary" icon="bi-file-earmark-plus" :href="route('contracts.create')">
                + New Contract
            </x-action-button>
            <x-action-button variant="secondary" icon="bi-receipt" :href="route('invoices.create')">
                + New Invoice
            </x-action-button>
            <x-action-button variant="accent" icon="bi-plus-circle-fill" :href="route('royalties.create')">
                + New Royalty
            </x-action-button>
        </div>
    </div>

    {{-- ── Analytics Charts Area (4 Charts) ── --}}
    {{-- Row 1: Line Chart (Royalty Trend) & Donut Chart (Invoice Status) --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-6">
            <div class="card-custom h-100 p-3">
                <div class="chart-card-header d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-graph-up-arrow me-2" style="color: #1E4D3D;"></i> Royalty Trend (12 Bulan)
                        </h6>
                        <small class="text-muted">Pendapatan royalti per bulan</small>
                    </div>
                    <x-status-badge status="active" label="Line Chart" />
                </div>
                <div class="chart-container" style="position: relative; height: 260px;">
                    <canvas id="royaltyTrendChartCanvas"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card-custom h-100 p-3">
                <div class="chart-card-header d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-pie-chart-fill me-2" style="color: #1E4D3D;"></i> Invoice Status Distribution
                        </h6>
                        <small class="text-muted">Distribusi status invoice</small>
                    </div>
                    <x-status-badge status="active" label="Donut Chart" />
                </div>
                <div class="chart-container d-flex align-items-center justify-content-center" style="position: relative; height: 260px;">
                    <canvas id="invoiceStatusChartCanvas" style="max-height: 240px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 2: Bar Chart (Contract Type) & Horizontal Bar Chart (Top 10 Composers) --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-6">
            <div class="card-custom h-100 p-3">
                <div class="chart-card-header d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-bar-chart-line-fill me-2" style="color: #1E4D3D;"></i> Contract Type Distribution
                        </h6>
                        <small class="text-muted">Jumlah kontrak berdasarkan tipe</small>
                    </div>
                    <x-status-badge status="active" label="Bar Chart" />
                </div>
                <div class="chart-container" style="position: relative; height: 260px;">
                    <canvas id="contractTypesChartCanvas"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card-custom h-100 p-3">
                <div class="chart-card-header d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-trophy-fill me-2" style="color: #1E4D3D;"></i> Top 10 Composers by Royalty
                        </h6>
                        <small class="text-muted">Peringkat pencipta lagu royalti tertinggi</small>
                    </div>
                    <x-status-badge status="active" label="Horizontal Bar" />
                </div>
                <div class="chart-container" style="position: relative; height: 260px;">
                    <canvas id="top10ComposersChartCanvas"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Top Lists (2 Tables) ── --}}
    <div class="row g-4 mb-4">
        {{-- Table 1: Top 5 Composers --}}
        <div class="col-12 col-lg-6">
            <x-table-card title="Top 5 Composers" subtitle="Pencipta lagu dengan royalti terbesar">
                <x-slot:actionSlot>
                    <a href="{{ route('composers.index') }}" class="btn btn-sm btn-outline-custom">Lihat Semua</a>
                </x-slot:actionSlot>

                @if($top5Composers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-custom align-middle">
                            <thead>
                                <tr>
                                    <th>Composer</th>
                                    <th class="text-center">Songs</th>
                                    <th class="text-end">Royalty</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($top5Composers as $comp)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-dark small">{{ $comp->full_name }}</div>
                                            @if($comp->stage_name)
                                                <small class="text-muted"><i class="bi bi-mic me-1"></i>{{ $comp->stage_name }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border">{{ $comp->song_assets_count }}</span>
                                        </td>
                                        <td class="text-end fw-bold" style="color:#1E4D3D;">
                                            {{ format_rupiah($comp->royalties_sum_royalty_amount ?? 0) }}
                                        </td>
                                        <td class="text-center">
                                            <x-status-badge :status="$comp->status" />
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <x-empty-state title="Belum Ada Data" message="Belum ada composer yang terdaftar." />
                @endif
            </x-table-card>
        </div>

        {{-- Table 2: Latest Contracts --}}
        <div class="col-12 col-lg-6">
            <x-table-card title="Latest Contracts" subtitle="5 kontrak lisensi terbaru">
                <x-slot:actionSlot>
                    <a href="{{ route('contracts.index') }}" class="btn btn-sm btn-outline-custom">Lihat Semua</a>
                </x-slot:actionSlot>

                @if($latestContracts->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-custom align-middle">
                            <thead>
                                <tr>
                                    <th>No. Kontrak</th>
                                    <th>Composer</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Created Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestContracts as $ctr)
                                    <tr>
                                        <td class="fw-semibold text-dark small">{{ $ctr->contract_number }}</td>
                                        <td class="small">{{ $ctr->composer?->full_name ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark border" style="font-size:0.75rem;">
                                                {{ $ctr->contract_type }}
                                            </span>
                                        </td>
                                        <td><x-status-badge :status="$ctr->status" /></td>
                                        <td class="small text-muted">
                                            {{ format_indonesian_date($ctr->created_at, 'd M Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <x-empty-state title="Belum Ada Kontrak" message="Belum ada kontrak yang terdaftar di database." />
                @endif
            </x-table-card>
        </div>
    </div>

    {{-- ── Recent Activities Card (Feature 3) ── --}}
    <div class="card-custom mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3 p-3 border-bottom">
            <div>
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-clock-history me-2" style="color: #1E4D3D;"></i> Recent Activities (Aktivitas Terbaru)
                </h6>
                <small class="text-muted">10 catatan aktivitas pengguna terakhir dalam sistem</small>
            </div>
            <a href="{{ route('activity-logs.index') }}" class="btn btn-sm btn-outline-custom">
                Lihat Semua Log
            </a>
        </div>
        @if(isset($recentActivities) && $recentActivities->count() > 0)
            <div class="table-responsive px-3 pb-3">
                <table class="table table-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="white-space:nowrap; width:150px;">Time</th>
                            <th style="white-space:nowrap;">Module</th>
                            <th style="white-space:nowrap;">Action</th>
                            <th>Description</th>
                            <th style="white-space:nowrap;">User / IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentActivities as $act)
                            <tr>
                                <td style="white-space:nowrap;">
                                    <div class="small fw-semibold text-dark">{{ format_indonesian_date($act->created_at, 'd M Y H:i') }}</div>
                                    <small class="text-muted" style="font-size:0.72rem;">{{ $act->created_at->diffForHumans() }}</small>
                                </td>
                                <td style="white-space:nowrap;">
                                    <span class="badge bg-light text-dark border px-2 py-1" style="font-size:0.75rem;">
                                        <i class="bi bi-folder2-open me-1 text-success"></i>{{ $act->module }}
                                    </span>
                                </td>
                                <td style="white-space:nowrap;">
                                    @php
                                        $actBadge = match(strtolower($act->action)) {
                                            'create'       => 'bg-success text-white',
                                            'update'       => 'bg-primary text-white',
                                            'delete'       => 'bg-danger text-white',
                                            'restore'      => 'bg-warning text-dark',
                                            'export pdf',
                                            'download pdf' => 'bg-info text-white',
                                            default        => 'bg-secondary text-white',
                                        };
                                    @endphp
                                    <span class="badge rounded-pill {{ $actBadge }} px-2 py-1" style="font-size:0.75rem;">
                                        {{ $act->action }}
                                    </span>
                                </td>
                                <td class="small text-dark fw-medium">
                                    {{ $act->description }}
                                </td>
                                <td style="white-space:nowrap;" class="small font-monospace">
                                    <i class="bi bi-person-check me-1 text-muted"></i>{{ $act->user?->name ?? 'Admin' }}
                                    @if($act->ip_address)
                                        <small class="text-muted d-block" style="font-size:0.7rem;">IP: {{ $act->ip_address }}</small>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-4 text-center text-muted small">
                <i class="bi bi-clock-history d-block fs-3 mb-2"></i>
                Belum ada aktivitas terrekam dalam sistem. Aktivitas akan otomatis muncul saat pengguna melakukan aksi.
            </div>
        @endif
    </div>

    {{-- ── System Summary Telemetry Panel ── --}}
    <div class="card-custom mb-4 p-3 bg-light">
        <div class="row align-items-center gy-2">
            <div class="col-12 col-sm-6 col-md-3">
                <small class="text-muted d-block"><i class="bi bi-database me-1"></i> Database Records</small>
                <span class="fw-bold text-dark fs-6">{{ number_format($systemSummary['db_records']) }}</span>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <small class="text-muted d-block"><i class="bi bi-arrow-repeat me-1"></i> Last Updated</small>
                <span class="fw-semibold text-dark small">{{ $systemSummary['last_updated'] }}</span>
            </div>
            <div class="col-12 col-sm-4 col-md-2">
                <small class="text-muted d-block"><i class="bi bi-code-square me-1"></i> Laravel</small>
                <span class="badge bg-white text-dark border fw-semibold">v{{ $systemSummary['laravel_ver'] }}</span>
            </div>
            <div class="col-12 col-sm-4 col-md-2">
                <small class="text-muted d-block"><i class="bi bi-filetype-php me-1"></i> PHP</small>
                <span class="badge bg-white text-dark border fw-semibold">v{{ $systemSummary['php_ver'] }}</span>
            </div>
            <div class="col-12 col-sm-4 col-md-2">
                <small class="text-muted d-block"><i class="bi bi-app-indicator me-1"></i> Application</small>
                <span class="badge rounded-pill bg-success text-white px-3 py-1">{{ $systemSummary['app_ver'] }}</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {

    // ── Lightweight Animated Counter Effect ──
    document.querySelectorAll('.stat-value').forEach(function(el) {
        const text = el.innerText.trim();
        if (text.startsWith('Rp ')) {
            const numeric = parseInt(text.replace(/[^0-9]/g, ''), 10) || 0;
            if (numeric > 0) {
                const duration = 600;
                const startTime = performance.now();
                function updateRupiah(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    const current = Math.floor(progress * numeric);
                    el.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(current);
                    if (progress < 1) {
                        requestAnimationFrame(updateRupiah);
                    } else {
                        el.innerText = text;
                    }
                }
                requestAnimationFrame(updateRupiah);
            }
        } else {
            const numeric = parseInt(text.replace(/[^0-9]/g, ''), 10) || 0;
            if (numeric > 0) {
                const duration = 600;
                const startTime = performance.now();
                function updateNumber(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    const current = Math.floor(progress * numeric);
                    el.innerText = new Intl.NumberFormat('id-ID').format(current);
                    if (progress < 1) {
                        requestAnimationFrame(updateNumber);
                    } else {
                        el.innerText = text;
                    }
                }
                requestAnimationFrame(updateNumber);
            }
        }
    });

    // ── Chart 1: Royalty Trend (Line Chart - 12 Months) ──
    const trendCtx = document.getElementById('royaltyTrendChartCanvas').getContext('2d');
    const trendLabels = @json($royaltyTrendChart['labels']);
    const trendValues = @json($royaltyTrendChart['values']);

    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Pendapatan Royalti (Rp)',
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

    // ── Chart 2: Invoice Status Distribution (Donut Chart) ──
    const invoiceCtx = document.getElementById('invoiceStatusChartCanvas').getContext('2d');
    const invoiceLabels = @json($invoiceStatusChart['labels']);
    const invoiceValues = @json($invoiceStatusChart['values']);

    new Chart(invoiceCtx, {
        type: 'doughnut',
        data: {
            labels: invoiceLabels,
            datasets: [{
                data: invoiceValues,
                backgroundColor: ['#7ED957', '#F59E0B', '#EF4444', '#94A3B8'],
                borderWidth: 2,
                borderColor: '#FFFFFF',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12, padding: 12, font: { family: 'Poppins', size: 11 } }
                }
            },
            cutout: '68%'
        }
    });

    // ── Chart 3: Contract Type Distribution (Bar Chart) ──
    const typeCtx = document.getElementById('contractTypesChartCanvas').getContext('2d');
    const typeLabels = @json($contractTypesChart['labels']);
    const typeValues = @json($contractTypesChart['values']);

    new Chart(typeCtx, {
        type: 'bar',
        data: {
            labels: typeLabels,
            datasets: [{
                label: 'Jumlah Kontrak',
                data: typeValues,
                backgroundColor: 'rgba(30, 77, 61, 0.85)',
                borderColor: '#1E4D3D',
                borderWidth: 1,
                borderRadius: 6,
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
                            return context.parsed.y + ' Kontrak';
                        }
                    }
                }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: '#F1F5F9' }, ticks: { stepSize: 5 } },
                x: { grid: { display: false } }
            }
        }
    });

    // ── Chart 4: Top 10 Composers by Royalty (Horizontal Bar Chart) ──
    const topCtx = document.getElementById('top10ComposersChartCanvas').getContext('2d');
    const topLabels = @json($top10ComposersChart['labels']);
    const topValues = @json($top10ComposersChart['values']);

    new Chart(topCtx, {
        type: 'bar',
        data: {
            labels: topLabels,
            datasets: [{
                label: 'Total Royalti (Rp)',
                data: topValues,
                backgroundColor: 'rgba(126, 217, 87, 0.85)',
                borderColor: '#7ED957',
                borderWidth: 1,
                borderRadius: 6,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.x);
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    grid: { color: '#F1F5F9' },
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + (value / 1000000).toFixed(0) + ' Jt';
                        }
                    }
                },
                y: { grid: { display: false } }
            }
        }
    });
});
</script>
@endpush
