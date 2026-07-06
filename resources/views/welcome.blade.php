<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Selamat Datang - Fuzzy DSS Intervensi Stunting</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="{{ asset('template/assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('template/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('template/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{ asset('template/assets/css/style.css') }}" rel="stylesheet">

    <style>
        .hero-section {
            background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('{{ asset('template/assets/img/hero-bg.jpg') }}') center center no-repeat;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 80px;
            /* Fix for fixed header overlapping content */
        }

        .hero-title {
            color: #012970;
            font-weight: 700;
        }
    </style>
</head>

<body>

    <header id="header" class="header fixed-top d-flex align-items-center">
        <div class="d-flex align-items-center justify-content-between container">
            <a href="{{ url('/') }}" class="logo d-flex align-items-center">
                <span class="d-none d-lg-block">Fuzzy DSS</span>
            </a>
            <nav class="header-nav ms-auto">
                <ul class="d-flex align-items-center">
                    @auth
                        @if (auth()->user()->role == 'admin')
                            <li class="nav-item">
                                <a class="nav-link nav-icon" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                            </li>
                        @elseif(auth()->user()->role == 'kepala_desa')
                            <li class="nav-item">
                                <a class="nav-link nav-icon" href="{{ route('kepala_desa.dashboard') }}">Dashboard Kepala
                                    Desa</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link nav-icon" href="{{ url('/home') }}">Dashboard</a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item">
                            <a class="btn btn-primary ms-3" href="{{ route('login') }}">Masuk</a>
                        </li>
                    @endauth
                </ul>
            </nav>
        </div>
    </header>

    <main id="main" class="main p-0 m-0">
        <section class="hero-section">
            <div class="container text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-8 d-flex flex-column align-items-center justify-content-center">
                        <h1 class="hero-title display-4 mb-3">Sistem Pendukung Keputusan</h1>
                        <h2 class="h3 text-muted mb-4">Intervensi Stunting Prioritas Menggunakan
                            Metode<br><strong>Logika Fuzzy</strong></h2>
                        <p class="lead mb-3 w-75">
                            Platform digital untuk membantu pengambilan keputusan strategis dalam penanganan stunting
                            secara efektif, efisien, dan tepat sasaran.
                        </p>

                        <div class="d-flex justify-content-center gap-3">
                            @auth
                                @if (auth()->user()->role == 'admin')
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="btn btn-primary btn-lg rounded-pill px-3 shadow">
                                        <i class="bi bi-speedometer2 me-2"></i> Dashboard Admin
                                    </a>
                                @elseif(auth()->user()->role == 'kepala_desa')
                                    <a href="{{ route('kepala_desa.dashboard') }}"
                                        class="btn btn-primary btn-lg rounded-pill px-5 shadow">
                                        <i class="bi bi-speedometer2 me-2"></i> Dashboard Kepala Desa
                                    </a>
                                @else
                                    <a href="{{ url('/home') }}" class="btn btn-primary btn-lg rounded-pill px-5 shadow">
                                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-lg rounded-pill px-5 shadow">
                                    <i class="bi bi-box-arrow-in-right me-2"></i> Login Sekarang
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Vendor JS Files -->
    <script src="{{ asset('template/assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/chart.js/chart.umd.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/echarts/echarts.min.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/quill/quill.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/php-email-form/validate.js') }}"></script>

    <!-- Template Main JS File -->
    <script src="{{ asset('template/assets/js/main.js') }}"></script>

</body>

</html>
