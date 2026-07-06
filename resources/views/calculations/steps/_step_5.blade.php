<!-- Step 5: Defuzzifikasi menggunakan Centroid Method -->
<div class="table-responsive my-3">
    <table class="table table-sm table-hover table-bordered">
        <thead class="table-light">
            <tr class="align-middle">
                <th class="text-center">Alternatif</th>
                <th class="text-center">a</th>
                <th class="text-center">b</th>
                <th class="text-center">c</th>
                <th class="text-center">Formula</th>
                <th class="text-center">Centroid (Skor)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $altId => $defuzzData)
                <tr class="table-success align-middle">
                    <td><strong>{{ $defuzzData['alternative']['name'] ?? 'Alt ' . $altId }}</strong></td>
                    <td class="text-center"><code>{{ number_format($defuzzData['lower_bound'], 4) }}</code></td>
                    <td class="text-center"><code>{{ number_format($defuzzData['middle_point'], 4) }}</code></td>
                    <td class="text-center"><code>{{ number_format($defuzzData['upper_bound'], 4) }}</code></td>
                    <td class="text-center small">
                        <code class="bg-light px-2 py-1 rounded d-block">
                            ({{ number_format($defuzzData['lower_bound'], 2) }} +
                            {{ number_format($defuzzData['middle_point'], 2) }} +
                            {{ number_format($defuzzData['upper_bound'], 2) }})
                            ÷ 3
                        </code>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-success">{{ number_format($defuzzData['score'], 4) }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="alert alert-success">
            <strong>🎯 Metode Defuzzifikasi:</strong><br>
            <small>Menggunakan <strong>Centroid Method</strong> (Center of Gravity) untuk mengkonversi nilai fuzzy
                menjadi nilai crisp.</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="alert alert-info">
            <strong>📐 Formula Centroid:</strong><br>
            <small class="text-monospace">Z = (a + b + c) / 3</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="alert alert-secondary">
            <strong>✅ Hasil:</strong><br>
            <small>Nilai crisp yang merepresentasikan skor akhir setiap alternatif untuk diranking.</small>
        </div>
    </div>
</div>
