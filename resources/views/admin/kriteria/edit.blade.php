@extends('layouts.admin')
@section('title', 'Edit Kriteria - FDSS Intervensi Stunting')

@section('content')

    <div class="pagetitle">
        <h1>Edit Kriteria</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.criteria.index') }}">Kriteria</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-8">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Form Edit Kriteria</h5>

                        <form action="{{ route('admin.criteria.update', $criteria->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <label for="name" class="col-md-4 col-lg-3 col-form-label">Nama Kriteria</label>
                                <div class="col-md-8 col-lg-9">
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" id="name"
                                        placeholder="Contoh: Umur Anak" value="{{ old('name', $criteria->name) }}">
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
                                        placeholder="Contoh: C1" value="{{ old('code', $criteria->code) }}" maxlength="5">
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="type" class="col-md-4 col-lg-3 col-form-label">Tipe</label>
                                <div class="col-md-8 col-lg-9">
                                    <select name="type" class="form-select @error('type') is-invalid @enderror"
                                        id="type">
                                        <option value="">Pilih Tipe</option>
                                        <option value="benefit"
                                            {{ old('type', $criteria->type) === 'benefit' ? 'selected' : '' }}>Benefit
                                            (Semakin Tinggi Semakin Baik)</option>
                                        <option value="cost"
                                            {{ old('type', $criteria->type) === 'cost' ? 'selected' : '' }}>Cost (Semakin
                                            Rendah Semakin Baik)</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="weight" class="col-md-4 col-lg-3 col-form-label">Bobot</label>
                                <div class="col-md-8 col-lg-9">
                                    <input type="number" name="weight"
                                        class="form-control @error('weight') is-invalid @enderror" id="weight"
                                        min="0.001" step="0.001" placeholder="Contoh: 7"
                                        value="{{ old('weight', $criteria->weight_text) }}">
                                    <small class="form-text text-muted">Bobot normalisasi dihitung otomatis: bobot kriteria / total semua bobot.</small>
                                    @error('weight')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-8 col-lg-9 offset-md-4 offset-lg-3">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="{{ route('admin.criteria.index') }}" class="btn btn-secondary">Batal</a>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
