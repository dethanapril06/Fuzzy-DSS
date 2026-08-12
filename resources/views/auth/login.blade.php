@extends('layouts.auth')

@section('title', 'Masuk - Fuzzy DSS Intervensi Stunting')

@section('content')

    <div class="auth-card text-center">

        <!-- Logo & Branding -->
        <a href="{{ url('/') }}" class="auth-brand">
            <img src="{{ asset('template/assets/img/logo.png') }}" alt="Logo" style="max-height: 32px;" onerror="this.style.display='none'">
            <span>Fuzzy DSS</span>
        </a>

        <!-- Header Icon & Title -->
        <div class="d-flex flex-column align-items-center">
            <div class="auth-icon-badge">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h1 class="auth-title">Masuk ke Sistem</h1>
            <p class="auth-subtitle">Masukkan email dan password Anda untuk mengakses dashboard.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show text-start py-2 px-3 mb-3 small" role="alert">
                <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
            @csrf

            <!-- Email Field -->
            <div class="custom-form-group">
                <label for="yourEmail" class="custom-form-label">Email</label>
                <div class="custom-input-group">
                    <i class="bi bi-envelope input-icon-left"></i>
                    <input type="email" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="yourEmail"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
                        required
                        autofocus>
                </div>
                @error('email')
                    <div class="invalid-feedback d-block text-start small mt-1">
                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="custom-form-group">
                <label for="yourPassword" class="custom-form-label">Password</label>
                <div class="custom-input-group">
                    <i class="bi bi-lock input-icon-left"></i>
                    <input type="password" name="password"
                        class="form-control has-toggle @error('password') is-invalid @enderror"
                        id="yourPassword"
                        placeholder="••••••••"
                        required>
                    <button type="button" class="btn-toggle-password" id="togglePasswordBtn" title="Tampilkan/Sembunyikan Password" tabindex="-1">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block text-start small mt-1">
                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="mt-4">
                <button class="btn-auth-submit" type="submit">
                    <span>Masuk Sekarang</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </div>
        </form>

        <!-- Back to Home Link -->
        <div>
            <a href="{{ url('/') }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passwordInput = document.getElementById('yourPassword');
        const toggleIcon = document.getElementById('toggleIcon');

        if (toggleBtn && passwordInput && toggleIcon) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                toggleIcon.classList.toggle('bi-eye', !isPassword);
                toggleIcon.classList.toggle('bi-eye-slash', isPassword);
            });
        }
    });
</script>
@endpush
