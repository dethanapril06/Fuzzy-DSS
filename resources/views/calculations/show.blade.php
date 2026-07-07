@extends('layouts.admin')
@section('title', 'Hasil Perhitungan Fuzzy DSS - FDSS Intervensi Stunting')

@section('content')

    <div class="pagetitle">
        <h1>Hasil Perhitungan</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.calculations.index') }}">Perhitungan</a></li>
                <li class="breadcrumb-item active">{{ $result->name ?? 'Hasil' }}</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <!-- Ranking Results Card -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">Hasil Ranking - {{ $result->name }}</h5>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('admin.calculations.export-excel', $result->id) }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-file-earmark-excel"></i> Excel
                                </a>
                                <a href="{{ route('admin.calculations.export-pdf', $result->id) }}" class="btn btn-sm btn-danger">
                                    <i class="bi bi-file-earmark-pdf"></i> PDF
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Peringkat</th>
                                        <th>Alternatif</th>
                                        <th>Kode</th>
                                        <th>Skor</th>
                                        <th>Detail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($result->details->sortBy('ranking') as $detail)
                                        <tr class="{{ $loop->iteration === 1 ? 'table-warning' : '' }}">
                                            <td>
                                                @if ($loop->iteration === 1)
                                                    <span class="badge bg-warning">🥇 #{{ $detail->ranking }}</span>
                                                @elseif ($loop->iteration === 2)
                                                    <span class="badge bg-secondary">🥈 #{{ $detail->ranking }}</span>
                                                @elseif ($loop->iteration === 3)
                                                    <span class="badge bg-danger">🥉 #{{ $detail->ranking }}</span>
                                                @else
                                                    <span class="badge bg-primary">#{{ $detail->ranking }}</span>
                                                @endif
                                            </td>
                                            <td><strong>{{ $detail->alternative->name }}</strong></td>
                                            <td><span
                                                    class="badge bg-light text-dark">{{ $detail->alternative->code }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <strong>{{ number_format($detail->score, 4) }}</strong>
                                                </div>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#detail-{{ $detail->id }}"
                                                    aria-expanded="false" aria-controls="detail-{{ $detail->id }}">
                                                    <i class="bi bi-eye"></i> Lihat
                                                </button>
                                            </td>
                                        </tr>
                                        <tr class="collapse" id="detail-{{ $detail->id }}">
                                            <td colspan="5" class="bg-light">
                                                @php $details = json_decode($detail->details, true) @endphp
                                                <div class="row g-3 text-center">
                                                    <div class="col-md-3">
                                                        <small class="text-muted d-block">Lower Bound (a)</small>
                                                        <h6 class="mb-0">{{ number_format($details['lower_bound'], 4) }}
                                                        </h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <small class="text-muted d-block">Middle Point (b)</small>
                                                        <h6 class="mb-0">{{ number_format($details['middle_point'], 4) }}
                                                        </h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <small class="text-muted d-block">Upper Bound (c)</small>
                                                        <h6 class="mb-0">{{ number_format($details['upper_bound'], 4) }}
                                                        </h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <small class="text-muted d-block">Centroid</small>
                                                        <h6 class="mb-0">{{ number_format($details['centroid'], 4) }}
                                                        </h6>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">Tidak ada hasil</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Step-by-Step Calculation -->
                @foreach ($calculations->sortBy('step_number') as $calc)
                    @php
                        $stepName = $calc->step_number == 4 ? 'Preferensi' : $calc->step_name;
                        $stepDescription =
                            $calc->step_number == 4
                                ? 'Menentukan nilai preferensi fuzzy setiap alternatif dengan menjumlahkan nilai fuzzy terbobot dari semua kriteria'
                                : $calc->description;
                    @endphp
                    <div class="card mb-3">
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex align-items-center justify-content-between" style="cursor: pointer;"
                                data-bs-toggle="collapse" data-bs-target="#step-{{ $calc->step_number }}"
                                aria-expanded="false" aria-controls="step-{{ $calc->step_number }}">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-light text-primary fs-6">{{ $calc->step_number }}</span>
                                    <div>
                                        <h5 class="mb-0">{{ $stepName }}</h5>
                                        <small class="text-white-50">{{ $stepDescription }}</small>
                                    </div>
                                </div>
                                <i class="bi bi-chevron-down"></i>
                            </div>
                        </div>
                        <div class="card-body collapse" id="step-{{ $calc->step_number }}">
                            @include('calculations.steps._step_' . $calc->step_number, [
                                'data' => json_decode($calc->calculation_data, true),
                            ])
                        </div>
                    </div>
                @endforeach

                <!-- Actions -->
                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('admin.calculations.results') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
                    </a>
                    <a href="{{ route('admin.calculations.index') }}" class="btn btn-primary">
                        <i class="bi bi-lightning-charge"></i> Hitung Lagi
                    </a>
                </div>

            </div>
        </div>
    </section>

@endsection
@push('scripts')
    @if (session('success'))
        <script>
            Swal.fire({
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
@endpush
