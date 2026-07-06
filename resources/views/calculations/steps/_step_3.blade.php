<!-- Step 3: Fuzzy Terbobot Matrix (Alternatif x Kriteria) -->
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
                        foreach ($firstAltData as $critId => $weighted) {
                            $criteriaList[$critId] = $weighted['criteria']['name'] ?? 'Kriteria ' . $critId;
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
                    <td>
                        <strong>{{ $criteriaData[array_key_first($criteriaData)]['alternative']['name'] ?? 'Alternatif ' . $altId }}</strong>
                    </td>
                    @foreach ($criteriaList as $critId => $critName)
                        <td class="text-center align-middle">
                            @if (isset($criteriaData[$critId]))
                                @php
                                    $weighted = $criteriaData[$critId];
                                    $a = number_format($weighted['lower_bound'], 4);
                                    $b = number_format($weighted['middle_point'], 4);
                                    $c = number_format($weighted['upper_bound'], 4);
                                    $weight = $weighted['weight'] ?? null;
                                @endphp
                                <code style="white-space: nowrap; font-size: 0.8rem;">{{ $a }}|{{ $b }}|{{ $c }}</code>
                                @if (is_array($weight))
                                    <div class="small text-muted mt-1">
                                        W: {{ $weight['code'] ?? '-' }}
                                        ({{ number_format($weight['lower_bound'], 2) }},
                                        {{ number_format($weight['middle_point'], 2) }},
                                        {{ number_format($weight['upper_bound'], 2) }})
                                    </div>
                                @endif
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
        <div class="alert alert-primary">
            <strong>Proses Fuzzy Terbobot:</strong><br>
            <small>Setiap komponen fuzzy value dikalikan dengan <strong>bobot kriteria TFN</strong>.<br><br>
                <strong>Formula:</strong> (a, b, c) x (w1, w2, w3) = (a x w1, b x w2, c x w3)</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="alert alert-secondary">
            <strong>Format Nilai:</strong><br>
            <small>Setiap nilai: <code>a x w1 | b x w2 | c x w3</code> dimana W adalah bobot kriteria TFN</small>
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
