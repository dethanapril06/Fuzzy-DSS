<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Kriteria</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            color: #333;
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
        .badge {
            display: inline-block;
            padding: 3px 8px;
            color: white;
            border-radius: 3px;
        }
        .badge-info {
            background-color: #17a2b8;
        }
        .badge-success {
            background-color: #28a745;
        }
        .badge-warning {
            background-color: #ffc107;
        }
    </style>
</head>
<body>
    <h2>Data Kriteria</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kode</th>
                <th>Tipe</th>
                <th>Bobot</th>
                <th>Normalisasi Bobot</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalWeight = $criteria->sum(fn ($item) => (float) $item->weight);
            @endphp
            @forelse($criteria as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->name }}</td>
                    <td><span class="badge badge-info">{{ $item->code }}</span></td>
                    <td>
                        @if($item->type === 'benefit')
                            <span class="badge badge-success">Benefit</span>
                        @else
                            <span class="badge badge-warning">Cost</span>
                        @endif
                    </td>
                    <td>{{ $item->weight_text }}</td>
                    <td>{{ number_format($totalWeight > 0 ? (float) $item->weight / $totalWeight : 0, 3) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data</td>
                </tr>
            @endforelse
            @if ($criteria->isNotEmpty())
                <tr>
                    <td colspan="4" style="text-align: center; font-weight: bold;">Total</td>
                    <td style="font-weight: bold;">{{ rtrim(rtrim(number_format($totalWeight, 3, '.', ''), '0'), '.') }}</td>
                    <td style="font-weight: bold;">{{ number_format($totalWeight > 0 ? 1 : 0, 3) }}</td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>
