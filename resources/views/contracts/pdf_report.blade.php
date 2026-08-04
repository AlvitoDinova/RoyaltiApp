<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kontrak - Royalti App</title>
    <style>
        @page {
            margin: 10mm 10mm 12mm 10mm;
        }

        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 8pt;
            color: #1e293b;
            line-height: 1.2;
            margin: 0;
            padding: 0;
        }

        /* ── Header Table ── */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            border-bottom: 2px solid #1E4D3D;
        }

        .header-table td {
            padding-bottom: 5px;
            vertical-align: bottom;
        }

        .brand-title {
            font-size: 14pt;
            font-weight: bold;
            color: #1E4D3D;
        }

        .brand-sub {
            font-size: 7.5pt;
            color: #64748b;
            text-transform: uppercase;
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
            color: #475569;
            text-align: right;
        }

        /* ── Filter Banner ── */
        .filter-banner {
            background-color: #f1f5f9;
            border-left: 3px solid #1E4D3D;
            padding: 4px 6px;
            margin-bottom: 8px;
            font-size: 7.5pt;
            color: #334155;
        }

        /* ── Summary Grid ── */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .summary-table td {
            width: 25%;
            padding: 2px;
        }

        .summary-box {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            padding: 4px;
            text-align: center;
        }

        .summary-val {
            font-size: 11pt;
            font-weight: bold;
            color: #1E4D3D;
        }

        .summary-lbl {
            font-size: 6.5pt;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
        }

        /* ── Main Contracts Table (SINGLE CONTINUOUS TABLE) ── */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            display: table-header-group;
        }

        .data-table th {
            background-color: #1E4D3D;
            color: #ffffff;
            font-size: 7.5pt;
            font-weight: bold;
            text-transform: uppercase;
            padding: 5px 4px;
            text-align: left;
            border: 1px solid #1E4D3D;
        }

        .data-table td {
            padding: 4px 4px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 7.5pt;
            vertical-align: middle;
        }

        .data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Alignments & Utilities */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .text-sub { color: #64748b; font-size: 6.5pt; }

        /* ── Text Badges (NO inline-block, NO flex, NO fixed height) ── */
        .badge {
            font-weight: bold;
            font-size: 7pt;
        }
        .badge-active { color: #166534; }
        .badge-draft { color: #475569; }
        .badge-expired { color: #92400e; }
        .badge-terminated { color: #991b1b; }
        .badge-type { color: #075985; }

        /* ── Footer ── */
        .page-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 15px;
            border-top: 1px solid #cbd5e1;
            padding-top: 2px;
            font-size: 7pt;
            color: #64748b;
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <table class="header-table">
        <tr>
            <td style="width: 50%;">
                <div class="brand-title">ROYALTI APP</div>
                <div class="brand-sub">Sistem Manajemen Royalti Musik</div>
            </td>
            <td style="width: 50%;">
                <div class="report-title">LAPORAN DATA KONTRAK</div>
                <div class="report-meta">
                    Dicetak: {{ $generatedAt }} | Oleh: {{ $adminName }}
                </div>
            </td>
        </tr>
    </table>

    <!-- Applied Filters Banner -->
    @if(!empty($appliedFiltersText))
        <div class="filter-banner">
            Filter Aktif: <strong>{{ $appliedFiltersText }}</strong>
        </div>
    @endif

    <!-- Summary Statistics Grid -->
    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-box">
                    <div class="summary-val">{{ number_format($stats['total']) }}</div>
                    <div class="summary-lbl">Total Kontrak</div>
                </div>
            </td>
            <td>
                <div class="summary-box" style="background:#f0fdf4; border-color:#86efac;">
                    <div class="summary-val">{{ number_format($stats['active']) }}</div>
                    <div class="summary-lbl">Active</div>
                </div>
            </td>
            <td>
                <div class="summary-box">
                    <div class="summary-val" style="color:#92400e;">{{ number_format($stats['expired']) }}</div>
                    <div class="summary-lbl">Expired</div>
                </div>
            </td>
            <td>
                <div class="summary-box">
                    <div class="summary-val" style="color:#475569;">{{ number_format($stats['draft']) }}</div>
                    <div class="summary-lbl">Draft</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Single Continuous Contracts Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;" class="text-center">No</th>
                <th style="width: 15%;">No. Kontrak</th>
                <th style="width: 20%;">Composer</th>
                <th style="width: 22%;">Judul Lagu</th>
                <th style="width: 12%;">Tipe</th>
                <th style="width: 8%;" class="text-right">Royalti</th>
                <th style="width: 10%;">Tgl Mulai</th>
                <th style="width: 10%;">Tgl Berakhir</th>
                <th style="width: 9%;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contracts as $index => $c)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="fw-bold">{{ $c->contract_number }}</td>
                    <td>
                        {{ $c->composer?->full_name ?? '-' }}
                        @if($c->composer?->stage_name)
                            <br><span class="text-sub">({{ $c->composer->stage_name }})</span>
                        @endif
                    </td>
                    <td>
                        {{ $c->songAsset?->title ?? '-' }}
                        @if($c->songAsset?->asset_code)
                            <br><span class="text-sub">{{ $c->songAsset->asset_code }}</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-type">{{ $c->contract_type }}</span>
                    </td>
                    <td class="text-right fw-bold">{{ number_format($c->royalty_percentage, 1) }}%</td>
                    <td>{{ format_indonesian_date($c->start_date, 'd M Y') }}</td>
                    <td>{{ format_indonesian_date($c->end_date, 'd M Y') }}</td>
                    <td class="text-center">
                        @php
                            $stClass = match(strtolower($c->status)) {
                                'active'     => 'badge-active',
                                'expired'    => 'badge-expired',
                                'terminated' => 'badge-terminated',
                                default      => 'badge-draft',
                            };
                        @endphp
                        <span class="badge {{ $stClass }}">{{ $c->status }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 15px; color: #64748b;">
                        Tidak ada data kontrak yang tersedia untuk kriteria filter ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Script for Dynamic DomPDF Page Numbers -->
    <script type="text/php">
        if (isset($pdf)) {
            $text = "Halaman {PAGE_NUM} dari {PAGE_COUNT}";
            $font = $fontMetrics->get_font("Helvetica", "normal");
            $size = 7;
            $color = array(0.39, 0.45, 0.54);
            $y = $pdf->get_height() - 15;
            $x = $pdf->get_width() - 95;
            $pdf->page_text($x, $y, $text, $font, $size, $color);

            $footerText = "Generated automatically by Royalti App • " . date('d/m/Y H:i');
            $pdf->page_text(28, $y, $footerText, $font, $size, $color);
        }
    </script>

</body>
</html>
