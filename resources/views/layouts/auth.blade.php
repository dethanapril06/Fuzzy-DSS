<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>@yield('title', 'Login - Fuzzy DSS Intervensi Stunting')</title>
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
            background: linear-gradient(135deg, #f8faff 0%, #eef4ff 50%, #f3f6fc 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            position: relative;
            padding: 20px 0;
        }

        /* Ambient Glow Blobs */
        .auth-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(90px);
            z-index: 0;
            opacity: 0.4;
            pointer-events: none;
        }

        .auth-glow-1 {
            width: 450px;
            height: 450px;
            background: rgba(65, 84, 241, 0.25);
            top: -100px;
            left: -100px;
        }

        .auth-glow-2 {
            width: 380px;
            height: 380px;
            background: rgba(46, 202, 106, 0.18);
            bottom: -50px;
            right: -50px;
        }

        .auth-wrapper {
            position: relative;
            z-index: 5;
            width: 100%;
            max-width: 460px;
            padding: 20px 15px;
            margin: auto;
        }

        /* Auth Card */
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 20px 45px -10px rgba(1, 41, 112, 0.14);
            padding: 2.25rem 2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .auth-brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            margin-bottom: 1.5rem;
        }

        .auth-brand span {
            font-size: 22px;
            font-weight: 800;
            color: #012970;
            font-family: 'Nunito', sans-serif;
            letter-spacing: -0.5px;
        }

        .auth-icon-badge {
            width: 54px;
            height: 54px;
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
            color: #4154f1;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 1rem;
            box-shadow: 0 4px 12px rgba(65, 84, 241, 0.12);
        }

        .auth-title {
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            color: #012970;
            font-size: 1.55rem;
            margin-bottom: 0.35rem;
        }

        .auth-subtitle {
            font-size: 0.88rem;
            color: #64748b;
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        /* Form Controls */
        .custom-form-group {
            margin-bottom: 1.25rem;
            text-align: start;
        }

        .custom-form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.4rem;
            display: block;
        }

        .custom-input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .custom-input-group .input-icon-left {
            position: absolute;
            left: 14px;
            color: #94a3b8;
            font-size: 1.1rem;
            pointer-events: none;
            z-index: 4;
            transition: color 0.2s ease;
        }

        .custom-input-group .form-control {
            border-radius: 12px;
            padding: 12px 14px 12px 42px;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
            font-size: 0.95rem;
            color: #1e293b;
            transition: all 0.25s ease;
            width: 100%;
        }

        .custom-input-group .form-control.has-toggle {
            padding-right: 42px;
        }

        .custom-input-group .form-control:focus {
            border-color: #4154f1;
            box-shadow: 0 0 0 3.5px rgba(65, 84, 241, 0.12);
            background: #fff;
        }

        .custom-input-group .form-control:focus + .input-icon-left {
            color: #4154f1;
        }

        .btn-toggle-password {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 1.15rem;
            cursor: pointer;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 4;
            transition: color 0.2s ease;
        }

        .btn-toggle-password:hover {
            color: #4154f1;
        }

        .btn-auth-submit {
            background: linear-gradient(135deg, #4154f1 0%, #2a3cd6 100%);
            color: #fff;
            border: none;
            padding: 13px 24px;
            font-weight: 700;
            font-size: 15px;
            border-radius: 12px;
            width: 100%;
            box-shadow: 0 10px 20px rgba(65, 84, 241, 0.3);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-auth-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 25px rgba(65, 84, 241, 0.4);
            color: #fff;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #64748b;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease;
            margin-top: 1.25rem;
        }

        .back-link:hover {
            color: #4154f1;
        }
    </style>
</head>

<body>

    <!-- Ambient Background Blobs -->
    <div class="auth-glow auth-glow-1"></div>
    <div class="auth-glow auth-glow-2"></div>

    <div class="auth-wrapper">
        @yield('content')
    </div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('template/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')

</body>

</html>
