<!-- Step 1: Data Penilaian Matrix (Alternatif × Kriteria) -->
<div class="mt-3">
    <div class="table-responsive">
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
                            foreach ($firstAltData as $critId => $assessment) {
                                $criteriaList[$critId] = $assessment['criteria']['name'] ?? 'Kriteria ' . $critId;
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
                            <td class="text-center">
                                @if (isset($criteriaData[$critId]))
                                    @php
                                        $assessment = $criteriaData[$critId];
                                        $linguisticcode = $assessment['linguisticScale']['code'] ?? '-';
                                    @endphp
                                    <span>{{ $linguisticcode }}</span>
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

    <div class="alert alert-info mt-3 mb-0">
        <strong>📌 Langkah 1:</strong> Menampilkan matrix penilaian (assessment) dengan Alternatif sebagai baris dan
        Kriteria sebagai kolom. Setiap cell berisi nilai linguistik (Rendah, Sedang, atau Tinggi) dari input pengguna.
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
