<!DOCTYPE html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LMS') }} — @yield('title', 'Authentification')</title>

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400&display=swap" rel="stylesheet">

    <!-- CSS Vendor -->
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/edumall-icon.css') }}">

    <!-- CSS Main -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        /* ── Auth page layout ── */
        body { background-color: #f5f7fa; font-family: 'Montserrat', sans-serif; }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* Left panel */
        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, #031f42 0%, #0071dc 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
            position: relative;
            overflow: hidden;
        }
        .auth-left::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            top: -100px; right: -100px;
        }
        .auth-left::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: rgba(255,194,33,0.1);
            border-radius: 50%;
            bottom: -80px; left: -80px;
        }
        .auth-left .brand-logo img { max-width: 180px; margin-bottom: 50px; }
        .auth-left .brand-tagline {
            color: #fff;
            font-size: 32px;
            font-weight: 800;
            line-height: 1.3;
            text-align: center;
            margin-bottom: 20px;
            position: relative; z-index: 1;
        }
        .auth-left .brand-tagline span { color: #ffc221; }
        .auth-left .brand-desc {
            color: rgba(255,255,255,0.7);
            font-size: 15px;
            text-align: center;
            line-height: 1.8;
            max-width: 380px;
            position: relative; z-index: 1;
        }
        .auth-left .auth-illustration {
            margin-top: 50px;
            max-width: 340px;
            width: 100%;
            position: relative; z-index: 1;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .auth-left .auth-illustration img { width: 100%; display: block; }

        /* Stats strip */
        .auth-stats {
            display: flex;
            gap: 40px;
            margin-top: 50px;
            position: relative; z-index: 1;
        }
        .auth-stat { text-align: center; }
        .auth-stat strong { display: block; color: #ffc221; font-size: 24px; font-weight: 800; }
        .auth-stat span { color: rgba(255,255,255,0.7); font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }

        /* Right panel */
        .auth-right {
            width: 520px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
            background: #fff;
            overflow-y: auto;
            position: relative;
        }

        .auth-home-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f0f0;
            border-radius: 50%;
            color: #031f42;
            font-size: 16px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .auth-home-btn:hover {
            background: #0071dc;
            color: #fff;
            transform: translateX(-3px);
        }

        .auth-right .auth-form-wrap { width: 100%; max-width: 420px; }

        /* Form card header */
        .auth-form-header { text-align: center; margin-bottom: 35px; }
        .auth-form-header h1 {
            font-size: 28px; font-weight: 800;
            color: #031f42; margin-bottom: 10px;
        }
        .auth-form-header p { font-size: 14px; color: #666; margin: 0; }
        .auth-form-header p a {
            color: #0071dc; font-weight: 600;
            text-decoration: none;
        }
        .auth-form-header p a:hover { color: #ffc221; }

        /* Input group */
        .auth-field { margin-bottom: 20px; }
        .auth-field label {
            display: block; font-size: 13px; font-weight: 600;
            color: #031f42; margin-bottom: 8px; text-transform: capitalize;
        }
        .auth-field .form-control {
            height: 50px; background: #f8f8f8; border: 1.5px solid #f0f0f0;
            border-radius: 8px; font-size: 14px; padding: 0 18px;
            color: #252525; transition: all 0.25s ease; width: 100%;
        }
        .auth-field .form-control:focus {
            background: #fff; border-color: #0071dc;
            outline: none; box-shadow: 0 0 0 3px rgba(0,113,220,0.1);
        }
        .auth-field .form-control.is-invalid { border-color: #dc3545; }
        .auth-field .invalid-feedback {
            display: block; font-size: 12px; color: #dc3545; margin-top: 5px;
        }

        /* Input with icon */
        .auth-field .input-icon-wrap { position: relative; }
        .auth-field .input-icon-wrap .form-control { padding-left: 45px; }
        .auth-field .input-icon-wrap .field-icon {
            position: absolute; left: 15px; top: 50%;
            transform: translateY(-50%); color: #aaa; font-size: 15px;
        }

        /* Row for two fields side by side */
        .auth-field-row { display: flex; gap: 15px; }
        .auth-field-row .auth-field { flex: 1; }

        /* Remember me / Forgot */
        .auth-extras {
            display: flex; align-items: center;
            justify-content: space-between; margin-bottom: 25px;
        }
        .auth-extras .form-check { display: flex; align-items: center; gap: 8px; margin: 0; }
        .auth-extras .form-check input[type="checkbox"] { width: 16px; height: 16px; cursor: pointer; }
        .auth-extras .form-check label { font-size: 13px; color: #555; margin: 0; cursor: pointer; }
        .auth-extras a { font-size: 13px; color: #0071dc; font-weight: 500; text-decoration: none; }
        .auth-extras a:hover { color: #ffc221; }

        /* Terms checkbox */
        .auth-terms { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 25px; }
        .auth-terms input[type="checkbox"] { width: 16px; height: 16px; margin-top: 2px; flex-shrink: 0; cursor: pointer; }
        .auth-terms label { font-size: 13px; color: #555; margin: 0; line-height: 1.5; cursor: pointer; }
        .auth-terms label a { color: #0071dc; font-weight: 600; text-decoration: none; }
        .auth-terms label a:hover { color: #ffc221; }

        /* Submit button */
        .auth-submit {
            width: 100%; height: 52px; background: #0071dc;
            color: #fff; border: none; border-radius: 8px;
            font-size: 15px; font-weight: 700; font-family: 'Montserrat', sans-serif;
            cursor: pointer; transition: all 0.3s ease;
            text-transform: uppercase; letter-spacing: 1px;
        }
        .auth-submit:hover { background: #ffc221; color: #031f42; transform: translateY(-1px); box-shadow: 0 8px 25px rgba(0,113,220,0.3); }

        /* Alert (session status) */
        .auth-alert {
            background: #d4edda; color: #155724; border: 1px solid #c3e6cb;
            border-radius: 8px; padding: 12px 16px; font-size: 13px;
            margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
        }

        /* Error message */
        .auth-error {
            background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;
            border-radius: 8px; padding: 12px 16px; font-size: 13px;
            margin-bottom: 20px;
        }

        /* Divider */
        .auth-divider {
            display: flex; align-items: center; gap: 15px; margin: 25px 0;
        }
        .auth-divider hr { flex: 1; border: none; border-top: 1px solid #eee; margin: 0; }
        .auth-divider span { font-size: 12px; color: #aaa; text-transform: uppercase; letter-spacing: 1px; white-space: nowrap; }

        /* Role selector */
        .role-selector { display: flex; gap: 10px; margin-bottom: 20px; }
        .role-option { flex: 1; }
        .role-option input[type="radio"] { display: none; }
        .role-option label {
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; gap: 8px; padding: 14px 10px;
            border: 2px solid #eee; border-radius: 8px; cursor: pointer;
            transition: all 0.25s ease; font-size: 13px; font-weight: 600;
            color: #555; text-align: center;
        }
        .role-option label i { font-size: 22px; color: #aaa; transition: color 0.25s; }
        .role-option input:checked + label {
            border-color: #0071dc; color: #0071dc; background: rgba(0,113,220,0.05);
        }
        .role-option input:checked + label i { color: #0071dc; }
        .role-option label:hover { border-color: #0071dc; }

        /* Responsive */
        @media (max-width: 991px) {
            .auth-left { display: none; }
            .auth-right { width: 100%; padding: 40px 25px; }
            .auth-home-btn { top: 15px; left: 15px; }
        }
        @media (max-width: 480px) {
            .auth-field-row { flex-direction: column; gap: 0; }
            .auth-right { padding: 50px 20px 30px 20px; }
            .auth-home-btn { top: 15px; left: 15px; }
        }

        /* EduRéussite Logo Styles */
        .edu-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            font-weight: 700;
            color: #031f42;
        }

        .edu-logo-shield {
            position: relative;
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #0071dc 0%, #004fab 100%);
            border-radius: 8px 8px 12px 12px;
            box-shadow: 0 4px 12px rgba(0, 113, 220, 0.3);
        }

        .edu-logo-shield::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 50%;
            background: linear-gradient(180deg, rgba(255,255,255,0.3) 0%, transparent 100%);
            border-radius: 8px 8px 0 0;
        }

        .edu-logo-text {
            font-size: 18px;
            color: #031f42;
            white-space: nowrap;
        }

        .edu-logo-lg {
            flex-direction: column;
            gap: 20px;
        }

        .edu-logo-lg .edu-logo-shield {
            width: 100px;
            height: 100px;
            box-shadow: 0 8px 24px rgba(0, 113, 220, 0.4);
        }

        .edu-logo-lg .edu-logo-text {
            font-size: 32px;
            color: #ffffff;
            font-weight: 800;
        }

        .edu-logo-sm .edu-logo-shield {
            width: 36px;
            height: 36px;
        }

        .edu-logo-sm .edu-logo-text {
            font-size: 14px;
        }
    </style>
</head>
<body @if(request()->routeIs('student.*', 'instructor.*')) class="dashboard-page dashboard-nav-fixed" @endif>

@if(request()->routeIs('student.*', 'instructor.*', 'courses.browse', 'courses.show', 'courses.content.*'))
    <!-- Dashboard Content -->
    {{ $slot ?? '' }}
    @hasSection('content')
        @yield('content')
    @endif
@else
    <!-- Auth Layout -->
    <div class="auth-wrapper">
        <!-- Left decorative panel -->
        {{-- <div class="auth-left">
            <div class="brand-logo">
                <div class="edu-logo edu-logo-lg">
                    <div class="edu-logo-shield"></div>
                    <span class="edu-logo-text">ER</span>
                </div>
            </div>

            <div class="brand-tagline">
                Apprenez. Grandissez.<br><span>Réussissez.</span>
            </div>
            <p class="brand-desc">
                Accédez à des centaines de cours en ligne, suivez votre progression
                et obtenez des certificats reconnus.
            </p>

            <div class="auth-illustration">
                <img src="{{ asset('assets/images/banner-image-laptop.png') }}" alt="Illustration">
            </div>

            <div class="auth-stats">
                <div class="auth-stat">
                    <strong>500+</strong>
                    <span>Cours</span>
                </div>
                <div class="auth-stat">
                    <strong>12K+</strong>
                    <span>Étudiants</span>
                </div>
                <div class="auth-stat">
                    <strong>200+</strong>
                    <span>Instructeurs</span>
                </div>
            </div>
        </div> --}}

        <!-- Right form panel -->
        <div class="auth-right">
            <a href="{{ url('/') }}" class="auth-home-btn" title="Back to Home">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="auth-form-wrap">
                {{ $slot ?? '' }}
                @hasSection('content')
                    @yield('content')
                @endif
            </div>
        </div>
    </div>
@endif

<!-- JS Vendor -->
<script src="{{ asset('assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
