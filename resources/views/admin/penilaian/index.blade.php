@extends('layouts.admin')
@section('title', 'Penilaian - FDSS Intervensi Stunting')

@section('content')

    <div class="pagetitle">
        <h1>Penilaian Alternatif</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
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
                            <strong>Petunjuk:</strong> Pilih skala linguistik dari dropdown di setiap cell untuk mengisi
                            penilaian alternatif terhadap kriteria.
                            Perubahan akan disimpan secara otomatis.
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
                                                    <select class="form-select form-select-sm assessment-dropdown"
                                                        data-alt-id="{{ $alt->id }}"
                                                        data-crit-id="{{ $crit->id }}">
                                                        <option value="">-- Pilih --</option>
                                                        @foreach ($scales as $scale)
                                                            <option value="{{ $scale->id }}"
                                                                @if (isset($assessmentMatrix[$alt->id . '_' . $crit->id]) && $assessmentMatrix[$alt->id . '_' . $crit->id] == $scale->id) selected @endif>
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
            // Handle dropdown change
            document.querySelectorAll('.assessment-dropdown').forEach(dropdown => {
                dropdown.addEventListener('change', function() {
                    const altId = this.getAttribute('data-alt-id');
                    const critId = this.getAttribute('data-crit-id');
                    const scaleId = this.value;

                    if (!scaleId) {
                        return; // Jangan simpan jika tidak ada pilihan
                    }

                    // Show loading
                    this.disabled = true;
                    const originalText = this.innerHTML;

                    // Send AJAX request
                    fetch('{{ route('admin.assessments.updateMatrix') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content')
                            },
                            body: JSON.stringify({
                                alternative_id: altId,
                                criteria_id: critId,
                                linguistic_scale_id: scaleId
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            this.disabled = false;
                            if (data.success) {
                                // Show success notification
                                const altCode = document.querySelector(
                                    `select[data-alt-id="${altId}"][data-crit-id="${critId}"] option[value="${scaleId}"]`
                                ).textContent;

                                // Optional: Show brief toast notification
                                console.log('Penilaian berhasil disimpan');
                            }
                        })
                        .catch(error => {
                            this.disabled = false;
                            console.error('Error:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: 'Terjadi kesalahan saat menyimpan penilaian',
                                confirmButtonText: 'OK'
                            });
                        });
                });
            });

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
