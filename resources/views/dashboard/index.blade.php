@extends('layouts.app')

@section('title', 'Dashboard Monitoring')

@section('content')
<div class="container-fluid p-0">
    <!-- Breadcrumb Component -->
    <x-breadcrumb :items="['Dashboard' => url('/')]" />

    <!-- Header Welcome Banner Component -->
    <div class="welcome-hero-card mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <x-status-badge status="active" label="Sprint 1 Foundation Active" />
                </div>
                <h4 class="fw-bold mb-1 text-dark">Selamat Datang di Royalti App</h4>
                <p class="mb-0 text-secondary small">Sistem Monitoring Royalti Pencipta Karya Lagu secara Terintegrasi.</p>
            </div>
            <div>
                <span class="badge badge-custom badge-custom-active fs-6 px-3 py-2">
                    <i class="bi bi-database-check me-1"></i> Data Terhubung MySQL
                </span>
            </div>
        </div>
    </div>

    <!-- 5 Summary Cards Section (Real Data from MySQL) -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card 
                title="Total Composer" 
                :value="number_format($summary['total_composers'])" 
                icon="bi-people-fill" 
                subtitle="Terdaftar di sistem"
            />
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card 
                title="Total Asset Lagu" 
                :value="number_format($summary['total_assets'])" 
                icon="bi-music-note-list" 
                subtitle="Katalog lagu aktif"
            />
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card 
                title="Total Kontrak" 
                :value="number_format($summary['total_contracts'])" 
                icon="bi-file-earmark-text-fill" 
                subtitle="Kontrak lisensi"
            />
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card 
                title="Total Invoice" 
                :value="number_format($summary['total_invoices'])" 
                icon="bi-receipt-cutoff" 
                subtitle="Tagihan diterbitkan"
            />
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <x-summary-card 
                title="Total Royalti" 
                :value="format_rupiah($summary['total_royalties'])" 
                icon="bi-cash-stack" 
                :accent="true"
                subtitle="Total pendapatan bersih"
            />
        </div>
    </div>

    <!-- Quick Actions Card Component -->
    <div class="card-custom mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-lightning-charge-fill me-2" style="color: #7ED957;"></i> Quick Actions (Aksi Cepat)
            </h6>
            <span class="text-muted small">Pintasan modul utama</span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <x-action-button variant="primary" icon="bi-person-plus-fill" :href="url('/composers')">
                Tambah Composer
            </x-action-button>
            <x-action-button variant="secondary" icon="bi-music-note-beamed" :href="url('/assets')">
                Tambah Asset
            </x-action-button>
            <x-action-button variant="secondary" icon="bi-file-earmark-plus" :href="url('/contracts')">
                Tambah Kontrak
            </x-action-button>
            <x-action-button variant="secondary" icon="bi-receipt" :href="url('/invoices')">
                Tambah Invoice
            </x-action-button>
            <x-action-button variant="accent" icon="bi-plus-circle-fill" :href="url('/royalties')">
                Tambah Royalti
            </x-action-button>
        </div>
    </div>

    <!-- Analytics Charts Area (Chart.js) -->
    <div class="row g-4 mb-4">
        <!-- 1. Royalty Monthly Trend Chart -->
        <div class="col-12 col-lg-7">
            <div class="card-custom h-100">
                <div class="chart-card-header">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-graph-up-arrow me-2" style="color: #1E4D3D;"></i> Tren Pendapatan Royalti
                        </h6>
                        <small class="text-muted">Ringkasan bulanan (Rupiah)</small>
                    </div>
                    <x-status-badge status="processed" label="Chart.js Active" />
                </div>
                <div class="chart-container">
                    <canvas id="royaltyChartCanvas"></canvas>
                </div>
            </div>
        </div>

        <!-- 2. Invoice Distribution Chart -->
        <div class="col-12 col-lg-5">
            <div class="card-custom h-100">
                <div class="chart-card-header">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-pie-chart-fill me-2" style="color: #1E4D3D;"></i> Distribusi Status Invoice
                        </h6>
                        <small class="text-muted">Persentase status pembayaran</small>
                    </div>
                    <x-status-badge status="active" label="Live Data" />
                </div>
                <div class="chart-container d-flex align-items-center justify-content-center">
                    <canvas id="invoiceChartCanvas" style="max-height: 240px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Tables Area: Recent Invoices & Latest Royalties -->
    <div class="row g-4 mb-4">
        <!-- Recent Invoices Table Card Component -->
        <div class="col-12 col-lg-6">
            <x-table-card title="Invoice Terbaru" subtitle="5 transaksi invoice terakhir">
                <x-slot:actionSlot>
                    <a href="{{ url('/invoices') }}" class="btn btn-sm btn-outline-custom">Lihat Semua</a>
                </x-slot:actionSlot>

                @if($recentInvoices->count() > 0)
                    <table class="table table-custom align-middle">
                        <thead>
                            <tr>
                                <th>No. Invoice</th>
                                <th>Composer</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentInvoices as $inv)
                                <tr>
                                    <td class="fw-semibold text-dark">{{ $inv->invoice_number }}</td>
                                    <td>{{ $inv->composer->name ?? '-' }}</td>
                                    <td class="fw-bold text-dark">{{ format_rupiah($inv->amount) }}</td>
                                    <td><x-status-badge :status="$inv->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <x-empty-state title="Belum Ada Invoice" message="Belum ada transaksi invoice yang terdaftar di database." />
                @endif
            </x-table-card>
        </div>

        <!-- Latest Royalties Table Card Component -->
        <div class="col-12 col-lg-6">
            <x-table-card title="Royalti Terbaru" subtitle="5 pencatatan royalti masuk terakhir">
                <x-slot:actionSlot>
                    <a href="{{ url('/royalties') }}" class="btn btn-sm btn-outline-custom">Lihat Semua</a>
                </x-slot:actionSlot>

                @if($latestRoyalties->count() > 0)
                    <table class="table table-custom align-middle">
                        <thead>
                            <tr>
                                <th>Lagu</th>
                                <th>Platform</th>
                                <th>Net (Bersih)</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($latestRoyalties as $roy)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $roy->songAsset->title ?? '-' }}</div>
                                        <small class="text-muted">{{ $roy->composer->name ?? '-' }}</small>
                                    </td>
                                    <td><span class="badge bg-light text-dark border">{{ $roy->platform }}</span></td>
                                    <td class="fw-bold" style="color: #1E4D3D;">{{ format_rupiah($roy->net_amount) }}</td>
                                    <td><x-status-badge :status="$roy->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <x-empty-state title="Belum Ada Royalti" message="Belum ada data royalti yang dicatat." />
                @endif
            </x-table-card>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Render Royalty Monthly Trend Line/Bar Chart
        const royaltyCtx = document.getElementById('royaltyChartCanvas').getContext('2d');
        const royaltyLabels = @json($royaltyChart['labels']);
        const royaltyValues = @json($royaltyChart['values']);

        new Chart(royaltyCtx, {
            type: 'line',
            data: {
                labels: royaltyLabels,
                datasets: [{
                    label: 'Pendapatan Net (Rp)',
                    data: royaltyValues,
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
                                return 'Rp ' + (value / 1000000) + ' Jt';
                            }
                        }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // 2. Render Invoice Distribution Doughnut Chart
        const invoiceCtx = document.getElementById('invoiceChartCanvas').getContext('2d');
        const invoiceLabels = @json($invoiceChart['labels']);
        const invoiceValues = @json($invoiceChart['values']);

        new Chart(invoiceCtx, {
            type: 'doughnut',
            data: {
                labels: invoiceLabels,
                datasets: [{
                    data: invoiceValues,
                    backgroundColor: [
                        '#7ED957', // Paid
                        '#F59E0B', // Pending
                        '#EF4444', // Unpaid
                        '#94A3B8'  // Cancelled
                    ],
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
                        labels: { boxWidth: 12, padding: 15, font: { family: 'Poppins', size: 11 } }
                    }
                },
                cutout: '68%'
            }
        });
    });
</script>
@endpush
