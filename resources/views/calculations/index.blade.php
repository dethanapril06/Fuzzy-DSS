@extends('layouts.admin')
@section('title', 'Perhitungan Fuzzy DSS - FDSS Intervensi Stunting')

@section('content')

    <div class="pagetitle">
        <h1>Perhitungan Fuzzy Logic</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Perhitungan Fuzzy Logic</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">Jalankan Perhitungan Fuzzy Logic</h5>
                            <a href="{{ route('admin.calculations.results') }}" class="btn btn-info btn-sm">
                                <i class="bi bi-clock-history"></i> Riwayat
                            </a>
                        </div>

                        @if ($errors->any())
                        @endif

                        <!-- Statistics -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="d-flex align-items-center p-3 bg-light rounded">
                                    <div class="flex-grow-1">
                                        <small class="text-muted d-block">Alternatif</small>
                                        <h5 class="mb-0">{{ $alternatives->count() }}</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center p-3 bg-light rounded">
                                    <div class="flex-grow-1">
                                        <small class="text-muted d-block">Kriteria</small>
                                        <h5 class="mb-0">{{ $criteria->count() }}</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center p-3 bg-light rounded">
                                    <div class="flex-grow-1">
                                        <small class="text-muted d-block">Penilaian</small>
                                        <h5 class="mb-0">{{ $assessmentCount }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($assessmentCount === 0)
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <h4 class="alert-heading"><i class="bi bi-exclamation-triangle"></i> Perhatian!</h4>
                                Tidak ada data penilaian. Silakan <a href="{{ route('admin.assessments.index') }}"
                                    class="alert-link">masukkan penilaian terlebih dahulu</a>.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <hr class="my-4">

                        <!-- Calculation Steps Info -->
                        <h6 class="text-muted mb-3">Alur Perhitungan Fuzzy DSS:</h6>
                        <div class="row small">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <span class="badge bg-primary rounded-circle me-2"
                                        style="min-width: 28px; max-height: 28px; display: flex; align-items: center; justify-content: center;">1</span>
                                    <div>
                                        <strong>Data Penilaian</strong><br>
                                        <small class="text-muted">Mengumpulkan data penilaian (assessment)</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <span class="badge bg-primary rounded-circle me-2"
                                        style="min-width: 28px; max-height: 28px; display: flex; align-items: center; justify-content: center;">2</span>
                                    <div>
                                        <strong>Fuzzifikasi</strong><br>
                                        <small class="text-muted">Konversi nilai linguistik ke fuzzy triangular</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <span class="badge bg-primary rounded-circle me-2"
                                        style="min-width: 28px; max-height: 28px; display: flex; align-items: center; justify-content: center;">3</span>
                                    <div>
                                        <strong>Fuzzy Terbobot</strong><br>
                                        <small class="text-muted">Kalikan fuzzy value dengan bobot kriteria</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <span class="badge bg-primary rounded-circle me-2"
                                        style="min-width: 28px; max-height: 28px; display: flex; align-items: center; justify-content: center;">4</span>
                                    <div>
                                        <strong>Preferensi</strong><br>
                                        <small class="text-muted">Tentukan nilai preferensi fuzzy setiap alternatif</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <span class="badge bg-primary rounded-circle me-2"
                                        style="min-width: 28px; max-height: 28px; display: flex; align-items: center; justify-content: center;">5</span>
                                    <div>
                                        <strong>Defuzzifikasi</strong><br>
                                        <small class="text-muted">Konversi ke crisp score (Centroid Method)</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <span class="badge bg-primary rounded-circle me-2"
                                        style="min-width: 28px; max-height: 28px; display: flex; align-items: center; justify-content: center;">6</span>
                                    <div>
                                        <strong>Ranking</strong><br>
                                        <small class="text-muted">Urutkan alternatif berdasarkan skor (descending)</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.calculations.calculate') }}">
                            @csrf

                            <div class="d-flex gap-2 justify-content-center">
                                <button type="submit" {{ $assessmentCount === 0 ? 'disabled' : '' }}
                                    class="btn btn-primary">
                                    <i class="bi bi-lightning-charge"></i> Jalankan Perhitungan
                                </button>
                                <a href="{{ route('admin.assessments.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-pencil"></i> Input Penilaian
                                </a>
                            </div>
                        </form>


                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
@push('scripts')
    @if ($errors->any())
        <script>
            const errors = {!! json_encode($errors->all()) !!};
            Swal.fire({
                title: 'Error!',
                html: errors.join('<br>'),
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
@endpush
