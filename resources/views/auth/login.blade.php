@extends('layouts.auth')

@section('title', 'Login - FDSS Intervensi Stunting')

@section('content')

    <div class="card mb-3">

        <div class="card-body">

            <div class="pb-2">
                <h5 class="card-title text-center pb-0 fs-4">Login</h5>
                <p class="text-center small">Masukan email dan password anda untuk login</p>
            </div>

            <form class="row g-3 needs-validation" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="col-12">
                    <label for="yourEmail" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        id="yourEmail" value="{{ old('email') }}">
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="yourPassword" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                        id="yourPassword">
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <button class="btn btn-primary w-100" type="submit">Login</button>
                </div>
            </form>

        </div>
    </div>

@endsection
