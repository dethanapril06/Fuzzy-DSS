<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Skala Linguistik</title>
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
            background-color: #17a2b8;
            color: white;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <h2>Data Skala Linguistik</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kode</th>
                <th>Batas Bawah</th>
                <th>Titik Tengah</th>
                <th>Batas Atas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($scales as $index => $scale)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $scale->name }}</td>
                    <td><span class="badge">{{ $scale->code }}</span></td>
                    <td>{{ $scale->lower_bound }}</td>
                    <td>{{ $scale->middle_point }}</td>
                    <td>{{ $scale->upper_bound }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
