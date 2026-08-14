<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Composer Performance Report - Royalti App</title>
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
        <div class="title">COMPOSER PERFORMANCE REPORT</div>
        <div class="sub">Royalti App • Date: {{ $generatedAt }}</div>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Composer</th>
                <th>Kode</th>
                <th class="num">Assets</th>
                <th class="num">Contracts</th>
                <th class="num">Gross Revenue</th>
                <th class="num">Royalty Share</th>
            </tr>
        </thead>
        <tbody>
            @foreach($composers as $index => $c)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $c->full_name }}</strong> {{ $c->stage_name ? "({$c->stage_name})" : '' }}</td>
                <td>{{ $c->composer_code }}</td>
                <td class="num">{{ $c->song_assets_count }}</td>
                <td class="num">{{ $c->contracts_count }}</td>
                <td class="num">{{ format_rupiah($c->total_gross ?? 0) }}</td>
                <td class="num" style="color:#1E4D3D; font-weight:bold;">{{ format_rupiah($c->total_royalty ?? 0) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
