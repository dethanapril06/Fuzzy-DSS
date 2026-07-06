@extends('layouts.admin')
@section('title', 'Edit Alternatif - FDSS Intervensi Stunting')

@section('content')

    <div class="pagetitle">
        <h1>Edit Alternatif</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.alternatives.index') }}">Alternatif</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-8">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Form Edit Alternatif</h5>

                        <form action="{{ route('admin.alternatives.update', $alternative->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <label for="name" class="col-md-4 col-lg-3 col-form-label">Nama Alternatif</label>
                                <div class="col-md-8 col-lg-9">
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" id="name"
                                        placeholder="Contoh: Anak A" value="{{ old('name', $alternative->name) }}">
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
                                        placeholder="Contoh: A1" value="{{ old('code', $alternative->code) }}"
                                        maxlength="5">
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="order" class="col-md-4 col-lg-3 col-form-label">Urutan</label>
                                <div class="col-md-8 col-lg-9">
                                    <input type="number" name="order"
                                        class="form-control @error('order') is-invalid @enderror" id="order"
                                        placeholder="Nomor urutan" min="1"
                                        value="{{ old('order', $alternative->order) }}">
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="description" class="col-md-4 col-lg-3 col-form-label">Deskripsi</label>
                                <div class="col-md-8 col-lg-9">
                                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="description"
                                        rows="3" placeholder="Keterangan tambahan">{{ old('description', $alternative->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-4 col-lg-3 col-form-label"></label>
                                <div class="col-md-8 col-lg-9">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                            value="1"
                                            {{ old('is_active', $alternative->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Aktif
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-8 col-lg-9 offset-md-4 offset-lg-3">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="{{ route('admin.alternatives.index') }}" class="btn btn-secondary">Batal</a>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
