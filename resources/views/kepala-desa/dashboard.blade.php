@extends('layouts.kades')
@section('title', 'Dashboard - Kepala Desa FDSS Intervensi Stunting')
@section('content')
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('kepala_desa.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12">
                <div class="row">

                    <!-- Total Alternatif Card -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card">
                            <div class="card-body">
                                <h5 class="card-title">Total Alternatif</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"
                                        style="background-color: #cfe2ff;">
                                        <i class="bi bi-diagram-3 text-primary" style="font-size: 1.5rem;"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 class="mb-0">{{ $alternativeCount }}</h6>
                                        <small class="text-muted">Pilihan yang tersedia</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Kriteria Card -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card">
                            <div class="card-body">
                                <h5 class="card-title">Total Kriteria</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"
                                        style="background-color: #e2f0ff;">
                                        <i class="bi bi-list-check text-info" style="font-size: 1.5rem;"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 class="mb-0">{{ $criteriaCount }}</h6>
                                        <small class="text-muted">Parameter penilaian</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Penilaian Card -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card">
                            <div class="card-body">
                                <h5 class="card-title">Total Penilaian</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"
                                        style="background-color: #fff3cd;">
                                        <i class="bi bi-pencil-square text-warning" style="font-size: 1.5rem;"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 class="mb-0">{{ $assessmentCount }}</h6>
                                        <small class="text-muted">Data assessment</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Perhitungan Card -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card">
                            <div class="card-body">
                                <h5 class="card-title">Total Perhitungan</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"
                                        style="background-color: #d1e7f5;">
                                        <i class="bi bi-lightning-charge text-success" style="font-size: 1.5rem;"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6 class="mb-0">{{ $resultCount }}</h6>
                                        <small class="text-muted">Hasil calculation</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Recent Calculations -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title mb-0">Perhitungan Terbaru</h5>
                                    <a href="{{ route('kepala_desa.calculations.index') }}"
                                        class="btn btn-sm btn-outline-primary">
                                        Lihat Semua
                                    </a>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover table-striped table-bordered datatable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Nama</th>
                                                <th>Tanggal</th>
                                                <th>Peringkat Teratas</th>
                                                <th>Skor</th>
                                                <th>Detail</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($recentResults as $result)
                                                @php
                                                    $topRanking = $result->details->sortBy('ranking')->first();
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <strong>{{ $result->name }}</strong><br>
                                                        <small class="text-muted">{{ $result->description }}</small>
                                                    </td>
                                                    <td>{{ $result->created_at->format('d M Y H:i') }}</td>
                                                    <td>
                                                        @if ($topRanking)
                                                            <span class="badge bg-warning">🥇
                                                                {{ $topRanking->alternative->name }}</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($topRanking)
                                                            <strong>{{ number_format($topRanking->score, 4) }}</strong>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('kepala_desa.calculations.show', $result->id) }}"
                                                            class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-eye"></i> Lihat
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted py-4">
                                                        Belum ada perhitungan
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
