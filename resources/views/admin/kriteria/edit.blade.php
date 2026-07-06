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
                                <label for="weight_linguistic_scale_id" class="col-md-4 col-lg-3 col-form-label">Bobot</label>
                                <div class="col-md-8 col-lg-9">
                                    <select name="weight_linguistic_scale_id"
                                        class="form-select @error('weight_linguistic_scale_id') is-invalid @enderror"
                                        id="weight_linguistic_scale_id">
                                        <option value="">Pilih tingkat kepentingan</option>
                                        @foreach ($linguisticScales as $scale)
                                            <option value="{{ $scale->id }}"
                                                {{ (int) old('weight_linguistic_scale_id', $criteria->weight_linguistic_scale_id) === $scale->id ? 'selected' : '' }}>
                                                {{ $scale->code }} - {{ $scale->name }}
                                                ({{ rtrim(rtrim(number_format($scale->lower_bound, 2, '.', ''), '0'), '.') }},
                                                {{ rtrim(rtrim(number_format($scale->middle_point, 2, '.', ''), '0'), '.') }},
                                                {{ rtrim(rtrim(number_format($scale->upper_bound, 2, '.', ''), '0'), '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Bobot kriteria dihitung dari nilai linguistik TFN.</small>
                                    @error('weight_linguistic_scale_id')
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
