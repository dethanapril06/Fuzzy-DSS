@extends('layouts.kades')
@section('title', 'Dashboard - Kepala Desa FDSS Intervensi Stunting')
@section('content')

    <div class="pagetitle mb-4">
        <h1>Dashboard Kepala Desa</h1>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('kepala_desa.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">

        <!-- Welcome Hero Banner -->
        <div class="dashboard-hero-banner mb-4">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-3 mb-lg-0">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="hero-pill-badge">
                            <i class="bi bi-person-badge me-1"></i> Kepala Desa
                        </span>
                        <span class="text-white-50 small">•</span>
                        <span class="text-white-50 small">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</span>
                    </div>
                    <h2 class="hero-welcome-title">Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
                    <p class="hero-welcome-sub">
                        Pantau rekomendasi dan prioritas intervensi stunting berbasis analisis Logika Fuzzy untuk mendukung pengambilan kebijakan strategis di desa.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('kepala_desa.calculations.index') }}" class="btn btn-hero-action">
                        <i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i> Hasil Perhitungan
                    </a>
                </div>
            </div>
        </div>

        <!-- 4 Statistics Cards -->
        <div class="row g-3 mb-4">
            <!-- Total Alternatif -->
            <div class="col-xxl-3 col-md-6">
                <div class="stat-card stat-card-primary">
                    <div class="stat-card-body">
                        <div class="stat-icon-wrapper bg-primary-subtle text-primary">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="stat-content">
                            <span class="stat-label">Total Alternatif</span>
                            <h3 class="stat-value">{{ $alternativeCount }}</h3>
                            <div class="stat-desc">
                                <i class="bi bi-check2-circle text-primary me-1"></i> Data opsi terdaftar
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Kriteria -->
            <div class="col-xxl-3 col-md-6">
                <div class="stat-card stat-card-info">
                    <div class="stat-card-body">
                        <div class="stat-icon-wrapper bg-info-subtle text-info">
                            <i class="bi bi-sliders2"></i>
                        </div>
                        <div class="stat-content">
                            <span class="stat-label">Total Kriteria</span>
                            <h3 class="stat-value">{{ $criteriaCount }}</h3>
                            <div class="stat-desc">
                                <i class="bi bi-list-check text-info me-1"></i> Parameter penilaian
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Penilaian -->
            <div class="col-xxl-3 col-md-6">
                <div class="stat-card stat-card-warning">
                    <div class="stat-card-body">
                        <div class="stat-icon-wrapper bg-warning-subtle text-warning">
                            <i class="bi bi-clipboard2-check-fill"></i>
                        </div>
                        <div class="stat-content">
                            <span class="stat-label">Total Penilaian</span>
                            <h3 class="stat-value">{{ $assessmentCount }}</h3>
                            <div class="stat-desc">
                                <i class="bi bi-pencil-square text-warning me-1"></i> Data matriks terisi
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Perhitungan -->
            <div class="col-xxl-3 col-md-6">
                <div class="stat-card stat-card-success">
                    <div class="stat-card-body">
                        <div class="stat-icon-wrapper bg-success-subtle text-success">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <div class="stat-content">
                            <span class="stat-label">Total Perhitungan</span>
                            <h3 class="stat-value">{{ $resultCount }}</h3>
                            <div class="stat-desc">
                                <i class="bi bi-trophy text-success me-1"></i> Hasil keputusan selesai
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Access Shortcuts -->
        <div class="mb-4">
            <h5 class="fw-bold mb-3" style="font-family: var(--font-heading); color: var(--navy-dark);">
                <i class="bi bi-grid-fill text-primary me-2"></i> Akses Cepat Menu
            </h5>
            <div class="row g-3">
                <div class="col-xl-3 col-md-6">
                    <a href="{{ route('kepala_desa.alternatives.index') }}" class="shortcut-card">
                        <div class="shortcut-icon">
                            <i class="bi bi-diagram-3"></i>
                        </div>
                        <div>
                            <div class="shortcut-title">Data Alternatif</div>
                            <div class="shortcut-subtitle">Daftar calon sasaran intervensi</div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-md-6">
                    <a href="{{ route('kepala_desa.criteria.index') }}" class="shortcut-card">
                        <div class="shortcut-icon">
                            <i class="bi bi-list-task"></i>
                        </div>
                        <div>
                            <div class="shortcut-title">Data Kriteria</div>
                            <div class="shortcut-subtitle">Bobot dan parameter SPK</div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-md-6">
                    <a href="{{ route('kepala_desa.assessments.index') }}" class="shortcut-card">
                        <div class="shortcut-icon">
                            <i class="bi bi-input-cursor-text"></i>
                        </div>
                        <div>
                            <div class="shortcut-title">Data Penilaian</div>
                            <div class="shortcut-subtitle">Matriks nilai alternatif</div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-md-6">
                    <a href="{{ route('kepala_desa.calculations.index') }}" class="shortcut-card">
                        <div class="shortcut-icon">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                        </div>
                        <div>
                            <div class="shortcut-title">Hasil Keputusan</div>
                            <div class="shortcut-subtitle">Laporan prioritas & rangking</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Calculations Table -->
        <div class="row">
            <div class="col-12">
                <div class="custom-card">
                    <div class="custom-card-header">
                        <h5 class="custom-card-title">
                            <i class="bi bi-clock-history text-primary"></i>
                            <span>Perhitungan Terbaru</span>
                        </h5>
                        <a href="{{ route('kepala_desa.calculations.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table custom-table mb-0">
                            <thead>
                                <tr>
                                    <th>Nama Perhitungan</th>
                                    <th>Tanggal & Waktu</th>
                                    <th>Peringkat Teratas (Rank 1)</th>
                                    <th>Skor Akhir</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentResults as $result)
                                    @php
                                        $topRanking = $result->details->sortBy('ranking')->first();
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $result->name }}</div>
                                            <small class="text-muted">{{ $result->description ?: 'Tanpa deskripsi' }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-secondary border px-2 py-1">
                                                <i class="bi bi-calendar3 me-1"></i> {{ $result->created_at->format('d M Y, H:i') }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($topRanking && $topRanking->alternative)
                                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-3 py-2 rounded-pill fw-semibold">
                                                    🥇 {{ $topRanking->alternative->name }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($topRanking)
                                                <span class="fw-bold text-primary fs-6">{{ number_format($topRanking->score, 4) }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('kepala_desa.calculations.show', $result->id) }}"
                                                class="btn btn-sm btn-primary rounded-pill px-3">
                                                <i class="bi bi-eye me-1"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-5">
                                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                            <span class="fw-semibold">Belum ada riwayat perhitungan.</span>
                                            <p class="small text-muted mb-0">Hasil perhitungan akan muncul di sini setelah diproses.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </section>

@endsection
