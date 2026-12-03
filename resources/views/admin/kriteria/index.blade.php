@extends('layouts.admin')
@section('title', 'Kriteria - FDSS Intervensi Stunting')

@section('content')

    <div class="pagetitle">
        <h1>Kriteria</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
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
                                <a href="{{ route('admin.criteria.export-excel') }}" class="btn btn-sm btn-success me-1">
                                    <i class="bi bi-file-earmark-excel"></i> Excel
                                </a>
                                <a href="{{ route('admin.criteria.export-pdf') }}" class="btn btn-sm btn-danger me-1">
                                    <i class="bi bi-file-earmark-pdf"></i> PDF
                                </a>
                                <a href="{{ route('admin.criteria.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg"></i>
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
                                        <th>Aksi</th>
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
                                            <td>
                                                <a href="{{ route('admin.criteria.edit', $item->id) }}"
                                                    class="btn btn-outline-warning btn-sm">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button class="btn btn-outline-danger btn-sm"
                                                    onclick="deleteCriteria({{ $item->id }})">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Tidak ada data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                @if ($criteria->isNotEmpty())
                                    <tfoot>
                                        <tr>
                                            <th colspan="4" class="text-center">Total</th>
                                            <th>{{ rtrim(rtrim(number_format($totalWeight, 2, '.', ''), '0'), '.') }}</th>
                                            <th>{{ number_format($totalWeight > 0 ? 1 : 0, 2) }}</th>
                                            <th></th>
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

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            function deleteCriteria(id) {
                Swal.fire({
                    title: 'Hapus Kriteria?',
                    text: 'Data yang dihapus tidak bisa dikembalikan',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + id).submit();
                    }
                });
            }

            // Show success alert
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    confirmButtonText: 'OK'
                });
            @endif
        </script>
    @endpush

    <!-- Hidden delete forms -->
    @foreach ($criteria as $item)
        <form id="delete-form-{{ $item->id }}" action="{{ route('admin.criteria.destroy', $item->id) }}" method="POST"
            style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

@endsection
