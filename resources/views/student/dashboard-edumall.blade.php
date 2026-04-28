@extends('layouts.guest')

@section('title', 'Student Dashboard')

@section('content')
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
                        <div class="dashboard-header__user-rating">
                            <div class="rating-star">
                                <div class="rating-label" style="width: {{ $stats['progression_moyenne'] }}%;"></div>
                            </div>
                            <p>{{ number_format($stats['progression_moyenne'], 2) }}% <span>({{ $stats['total_cours'] }} courses)</span></p>
                        </div>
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
                            <a class="dashboard-info__card-box" href="{{ route('student.dashboard') }}">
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
                            <a class="dashboard-info__card-box" href="{{ route('student.dashboard') }}">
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
                            <a class="dashboard-info__card-box" href="{{ route('student.dashboard') }}">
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
                    <div class="col-md-4 col-sm-6">
                        <!-- Dashboard Info Card Start -->
                        <div class="dashboard-info__card">
                            <div class="dashboard-info__card-box">
                                <div class="dashboard-info__card-icon icon-color-04">
                                    <i class="edumi edumi-group"></i>
                                </div>
                                <div class="dashboard-info__card-content">
                                    <div class="dashboard-info__card-value">{{ $stats['progression_moyenne'] }}%</div>
                                    <div class="dashboard-info__card-heading">Progression Moyenne</div>
                                </div>
                            </div>
                        </div>
                        <!-- Dashboard Info Card End -->
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <!-- Dashboard Info Card Start -->
                        <div class="dashboard-info__card">
                            <div class="dashboard-info__card-box">
                                <div class="dashboard-info__card-icon icon-color-05">
                                    <i class="edumi edumi-user-support"></i>
                                </div>
                                <div class="dashboard-info__card-content">
                                    <div class="dashboard-info__card-value">{{ $stats['total_heures'] }}</div>
                                    <div class="dashboard-info__card-heading">Heures Estimées</div>
                                </div>
                            </div>
                        </div>
                        <!-- Dashboard Info Card End -->
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <!-- Dashboard Info Card Start -->
                        <div class="dashboard-info__card">
                            <div class="dashboard-info__card-box">
                                <div class="dashboard-info__card-icon icon-color-06">
                                    <i class="edumi edumi-coin"></i>
                                </div>
                                <div class="dashboard-info__card-content">
                                    <div class="dashboard-info__card-value">{{ count($mesCours) }}</div>
                                    <div class="dashboard-info__card-heading">Mes Cours</div>
                                </div>
                            </div>
                        </div>
                        <!-- Dashboard Info Card End -->
                    </div>
                </div>
            </div>
            <!-- Dashboard Info End -->

            <!-- My Courses Section Start -->
            @if($mesCours->count() > 0)
                <div style="margin-top: 40px;">
                    <h4 class="dashboard-title">📚 Mes Cours</h4>
                    <div class="row gy-6">
                        @foreach($mesCours as $cours)
                            <div class="col-lg-4 col-md-6">
                                <div class="edumall-course edumall-course--style-01">
                                    <div class="edumall-course__thumbnail">
                                        <a href="#" class="edumall-course__thumbnail-link">
                                            <img src="{{ asset('assets/images/courses/courses-1.jpg') }}" alt="Course" width="311" height="235">
                                        </a>
                                    </div>
                                    <div class="edumall-course__content">
                                        <h4 class="edumall-course__title"><a href="#">{{ $cours->titre }}</a></h4>
                                        <p class="edumall-course__instructor"><a href="#">{{ $cours->enseignant->user->nom ?? 'Instructeur' }}</a></p>

                                        <!-- Progress Bar -->
                                        <div style="margin: 15px 0;">
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar" role="progressbar" style="width: {{ $cours->pivot->progression ?? 0 }}%" aria-valuenow="{{ $cours->pivot->progression ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <small class="text-muted">{{ round($cours->pivot->progression ?? 0) }}% complété</small>
                                        </div>

                                        <div class="edumall-course__footer">
                                            <a href="#" class="btn btn-sm btn-outline-primary">Continuer</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($mesCours->hasPages())
                        <div style="margin-top: 30px;">
                            {{ $mesCours->links() }}
                        </div>
                    @endif
                </div>
            @else
                <div style="margin-top: 40px; text-align: center; padding: 40px;">
                    <p style="font-size: 16px; color: #666;">Vous n'êtes inscrit à aucun cours. Découvrez nos cours recommandés!</p>
                    <a href="{{ route('courses.browse') }}" class="btn btn-primary" style="margin-top: 20px;">Voir tous les cours</a>
                </div>
            @endif

            <!-- Recommended Courses Section Start -->
            @if($coursRecommandes->count() > 0)
                <div style="margin-top: 60px;">
                    <h4 class="dashboard-title">✨ Cours Recommandés</h4>
                    <div class="row gy-6">
                        @foreach($coursRecommandes->take(3) as $cours)
                            <div class="col-lg-4 col-md-6">
                                <div class="edumall-course edumall-course--style-01">
                                    <div class="edumall-course__thumbnail">
                                        <a href="#" class="edumall-course__thumbnail-link">
                                            <img src="{{ asset('assets/images/courses/courses-1.jpg') }}" alt="Course" width="311" height="235">
                                        </a>
                                        <span class="edumall-course__badge">Recommandé</span>
                                    </div>
                                    <div class="edumall-course__content">
                                        <h4 class="edumall-course__title"><a href="#">{{ $cours->titre }}</a></h4>
                                        <p class="edumall-course__instructor"><a href="#">{{ $cours->enseignant->user->nom ?? 'Instructeur' }}</a></p>

                                        @if($cours->categorie)
                                            <p class="edumall-course__category">{{ $cours->categorie->nom }}</p>
                                        @endif

                                        <p class="edumall-course__description" style="font-size: 13px; color: #666;">
                                            {{ Str::limit($cours->description, 80) }}
                                        </p>

                                        <div class="edumall-course__footer">
                                            <form method="POST" action="{{ route('courses.enroll', $cours->id) }}" style="width: 100%;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" style="width: 100%;">S'inscrire</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="text-align: center; margin-top: 30px;">
                        <a href="{{ route('courses.browse') }}" class="btn btn-outline-primary">Voir tous les cours →</a>
                    </div>
                </div>
            @endif

        </div>

    </div>
    <!-- Dashboard Content End -->

</main>
@endsection
