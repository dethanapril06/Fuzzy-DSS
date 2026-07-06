@extends('layouts.admin')
@section('title', 'Edit Skala Linguistik - FDSS Intervensi Stunting')

@section('content')

    <div class="pagetitle">
        <h1>Edit Skala Linguistik</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.linguistic-scales.index') }}">Skala Linguistik</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Form Edit Skala Linguistik</h5>

                        <form action="{{ route('admin.linguistic-scales.update', $scale->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <label for="name" class="col-md-4 col-lg-3 col-form-label">Nama Skala</label>
                                <div class="col-md-8 col-lg-9">
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" id="name"
                                        placeholder="Contoh: Sangat Rendah" value="{{ old('name', $scale->name) }}">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="code" class="col-md-4 col-lg-3 col-form-label">Kode</label>
                                <div class="col-md-8 col-lg-9">
                                    <input type="text" name="code"
                                        class="form-control @error('code') is-invalid @enderror" id="code"
                                        placeholder="Contoh: SR" value="{{ old('code', $scale->code) }}" maxlength="5">
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="lower_bound" class="col-md-4 col-lg-3 col-form-label">Batas Bawah</label>
                                <div class="col-md-8 col-lg-9">
                                    <input type="number" name="lower_bound"
                                        class="form-control @error('lower_bound') is-invalid @enderror" id="lower_bound"
                                        placeholder="0.0" step="0.01" min="0" max="1"
                                        value="{{ old('lower_bound', $scale->lower_bound) }}">
                                    @error('lower_bound')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="middle_point" class="col-md-4 col-lg-3 col-form-label">Titik Tengah</label>
                                <div class="col-md-8 col-lg-9">
                                    <input type="number" name="middle_point"
                                        class="form-control @error('middle_point') is-invalid @enderror" id="middle_point"
                                        placeholder="0.5" step="0.01" min="0" max="1"
                                        value="{{ old('middle_point', $scale->middle_point) }}">
                                    @error('middle_point')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="upper_bound" class="col-md-4 col-lg-3 col-form-label">Batas Atas</label>
                                <div class="col-md-8 col-lg-9">
                                    <input type="number" name="upper_bound"
                                        class="form-control @error('upper_bound') is-invalid @enderror" id="upper_bound"
                                        placeholder="1.0" step="0.01" min="0" max="1"
                                        value="{{ old('upper_bound', $scale->upper_bound) }}">
                                    @error('upper_bound')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-8 col-lg-9 offset-md-4 offset-lg-3">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="{{ route('admin.linguistic-scales.index') }}" class="btn btn-secondary">Batal</a>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
