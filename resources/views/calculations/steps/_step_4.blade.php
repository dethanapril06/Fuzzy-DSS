<!-- Step 4: Preferensi -->
<div class="table-responsive my-3">
    <table class="table table-sm table-hover table-bordered">
        <thead class="table-light">
            <tr>
                <th>Alternatif</th>
                <th class="text-center">V Lower</th>
                <th class="text-center">V Middle</th>
                <th class="text-center">V Upper</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $altId => $aggData)
                <tr class="table-info">
                    <td><strong>{{ $aggData['alternative']['name'] ?? 'Alt ' . $altId }}</strong></td>
                    <td class="text-center"><code>{{ number_format($aggData['lower_bound'], 4) }}</code></td>
                    <td class="text-center">
                        <strong><code>{{ number_format($aggData['middle_point'], 4) }}</code></strong>
                    </td>
                    <td class="text-center"><code>{{ number_format($aggData['upper_bound'], 4) }}</code></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="alert alert-warning">
            <strong>Proses Preferensi:</strong><br>
            <small>Nilai fuzzy terbobot dari semua kriteria <strong>dijumlahkan</strong> untuk setiap
                alternatif.<br><br>
                Hasil preferensi fuzzy ini akan menjadi input untuk tahap defuzzifikasi.</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="alert alert-light border">
            <strong>Formula Preferensi:</strong><br>
            <small class="text-monospace">V = (sum a, sum b, sum c) untuk semua kriteria yang ada</small>
        </div>
    </div>
</div>
