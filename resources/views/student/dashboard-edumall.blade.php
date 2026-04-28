@extends('layouts.guest')

@section('title', 'Student Dashboard')

@section('content')
<div class="dashboard-wrapper">
    <div class="container-fluid">
        <div class="row gy-0">

            <!-- Dashboard Nav Start -->
            <div class="col-xl-3 col-lg-4 gy-0">
                <nav class="edumall-nav">
                    <!-- Dashboard Nav Header Start -->
                    <div class="dashboard-nav-header">
                        <button type="button" class="close-btn d-xl-none" data-bs-dismiss="offcanvas">
                            <i class="fas fa-times"></i>
                        </button>
                        <h3 class="dashboard-nav-header__title">Mon Tableau de Bord</h3>
                    </div>
                    <!-- Dashboard Nav Header End -->

                    <!-- Dashboard Nav List Start -->
                    <div class="dashboard-nav-list">
                        <a href="{{ route('student.dashboard') }}" class="dashboard-nav-list__item active">
                            <i class="fas fa-chart-line"></i>
                            <span>Tableau de Bord</span>
                        </a>
                        <a href="#" class="dashboard-nav-list__item">
                            <i class="fas fa-user"></i>
                            <span>Mon Profil</span>
                        </a>
                        <a href="#" class="dashboard-nav-list__item">
                            <i class="fas fa-book-open"></i>
                            <span>Mes Cours</span>
                        </a>
                        <a href="#" class="dashboard-nav-list__item">
                            <i class="fas fa-heart"></i>
                            <span>Liste de Souhaits</span>
                        </a>
                        <a href="#" class="dashboard-nav-list__item">
                            <i class="fas fa-star"></i>
                            <span>Mes Avis</span>
                        </a>
                        <a href="#" class="dashboard-nav-list__item">
                            <i class="fas fa-tasks"></i>
                            <span>Quiz en Cours</span>
                        </a>
                        <a href="#" class="dashboard-nav-list__item">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Historique d'Achat</span>
                        </a>
                        <a href="#" class="dashboard-nav-list__item">
                            <i class="fas fa-cog"></i>
                            <span>Paramètres</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                            @csrf
                            <button type="submit" class="dashboard-nav-list__item" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer;">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Se Déconnecter</span>
                            </button>
                        </form>
                    </div>
                    <!-- Dashboard Nav List End -->
                </nav>
            </div>
            <!-- Dashboard Nav End -->

            <!-- Dashboard Content Wrapper Start -->
            <div class="col-xl-9 col-lg-8 gy-0">

                <!-- Dashboard Header Start -->
                <div class="dashboard-header">
                    <div class="dashboard-header-wrapper">
                        <!-- Dashboard Header Toggle Start -->
                        <div class="dashboard-header__toggle-menu d-xl-none">
                            <button class="toggle-btn" data-bs-toggle="offcanvas" data-bs-target="#dashboardNav">
                                <svg width="20px" height="18px" viewBox="0 0 20 18" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <path d="M18.7179688,2.60581293 L1.28207031,2.60581293 C0.573828125,2.60581293 0,2.02491559 0,1.30798783 C0,0.591060076 0.573828125,0.0101231939 1.28207031,0.0101231939 L18.7179688,0.0101231939 C19.4261719,0.0101231939 20,0.591020532 20,1.30798783 C20,2.02495513 19.4261719,2.60581293 18.7179688,2.60581293 Z"></path>
                                    <path d="M11.5384766,10.5957293 L1.28207031,10.5957293 C0.573828125,10.5957293 2.91322522e-13,10.0147924 2.91322522e-13,9.29786464 C2.91322522e-13,8.58093688 0.573828125,8 1.28207031,8 L11.5384766,8 C12.2466797,8 12.8205469,8.58089734 12.8205469,9.29786464 C12.8205469,10.0148319 12.2466797,10.5957293 11.5384766,10.5957293 Z"></path>
                                    <path d="M18.7179688,17.6 L1.28207031,17.6 C0.573828125,17.6 0,17.0628683 0,16.4 C0,15.7371317 0.573828125,15.2 1.28207031,15.2 L18.7179688,15.2 C19.4261719,15.2 20,15.7370952 20,16.4 C20,17.0628683 19.4261719,17.6 18.7179688,17.6 Z"></path>
                                </svg>
                            </button>
                        </div>
                        <!-- Dashboard Header Toggle End -->

                        <!-- Dashboard Header User Info Start -->
                        <div class="dashboard-header__user-info">
                            <div class="dashboard-header__user-avatar">
                                <img src="{{ asset('assets/images/avatar/avatar-02.jpg') }}" alt="Avatar" width="80" height="80">
                            </div>
                            <div class="dashboard-header__user-content">
                                <h4 class="dashboard-header__user-name"><span class="welcome-text">Bienvenue,</span> {{ auth()->user()->nom }}</h4>
                                <div class="dashboard-header__user-rating">
                                    <div class="progress" style="height: 6px; background: #ecf0f1;">
                                        <div class="progress-bar" role="progressbar" style="width: {{ $stats['progression_moyenne'] }}%;"></div>
                                    </div>
                                    <p style="margin-top: 5px; font-size: 13px; color: #666;">{{ number_format($stats['progression_moyenne'], 2) }}% progression <span>({{ $stats['total_cours'] }} cours)</span></p>
                                </div>
                            </div>
                        </div>
                        <!-- Dashboard Header User Info End -->

                        <!-- Dashboard Header Action Start -->
                        <div class="dashboard-header__action">
                            <a class="btn btn-primary" href="{{ route('courses.browse') }}">
                                <i class="edumi edumi-content-writing"></i> <span>Découvrir des Cours</span>
                            </a>
                        </div>
                        <!-- Dashboard Header Action End -->
                    </div>
                </div>
                <!-- Dashboard Header End -->

                <!-- Dashboard Content Start -->
                <div class="dashboard-content" style="padding: 40px 30px;">

                    <h4 class="dashboard-title" style="font-size: 24px; font-weight: 700; margin-bottom: 30px;">Mon Tableau de Bord</h4>

                    <!-- Dashboard Info Cards Start -->
                    <div class="dashboard-info" style="margin-bottom: 50px;">
                        <div class="row gy-4">
                            <!-- Card 1: Cours Inscrits -->
                            <div class="col-md-4 col-sm-6">
                                <div class="dashboard-info__card" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 20px;">
                                    <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px;">
                                        <i class="edumi edumi-open-book"></i>
                                    </div>
                                    <div>
                                        <div style="font-size: 28px; font-weight: 700; color: #333;">{{ $stats['total_cours'] }}</div>
                                        <div style="color: #999; font-size: 14px;">Cours Inscrits</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card 2: En Cours -->
                            <div class="col-md-4 col-sm-6">
                                <div class="dashboard-info__card" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 20px;">
                                    <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px;">
                                        <i class="edumi edumi-streaming"></i>
                                    </div>
                                    <div>
                                        <div style="font-size: 28px; font-weight: 700; color: #333;">{{ $stats['cours_en_cours'] }}</div>
                                        <div style="color: #999; font-size: 14px;">En Cours</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card 3: Complétés -->
                            <div class="col-md-4 col-sm-6">
                                <div class="dashboard-info__card" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 20px;">
                                    <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px;">
                                        <i class="edumi edumi-correct"></i>
                                    </div>
                                    <div>
                                        <div style="font-size: 28px; font-weight: 700; color: #333;">{{ $stats['cours_termines'] }}</div>
                                        <div style="color: #999; font-size: 14px;">Complétés</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card 4: Progression -->
                            <div class="col-md-4 col-sm-6">
                                <div class="dashboard-info__card" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 20px;">
                                    <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px;">
                                        <i class="edumi edumi-group"></i>
                                    </div>
                                    <div>
                                        <div style="font-size: 28px; font-weight: 700; color: #333;">{{ $stats['progression_moyenne'] }}%</div>
                                        <div style="color: #999; font-size: 14px;">Progression Moyenne</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card 5: Heures -->
                            <div class="col-md-4 col-sm-6">
                                <div class="dashboard-info__card" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 20px;">
                                    <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px;">
                                        <i class="edumi edumi-user-support"></i>
                                    </div>
                                    <div>
                                        <div style="font-size: 28px; font-weight: 700; color: #333;">{{ $stats['total_heures'] }}h</div>
                                        <div style="color: #999; font-size: 14px;">Heures Estimées</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card 6: Mes Cours Count -->
                            <div class="col-md-4 col-sm-6">
                                <div class="dashboard-info__card" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 20px;">
                                    <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px;">
                                        <i class="edumi edumi-coin"></i>
                                    </div>
                                    <div>
                                        <div style="font-size: 28px; font-weight: 700; color: #333;">{{ count($mesCours) }}</div>
                                        <div style="color: #999; font-size: 14px;">Mes Cours</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Dashboard Info Cards End -->

                    <!-- My Courses Section Start -->
                    @if($mesCours->count() > 0)
                        <div style="margin-top: 50px;">
                            <h4 class="dashboard-title" style="font-size: 20px; font-weight: 700; margin-bottom: 25px;">📚 Mes Cours</h4>
                            <div class="row gy-6">
                                @foreach($mesCours as $cours)
                                    <div class="col-lg-6 col-md-12">
                                        <div class="edumall-course edumall-course--style-01" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                                            <div class="edumall-course__thumbnail" style="height: 180px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; font-size: 48px;">
                                                📖
                                            </div>
                                            <div class="edumall-course__content" style="padding: 20px;">
                                                <h4 class="edumall-course__title" style="font-size: 16px; font-weight: 700; margin: 0 0 10px 0;"><a href="#" style="color: #333; text-decoration: none;">{{ $cours->titre }}</a></h4>
                                                <p class="edumall-course__instructor" style="font-size: 13px; color: #999; margin: 0 0 15px 0;">{{ $cours->enseignant->user->nom ?? 'Instructeur' }}</p>

                                                <!-- Progress Bar -->
                                                <div style="margin: 15px 0;">
                                                    <div class="progress" style="height: 8px; background: #ecf0f1;">
                                                        <div class="progress-bar" role="progressbar" style="width: {{ $cours->pivot->progression ?? 0 }}%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);" aria-valuenow="{{ $cours->pivot->progression ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                    <small style="color: #999; font-size: 12px;">{{ round($cours->pivot->progression ?? 0) }}% complété</small>
                                                </div>

                                                <div class="edumall-course__footer" style="margin-top: 15px;">
                                                    <a href="#" class="btn btn-sm btn-primary" style="width: 100%; display: block; text-align: center; padding: 10px; background: #3498db; color: white; text-decoration: none; border-radius: 6px; border: none;">Continuer</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @if($mesCours->hasPages())
                                <div style="margin-top: 30px; display: flex; justify-content: center;">
                                    {{ $mesCours->links() }}
                                </div>
                            @endif
                        </div>
                    @else
                        <div style="margin-top: 40px; text-align: center; padding: 60px 40px; background: white; border-radius: 12px;">
                            <p style="font-size: 16px; color: #666; margin-bottom: 20px;">Vous n'êtes inscrit à aucun cours. Découvrez nos cours recommandés!</p>
                            <a href="{{ route('courses.browse') }}" class="btn btn-primary" style="padding: 12px 30px; background: #3498db; color: white; text-decoration: none; border-radius: 6px; display: inline-block;">Voir tous les cours</a>
                        </div>
                    @endif
                    <!-- My Courses Section End -->

                    <!-- Recommended Courses Section Start -->
                    @if($coursRecommandes->count() > 0)
                        <div style="margin-top: 60px;">
                            <h4 class="dashboard-title" style="font-size: 20px; font-weight: 700; margin-bottom: 25px;">✨ Cours Recommandés</h4>
                            <div class="row gy-6">
                                @foreach($coursRecommandes->take(3) as $cours)
                                    <div class="col-lg-6 col-md-12">
                                        <div class="edumall-course edumall-course--style-01" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); position: relative;">
                                            <div class="edumall-course__thumbnail" style="height: 180px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; font-size: 48px; position: relative;">
                                                📚
                                                <span class="edumall-course__badge" style="position: absolute; top: 10px; right: 10px; background: #27ae60; color: white; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">⭐ Recommandé</span>
                                            </div>
                                            <div class="edumall-course__content" style="padding: 20px;">
                                                <h4 class="edumall-course__title" style="font-size: 16px; font-weight: 700; margin: 0 0 10px 0;"><a href="#" style="color: #333; text-decoration: none;">{{ $cours->titre }}</a></h4>
                                                <p class="edumall-course__instructor" style="font-size: 13px; color: #999; margin: 0 0 15px 0;">{{ $cours->enseignant->user->nom ?? 'Instructeur' }}</p>

                                                @if($cours->categorie)
                                                    <p class="edumall-course__category" style="display: inline-block; background: #ecf0f1; padding: 4px 8px; border-radius: 4px; font-size: 11px; color: #666; margin: 0 0 10px 0;">{{ $cours->categorie->nom }}</p>
                                                @endif

                                                <p class="edumall-course__description" style="font-size: 13px; color: #666; margin: 0 0 15px 0;">
                                                    {{ Str::limit($cours->description, 80) }}
                                                </p>

                                                <div class="edumall-course__footer" style="margin-top: 15px;">
                                                    <form method="POST" action="{{ route('courses.enroll', $cours->id) }}" style="width: 100%; margin: 0;">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-primary" style="width: 100%; display: block; padding: 10px; background: #3498db; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">S'inscrire</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div style="text-align: center; margin-top: 30px;">
                                <a href="{{ route('courses.browse') }}" class="btn btn-outline-primary" style="padding: 12px 30px; border: 2px solid #3498db; color: #3498db; text-decoration: none; border-radius: 6px; display: inline-block; font-weight: 600;">Voir tous les cours →</a>
                            </div>
                        </div>
                    @endif
                    <!-- Recommended Courses Section End -->

                </div>
                <!-- Dashboard Content End -->

            </div>
            <!-- Dashboard Content Wrapper End -->

        </div>
    </div>
</div>
<!-- Dashboard Wrapper End -->

<style>
    /* Dashboard Wrapper */
    .dashboard-wrapper {
        background: #f8f9fa;
        min-height: 100vh;
    }

    /* Dashboard Navigation Styles */
    .edumall-nav {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 30px 0;
        height: 100vh;
        position: sticky;
        top: 0;
        overflow-y: auto;
    }

    .dashboard-nav-header {
        padding: 0 25px 30px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .dashboard-nav-header__title {
        color: white;
        font-size: 20px;
        font-weight: 700;
        margin: 0;
    }

    .close-btn {
        display: none;
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        margin-bottom: 15px;
    }

    .dashboard-nav-list {
        padding: 0;
        margin: 0;
    }

    .dashboard-nav-list__item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 25px;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        border-left: 4px solid transparent;
        transition: all 0.3s;
        font-size: 14px;
        font-weight: 500;
        width: 100%;
        text-align: left;
    }

    .dashboard-nav-list__item:hover,
    .dashboard-nav-list__item.active {
        background: rgba(0,0,0,0.1);
        border-left-color: white;
        color: white;
    }

    .dashboard-nav-list__item i {
        width: 18px;
        text-align: center;
    }

    /* Dashboard Header */
    .dashboard-header {
        background: white;
        padding: 30px;
        border-bottom: 1px solid #ecf0f1;
    }

    .dashboard-header-wrapper {
        display: flex;
        align-items: center;
        gap: 30px;
        justify-content: space-between;
    }

    .dashboard-header__toggle-menu {
        display: flex;
        align-items: center;
    }

    .toggle-btn {
        background: none;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        padding: 0;
    }

    .toggle-btn svg {
        fill: #333;
    }

    .dashboard-header__user-info {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .dashboard-header__user-avatar {
        width: 80px;
        height: 80px;
        flex-shrink: 0;
    }

    .dashboard-header__user-avatar img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    .dashboard-header__user-content {
        flex: 1;
    }

    .dashboard-header__user-name {
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 10px 0;
        color: #333;
    }

    .welcome-text {
        color: #999;
        font-weight: 500;
    }

    .dashboard-header__action {
        flex-shrink: 0;
    }

    .btn {
        padding: 12px 24px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: #3498db;
        color: white;
    }

    .btn-primary:hover {
        background: #2980b9;
    }

    .btn-outline-primary {
        border: 2px solid #3498db;
        color: #3498db;
        background: transparent;
    }

    .btn-outline-primary:hover {
        background: #f0f8ff;
    }

    /* Dashboard Content */
    .dashboard-content {
        background: white;
        min-height: calc(100vh - 150px);
    }

    .dashboard-title {
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 30px 0;
        color: #333;
    }

    .dashboard-info__card {
        transition: all 0.3s;
    }

    .dashboard-info__card:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 16px rgba(0,0,0,0.1) !important;
    }

    .progress {
        background: #ecf0f1;
        border-radius: 4px;
        height: 8px;
    }

    .progress-bar {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 4px;
    }

    /* Mobile Responsive */
    @media (max-width: 991.98px) {
        .dashboard-wrapper .row {
            display: flex;
            flex-direction: column;
        }

        .edumall-nav {
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            max-width: 300px;
            height: 100vh;
            z-index: 1050;
            transform: translateX(-100%);
        }

        .edumall-nav.show {
            transform: translateX(0);
        }

        .close-btn {
            display: block;
        }

        .dashboard-header-wrapper {
            flex-direction: column;
            gap: 15px;
        }

        .dashboard-header__user-info {
            flex-direction: column;
            width: 100%;
        }

        .dashboard-header__action {
            width: 100%;
        }

        .dashboard-header__action .btn {
            width: 100%;
            justify-content: center;
        }
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 5px;
        flex-wrap: wrap;
        list-style: none;
        padding: 0;
        margin: 40px 0 0 0;
    }

    .pagination li {
        margin: 0;
    }

    .pagination a,
    .pagination span {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        text-decoration: none;
        color: #3498db;
    }

    .pagination a:hover {
        background: #ecf0f1;
    }

    .pagination .active span {
        background: #3498db;
        color: white;
        border-color: #3498db;
    }

    .pagination .disabled span {
        color: #ccc;
        cursor: not-allowed;
    }
</style>
@endsection
