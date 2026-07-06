@extends('layouts.admin')
@section('title', 'Skala Linguistik - FDSS Intervensi Stunting')

@section('content')
    <div class="pagetitle">
        <h1>Skala Linguistik</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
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
                                <a href="{{ route('admin.linguistic-scales.export-excel') }}" class="btn btn-sm btn-success me-1">
                                    <i class="bi bi-file-earmark-excel"></i> Excel
                                </a>
                                <a href="{{ route('admin.linguistic-scales.export-pdf') }}" class="btn btn-sm btn-danger me-1">
                                    <i class="bi bi-file-earmark-pdf"></i> PDF
                                </a>
                                <a href="{{ route('admin.linguistic-scales.create') }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-plus-lg"></i>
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
                                        <th>Aksi</th>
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
                                            <td>
                                                <a href="{{ route('admin.linguistic-scales.edit', $scale->id) }}"
                                                    class="btn btn-outline-warning btn-sm">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button class="btn btn-outline-danger btn-sm"
                                                    onclick="deleteScale({{ $scale->id }})">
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
            function deleteScale(id) {
                Swal.fire({
                    title: 'Hapus Skala Linguistik?',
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
    @foreach ($scales as $scale)
        <form id="delete-form-{{ $scale->id }}" action="{{ route('admin.linguistic-scales.destroy', $scale->id) }}"
            method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
@endsection
