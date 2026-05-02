@extends('layouts.guest')

@section('title', 'Tableau de Bord Étudiant')

@section('content')
<!-- Dashboard Nav Start -->
<div class="dashboard-nav offcanvas offcanvas-start" id="offcanvasDashboard">

    <!-- Dashboard Nav Wrapper Start -->
    <div class="dashboard-nav__wrapper">
        <!-- Dashboard Nav Header Start -->
        <div class="offcanvas-header dashboard-nav__header dashboard-nav-header">

            <div class="dashboard-nav__toggle d-xl-none">
                <button class="toggle-close" data-bs-dismiss="offcanvas"><i class="fas fa-times"></i></button>
            </div>

            <div class="dashboard-nav__logo">
                <a class="logo" href="{{ route('student.dashboard') }}">
                    <img src="{{ asset('assets/images/dark-logo.png') }}" alt="Logo" width="148" height="62">
                </a>
            </div>

        </div>
        <!-- Dashboard Nav Header End -->

        <!-- Dashboard Nav Content Start -->
        <div class="offcanvas-body dashboard-nav__content navScroll">

            <!-- Dashboard Nav Menu Start -->
            <div class="dashboard-nav__menu">
                <ul class="dashboard-nav__menu-list">
                    <li>
                        <a href="{{ route('student.dashboard') }}">
                            <i class="edumi edumi-layers"></i>
                            <span class="text">Tableau de Bord</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="edumi edumi-follower"></i>
                            <span class="text">Mon Profil</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('courses.browse') }}">
                            <i class="edumi edumi-open-book"></i>
                            <span class="text">Mes Cours</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('student.progress.index') }}">
                            <i class="edumi edumi-chart-line"></i>
                            <span class="text">Mes Progrès</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="edumi edumi-heart"></i>
                            <span class="text">Liste de Souhaits</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="edumi edumi-star"></i>
                            <span class="text">Mes Avis</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="edumi edumi-help"></i>
                            <span class="text">Quiz en Cours</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="edumi edumi-shopping-cart"></i>
                            <span class="text">Historique d'Achat</span>
                        </a>
                    </li>
                </ul>
                <ul class="dashboard-nav__menu-list">
                    <li>
                        <a href="#">
                            <i class="edumi edumi-settings"></i>
                            <span class="text">Paramètres</span>
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                            @csrf
                            <button type="submit" class="nav-item-btn">
                                <i class="edumi edumi-sign-out"></i>
                                <span class="text">Se Déconnecter</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
            <!-- Dashboard Nav Menu End -->

        </div>
        <!-- Dashboard Nav Content End -->

        <div class="offcanvas-footer"></div>
    </div>
    <!-- Dashboard Nav Wrapper End -->

</div>
<!-- Dashboard Nav End -->

<!-- Dashboard Main Wrapper Start -->
<main class="dashboard-main-wrapper">

    <!-- Dashboard Header Start -->
    <div class="dashboard-header">
        <div class="container">
            <!-- Dashboard Header Wrapper Start -->
            <div class="dashboard-header__wrap">

                <div class="dashboard-header__toggle-menu d-xl-none">
                    <button class="toggle-btn" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDashboard">
                        <svg width="20px" height="18px" viewBox="0 0 20 18" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <path d="M18.7179688,2.60581293 L1.28207031,2.60581293 C0.573828125,2.60581293 0,2.02491559 0,1.30798783 C0,0.591060076 0.573828125,0.0101231939 1.28207031,0.0101231939 L18.7179688,0.0101231939 C19.4261719,0.0101231939 20,0.591020532 20,1.30798783 C20,2.02495513 19.4261719,2.60581293 18.7179688,2.60581293 Z"></path>
                            <path d="M11.5384766,10.5957293 L1.28207031,10.5957293 C0.573828125,10.5957293 2.91322522e-13,10.0147924 2.91322522e-13,9.29786464 C2.91322522e-13,8.58093688 0.573828125,8 1.28207031,8 L11.5384766,8 C12.2466797,8 12.8205469,8.58089734 12.8205469,9.29786464 C12.8205469,10.0148319 12.2466797,10.5957293 11.5384766,10.5957293 Z"></path>
                            <path d="M18.7179688,17.6 L1.28207031,17.6 C0.573828125,17.6 0,17.0628683 0,16.4 C0,15.7371317 0.573828125,15.2 1.28207031,15.2 L18.7179688,15.2 C19.4261719,15.2 20,15.7370952 20,16.4 C20,17.0628683 19.4261719,17.6 18.7179688,17.6 Z"></path>
                        </svg>
                    </button>
                </div>

                <div class="dashboard-header__user">
                    <div class="dashboard-header__user-avatar">
                        <img src="{{ asset('assets/images/avatar/avatar-02.jpg') }}" alt="Avatar" width="90" height="90">
                    </div>
                    <div class="dashboard-header__user-info">
                        <h4 class="dashboard-header__user-name"><span class="welcome-text">Bienvenue,</span> {{ auth()->user()->nom }}</h4>
                    </div>
                </div>

                <div class="dashboard-header__btn">
                    <a class="btn btn-outline-primary" href="{{ route('courses.browse') }}"><i class="edumi edumi-content-writing"></i> <span class="text">Découvrir des Cours</span></a>
                </div>

                <div class="dashboard-header__toggle">
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button class="btn btn-toggle" title="Se déconnecter"><i class="fas fa-sign-out-alt"></i></button>
                    </form>
                </div>

            </div>
            <!-- Dashboard Header Wrapper End -->
        </div>
    </div>
    <!-- Dashboard Header End -->

    <!-- Dashboard Content Start -->
    <div class="dashboard-content">

        <div class="container">
            <h4 class="dashboard-title">Mon Tableau de Bord</h4>

            <!-- Dashboard Info Start -->
            <div class="dashboard-info">
                <div class="row gy-2 gy-sm-6">
                    <div class="col-md-4 col-sm-6">
                        <!-- Dashboard Info Card Start -->
                        <div class="dashboard-info__card">
                            <a class="dashboard-info__card-box" href="#">
                                <div class="dashboard-info__card-icon icon-color-01">
                                    <i class="edumi edumi-open-book"></i>
                                </div>
                                <div class="dashboard-info__card-content">
                                    <div class="dashboard-info__card-value">{{ $stats['total_cours'] }}</div>
                                    <div class="dashboard-info__card-heading">Cours Inscrits</div>
                                </div>
                            </a>
                        </div>
                        <!-- Dashboard Info Card End -->
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <!-- Dashboard Info Card Start -->
                        <div class="dashboard-info__card">
                            <a class="dashboard-info__card-box" href="#">
                                <div class="dashboard-info__card-icon icon-color-02">
                                    <i class="edumi edumi-streaming"></i>
                                </div>
                                <div class="dashboard-info__card-content">
                                    <div class="dashboard-info__card-value">{{ $stats['cours_en_cours'] }}</div>
                                    <div class="dashboard-info__card-heading">En Cours</div>
                                </div>
                            </a>
                        </div>
                        <!-- Dashboard Info Card End -->
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <!-- Dashboard Info Card Start -->
                        <div class="dashboard-info__card">
                            <a class="dashboard-info__card-box" href="#">
                                <div class="dashboard-info__card-icon icon-color-03">
                                    <i class="edumi edumi-correct"></i>
                                </div>
                                <div class="dashboard-info__card-content">
                                    <div class="dashboard-info__card-value">{{ $stats['cours_termines'] }}</div>
                                    <div class="dashboard-info__card-heading">Complétés</div>
                                </div>
                            </a>
                        </div>
                        <!-- Dashboard Info Card End -->
                    </div>
                </div>
            </div>
            <!-- Dashboard Info End -->

        </div>

    </div>
    <!-- Dashboard Content End -->

</main>
<!-- Dashboard Main Wrapper End -->

<style>
    /* Navigation Item Button */
    .nav-item-btn {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 20px;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        border: none;
        background: none;
        cursor: pointer;
        width: 100%;
        text-align: left;
        font-size: 14px;
        transition: all 0.3s;
    }

    .nav-item-btn:hover {
        background: rgba(0,0,0,0.1);
        color: white;
    }

    .nav-item-btn i {
        width: 18px;
        text-align: center;
    }

    /* Dashboard Page Body */
    body.dashboard-page {
        background-color: #f8f9fa;
    }

    body.dashboard-nav-fixed {
        margin: 0;
        padding: 0;
    }

    body.dashboard-nav-fixed .dashboard-nav {
        position: fixed;
        left: 0;
        top: 0;
        width: 280px;
        height: 100vh;
        z-index: 1000;
        margin: 0;
        padding: 0;
    }

    body.dashboard-nav-fixed .dashboard-main-wrapper {
        margin-left: 280px;
        padding: 0;
    }

    /* Dashboard Navigation */
    .dashboard-nav {
        background: #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        overflow-y: auto;
        margin: 0;
        padding: 0;
    }

    .dashboard-nav__wrapper {
        display: flex;
        flex-direction: column;
        height: 100%;
        margin: 0;
        padding: 0;
    }

    .dashboard-nav__header {
        padding: 25px 20px;
        border-bottom: 1px solid #ecf0f1;
        background: #fff;
    }

    .dashboard-nav__logo {
        display: flex;
        align-items: center;
        margin: 0;
    }

    .dashboard-nav__logo a {
        text-decoration: none;
    }

    .dashboard-nav__toggle {
        margin-bottom: 15px;
    }

    .toggle-close {
        background: none;
        border: none;
        font-size: 24px;
        color: #666;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
    }

    .dashboard-nav__content {
        flex: 1;
        overflow-y: auto;
    }

    .dashboard-nav__menu {
        padding: 20px 0;
    }

    .dashboard-nav__menu-list {
        list-style: none;
        padding: 0;
        margin: 0 0 20px 0;
    }

    .dashboard-nav__menu-list:last-child {
        margin-bottom: 0;
        border-top: 1px solid #ecf0f1;
        padding-top: 20px;
    }

    .dashboard-nav__menu-list li {
        margin: 0;
    }

    .dashboard-nav__menu-list a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        color: #666;
        text-decoration: none;
        transition: all 0.3s;
        font-size: 14px;
        font-weight: 500;
    }

    .dashboard-nav__menu-list a:hover,
    .dashboard-nav__menu-list a.active {
        background: #f8f9fa;
        color: #667eea;
        padding-left: 24px;
    }

    .dashboard-nav__menu-list i {
        width: 18px;
        text-align: center;
        font-size: 16px;
    }

    /* Dashboard Main Wrapper */
    .dashboard-main-wrapper {
        transition: margin-left 0.3s ease;
    }

    /* Dashboard Header */
    .dashboard-header {
        background: #fff;
        border-bottom: 1px solid #ecf0f1;
        padding: 20px 0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.04);
        margin: 0;
    }

    .dashboard-header__wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .dashboard-header__toggle-menu {
        display: flex;
        align-items: center;
    }

    .toggle-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #666;
    }

    .toggle-btn svg {
        width: 20px;
        height: auto;
    }

    .dashboard-header__user {
        display: flex;
        align-items: center;
        gap: 15px;
        flex: 1;
    }

    .dashboard-header__user-avatar {
        width: 90px;
        height: 90px;
        flex-shrink: 0;
    }

    .dashboard-header__user-avatar img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    .dashboard-header__user-info {
        flex: 1;
    }

    .dashboard-header__user-name {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        color: #333;
    }

    .welcome-text {
        color: #999;
        font-weight: 500;
    }

    .dashboard-header__btn,
    .dashboard-header__toggle {
        flex-shrink: 0;
    }

    /* Dashboard Content */
    .dashboard-content {
        padding: 40px 0;
        margin: 0;
    }

    .dashboard-title {
        font-size: 28px;
        font-weight: 700;
        margin: 0 0 30px 0;
        color: #333;
    }

    /* Dashboard Info Cards */
    .dashboard-info {
        margin-bottom: 40px;
    }

    .dashboard-info__card {
        height: 100%;
        transition: all 0.3s ease;
    }

    .dashboard-info__card-box {
        background: #fff;
        border-radius: 8px;
        padding: 25px;
        display: flex;
        align-items: center;
        gap: 20px;
        text-decoration: none;
        color: inherit;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        height: 100%;
    }

    .dashboard-info__card-box:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }

    .dashboard-info__card-icon {
        width: 70px;
        height: 70px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        color: white;
        flex-shrink: 0;
    }

    .icon-color-01 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .icon-color-02 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .icon-color-03 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .icon-color-04 { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
    .icon-color-05 { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }
    .icon-color-06 { background: linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%); }

    .dashboard-info__card-content {
        flex: 1;
    }

    .dashboard-info__card-value {
        font-size: 28px;
        font-weight: 700;
        color: #333;
        margin: 0;
    }

    .dashboard-info__card-heading {
        font-size: 13px;
        color: #999;
        margin: 5px 0 0 0;
    }

    /* Buttons */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: #667eea;
        color: white;
    }

    .btn-primary:hover {
        background: #5566d9;
    }

    .btn-outline-primary {
        border: 2px solid #667eea;
        color: #667eea;
        background: transparent;
    }

    .btn-outline-primary:hover {
        background: #f5f7ff;
    }

    .btn-toggle {
        background: none;
        border: none;
        padding: 8px;
        color: #666;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-toggle:hover {
        color: #667eea;
    }

    /* Responsive */
    @media (max-width: 1199px) {
        body.dashboard-nav-fixed .dashboard-nav {
            position: fixed;
            width: 280px;
            left: -280px;
            z-index: 1050;
            transition: left 0.3s ease;
        }

        body.dashboard-nav-fixed .dashboard-nav.show {
            left: 0;
        }

        body.dashboard-nav-fixed .dashboard-main-wrapper {
            margin-left: 0;
        }

        .dashboard-header__toggle-menu {
            display: flex !important;
        }
    }

    @media (max-width: 767px) {
        .dashboard-header__wrap {
            flex-direction: column;
            gap: 15px;
        }

        .dashboard-header__user {
            width: 100%;
        }

        .dashboard-header__btn,
        .dashboard-header__toggle {
            width: 100%;
        }

        .dashboard-header__btn .btn,
        .dashboard-header__toggle .btn {
            width: 100%;
            justify-content: center;
        }

        .dashboard-info {
            margin-bottom: 20px;
        }

        .row.gy-2 {
            --bs-gutter-y: 0.5rem;
        }

        .row.gy-sm-6 {
            --bs-gutter-y: 1.5rem;
        }
    }
</style>
@endsection
