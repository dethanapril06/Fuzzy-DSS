<!-- Step 2: Fuzzifikasi Matrix (Alternatif × Kriteria) -->
<div class="table-responsive my-3">
    <table class="table table-sm table-hover table-bordered">
        <thead class="table-light">
            <tr class="align-middle">
                <th class="diagonal-header bg-light">
                    <span class="label-left">Alternatif</span>
                    <span class="label-right">Kriteria</span>
                </th>
                @php

                    $firstAltData = reset($data);
                    $criteriaList = [];
                    if (is_array($firstAltData)) {
                        foreach ($firstAltData as $critId => $fuzzyValue) {
                            $criteriaList[$critId] = $fuzzyValue['criteria']['name'] ?? 'Kriteria ' . $critId;
                        }
                    }
                @endphp
                @foreach ($criteriaList as $critId => $critName)
                    <th class="text-center">{{ $critName }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $altId => $criteriaData)
                <tr>
                    <td class="align-middle">
                        <strong>{{ $criteriaData[array_key_first($criteriaData)]['alternative']['name'] ?? 'Alternatif ' . $altId }}</strong>
                    </td>
                    @foreach ($criteriaList as $critId => $critName)
                        <td class="text-center align-middle">
                            @if (isset($criteriaData[$critId]))
                                @php
                                    $fuzzyValue = $criteriaData[$critId];
                                    $a = number_format($fuzzyValue['lower_bound'], 2);
                                    $b = number_format($fuzzyValue['middle_point'], 2);
                                    $c = number_format($fuzzyValue['upper_bound'], 2);
                                @endphp
                                <code
                                    style="white-space: nowrap; font-size: 0.8rem;">{{ $a }}|{{ $b }}|{{ $c }}</code>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="alert alert-info">
            <strong>📌 Penjelasan Fuzzifikasi:</strong><br>
            <small>Fuzzifikasi mengkonversi nilai linguistik (Rendah, Sedang, Tinggi) menjadi nilai
                <strong>fuzzy</strong>
                menggunakan <strong>Triangular Membership Function</strong>.</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="alert alert-warning">
            <strong>🔢 Format Nilai Fuzzy:</strong><br>
            <small>Setiap nilai fuzzy: <code>a | b | c</code> dimana a=Lower Bound, b=Middle Point, c=Upper
                Bound</small>
        </div>
    </div>
</div>

<style>
    .diagonal-header {
        position: relative;
        height: 80px;
        padding: 0 !important;
        overflow: hidden;
    }

    .diagonal-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to top right, transparent 49%, #dee2e6 49%, #dee2e6 51%, transparent 51%);
        pointer-events: none;
    }

    .diagonal-header .label-left {
        position: absolute;
        bottom: 8px;
        left: 8px;
        font-size: 0.9rem;
        font-weight: bold;
        color: #333;
    }

    .diagonal-header .label-right {
        position: absolute;
        top: 8px;
        right: 8px;
        font-size: 0.9rem;
        font-weight: bold;
        color: #333;
    }
</style>
