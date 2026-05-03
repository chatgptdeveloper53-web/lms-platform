@extends('layouts.guest')

@section('title', 'Mes Progrès')

@section('content')

<!-- =========================================================
     SIDEBAR NAV
========================================================= -->
<div class="dashboard-nav offcanvas offcanvas-start" id="offcanvasDashboard">
    <div class="dashboard-nav__wrapper">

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

        <div class="offcanvas-body dashboard-nav__content navScroll">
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
                        <a href="{{ route('student.progress.index') }}" class="active">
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
        </div>

        <div class="offcanvas-footer"></div>
    </div>
</div>

<!-- =========================================================
     MAIN WRAPPER
========================================================= -->
<main class="dashboard-main-wrapper">

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="container-fluid px-4">
            <div class="dashboard-header__wrap">

                <div class="dashboard-header__toggle-menu d-xl-none">
                    <button class="toggle-btn" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDashboard">
                        <svg width="20px" height="18px" viewBox="0 0 20 18" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.7179688,2.60581293 L1.28207031,2.60581293 C0.573828125,2.60581293 0,2.02491559 0,1.30798783 C0,0.591060076 0.573828125,0.0101231939 1.28207031,0.0101231939 L18.7179688,0.0101231939 C19.4261719,0.0101231939 20,0.591020532 20,1.30798783 C20,2.02495513 19.4261719,2.60581293 18.7179688,2.60581293 Z"></path>
                            <path d="M11.5384766,10.5957293 L1.28207031,10.5957293 C0.573828125,10.5957293 0,10.0147924 0,9.29786464 C0,8.58093688 0.573828125,8 1.28207031,8 L11.5384766,8 C12.2466797,8 12.8205469,8.58089734 12.8205469,9.29786464 C12.8205469,10.0148319 12.2466797,10.5957293 11.5384766,10.5957293 Z"></path>
                            <path d="M18.7179688,17.6 L1.28207031,17.6 C0.573828125,17.6 0,17.0628683 0,16.4 C0,15.7371317 0.573828125,15.2 1.28207031,15.2 L18.7179688,15.2 C19.4261719,15.2 20,15.7370952 20,16.4 C20,17.0628683 19.4261719,17.6 18.7179688,17.6 Z"></path>
                        </svg>
                    </button>
                </div>

                <div class="dashboard-header__user">
                    <div class="dashboard-header__user-avatar">
                        <img src="{{ asset('assets/images/avatar/avatar-02.jpg') }}" alt="Avatar" width="90" height="90">
                    </div>
                    <div class="dashboard-header__user-info">
                        <h4 class="dashboard-header__user-name">
                            <span class="welcome-text">Bienvenue,</span> {{ auth()->user()->nom }}
                        </h4>
                    </div>
                </div>

                <div class="dashboard-header__btn">
                    <a class="btn btn-outline-primary" href="{{ route('courses.browse') }}">
                        <i class="edumi edumi-content-writing"></i>
                        <span class="text">Découvrir des Cours</span>
                    </a>
                </div>

                <div class="dashboard-header__toggle">
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button class="btn btn-toggle" title="Se déconnecter"><i class="fas fa-sign-out-alt"></i></button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Dashboard Content -->
    <div class="dashboard-content">
        <div class="container-fluid px-4">

            <h4 class="dashboard-title">Suivi de Votre Progression</h4>

            <!-- Stats Cards -->
            <div class="dashboard-info" style="margin-bottom: 40px;">
                <div class="row gy-2 gy-sm-6">
                    <div class="col-md-3 col-sm-6">
                        <div class="dashboard-info__card">
                            <div class="dashboard-info__card-box">
                                <div class="dashboard-info__card-icon icon-color-01">
                                    <i class="edumi edumi-chart-line"></i>
                                </div>
                                <div class="dashboard-info__card-content">
                                    <div class="dashboard-info__card-value">{{ intval($overallProgress) }}%</div>
                                    <div class="dashboard-info__card-heading">Progression Globale</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="dashboard-info__card">
                            <div class="dashboard-info__card-box">
                                <div class="dashboard-info__card-icon icon-color-02">
                                    <i class="edumi edumi-open-book"></i>
                                </div>
                                <div class="dashboard-info__card-content">
                                    <div class="dashboard-info__card-value">{{ $totalEnrolled }}</div>
                                    <div class="dashboard-info__card-heading">Cours Inscrits</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="dashboard-info__card">
                            <div class="dashboard-info__card-box">
                                <div class="dashboard-info__card-icon icon-color-03">
                                    <i class="edumi edumi-correct"></i>
                                </div>
                                <div class="dashboard-info__card-content">
                                    <div class="dashboard-info__card-value">{{ $completedCourses }}</div>
                                    <div class="dashboard-info__card-heading">Cours Complétés</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="dashboard-info__card">
                            <div class="dashboard-info__card-box">
                                <div class="dashboard-info__card-icon icon-color-04">
                                    <i class="edumi edumi-streaming"></i>
                                </div>
                                <div class="dashboard-info__card-content">
                                    <div class="dashboard-info__card-value">{{ $totalEnrolled - $completedCourses }}</div>
                                    <div class="dashboard-info__card-heading">En Cours</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Courses Progress List -->
            <h5 class="dashboard-section-title">📚 Détail Par Cours</h5>

            @if($courses->count() > 0)
                <div class="row gy-2 gy-sm-6">
                    @foreach($courses as $item)
                        @php
                            $course      = $item['course'];
                            $progress    = $item['progress'];
                            $status      = $progress >= 100 ? 'Complété' : ($progress >= 50 ? 'En cours' : 'Commencé');
                            $statusColor = $progress >= 100 ? '#27ae60' : ($progress >= 50 ? '#f39c12' : '#3498db');
                            $badgeClass  = $progress >= 100 ? 'badge-success' : ($progress >= 50 ? 'badge-warning' : 'badge-info');
                        @endphp
                        <div class="col-lg-6">
                            <div class="progress-card">
                                <div class="progress-card__top">
                                    <div class="progress-card__info">
                                        <h5 class="progress-card__title">{{ Str::limit($course->titre, 40) }}</h5>
                                        <p class="progress-card__instructor">
                                            Par {{ $course->enseignant?->user?->nom ?? 'Instructeur' }}
                                        </p>
                                    </div>
                                    <span class="progress-card__badge" style="background: {{ $statusColor }};">
                                        {{ $status }}
                                    </span>
                                </div>

                                <div class="progress-card__bar-wrap">
                                    <div class="progress-card__bar-labels">
                                        <span>Progression</span>
                                        <span>{{ intval($progress) }}%</span>
                                    </div>
                                    <div class="progress-card__bar-bg">
                                        <div class="progress-card__bar-fill" style="width: {{ min(100, $progress) }}%; background: {{ $statusColor }};"></div>
                                    </div>
                                </div>

                                <div class="progress-card__meta">
                                    <span><i class="fas fa-calendar-alt"></i> {{ $item['date_inscription'] ? $item['date_inscription']->format('d/m/Y') : 'N/A' }}</span>
                                    <span><i class="fas fa-clock"></i> {{ $course->duree_estimee ?? 'N/A' }}h</span>
                                    <span><i class="fas fa-users"></i> {{ $course->etudiants->count() }} étudiants</span>
                                </div>

                                <a href="{{ route('student.progress.show', $course->id) }}" class="progress-card__btn">
                                    Voir Détails
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="dashboard-info__card-box" style="text-align: center; padding: 60px 40px; display: block;">
                    <p style="font-size: 18px; color: #999; margin-bottom: 20px;">Vous n'êtes inscrit à aucun cours pour le moment.</p>
                    <a href="{{ route('courses.browse') }}" class="btn btn-primary">Découvrir les Cours</a>
                </div>
            @endif

        </div>
    </div>

</main>

<style>
    /* ── Reuse dashboard layout styles ── */
    .nav-item-btn {
        display: flex; align-items: center; gap: 12px;
        padding: 15px 20px; color: rgba(255,255,255,0.8);
        text-decoration: none; border: none; background: none;
        cursor: pointer; width: 100%; text-align: left;
        font-size: 14px; transition: all 0.3s;
    }
    .nav-item-btn:hover { background: rgba(0,0,0,0.1); color: white; }
    .nav-item-btn i { width: 18px; text-align: center; }

    body.dashboard-nav-fixed { margin: 0; padding: 0; }
    body.dashboard-nav-fixed .dashboard-nav {
        position: fixed; left: 0; top: 0;
        height: 100vh; z-index: 1050;
    }
    body.dashboard-nav-fixed .dashboard-main-wrapper { margin-left: 0; }

    .dashboard-nav {
        background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.08); overflow-y: auto;
    }
    .dashboard-nav__wrapper { display: flex; flex-direction: column; height: 100%; }
    .dashboard-nav__header { padding: 25px 20px; border-bottom: 1px solid #ecf0f1; background: #fff; }
    .dashboard-nav__logo { display: flex; align-items: center; }
    .dashboard-nav__logo a { text-decoration: none; }
    .dashboard-nav__toggle { margin-bottom: 15px; }
    .toggle-close {
        background: none; border: none; font-size: 24px; color: #666;
        cursor: pointer; padding: 0; width: 30px; height: 30px;
        display: flex; align-items: center; justify-content: center;
    }
    .dashboard-nav__content { flex: 1; overflow-y: auto; }
    .dashboard-nav__menu { padding: 20px 0; }
    .dashboard-nav__menu-list { list-style: none; padding: 0; margin: 0 0 20px 0; }
    .dashboard-nav__menu-list:last-child { margin-bottom: 0; border-top: 1px solid #ecf0f1; padding-top: 20px; }
    .dashboard-nav__menu-list a {
        display: flex; align-items: center; gap: 12px;
        padding: 12px 20px; color: #666; text-decoration: none;
        transition: all 0.3s; font-size: 14px; font-weight: 500;
    }
    .dashboard-nav__menu-list a:hover,
    .dashboard-nav__menu-list a.active {
        background: #f8f9fa; color: #667eea; padding-left: 24px;
    }
    .dashboard-nav__menu-list i { width: 18px; text-align: center; font-size: 16px; }

    .dashboard-main-wrapper { transition: margin-left 0.3s ease; }

    .dashboard-header {
        background: #fff; border-bottom: 1px solid #ecf0f1;
        padding: 20px 0; box-shadow: 0 2px 4px rgba(0,0,0,0.04);
    }
    .dashboard-header__wrap {
        display: flex; align-items: center; justify-content: space-between; gap: 20px;
    }
    .toggle-btn {
        background: none; border: none; cursor: pointer; padding: 8px;
        display: flex; align-items: center; justify-content: center; color: #666;
    }
    .dashboard-header__user { display: flex; align-items: center; gap: 15px; flex: 1; }
    .dashboard-header__user-avatar { width: 90px; height: 90px; flex-shrink: 0; }
    .dashboard-header__user-avatar img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
    .dashboard-header__user-name { font-size: 18px; font-weight: 700; margin: 0; color: #333; }
    .welcome-text { color: #999; font-weight: 500; }
    .dashboard-header__btn, .dashboard-header__toggle { flex-shrink: 0; }

    .dashboard-content { padding: 40px 0; }
    .dashboard-title { font-size: 28px; font-weight: 700; margin: 0 0 30px 0; color: #333; }
    .dashboard-section-title { font-size: 20px; font-weight: 700; margin: 0 0 20px 0; color: #333; }

    /* ── Info cards ── */
    .dashboard-info__card { height: 100%; }
    .dashboard-info__card-box {
        background: #fff; border-radius: 8px; padding: 25px;
        display: flex; align-items: center; gap: 20px;
        text-decoration: none; color: inherit;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08); height: 100%;
    }
    .dashboard-info__card-icon {
        width: 70px; height: 70px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 32px; color: white; flex-shrink: 0;
    }
    .icon-color-01 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .icon-color-02 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .icon-color-03 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .icon-color-04 { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
    .dashboard-info__card-value { font-size: 28px; font-weight: 700; color: #333; }
    .dashboard-info__card-heading { font-size: 13px; color: #999; margin-top: 5px; }

    /* ── Progress cards ── */
    .progress-card {
        background: #fff; padding: 25px; border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: box-shadow 0.3s;
        height: 100%;
    }
    .progress-card:hover { box-shadow: 0 8px 20px rgba(0,0,0,0.14); }
    .progress-card__top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; }
    .progress-card__title { margin: 0 0 4px 0; font-size: 15px; font-weight: 700; color: #333; }
    .progress-card__instructor { margin: 0; font-size: 12px; color: #999; }
    .progress-card__badge {
        color: white; padding: 5px 12px; border-radius: 20px;
        font-size: 11px; font-weight: 600; white-space: nowrap; flex-shrink: 0;
    }
    .progress-card__bar-wrap { margin-bottom: 16px; }
    .progress-card__bar-labels {
        display: flex; justify-content: space-between;
        font-size: 12px; color: #666; font-weight: 600; margin-bottom: 6px;
    }
    .progress-card__bar-bg { width: 100%; height: 8px; background: #ecf0f1; border-radius: 4px; overflow: hidden; }
    .progress-card__bar-fill { height: 100%; border-radius: 4px; transition: width 0.4s; }
    .progress-card__meta {
        display: flex; gap: 16px; font-size: 12px; color: #999;
        padding: 12px 0; border-top: 1px solid #ecf0f1;
        border-bottom: 1px solid #ecf0f1; margin-bottom: 16px; flex-wrap: wrap;
    }
    .progress-card__meta i { margin-right: 4px; color: #aaa; }
    .progress-card__btn {
        display: block; padding: 10px; background: #667eea;
        color: white; text-decoration: none; border-radius: 6px;
        text-align: center; font-weight: 600; font-size: 13px; transition: background 0.3s;
    }
    .progress-card__btn:hover { background: #5566d9; color: white; }

    /* ── Buttons ── */
    .btn {
        display: inline-flex; align-items: center; justify-content: center;
        gap: 8px; padding: 12px 24px; border-radius: 6px; font-size: 14px;
        font-weight: 600; text-decoration: none; border: none; cursor: pointer; transition: all 0.3s;
    }
    .btn-primary { background: #667eea; color: white; }
    .btn-primary:hover { background: #5566d9; }
    .btn-outline-primary { border: 2px solid #667eea; color: #667eea; background: transparent; }
    .btn-outline-primary:hover { background: #f5f7ff; }
    .btn-toggle { background: none; border: none; padding: 8px; color: #666; cursor: pointer; }
    .btn-toggle:hover { color: #667eea; }

    /* ── Responsive ── */
    @media (max-width: 1199px) {
        body.dashboard-nav-fixed .dashboard-nav {
            position: fixed; width: 280px; left: -280px; z-index: 1050; transition: left 0.3s;
        }
        body.dashboard-nav-fixed .dashboard-nav.show { left: 0; }
        body.dashboard-nav-fixed .dashboard-main-wrapper { margin-left: 0; }
    }
    @media (max-width: 767px) {
        .dashboard-header__wrap { flex-direction: column; gap: 15px; }
        .dashboard-header__user { width: 100%; }
    }
</style>

@endsection
