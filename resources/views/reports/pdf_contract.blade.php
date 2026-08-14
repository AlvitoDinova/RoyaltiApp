<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Contract Executive Report - Royalti App</title>
    <style>
        @page { margin: 15mm 15mm 18mm 15mm; }
        body { font-family: 'Helvetica','Arial',sans-serif; font-size: 9pt; color: #1e293b; line-height: 1.4; margin: 0; }
        .header { width: 100%; border-bottom: 2.5px solid #1E4D3D; padding-bottom: 8px; margin-bottom: 15px; }
        .title { font-size: 14pt; font-weight: bold; color: #1E4D3D; }
        .sub { font-size: 8pt; color: #64748b; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th { background: #1E4D3D; color: white; font-size: 8.5pt; font-weight: bold; padding: 6px 8px; border: 1px solid #1E4D3D; text-align: left; }
        .data-table td { padding: 6px 8px; border: 1px solid #e2e8f0; font-size: 8.5pt; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">CONTRACT EXECUTIVE REPORT</div>
        <div class="sub">Royalti App • Total Contracts: {{ $stats['total'] }} (Active: {{ $stats['active'] }}, Expired: {{ $stats['expired'] }}, Draft: {{ $stats['draft'] }}) • {{ $generatedAt }}</div>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>No. Kontrak</th>
                <th>Composer</th>
                <th>Tipe</th>
                <th>Status</th>
                <th>Mulai</th>
                <th>Selesai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contracts as $index => $c)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $c->contract_number }}</strong></td>
                <td>{{ $c->composer?->full_name ?? '-' }}</td>
                <td>{{ $c->contract_type }}</td>
                <td>{{ $c->status }}</td>
                <td>{{ format_indonesian_date($c->start_date, 'd/m/Y') }}</td>
                <td>{{ $c->end_date ? format_indonesian_date($c->end_date, 'd/m/Y') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
