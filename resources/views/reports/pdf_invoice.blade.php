<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Executive Report - Royalti App</title>
    <style>
        @page { margin: 15mm 15mm 18mm 15mm; }
        body { font-family: 'Helvetica','Arial',sans-serif; font-size: 9pt; color: #1e293b; line-height: 1.4; margin: 0; }
        .header { width: 100%; border-bottom: 2.5px solid #1E4D3D; padding-bottom: 8px; margin-bottom: 15px; }
        .title { font-size: 14pt; font-weight: bold; color: #1E4D3D; }
        .sub { font-size: 8pt; color: #64748b; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th { background: #1E4D3D; color: white; font-size: 8.5pt; font-weight: bold; padding: 6px 8px; border: 1px solid #1E4D3D; text-align: left; }
        .data-table td { padding: 6px 8px; border: 1px solid #e2e8f0; font-size: 8.5pt; }
        .num { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">INVOICE EXECUTIVE REPORT</div>
        <div class="sub">Royalti App • Total Invoices: {{ $stats['total'] }} (Paid: {{ $stats['paid'] }}, Unpaid: {{ $stats['unpaid'] }}) • {{ $generatedAt }}</div>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>No. Invoice</th>
                <th>Composer</th>
                <th>Status</th>
                <th>Tanggal Issue</th>
                <th class="num">Grand Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $index => $i)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $i->invoice_number }}</strong></td>
                <td>{{ $i->composer?->full_name ?? '-' }}</td>
                <td>{{ $i->status }}</td>
                <td>{{ format_indonesian_date($i->issue_date, 'd/m/Y') }}</td>
                <td class="num" style="font-weight:bold;">{{ format_rupiah($i->grand_total) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
