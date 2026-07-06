@extends('layouts.kades')
@section('title', 'Skala Linguistik - FDSS Intervensi Stunting')

@section('content')
    <div class="pagetitle">
        <h1>Skala Linguistik</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('kepala_desa.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Skala Linguistik</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title">Daftar Skala Linguistik</h5>
                            <div>
                                <a href="{{ route('kepala_desa.linguistic-scales.export-excel') }}" class="btn btn-sm btn-success me-1">
                                    <i class="bi bi-file-earmark-excel"></i> Excel
                                </a>
                                <a href="{{ route('kepala_desa.linguistic-scales.export-pdf') }}" class="btn btn-sm btn-danger">
                                    <i class="bi bi-file-earmark-pdf"></i> PDF
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive">

                            <!-- Table with stripped rows -->
                            <table class="table table-bordered table-striped datatable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Kode</th>
                                        <th>Batas Bawah</th>
                                        <th>Titik Tengah</th>
                                        <th>Batas Atas</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($scales as $scale)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $scale->name }}</td>
                                            <td><span class="badge bg-info">{{ $scale->code }}</span></td>
                                            <td>{{ $scale->lower_bound }}</td>
                                            <td>{{ $scale->middle_point }}</td>
                                            <td>{{ $scale->upper_bound }}</td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Tidak ada data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <!-- End Table with stripped rows -->
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>


@endsection

