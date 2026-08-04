<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Invoice - Royalti App</title>
    <style>
        @page {
            margin: 12mm 10mm 15mm 10mm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 8.5pt;
            color: #1e293b;
            line-height: 1.3;
            margin: 0;
            padding: 0;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #1E4D3D;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }

        .brand-logo {
            font-size: 15pt;
            font-weight: bold;
            color: #1E4D3D;
            letter-spacing: 0.5px;
        }

        .brand-sub {
            font-size: 7.5pt;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .report-title {
            font-size: 12pt;
            font-weight: bold;
            color: #0f172a;
            text-align: right;
            text-transform: uppercase;
        }

        .report-meta {
            font-size: 7.5pt;
            color: #64748b;
            text-align: right;
            margin-top: 2px;
        }

        /* Summary Cards Grid */
        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .stats-card {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: center;
        }

        .stats-label {
            font-size: 7pt;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
        }

        .stats-val {
            font-size: 10pt;
            font-weight: bold;
            color: #0f172a;
            margin-top: 2px;
        }

        .filter-banner {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 4px 8px;
            font-size: 7.5pt;
            color: #334155;
            margin-bottom: 10px;
            border-radius: 3px;
        }

        /* Data Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table tr {
            page-break-inside: avoid;
        }

        .data-table th {
            background-color: #1E4D3D;
            color: #ffffff;
            font-size: 7.5pt;
            font-weight: bold;
            text-transform: uppercase;
            padding: 5px 6px;
            border: 1px solid #1E4D3D;
            text-align: left;
        }

        .data-table td {
            padding: 4px 6px;
            border: 1px solid #e2e8f0;
            font-size: 8pt;
            vertical-align: middle;
        }

        .data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        /* Status Badge */
        .st-badge {
            font-size: 7pt;
            font-weight: bold;
            padding: 1px 4px;
            border-radius: 2px;
            text-transform: uppercase;
        }
        .st-paid { background-color: #dcfce7; color: #166534; }
        .st-unpaid { background-color: #fef3c7; color: #92400e; }
        .st-draft { background-color: #f1f5f9; color: #475569; }
        .st-cancelled { background-color: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

    <!-- Dynamic DomPDF Page Numbering -->
    <script type="text/php">
        if (isset($pdf)) {
            $text = "Halaman {PAGE_NUM} dari {PAGE_COUNT}";
            $font = $fontMetrics->get_font("Helvetica", "normal");
            $size = 7.5;
            $color = array(0.39, 0.45, 0.54);
            $y = $pdf->get_height() - 20;
            $x = $pdf->get_width() - 105;
            $pdf->page_text($x, $y, $text, $font, $size, $color);

            $footerText = "Royalti App • Laporan Rekapitulasi Invoice Pembayaran • Generated: " . date('d/m/Y H:i');
            $pdf->page_text(30, $y, $footerText, $font, $size, $color);
        }
    </script>

    <!-- Header -->
    <table class="header-table">
        <tr>
            <td style="width: 50%;">
                <div class="brand-logo">ROYALTI APP</div>
                <div class="brand-sub">Sistem Manajemen Royalti Musik</div>
            </td>
            <td style="width: 50%;">
                <div class="report-title">LAPORAN DATA INVOICE</div>
                <div class="report-meta">Dicetak Pada: {{ $generatedAt }} | Oleh: {{ $adminName }}</div>
            </td>
        </tr>
    </table>

    <!-- Active Filters Banner -->
    @if(!empty($appliedFiltersText))
        <div class="filter-banner">
            <strong>Filter Aktif:</strong> {{ $appliedFiltersText }}
        </div>
    @endif

    <!-- Summary Stats Table -->
    <table class="stats-table">
        <tr>
            <td class="stats-card" style="width: 20%;">
                <div class="stats-label">Total Invoice</div>
                <div class="stats-val">{{ number_format($stats['total']) }}</div>
            </td>
            <td class="stats-card" style="width: 20%;">
                <div class="stats-label">Draft</div>
                <div class="stats-val">{{ number_format($stats['draft']) }}</div>
            </td>
            <td class="stats-card" style="width: 20%;">
                <div class="stats-label">Unpaid</div>
                <div class="stats-val" style="color:#d97706;">{{ number_format($stats['unpaid']) }}</div>
            </td>
            <td class="stats-card" style="width: 20%;">
                <div class="stats-label">Paid</div>
                <div class="stats-val" style="color:#166534;">{{ number_format($stats['paid']) }}</div>
            </td>
            <td class="stats-card" style="width: 20%;">
                <div class="stats-label">Cancelled</div>
                <div class="stats-val" style="color:#dc2626;">{{ number_format($stats['cancelled']) }}</div>
            </td>
        </tr>
    </table>

    <!-- Continuous Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 14%;">No. Invoice</th>
                <th style="width: 22%;">Composer</th>
                <th style="width: 14%;">No. Kontrak</th>
                <th style="width: 11%;">Tgl Invoice</th>
                <th style="width: 11%;">Jatuh Tempo</th>
                <th style="width: 13%; text-align: right;">Grand Total</th>
                <th style="width: 11%; text-align: center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoices as $idx => $inv)
                <tr>
                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                    <td><strong>{{ $inv->invoice_number }}</strong></td>
                    <td>
                        {{ $inv->composer?->full_name ?? '-' }}
                        @if($inv->composer?->stage_name)
                            <br><span style="font-size:7pt; color:#64748b;">({{ $inv->composer->stage_name }})</span>
                        @endif
                    </td>
                    <td>{{ $inv->contract?->contract_number ?? '-' }}</td>
                    <td>{{ format_indonesian_date($inv->issue_date, 'd/m/Y') }}</td>
                    <td>{{ format_indonesian_date($inv->due_date, 'd/m/Y') }}</td>
                    <td style="text-align: right; font-weight: bold;">{{ format_rupiah($inv->grand_total) }}</td>
                    <td style="text-align: center;">
                        @php
                            $stCls = match($inv->status) {
                                'Paid'      => 'st-paid',
                                'Unpaid'    => 'st-unpaid',
                                'Cancelled' => 'st-cancelled',
                                default     => 'st-draft',
                            };
                        @endphp
                        <span class="st-badge {{ $stCls }}">{{ $inv->status }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 12px; color: #64748b;">
                        Tidak ada data invoice yang tersedia.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
