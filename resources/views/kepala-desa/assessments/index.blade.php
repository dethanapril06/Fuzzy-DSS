@extends('layouts.kades')
@section('title', 'Penilaian - FDSS Intervensi Stunting')

@section('content')

    <div class="pagetitle">
        <h1>Penilaian Alternatif</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('kepala_desa.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Penilaian</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Matriks Penilaian Alternatif</h5>

                        <!-- Keterangan -->
                        <div class="alert alert-info mb-4">
                            <strong>Info:</strong> Anda dapat melihat penilaian alternatif terhadap kriteria yang telah diisi oleh admin.
                        </div>

                        <!-- Assessment Matrix Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th class="diagonal-header bg-light">
                                            <span class="label-left">Alternatif</span>
                                            <span class="label-right">Kriteria</span>
                                        </th>
                                        @foreach ($criteria as $c)
                                            <th class="text-center align-middle" style="min-width: 150px;">
                                                <small class="d-block text-muted">{{ $c->code }}</small>
                                                <small>{{ $c->name }}</small>
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($alternatives as $alt)
                                        <tr>
                                            <td class="bg-light fw-bold" style="min-width: 200px;">
                                                <small class="d-block text-muted">{{ $alt->code }}</small>
                                                <small>{{ $alt->name }}</small>
                                            </td>
                                            @foreach ($criteria as $crit)
                                                <td class="text-center align-middle" style="min-width: 150px;">
                                                    <select class="form-select form-select-sm assessment-dropdown" disabled
                                                        data-alt-id="{{ $alt->id }}"
                                                        data-crit-id="{{ $crit->id }}">
                                                        <option value="">-- Pilih --</option>
                                                        @foreach ($linguisticScales as $scale)
                                                            <option value="{{ $scale->id }}"
                                                                @if (isset($assessments[$alt->id . '-' . $crit->id]) && $assessments[$alt->id . '-' . $crit->id]->linguistic_scale_id == $scale->id) selected @endif>
                                                                {{ $scale->code }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- End Assessment Matrix Table -->

                    </div>
                </div>

            </div>
        </div>
    </section>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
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
        <style>
            .diagonal-header {
                position: relative;
                height: 80px;
                padding: 0 !important;
                overflow: hidden;
            }

            .diagonal-header::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(to top right, transparent 49%, #dee2e6 49%, #dee2e6 51%, transparent 51%);
                pointer-events: none;
            }

            .diagonal-header .label-left {
                position: absolute;
                bottom: 8px;
                left: 8px;
                font-size: 1rem;
                font-weight: bold;
                color: #333;
                text-transform: uppercase;
            }

            .diagonal-header .label-right {
                position: absolute;
                top: 8px;
                right: 8px;
                font-size: 1rem;
                font-weight: bold;
                color: #333;
                text-transform: uppercase;
            }
        </style>
    @endpush

@endsection

