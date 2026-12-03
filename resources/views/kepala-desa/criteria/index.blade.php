@extends('layouts.kades')
@section('title', 'Kriteria - FDSS Intervensi Stunting')

@section('content')

    <div class="pagetitle">
        <h1>Kriteria</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('kepala_desa.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Kriteria</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title">Daftar Kriteria</h5>
                            <div>
                                <a href="{{ route('kepala_desa.criteria.export-excel') }}" class="btn btn-sm btn-success me-1">
                                    <i class="bi bi-file-earmark-excel"></i> Excel
                                </a>
                                <a href="{{ route('kepala_desa.criteria.export-pdf') }}" class="btn btn-sm btn-danger">
                                    <i class="bi bi-file-earmark-pdf"></i> PDF
                                </a>
                            </div>
                        </div>

                        @php
                            $totalWeight = $criteria->sum(fn ($item) => (float) $item->weight);
                        @endphp

                        <div class="table-responsive">
                            <!-- Table with stripped rows -->
                            <table class="table table-bordered table-striped datatable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Kode</th>
                                        <th>Tipe</th>
                                        <th>Bobot</th>
                                        <th>Normalisasi Bobot</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($criteria as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td><span class="badge bg-info">{{ $item->code }}</span></td>
                                            <td>
                                                @if ($item->type === 'benefit')
                                                    <span class="badge bg-success">Benefit</span>
                                                @else
                                                    <span class="badge bg-warning">Cost</span>
                                                @endif
                                            </td>
                                            <td>{{ $item->weight_text }}</td>
                                            <td>{{ number_format($totalWeight > 0 ? (float) $item->weight / $totalWeight : 0, 2) }}</td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">Tidak ada data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                @if ($criteria->isNotEmpty())
                                    <tfoot>
                                        <tr>
                                            <th colspan="4" class="text-center">Total</th>
                                            <th>{{ rtrim(rtrim(number_format($totalWeight, 2, '.', ''), '0'), '.') }}</th>
                                            <th>{{ number_format($totalWeight > 0 ? 1 : 0, 2) }}</th>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                            <!-- End Table with stripped rows -->
                        </div>


                    </div>
                </div>

            </div>
        </div>
    </section>



@endsection

