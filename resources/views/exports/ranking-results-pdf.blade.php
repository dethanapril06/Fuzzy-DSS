<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hasil Ranking - {{ $result->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        h2 {
            color: #333;
            margin-bottom: 5px;
        }
        .meta-info {
            color: #666;
            font-size: 11px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .rank-badge {
            display: inline-block;
            padding: 3px 8px;
            color: white;
            border-radius: 3px;
            font-weight: bold;
        }
        .rank-1 {
            background-color: #ffc107;
        }
        .rank-2 {
            background-color: #6c757d;
        }
        .rank-3 {
            background-color: #dc3545;
        }
        .rank-other {
            background-color: #0d6efd;
        }
        .code-badge {
            display: inline-block;
            padding: 3px 8px;
            background-color: #e9ecef;
            color: #333;
            border-radius: 3px;
        }
        .score {
            font-weight: bold;
        }
        .top-rank {
            background-color: #fff9e6;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Hasil Ranking Perhitungan Fuzzy DSS</h2>
        <div class="meta-info">
            <strong>{{ $result->name }}</strong><br>
            Tanggal: {{ $result->created_at->format('d M Y H:i') }}
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 8%;">No</th>
                <th style="width: 15%;">Peringkat</th>
                <th style="width: 17%;">Kode</th>
                <th style="width: 45%;">Alternatif</th>
                <th style="width: 15%;">Skor</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rankings as $index => $detail)
                <tr class="{{ $index === 0 ? 'top-rank' : '' }}">
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if ($index === 0)
                            <span class="rank-badge rank-1">#{{ $detail->ranking }}</span>
                        @elseif ($index === 1)
                            <span class="rank-badge rank-2">#{{ $detail->ranking }}</span>
                        @elseif ($index === 2)
                            <span class="rank-badge rank-3">#{{ $detail->ranking }}</span>
                        @else
                            <span class="rank-badge rank-other">#{{ $detail->ranking }}</span>
                        @endif
                    </td>
                    <td><span class="code-badge">{{ $detail->alternative->code }}</span></td>
                    <td><strong>{{ $detail->alternative->name }}</strong></td>
                    <td class="score">{{ number_format($detail->score, 4) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
