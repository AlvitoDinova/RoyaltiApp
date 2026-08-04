<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }} - Royalti App</title>
    <style>
        @page {
            margin: 15mm 15mm 18mm 15mm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 9.5pt;
            color: #1e293b;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }

        /* ── Header ── */
        .doc-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border-bottom: 2.5px solid #1E4D3D;
            padding-bottom: 8px;
        }

        .brand-logo {
            font-size: 16pt;
            font-weight: bold;
            color: #1E4D3D;
            letter-spacing: 0.5px;
        }

        .brand-sub {
            font-size: 8pt;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .doc-title {
            font-size: 14pt;
            font-weight: bold;
            color: #0f172a;
            text-align: right;
            text-transform: uppercase;
        }

        .doc-no {
            font-size: 10pt;
            font-weight: bold;
            color: #1E4D3D;
            text-align: right;
            margin-top: 2px;
        }

        /* ── Section Cards / Grids ── */
        .section-header {
            font-size: 9.5pt;
            font-weight: bold;
            color: #1E4D3D;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1.5px solid #1E4D3D;
            padding-bottom: 3px;
            margin-top: 14px;
            margin-bottom: 8px;
        }

        .info-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .info-grid td {
            padding: 4px 6px;
            vertical-align: top;
            font-size: 9pt;
        }

        .info-label {
            width: 32%;
            color: #64748b;
            font-weight: bold;
        }

        .info-colon {
            width: 3%;
            color: #64748b;
        }

        .info-value {
            width: 65%;
            color: #0f172a;
            font-weight: normal;
        }

        .bordered-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            margin-bottom: 10px;
        }

        .bordered-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 8.5pt;
            font-weight: bold;
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }

        .bordered-table td {
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
            font-size: 9pt;
        }

        /* Status Badge */
        .badge-status {
            display: inline-block;
            padding: 2px 6px;
            font-size: 8pt;
            font-weight: bold;
            border-radius: 3px;
            text-transform: uppercase;
        }
        .status-paid { background-color: #dcfce7; color: #166534; }
        .status-unpaid { background-color: #fef3c7; color: #92400e; }
        .status-draft { background-color: #f1f5f9; color: #475569; }
        .status-cancelled { background-color: #fee2e2; color: #991b1b; }

        /* Notes Box */
        .notes-box {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 8px 10px;
            font-size: 8.5pt;
            color: #334155;
            line-height: 1.4;
            margin-top: 4px;
        }

        /* Signature Section */
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 35px;
            page-break-inside: avoid;
        }

        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 8.5pt;
        }

        .signature-title {
            font-weight: bold;
            color: #334155;
            margin-bottom: 50px;
        }

        .signature-line {
            display: inline-block;
            width: 170px;
            border-bottom: 1px solid #334155;
            margin-bottom: 4px;
        }

        .signature-name {
            font-weight: bold;
            color: #0f172a;
        }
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

            $footerText = "Dokumen Faktur Resmi • Generated by Royalti App • " . date('d/m/Y H:i');
            $pdf->page_text(40, $y, $footerText, $font, $size, $color);
        }
    </script>

    <!-- Header Table -->
    <table class="doc-header">
        <tr>
            <td style="width: 50%;">
                <div class="brand-logo">ROYALTI APP</div>
                <div class="brand-sub">Sistem Manajemen Royalti Musik</div>
            </td>
            <td style="width: 50%;">
                <div class="doc-title">FAKTUR / INVOICE ROYARTI</div>
                <div class="doc-no">{{ $invoice->invoice_number }}</div>
            </td>
        </tr>
    </table>

    <!-- 1. Identitas Invoice Section -->
    <div class="section-header">I. IDENTITAS INVOICE</div>
    <table class="info-grid">
        <tr>
            <td class="info-label">Nomor Invoice</td>
            <td class="info-colon">:</td>
            <td class="info-value"><strong>{{ $invoice->invoice_number }}</strong></td>
        </tr>
        <tr>
            <td class="info-label">Status Pembayaran</td>
            <td class="info-colon">:</td>
            <td class="info-value">
                @php
                    $stClass = match($invoice->status) {
                        'Paid'      => 'status-paid',
                        'Unpaid'    => 'status-unpaid',
                        'Cancelled' => 'status-cancelled',
                        default     => 'status-draft',
                    };
                @endphp
                <span class="badge-status {{ $stClass }}">{{ $invoice->status }}</span>
            </td>
        </tr>
        <tr>
            <td class="info-label">Tanggal Invoice</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ format_indonesian_date($invoice->issue_date, 'd F Y') }}</td>
        </tr>
        <tr>
            <td class="info-label">Jatuh Tempo</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ format_indonesian_date($invoice->due_date, 'd F Y') }}</td>
        </tr>
    </table>

    <!-- 2. Informasi Penerima (Composer) Section -->
    <div class="section-header">II. DITERBITKAN KEPADA (COMPOSER)</div>
    <table class="info-grid">
        <tr>
            <td class="info-label">Nama Lengkap</td>
            <td class="info-colon">:</td>
            <td class="info-value"><strong>{{ $invoice->composer?->full_name ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="info-label">Nama Panggung / Stage Name</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ $invoice->composer?->stage_name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Email</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ $invoice->composer?->email ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">No. Telepon / HP</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ $invoice->composer?->phone ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Alamat Lengkap</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ $invoice->composer?->address ?? '-' }}</td>
        </tr>
    </table>

    <!-- 3. Informai Kontrak Terkait Section -->
    <div class="section-header">III. KONTRAK TERKAIT</div>
    <table class="info-grid">
        <tr>
            <td class="info-label">Nomor Kontrak</td>
            <td class="info-colon">:</td>
            <td class="info-value">
                <strong>{{ $invoice->contract?->contract_number ?? '-' }}</strong>
            </td>
        </tr>
        <tr>
            <td class="info-label">Tipe Kontrak &amp; Royalti %</td>
            <td class="info-colon">:</td>
            <td class="info-value">
                @if($invoice->contract)
                    {{ $invoice->contract->contract_type }} ({{ number_format($invoice->contract->royalty_percentage, 2) }}%)
                @else
                    -
                @endif
            </td>
        </tr>
    </table>

    <!-- 4. Rincian Nominal Pembayaran Section -->
    <div class="section-header">IV. RINCIAN NOMINAL PEMBAYARAN</div>
    <table class="bordered-table">
        <thead>
            <tr>
                <th style="width: 50%;">Deskripsi Pembayaran</th>
                <th style="width: 50%; text-align: right;">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Nominal Subtotal (Royalti Composer)</td>
                <td style="text-align: right; font-weight: bold;">{{ format_rupiah($invoice->amount) }}</td>
            </tr>
            <tr>
                <td>PPN (Pajak Pertambahan Nilai)</td>
                <td style="text-align: right; color: #166534;">+ {{ format_rupiah($invoice->ppn) }}</td>
            </tr>
            <tr>
                <td>PPh (Pajak Penghasilan)</td>
                <td style="text-align: right; color: #991b1b;">- {{ format_rupiah($invoice->pph) }}</td>
            </tr>
            <tr style="background-color: #f1f5f9; font-weight: bold;">
                <td style="font-size: 10pt; color: #0f172a;">GRAND TOTAL PEMBAYARAN</td>
                <td style="text-align: right; font-size: 10.5pt; color: #1E4D3D;">{{ format_rupiah($invoice->grand_total) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- 5. Catatan Section -->
    <div class="section-header">V. CATATAN &amp; KETENTUAN</div>
    <div class="notes-box">
        {{ $invoice->notes ? $invoice->notes : 'Tidak ada catatan tambahan.' }}
    </div>

    <!-- 6. Approval / Signatures Section -->
    <table class="signature-table">
        <tr>
            <td>
                <div class="signature-title">Penerima (Composer)</div>
                <div class="signature-line"></div>
                <div class="signature-name">{{ $invoice->composer?->full_name ?? 'Composer' }}</div>
            </td>
            <td>
                <div class="signature-title">Penerbit (Royalti App)</div>
                <div class="signature-line"></div>
                <div class="signature-name">Finance &amp; Royalty Manager</div>
            </td>
        </tr>
    </table>

</body>
</html>
