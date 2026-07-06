@extends('layouts.kades')
@section('title', 'Riwayat Perhitungan Fuzzy DSS - FDSS Intervensi Stunting')

@section('content')

    <div class="pagetitle">
        <h1>Riwayat Perhitungan</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('kepala_desa.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Riwayat Perhitungan</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Daftar Perhitungan</h5>

                        @forelse ($results as $result)
                            <div class="card mb-3 border">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <h6 class="card-title mb-2">
                                                <a href="{{ route('kepala_desa.calculations.show', $result->id) }}"
                                                    class="text-decoration-none">
                                                    {{ $result->name }}
                                                </a>
                                            </h6>
                                            <p class="text-muted small mb-2">{{ $result->description }}</p>
                                            <div class="small text-secondary">
                                                <span class="me-3"><i class="bi bi-person"></i>
                                                    {{ $result->createdBy->name }}</span>
                                                <span class="me-3"><i class="bi bi-calendar"></i>
                                                    {{ $result->calculated_at->format('d M Y H:i') }}</span>
                                                <span><i class="bi bi-bar-chart"></i> {{ $result->details->count() }}
                                                    alternatif</span>
                                            </div>
                                        </div>
                                        <div class="col-md-4 d-flex gap-3 justify-content-center">
                                            <a href="{{ route('kepala_desa.calculations.show', $result->id) }}"
                                                class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i> Lihat Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <p class="text-muted mb-3">Belum ada riwayat perhitungan</p>
                            </div>
                        @endforelse

                        <!-- Pagination -->
                        @if ($results->hasPages())
                            <nav aria-label="Pagination" class="mt-4">
                                <ul class="pagination">
                                    {{-- Previous Page Link --}}
                                    @if ($results->onFirstPage())
                                        <li class="page-item disabled"><span class="page-link">← Sebelumnya</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link"
                                                href="{{ $results->previousPageUrl() }}">← Sebelumnya</a></li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @foreach ($results->getUrlRange(1, $results->lastPage()) as $page => $url)
                                        @if ($page == $results->currentPage())
                                            <li class="page-item active"><span class="page-link">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item"><a class="page-link"
                                                    href="{{ $url }}">{{ $page }}</a></li>
                                        @endif
                                    @endforeach

                                    {{-- Next Page Link --}}
                                    @if ($results->hasMorePages())
                                        <li class="page-item"><a class="page-link"
                                                href="{{ $results->nextPageUrl() }}">Selanjutnya →</a></li>
                                    @else
                                        <li class="page-item disabled"><span class="page-link">Selanjutnya →</span></li>
                                    @endif
                                </ul>
                            </nav>
                        @endif

                    </div>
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

