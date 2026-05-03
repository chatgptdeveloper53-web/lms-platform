<!DOCTYPE html>
<html class="no-js" lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title', 'EduRéussite – Plateforme LMS')</title>
    <meta name="description" content="@yield('meta_description', 'Apprenez en ligne avec EduRéussite')">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.png') }}">

    <!-- Font CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400&display=swap" rel="stylesheet">

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/edumall-icon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">

    <!-- Plugins CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/glightbox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/select2.min.css') }}">

    <!-- Style CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        /* Logo */
        .edu-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .edu-logo-shield {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px 8px 14px 14px;
            position: relative;
        }
        .edu-logo-shield::after {
            content: '✓';
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            color: white; font-size: 16px; font-weight: 700;
        }
        .edu-logo-text { font-size: 20px; font-weight: 800; color: #333; }
        .edu-logo-sm .edu-logo-shield { width: 28px; height: 28px; }
        .edu-logo-sm .edu-logo-text { font-size: 16px; }

        /* User menu */
        .header-user { display: flex; align-items: center; gap: 12px; }
        .header-user__login { color: #555; font-weight: 600; text-decoration: none; transition: color .2s; }
        .header-user__login:hover { color: #667eea; }
        .header-user__signup { padding: 8px 20px !important; font-size: 14px !important; }

        /* Auth-aware user avatar */
        .user-avatar-btn {
            display: flex; align-items: center; gap: 8px;
            background: none; border: none; cursor: pointer; padding: 0;
        }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 14px;
        }
        .user-name { font-size: 14px; font-weight: 600; color: #333; }

        /* Active nav link */
        .menu-primary__container > li > a.nav-active > span { color: #667eea; }
    </style>

    @stack('styles')
</head>

<body>
<main class="main-wrapper">

    <!-- =========================================================
         HEADER
    ========================================================= -->
    <div class="header-section header-sticky">

        <!-- Top bar (COVID / announcement banner) -->
        <div class="header-top d-none d-sm-block">
            <div class="container">
                <div class="header-top-bar-wrap">
                    <div class="header-top-bar-wrap__text text-center">
                        <p>Apprenez à votre rythme avec <strong>EduRéussite</strong>.
                            <a href="{{ route('courses.browse') }}">Découvrir les cours &rarr;</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main header -->
        <div class="header-main">
            <div class="container">
                <div class="header-main-wrapper">

                    <!-- Logo -->
                    <div class="header-logo">
                        <a class="header-logo__logo" href="{{ url('/') }}">
                            <div class="edu-logo">
                                <div class="edu-logo-shield"></div>
                                <span class="edu-logo-text">EduRéussite</span>
                            </div>
                        </a>
                    </div>

                    <div class="header-inner">

                        <!-- Search -->
                        <div class="header-serach">
                            <form action="{{ route('courses.browse') }}" method="GET">
                                <input type="text" name="search" class="header-serach__input"
                                       placeholder="Rechercher un cours…"
                                       value="{{ request('search') }}">
                                <button class="header-serach__btn" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </form>
                        </div>

                        <!-- Desktop Navigation -->
                        <div class="header-navigation d-none d-xl-block">
                            <nav class="menu-primary">
                                <ul class="menu-primary__container">

                                    <!-- Home -->
                                    <li>
                                        <a href="{{ url('/') }}"
                                           class="{{ request()->is('/') ? 'nav-active' : '' }}">
                                            <span>Accueil</span>
                                        </a>
                                    </li>

                                    <!-- Courses -->
                                    <li>
                                        <a href="{{ route('courses.browse') }}"
                                           class="{{ request()->routeIs('courses.*') ? 'nav-active' : '' }}">
                                            <span>Cours</span>
                                        </a>
                                        <ul class="sub-menu">
                                            <li>
                                                <a href="{{ route('courses.browse') }}">
                                                    <span>Parcourir les cours</span>
                                                </a>
                                            </li>
                                            @auth
                                                @if(auth()->user()->role->value === 'etudiant')
                                                    <li>
                                                        <a href="{{ route('student.dashboard') }}">
                                                            <span>Mes cours</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('student.progress.index') }}">
                                                            <span>Ma progression</span>
                                                        </a>
                                                    </li>
                                                @elseif(auth()->user()->role->value === 'enseignant')
                                                    <li>
                                                        <a href="{{ route('instructor.courses.create') }}">
                                                            <span>Créer un cours</span>
                                                        </a>
                                                    </li>
                                                @endif
                                            @endauth
                                        </ul>
                                    </li>

                                    <!-- Become Instructor (guests / students only) -->
                                    @guest
                                        <li>
                                            <a href="{{ route('register') }}">
                                                <span>Devenir instructeur</span>
                                            </a>
                                        </li>
                                    @endguest

                                    @auth
                                        @if(auth()->user()->role->value === 'etudiant')
                                            <li>
                                                <a href="{{ route('student.progress.index') }}"
                                                   class="{{ request()->routeIs('student.progress.*') ? 'nav-active' : '' }}">
                                                    <span>Ma progression</span>
                                                </a>
                                            </li>
                                        @elseif(auth()->user()->role->value === 'enseignant')
                                            <li>
                                                <a href="{{ route('instructor.dashboard') }}"
                                                   class="{{ request()->routeIs('instructor.*') ? 'nav-active' : '' }}">
                                                    <span>Mon espace</span>
                                                </a>
                                                <ul class="sub-menu">
                                                    <li>
                                                        <a href="{{ route('instructor.dashboard') }}">
                                                            <span>Tableau de bord</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('instructor.courses.create') }}">
                                                            <span>Créer un cours</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </li>
                                        @elseif(auth()->user()->role->value === 'administrateur')
                                            <li>
                                                <a href="{{ route('admin.dashboard') }}"
                                                   class="{{ request()->routeIs('admin.*') ? 'nav-active' : '' }}">
                                                    <span>Administration</span>
                                                </a>
                                                <ul class="sub-menu">
                                                    <li>
                                                        <a href="{{ route('admin.dashboard') }}">
                                                            <span>Tableau de bord</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('admin.users.index') }}">
                                                            <span>Utilisateurs</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('admin.categories.index') }}">
                                                            <span>Catégories</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('admin.competencies.index') }}">
                                                            <span>Compétences</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('admin.reports.index') }}">
                                                            <span>Rapports</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </li>
                                        @endif
                                    @endauth

                                </ul>
                            </nav>
                        </div>

                        <!-- Auth area -->
                        <div class="header-user d-none d-lg-flex align-items-center">
                            @guest
                                <div class="header-user__button">
                                    <a href="{{ route('login') }}" class="header-user__login">Se connecter</a>
                                </div>
                                <div class="header-user__button">
                                    <a href="{{ route('register') }}" class="header-user__signup btn btn-primary btn-hover-primary">
                                        S'inscrire
                                    </a>
                                </div>
                            @else
                                <!-- Logged-in user dropdown -->
                                <div class="dropdown">
                                    <button class="user-avatar-btn dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                        <div class="user-avatar">
                                            {{ strtoupper(substr(auth()->user()->prenom ?? auth()->user()->nom ?? 'U', 0, 1)) }}
                                        </div>
                                        <span class="user-name d-none d-xl-inline">
                                            {{ auth()->user()->prenom ?? auth()->user()->nom }}
                                        </span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('dashboard') }}">
                                                <i class="fas fa-th-large me-2"></i> Tableau de bord
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                                <i class="fas fa-user-circle me-2"></i> Mon profil
                                            </a>
                                        </li>
                                        @if(auth()->user()->role->value === 'etudiant')
                                            <li>
                                                <a class="dropdown-item" href="{{ route('student.progress.index') }}">
                                                    <i class="fas fa-chart-line me-2"></i> Ma progression
                                                </a>
                                            </li>
                                        @endif
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="fas fa-sign-out-alt me-2"></i> Se déconnecter
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            @endguest
                        </div>

                        <!-- Mobile toggle -->
                        <div class="header-toggle">
                            <button class="header-toggle__btn d-xl-none"
                                    data-bs-toggle="offcanvas"
                                    data-bs-target="#offcanvasMobileMenu">
                                <span class="line"></span>
                                <span class="line"></span>
                                <span class="line"></span>
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- Header End -->

    <!-- =========================================================
         MOBILE OFFCANVAS MENU
    ========================================================= -->
    <div class="offcanvas offcanvas-end offcanvas-mobile"
         id="offcanvasMobileMenu"
         style="background-image: url({{ asset('assets/images/mobile-bg.jpg') }});">
        <div class="offcanvas-header bg-white">
            <div class="offcanvas-logo">
                <a class="offcanvas-logo__logo" href="{{ url('/') }}">
                    <div class="edu-logo edu-logo-sm">
                        <div class="edu-logo-shield"></div>
                        <span class="edu-logo-text">ER</span>
                    </div>
                </a>
            </div>
            <button type="button" class="offcanvas-close" data-bs-dismiss="offcanvas">
                <i class="fal fa-times"></i>
            </button>
        </div>
        <div class="offcanvas-body">
            <nav class="canvas-menu">
                <ul class="offcanvas-menu">
                    <li><a href="{{ url('/') }}"><span>Accueil</span></a></li>
                    <li><a href="{{ route('courses.browse') }}"><span>Cours</span></a></li>

                    @auth
                        <li><a href="{{ route('dashboard') }}"><span>Tableau de bord</span></a></li>
                        @if(auth()->user()->role->value === 'etudiant')
                            <li><a href="{{ route('student.progress.index') }}"><span>Ma progression</span></a></li>
                        @elseif(auth()->user()->role->value === 'enseignant')
                            <li><a href="{{ route('instructor.courses.create') }}"><span>Créer un cours</span></a></li>
                        @elseif(auth()->user()->role->value === 'administrateur')
                            <li><a href="{{ route('admin.users.index') }}"><span>Utilisateurs</span></a></li>
                        @endif
                        <li><a href="{{ route('profile.edit') }}"><span>Mon profil</span></a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                                @csrf
                                <button type="submit" style="background:none;border:none;padding:0;cursor:pointer;font-size:inherit;color:inherit;width:100%;text-align:left;">
                                    <span>Se déconnecter</span>
                                </button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('register') }}"><span>Devenir instructeur</span></a></li>
                        <li><a href="{{ route('login') }}"><span>Se connecter</span></a></li>
                        <li><a href="{{ route('register') }}"><span>S'inscrire</span></a></li>
                    @endauth
                </ul>
            </nav>
        </div>
    </div>

    <!-- =========================================================
         PAGE CONTENT
    ========================================================= -->
    @yield('content')

    <!-- =========================================================
         FOOTER
    ========================================================= -->
    <div class="footer-section footer-bg-1">
        <div class="footer-widget-area section-padding-01">
            <div class="container">
                <div class="row gy-6">

                    <!-- Left columns -->
                    <div class="col-lg-8">
                        <div class="row gy-6">
                            <div class="col-sm-4">
                                <div class="footer-widget">
                                    <h4 class="footer-widget__title">Plateforme</h4>
                                    <ul class="footer-widget__link">
                                        <li><a href="{{ url('/') }}">Accueil</a></li>
                                        <li><a href="{{ route('courses.browse') }}">Tous les cours</a></li>
                                        <li><a href="{{ route('register') }}">Devenir instructeur</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="footer-widget">
                                    <h4 class="footer-widget__title">Mon espace</h4>
                                    <ul class="footer-widget__link">
                                        @auth
                                            <li><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                                            <li><a href="{{ route('profile.edit') }}">Mon profil</a></li>
                                            @if(auth()->user()->role->value === 'etudiant')
                                                <li><a href="{{ route('student.progress.index') }}">Ma progression</a></li>
                                            @endif
                                        @else
                                            <li><a href="{{ route('login') }}">Se connecter</a></li>
                                            <li><a href="{{ route('register') }}">Créer un compte</a></li>
                                        @endauth
                                    </ul>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="footer-widget">
                                    <h4 class="footer-widget__title">Support</h4>
                                    <ul class="footer-widget__link">
                                        <li><a href="#">FAQ</a></li>
                                        <li><a href="#">Contact</a></li>
                                        <li><a href="#">Aide</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: branding -->
                    <div class="col-lg-4">
                        <div class="footer-widget text-center">
                            <a href="{{ url('/') }}" class="footer-widget__logo">
                                <div class="edu-logo edu-logo-sm" style="justify-content:center;">
                                    <div class="edu-logo-shield"></div>
                                    <span class="edu-logo-text">EduRéussite</span>
                                </div>
                            </a>
                            <div class="footer-widget__social mt-3">
                                <a href="https://twitter.com/" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a>
                                <a href="https://www.facebook.com/" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://www.linkedin.com/" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a>
                                <a href="https://www.youtube.com/" target="_blank" rel="noopener"><i class="fab fa-youtube"></i></a>
                            </div>
                            <p class="footer-widget__copyright mt-3">
                                &copy; {{ date('Y') }} <span>EduRéussite</span>. Tous droits réservés.
                            </p>
                            <ul class="footer-widget__link flex-row gap-8 justify-content-center">
                                <li><a href="#">Conditions d'utilisation</a></li>
                                <li><a href="#">Confidentialité</a></li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

</main>

<!-- =========================================================
     SCRIPTS
========================================================= -->
<script src="{{ asset('assets/js/vendor/modernizr-3.11.7.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/jquery-migrate-3.3.2.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>

<script src="{{ asset('assets/js/plugins/aos.js') }}"></script>
<script src="{{ asset('assets/js/plugins/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/glightbox.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/select2.min.js') }}"></script>

<script src="{{ asset('assets/js/main.js') }}"></script>

@stack('scripts')
</body>
</html>
