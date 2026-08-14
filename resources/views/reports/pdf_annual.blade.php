<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Annual Executive Report {{ $year }} - Royalti App</title>
    <style>
        @page { margin: 15mm 15mm 18mm 15mm; }
        body { font-family: 'Helvetica','Arial',sans-serif; font-size: 9.5pt; color: #1e293b; line-height: 1.4; margin: 0; }
        .header { width: 100%; border-bottom: 2.5px solid #1E4D3D; padding-bottom: 8px; margin-bottom: 15px; }
        .title { font-size: 14pt; font-weight: bold; color: #1E4D3D; }
        .sub { font-size: 8.5pt; color: #64748b; }
        .summary-box { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .summary-box td { padding: 10px; border: 1px solid #cbd5e1; background: #f8fafc; font-size: 9pt; }
        .label { color: #64748b; font-weight: bold; text-transform: uppercase; font-size: 7.5pt; }
        .val { font-size: 13pt; font-weight: bold; color: #1E4D3D; margin-top: 2px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">ANNUAL EXECUTIVE REPORT {{ $year }}</div>
        <div class="sub">Royalti App • Annual Financial &amp; Operational Audit • Date: {{ $generatedAt }}</div>
    </div>
    <table class="summary-box">
        <tr>
            <td style="width:50%;">
                <div class="label">Total Annual Gross Revenue</div>
                <div class="val">{{ format_rupiah($execSummary['total_revenue']) }}</div>
            </td>
            <td style="width:50%;">
                <div class="label">Total Annual Royalty Share</div>
                <div class="val">{{ format_rupiah($execSummary['total_royalty']) }}</div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="label">Registered Composers</div>
                <div class="val" style="font-size:11pt;">{{ number_format($execSummary['total_composers']) }}</div>
            </td>
            <td>
                <div class="label">Catalog Song Assets</div>
                <div class="val" style="font-size:11pt;">{{ number_format($execSummary['total_assets']) }}</div>
            </td>
        </tr>
    </table>
</body>
</html>
