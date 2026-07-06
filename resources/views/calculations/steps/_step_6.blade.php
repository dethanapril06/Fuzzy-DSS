<!-- Step 6: Ranking Hasil Akhir -->
<div class="table-responsive my-3">
    <table class="table table-sm table-hover table-bordered">
        <thead class="table-light">
            <tr>
                <th class="text-center">Peringkat</th>
                <th>Alternatif</th>
                <th class="text-center">Skor</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['ranking'] as $rank)
                <tr
                    class="{{ $loop->iteration === 1 ? 'table-warning' : ($loop->iteration === 2 ? 'table-secondary' : ($loop->iteration === 3 ? 'table-danger' : '')) }}">
                    <td class="text-center">
                        @if ($loop->iteration === 1)
                            <span style="font-size: 24px;">🥇</span>
                        @elseif ($loop->iteration === 2)
                            <span style="font-size: 24px;">🥈</span>
                        @elseif ($loop->iteration === 3)
                            <span style="font-size: 24px;">🥉</span>
                        @else
                            <span class="badge bg-primary">{{ $loop->iteration }}</span>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $rank['alternative']['name'] }}</strong><br>
                        <small class="text-muted">{{ $rank['alternative']['code'] }}</small>
                    </td>
                    <td class="text-center align-middle">
                        <span class="badge bg-{{ $loop->iteration === 1 ? 'warning' : 'secondary' }}">
                            {{ number_format($rank['score'], 4) }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="alert alert-danger">
            <strong>🎖️ Hasil Ranking:</strong><br>
            <small>Alternatif diurutkan berdasarkan skor centroid secara <strong>menurun (descending)</strong>.
                Alternatif dengan skor tertinggi menempati peringkat pertama.</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="alert alert-light border">
            <strong>✨ Rekomendasi:</strong><br>
            <small><strong>{{ $data['ranking'][0]['alternative']['name'] ?? 'Alternatif Terbaik' }}</strong> adalah
                pilihan terbaik dengan skor {{ number_format($data['ranking'][0]['score'], 4) }}</small>
        </div>
    </div>
</div>
