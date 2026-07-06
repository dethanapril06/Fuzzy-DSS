@extends('layouts.kades')
@section('title', 'Alternatif - FDSS Intervensi Stunting')

@section('content')

    <div class="pagetitle">
        <h1>Alternatif</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('kepala_desa.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Alternatif</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title">Daftar Alternatif</h5>
                            <div>
                                <a href="{{ route('kepala_desa.alternatives.export-excel') }}" class="btn btn-sm btn-success me-1">
                                    <i class="bi bi-file-earmark-excel"></i> Excel
                                </a>
                                <a href="{{ route('kepala_desa.alternatives.export-pdf') }}" class="btn btn-sm btn-danger">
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
                                        <th>Kode</th>
                                        <th>Nama</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($alternatives as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><span class="badge bg-info">{{ $item->code }}</span></td>
                                            <td>{{ $item->name }}</td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">Tidak ada data</td>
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

