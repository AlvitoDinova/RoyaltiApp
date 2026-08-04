<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontrak {{ $contract->contract_number }} - Royalti App</title>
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
            font-size: 13pt;
            font-weight: bold;
            color: #0f172a;
            text-align: right;
            text-transform: uppercase;
        }

        .doc-no {
            font-size: 9pt;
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
            padding: 5px 8px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }

        .bordered-table td {
            padding: 5px 8px;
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
        .status-active { background-color: #dcfce7; color: #166534; }
        .status-draft { background-color: #f1f5f9; color: #475569; }
        .status-expired { background-color: #fef3c7; color: #92400e; }
        .status-terminated { background-color: #fee2e2; color: #991b1b; }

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
            margin-top: 30px;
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

        /* Footer */
        .page-footer {
            position: fixed;
            bottom: -10mm;
            left: 0;
            right: 0;
            height: 12mm;
            border-top: 1px solid #cbd5e1;
            padding-top: 3px;
            font-size: 7.5pt;
            color: #64748b;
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

            $footerText = "Dokumen Kontrak Resmi • Generated by Royalti App • " . date('d/m/Y H:i');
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
                <div class="doc-title">PERJANJIAN KONTRAK LISENSI MUSIK</div>
                <div class="doc-no">{{ $contract->contract_number }}</div>
            </td>
        </tr>
    </table>

    <!-- 1. Contract Overview Section -->
    <div class="section-header">I. IDENTITAS KONTRAK</div>
    <table class="info-grid">
        <tr>
            <td class="info-label">Nomor Kontrak</td>
            <td class="info-colon">:</td>
            <td class="info-value"><strong>{{ $contract->contract_number }}</strong></td>
        </tr>
        <tr>
            <td class="info-label">Tipe Kontrak</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ $contract->contract_type }}</td>
        </tr>
        <tr>
            <td class="info-label">Status Kontrak</td>
            <td class="info-colon">:</td>
            <td class="info-value">
                @php
                    $stClass = match(strtolower($contract->status)) {
                        'active'     => 'status-active',
                        'expired'    => 'status-expired',
                        'terminated' => 'status-terminated',
                        default      => 'status-draft',
                    };
                @endphp
                <span class="badge-status {{ $stClass }}">{{ $contract->status }}</span>
            </td>
        </tr>
        <tr>
            <td class="info-label">Tanggal Dibuat</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ format_indonesian_date($contract->created_at, 'd F Y H:i') }}</td>
        </tr>
    </table>

    <!-- 2. Composer Information Section -->
    <div class="section-header">II. INFORMASI COMPOSER (PIHAK PERTAMA)</div>
    <table class="info-grid">
        <tr>
            <td class="info-label">Nama Lengkap</td>
            <td class="info-colon">:</td>
            <td class="info-value"><strong>{{ $contract->composer?->full_name ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="info-label">Nama Panggung / Stage Name</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ $contract->composer?->stage_name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Email</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ $contract->composer?->email ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">No. Telepon / HP</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ $contract->composer?->phone ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Negara &amp; Kota</td>
            <td class="info-colon">:</td>
            <td class="info-value">
                {{ $contract->composer?->country ?? '-' }}
                @if($contract->composer?->city)
                    , {{ $contract->composer->city }}
                @endif
            </td>
        </tr>
        <tr>
            <td class="info-label">Alamat Lengkap</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ $contract->composer?->address ?? '-' }}</td>
        </tr>
    </table>

    <!-- 3. Song Asset Information Section -->
    <div class="section-header">III. INFORMASI ASSET LAGU (KARYA MUSIK)</div>
    <table class="bordered-table">
        <thead>
            <tr>
                <th style="width: 20%;">Kode Asset</th>
                <th style="width: 35%;">Judul Lagu</th>
                <th style="width: 15%;">Genre</th>
                <th style="width: 12%;">Durasi</th>
                <th style="width: 18%;">Tanggal Rilis</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>{{ $contract->songAsset?->asset_code ?? '-' }}</strong></td>
                <td><strong>{{ $contract->songAsset?->title ?? '-' }}</strong></td>
                <td>{{ $contract->songAsset?->genre ?? '-' }}</td>
                <td>{{ $contract->songAsset?->duration ?? '-' }}</td>
                <td>{{ $contract->songAsset?->release_date ? format_indonesian_date($contract->songAsset->release_date, 'd M Y') : '-' }}</td>
            </tr>
        </tbody>
    </table>

    <!-- 4. Royalty Agreement Terms Section -->
    <div class="section-header">IV. KETENTUAN ROYARTI &amp; MASA KONTRAK</div>
    <table class="info-grid">
        <tr>
            <td class="info-label">Persentase Royalti</td>
            <td class="info-colon">:</td>
            <td class="info-value"><strong>{{ number_format($contract->royalty_percentage, 2) }}%</strong></td>
        </tr>
        <tr>
            <td class="info-label">Minimum Guarantee</td>
            <td class="info-colon">:</td>
            <td class="info-value">
                {{ $contract->minimum_guarantee ? format_rupiah($contract->minimum_guarantee) : '-' }}
            </td>
        </tr>
        <tr>
            <td class="info-label">Tanggal Mulai Kontrak</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ format_indonesian_date($contract->start_date, 'd F Y') }}</td>
        </tr>
        <tr>
            <td class="info-label">Tanggal Berakhir Kontrak</td>
            <td class="info-colon">:</td>
            <td class="info-value">{{ format_indonesian_date($contract->end_date, 'd F Y') }}</td>
        </tr>
    </table>

    <!-- 5. Agreement Notes Section -->
    <div class="section-header">V. CATATAN &amp; KETENTUAN TAMBAHAN</div>
    <div class="notes-box">
        {{ $contract->notes ? $contract->notes : 'Tidak ada catatan tambahan.' }}
    </div>

    <!-- 6. Approval / Signatures Section -->
    <table class="signature-table">
        <tr>
            <td>
                <div class="signature-title">Pihak Pertama (Composer)</div>
                <div class="signature-line"></div>
                <div class="signature-name">{{ $contract->composer?->full_name ?? 'Composer' }}</div>
            </td>
            <td>
                <div class="signature-title">Pihak Kedua (Royalti App)</div>
                <div class="signature-line"></div>
                <div class="signature-name">Perwakilan Resmi Company</div>
            </td>
        </tr>
    </table>

</body>
</html>
