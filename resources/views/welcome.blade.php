<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Selamat Datang - Fuzzy DSS Intervensi Stunting</title>
    <meta content="Sistem Pendukung Keputusan Intervensi Stunting Prioritas Menggunakan Metode Logika Fuzzy" name="description">
    <meta content="fuzzy dss, stunting, spk stunting, logika fuzzy" name="keywords">

    <!-- Favicons -->
    <link href="{{ asset('template/assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('template/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Open+Sans:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('template/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{ asset('template/assets/css/style.css') }}" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4154f1;
            --primary-dark: #012970;
            --primary-light: #f6f9ff;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            overflow-x: hidden;
            background-color: #f8fafc;
        }

        /* Transparent Header */
        #header.welcome-header {
            background: transparent !important;
            box-shadow: none !important;
            border-bottom: 1px solid transparent;
            transition: all 0.3s ease-in-out;
            height: 75px;
            padding: 0 1.5rem;
        }

        #header.welcome-header.header-scrolled {
            background: rgba(255, 255, 255, 0.92) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 4px 20px rgba(1, 41, 112, 0.08) !important;
            border-bottom: 1px solid rgba(230, 235, 245, 0.8);
            height: 65px;
        }

        .welcome-header .logo span {
            font-size: 24px;
            font-weight: 800;
            color: #012970;
            font-family: 'Nunito', sans-serif;
            letter-spacing: -0.5px;
        }

        .welcome-header .logo-badge {
            background: #eef2ff;
            color: #4154f1;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            margin-left: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            padding-top: 90px;
            padding-bottom: 50px;
            background: linear-gradient(135deg, #f8faff 0%, #eef4ff 50%, #f3f6fc 100%);
            overflow: hidden;
        }

        /* Ambient Glow Blobs for Desktop */
        .hero-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 1;
            opacity: 0.45;
            pointer-events: none;
        }

        .hero-glow-1 {
            width: 450px;
            height: 450px;
            background: rgba(65, 84, 241, 0.25);
            top: -100px;
            left: -100px;
        }

        .hero-glow-2 {
            width: 350px;
            height: 350px;
            background: rgba(46, 202, 106, 0.2);
            bottom: -50px;
            right: 10%;
        }

        .hero-content-container {
            position: relative;
            z-index: 5;
        }

        /* Left Image Presentation (Desktop) */
        .hero-image-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
            max-width: 520px;
        }

        .hero-img-card {
            position: relative;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(1, 41, 112, 0.22);
            border: 5px solid #ffffff;
            transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.4s ease;
            background: #fff;
        }

        .hero-img-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 30px 60px -15px rgba(1, 41, 112, 0.28);
        }

        .hero-img-card img {
            width: 100%;
            height: 440px;
            object-fit: cover;
            object-position: center;
            display: block;
            transition: transform 0.6s ease;
        }

        .hero-img-card:hover img {
            transform: scale(1.03);
        }

        /* Floating Accent Badges */
        .floating-badge {
            position: absolute;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-radius: 16px;
            padding: 12px 18px;
            box-shadow: 0 15px 30px rgba(1, 41, 112, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 6;
            animation: float 4s ease-in-out infinite;
        }

        .floating-badge.badge-top-left {
            top: 25px;
            left: -20px;
            animation-delay: 0s;
        }

        .floating-badge.badge-bottom-right {
            bottom: 25px;
            right: -20px;
            animation-delay: 2s;
        }

        .floating-badge .badge-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .floating-badge .badge-icon.blue {
            background: #eef2ff;
            color: #4154f1;
        }

        .floating-badge .badge-icon.green {
            background: #e8f8f0;
            color: #198754;
        }

        .floating-badge .badge-text h6 {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
            color: #012970;
        }

        .floating-badge .badge-text span {
            font-size: 11px;
            color: #6c757d;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-8px);
            }
        }

        /* Right Column Typography & Content */
        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(65, 84, 241, 0.08);
            color: #4154f1;
            font-size: 13px;
            font-weight: 700;
            padding: 8px 18px;
            border-radius: 50px;
            margin-bottom: 1.25rem;
            border: 1px solid rgba(65, 84, 241, 0.15);
        }

        .hero-title {
            color: #012970;
            font-size: clamp(2.1rem, 3.4vw, 2.9rem);
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.5px;
            font-family: 'Nunito', sans-serif;
            margin-bottom: 1.25rem;
        }

        .hero-title .text-highlight {
            background: linear-gradient(135deg, #4154f1 0%, #29379d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-desc {
            font-size: 1.05rem;
            line-height: 1.75;
            color: #556377;
            margin-bottom: 2rem;
        }

        /* Button & Actions */
        .btn-hero-primary {
            background: linear-gradient(135deg, #4154f1 0%, #2a3cd6 100%);
            color: #fff;
            border: none;
            padding: 14px 34px;
            font-weight: 700;
            font-size: 15px;
            border-radius: 50px;
            box-shadow: 0 10px 25px rgba(65, 84, 241, 0.35);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-hero-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(65, 84, 241, 0.45);
            color: #fff;
        }

        .btn-hero-outline {
            background: rgba(255, 255, 255, 0.85);
            color: #012970;
            border: 1.5px solid #dce4f2;
            padding: 14px 28px;
            font-weight: 600;
            font-size: 15px;
            border-radius: 50px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-hero-outline:hover {
            background: #ffffff;
            border-color: #4154f1;
            color: #4154f1;
            transform: translateY(-2px);
        }

        /* Mini Features List */
        .feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #4154f1;
        }

        .feature-item i {
            font-size: 18px;
            color: #198754;
        }

        /* ====================================================
           MOBILE RESPONSIVE MODE (IMAGE BLURRED AS BACKGROUND)
           ==================================================== */
        .mobile-hero-bg {
            display: none;
        }

        @media (max-width: 991.98px) {
            /* Mobile Blurred Background */
            .hero-section {
                background: #0f172a;
                padding-top: 100px;
                padding-bottom: 60px;
            }

            .hero-glow {
                display: none;
            }

            .mobile-hero-bg {
                display: block;
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                z-index: 1;
                overflow: hidden;
            }

            .mobile-hero-bg-img {
                position: absolute;
                inset: -20px;
                background: url('{{ asset('image/hero.jpeg') }}') center center / cover no-repeat;
                filter: blur(10px);
                -webkit-filter: blur(10px);
                transform: scale(1.1);
            }

            .mobile-hero-bg-overlay {
                position: absolute;
                inset: 0;
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.85) 0%, rgba(255, 255, 255, 0.94) 100%);
            }

            /* Hide Desktop Image Column on Mobile */
            .desktop-image-col {
                display: none !important;
            }

            /* Right Column transformed into Glass Card on Mobile */
            .mobile-content-card {
                background: rgba(255, 255, 255, 0.88);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border-radius: 24px;
                padding: 32px 24px;
                box-shadow: 0 15px 35px rgba(1, 41, 112, 0.12);
                border: 1px solid rgba(255, 255, 255, 0.8);
                text-align: center;
            }

            .hero-tag {
                margin: 0 auto 1rem auto;
            }

            .hero-desc {
                margin-bottom: 1.5rem;
            }

            .hero-actions {
                justify-content: center;
            }

            .features-wrapper {
                justify-content: center !important;
            }
        }
    </style>
</head>

<body>

    <!-- Transparent Navbar Header -->
    <header id="header" class="header fixed-top d-flex align-items-center welcome-header">
        <div class="d-flex align-items-center justify-content-between container">
            <a href="{{ url('/') }}" class="logo d-flex align-items-center">
                <img src="{{ asset('template/assets/img/logo.png') }}" alt="Logo" class="me-2" style="max-height: 32px;" onerror="this.style.display='none'">
                <span>Fuzzy DSS</span>
            </a>

            <nav class="header-nav ms-auto">
                <ul class="d-flex align-items-center list-unstyled mb-0 gap-2">
                    @auth
                        @if (auth()->user()->role == 'admin')
                            <li class="nav-item">
                                <a class="btn btn-hero-primary py-2 px-3 fs-6" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i>
                                    <span class="d-none d-sm-inline">Dashboard Admin</span>
                                </a>
                            </li>
                        @elseif(auth()->user()->role == 'kepala_desa')
                            <li class="nav-item">
                                <a class="btn btn-hero-primary py-2 px-3 fs-6" href="{{ route('kepala_desa.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i>
                                    <span class="d-none d-sm-inline">Dashboard Kades</span>
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="btn btn-hero-primary py-2 px-3 fs-6" href="{{ url('/home') }}">
                                    <i class="bi bi-speedometer2"></i>
                                    <span class="d-none d-sm-inline">Dashboard</span>
                                </a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item">
                            <a class="btn btn-hero-primary py-2 px-4 fs-6" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>Masuk</span>
                            </a>
                        </li>
                    @endauth
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Hero Section -->
    <main id="main" class="p-0 m-0">
        <section class="hero-section">
            <!-- Mobile Blurred Image Background -->
            <div class="mobile-hero-bg">
                <div class="mobile-hero-bg-img"></div>
                <div class="mobile-hero-bg-overlay"></div>
            </div>

            <!-- Desktop Ambient Background Blobs -->
            <div class="hero-glow hero-glow-1"></div>
            <div class="hero-glow hero-glow-2"></div>

            <div class="container hero-content-container">
                <div class="row align-items-center g-4 g-lg-5">
                    
                    <!-- Left Column: Gambar (Desktop) -->
                    <div class="col-lg-6 desktop-image-col text-center">
                        <div class="hero-image-wrapper">
                            
                            <!-- Floating Badge Top Left -->
                            <div class="floating-badge badge-top-left">
                                <div class="badge-icon blue">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <div class="badge-text text-start">
                                    <h6>Logika Fuzzy</h6>
                                    <span>Keputusan Akurat</span>
                                </div>
                            </div>

                            <!-- Image Card -->
                            <div class="hero-img-card">
                                <img src="{{ asset('image/hero.jpeg') }}" alt="Ilustrasi Intervensi Stunting" class="img-fluid">
                            </div>

                            <!-- Floating Badge Bottom Right -->
                            <div class="floating-badge badge-bottom-right">
                                <div class="badge-icon green">
                                    <i class="bi bi-graph-up-arrow"></i>
                                </div>
                                <div class="badge-text text-start">
                                    <h6>Prioritas Tepat</h6>
                                    <span>Intervensi Efektif</span>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Right Column: Keterangan & Aksi -->
                    <div class="col-lg-6">
                        <div class="mobile-content-card text-start">
                            
                            <div class="hero-tag">
                                <i class="bi bi-stars"></i>
                                <span>Decision Support System</span>
                            </div>

                            <h1 class="hero-title">
                                Intervensi Stunting Prioritas Menggunakan Metode <span class="text-highlight">Logika Fuzzy</span>
                            </h1>

                            <p class="hero-desc">
                                Platform digital cerdas untuk mendukung pengambilan keputusan strategis penanganan stunting. Memberikan rekomendasi intervensi prioritas secara objektif, terukur, dan tepat sasaran.
                            </p>

                            <!-- Call to Action Buttons -->
                            <div class="d-flex flex-wrap gap-3 hero-actions mb-4">
                                @auth
                                    @if (auth()->user()->role == 'admin')
                                        <a href="{{ route('admin.dashboard') }}" class="btn-hero-primary">
                                            <i class="bi bi-speedometer2"></i>
                                            <span>Buka Dashboard Admin</span>
                                        </a>
                                    @elseif(auth()->user()->role == 'kepala_desa')
                                        <a href="{{ route('kepala_desa.dashboard') }}" class="btn-hero-primary">
                                            <i class="bi bi-speedometer2"></i>
                                            <span>Buka Dashboard Kepala Desa</span>
                                        </a>
                                    @else
                                        <a href="{{ url('/home') }}" class="btn-hero-primary">
                                            <i class="bi bi-speedometer2"></i>
                                            <span>Buka Dashboard</span>
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn-hero-primary">
                                        <i class="bi bi-box-arrow-in-right"></i>
                                        <span>Login Sekarang</span>
                                    </a>
                                @endauth
                            </div>

                            <!-- Feature Points -->
                            <div class="d-flex flex-wrap gap-4 pt-2 border-top border-light-subtle features-wrapper">
                                <div class="feature-item">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Perhitungan Fuzzy Akurat</span>
                                </div>
                                <div class="feature-item">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Penetapan Prioritas Sasaran</span>
                                </div>
                                <div class="feature-item">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Laporan & Analisis Cepat</span>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <!-- Vendor JS Files -->
    <script src="{{ asset('template/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Header Scroll Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const header = document.getElementById('header');
            
            function toggleHeaderScrolled() {
                if (window.scrollY > 20) {
                    header.classList.add('header-scrolled');
                } else {
                    header.classList.remove('header-scrolled');
                }
            }

            window.addEventListener('scroll', toggleHeaderScrolled);
            toggleHeaderScrolled();
        });
    </script>

</body>

</html>
