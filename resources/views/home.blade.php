<!DOCTYPE html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>EduMall - LMS & e-Learning Platform Template</title>
    <meta name="robots" content="noindex, follow" />
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.png') }}">

    <!-- CSS (Font, Vendor, Icon, Plugins & Style CSS files) -->

    <!-- Font CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400&amp;display=swap" rel="stylesheet">

    <!-- Vendor CSS (Bootstrap & Icon Font) -->
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/edumall-icon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">

    <!-- Plugins CSS (All Plugins Files) -->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/jquery.powertip.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/glightbox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/ion.rangeSlider.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/select2.min.css') }}">

    <!-- Style CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <!-- Fix for category and course sections visibility -->
    <style>
        .section-padding-02 {
            display: block !important;
            visibility: visible !important;
            min-height: auto !important;
        }

        .row.g-6 {
            display: flex !important;
            flex-wrap: wrap !important;
            margin-left: -0.75rem !important;
            margin-right: -0.75rem !important;
            margin-top: calc(var(--bs-gutter-y) * -1) !important;
            visibility: visible !important;
        }

        .row.g-6 > * {
            flex-shrink: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            padding-right: calc(var(--bs-gutter-x) / 2) !important;
            padding-left: calc(var(--bs-gutter-x) / 2) !important;
            margin-top: var(--bs-gutter-y) !important;
            visibility: visible !important;
            display: block !important;
        }

        .col-lg-3 {
            display: block !important;
            visibility: visible !important;
        }

        .category-card {
            display: block !important;
            visibility: visible !important;
        }
    </style>

</head>
<body>
    <main class="main-wrapper">
        <!-- Header start -->
        <div class="header-section header-sticky">
            <div class="header-top d-none d-sm-block">
                <div class="container">
                    <div class="header-top-bar-wrap">
                        <div class="header-top-bar-wrap__text text-center">
                            <p>Continuez à apprendre avec des ressources gratuites pendant la <strong>COVID-19.</strong> <a href="#">En savoir plus</a></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="header-main">
                <div class="container">
                    <div class="header-main-wrapper">
                        <div class="header-logo">
                            <a class="header-logo__logo" href="{{ url('/') }}">
                                <div class="edu-logo">
                                    <div class="edu-logo-shield"></div>
                                    <span class="edu-logo-text">EduRéussite</span>
                                </div>
                            </a>
                        </div>
                        <div class="header-inner">
                            <div class="header-serach">
                                <form action="#">
                                    <input type="text" class="header-serach__input" placeholder="Rechercher...">
                                    <button class="header-serach__btn"><i class="fas fa-search"></i></button>
                                </form>
                            </div>
                            <div class="header-navigation d-none d-xl-block">
                                <nav class="menu-primary">
                                    <ul class="menu-primary__container">
                                        <li><a class="active" href="#"><span>Démo</span></a></li>
                                        <li><a href="#"><span>Devenir instructeur</span></a></li>
                                    </ul>
                                </nav>
                            </div>
                            <div class="header-action">
                                <a href="#" class="header-action__btn">
                                    <i class="fas fa-shopping-basket"></i>
                                    <span class="header-action__number">3</span>
                                </a>
                            </div>
                            <div class="header-user d-none d-lg-flex">
                                <div class="header-user__button">
                                    <a href="{{ route('login') }}" class="header-user__login">Se connecter</a>
                                </div>
                                <div class="header-user__button">
                                    <a href="{{ route('register') }}" class="header-user__signup btn btn-primary btn-hover-primary">S'inscrire</a>
                                </div>
                            </div>
                            <div class="header-toggle">
                                <button class="header-toggle__btn d-xl-none" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMobileMenu">
                                    <span class="line"></span>
                                    <span class="line"></span>
                                    <span class="line"></span>
                                </button>
                                <button class="header-toggle__btn search-open d-flex d-md-none">
                                    <span class="dots"></span>
                                    <span class="dots"></span>
                                    <span class="dots"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Header End -->

        <div class="offcanvas offcanvas-end offcanvas-mobile" id="offcanvasMobileMenu" style="background-image: url({{ asset('assets/images/mobile-bg.jpg') }});">
            <div class="offcanvas-header bg-white">
                <div class="offcanvas-logo">
                    <a class="offcanvas-logo__logo" href="{{ url('/') }}">
                        <div class="edu-logo edu-logo-sm">
                            <div class="edu-logo-shield"></div>
                            <span class="edu-logo-text">ER</span>
                        </div>
                    </a>
                </div>
                <button type="button" class="offcanvas-close" data-bs-dismiss="offcanvas"><i class="fal fa-times"></i></button>
            </div>
            <div class="offcanvas-body">
                <nav class="canvas-menu">
                    <ul class="offcanvas-menu">
                        <li><a class="active" href="#"><span>Démo</span></a></li>
                        <li><a href="#"><span>Devenir instructeur</span></a></li>
                    </ul>
                </nav>
            </div>
        </div>
        <!-- Slider Section Start -->
        {{-- <div class="slider-section slider-section-02">
            <div class="slider-wrapper scene">
                <div class="container">
                    <div class="row align-items-center gy-10">
                        <div class="col-md-6">

                            <!-- Slider Caption Start -->
                            <div class="slider-caption-02" data-aos="fade-up" data-aos-duration="1000">
                                <h3 class="slider-caption-02__sub-title">Continuez à apprendre</h3>
                                <h2 class="slider-caption-02__main-title">Connectez-vous avec nos <mark>experts</mark></h2>
                                <p>Acquérez des connaissances globales et développez vos compétences professionnelles</p>
                                <a href="course-grid-left-sidebar.html" class="slider-caption-02__btn btn btn-primary btn-hover-secondary">Trouver des cours</a>
                            </div>
                            <!-- Slider Caption End -->

                        </div>
                        <div class="col-md-6">

                            <!-- Slider Image Start -->
                            <div class="slider-image pb-0">
                                <div class="slider-image__image text-center" data-aos="fade-up" data-aos-duration="1000">
                                    <img src="{{ asset('assets/images/home-02-hero-image.png') }}" alt="Image principale" width="449" height="541">
                                </div>

                                <div class="slider-image-widget-02" data-aos="zoom-in-left" data-aos-duration="1000" data-aos-delay="1000">
                                    <div class="slider-image-widget-02__icon">
                                        <!-- SVG unchanged -->
                                    </div>
                                    <div class="slider-image-widget-02__caption">
                                        <div class="slider-image-widget-02__rating">
                                            <div class="rating-star">
                                                <div class="rating-label" style="width: 100%;"></div>
                                            </div>
                                            <span>(1 492)</span>
                                        </div>
                                        <h4 class="slider-image-widget-02__title">Oliver / <span>Rédacteur et correcteur</span></h4>
                                    </div>
                                </div>
                            </div>
                            <!-- Slider Image End -->

                        </div>
                    </div>
                </div>

                <img class="slider-section__shape-01" data-depth="0.8" src="{{ asset('assets/images/shape/edumall-shape-grid-dots.png') }}" alt="Forme" width="417" height="371">
                <div class="slider-section__shape-02" data-depth="-1"></div>
                <div class="slider-section__shape-03" data-depth="-1.6"></div>
                <img class="slider-section__shape-04" data-depth="-0.6" src="{{ asset('assets/images/shape/edumall-shape-01.png') }}" alt="Forme" width="179" height="178">

            </div>
        </div> --}}
        <!-- Slider Section End -->

        <!-- Top Categories Start -->
        <div class="section-padding-02" style="background: #f8f9fa;">
            <div class="container">

                <div class="row">
                    <div class="col-sm-8">
                        <!-- Section Title Start -->
                        <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                            <h2 class="section-title__title">Top <mark>Categories</mark></h2>
                        </div>
                        <!-- Section Title End -->
                    </div>
                    <div class="col-sm-4">
                        <!-- Category Start -->
                        <div class="section-btn-02 text-sm-end" data-aos="fade-up" data-aos-duration="1000">
                            <a class="btn btn-light btn-hover-primary" href="{{ route('courses.browse') }}">Voir tout</a>
                        </div>
                        <!-- Category End -->
                    </div>
                </div>

                <div class="row g-6">
                    @foreach($categories as $categorie)
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <!-- Category Card Start -->
                            <div class="category-card" data-aos="fade-up" data-aos-duration="1000" style="background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: all 0.3s; cursor: pointer; text-decoration: none; color: inherit; display: block;">
                                <div style="font-size: 48px; margin-bottom: 15px; color: #667eea;">
                                    @switch($categorie->nom)
                                        @case('Web Development')
                                            <i class="edumi edumi-code"></i>
                                        @break
                                        @case('Mobile')
                                            <i class="edumi edumi-mobile"></i>
                                        @break
                                        @case('Data Science')
                                            <i class="edumi edumi-analytics"></i>
                                        @break
                                        @case('Design')
                                            <i class="edumi edumi-layout"></i>
                                        @break
                                        @case('Cloud Computing')
                                            <i class="edumi edumi-cloud"></i>
                                        @break
                                        @default
                                            <i class="edumi edumi-book"></i>
                                    @endswitch
                                </div>
                                <h4 style="font-size: 16px; font-weight: 700; margin: 0 0 10px 0; color: #333;">{{ $categorie->nom }}</h4>
                                <p style="font-size: 13px; color: #999; margin: 0;">{{ $categorie->description ?? '' }}</p>
                            </div>
                            <!-- Category Card End -->
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
        <!-- Top Categories End -->

        <!-- Guides Start -->
        <div class="section-padding-02">
            <div class="container">

                <div class="row">
                    <div class="col-sm-8">
                        <!-- Section Title Start -->
                        <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                            <h2 class="section-title__title">Guides <mark>EduMall</mark></h2>
                        </div>
                        <!-- Section Title End -->
                    </div>
                    <div class="col-sm-4">
                        <!-- Category Start -->
                        <div class="section-btn-02 text-sm-end" data-aos="fade-up" data-aos-duration="1000">
                            <a class="btn btn-light btn-hover-primary" href="#">Voir tout</a>
                        </div>
                        <!-- Category End -->
                    </div>
                </div>

                <div class="row g-6">
                    <div class="col-lg-3 col-sm-6">
                        <!-- Edumall Box Item Start -->
                        <div class="edumall-box-item text-center" data-aos="fade-up" data-aos-duration="1000">
                            <div class="edumall-box-item__icon">
                                <img src="{{ asset('assets/images/icon/image-box-01.png') }}" alt="Icône" width="99" height="100">
                            </div>
                            <div class="edumall-box-item__content">
                                <h4 class="edumall-box-item__title">Apprenez les compétences essentielles</h4>
                                <p>Comme le design graphique, l’analyse commerciale, le codage et bien plus</p>
                            </div>
                        </div>
                        <!-- Edumall Box Item End -->
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="edumall-box-item text-center" data-aos="fade-up" data-aos-duration="1000">
                            <div class="edumall-box-item__icon">
                                <img src="{{ asset('assets/images/icon/image-box-02.png') }}" alt="Icône" width="100" height="100">
                            </div>
                            <div class="edumall-box-item__content">
                                <h4 class="edumall-box-item__title">Obtenez des certificats et diplômes</h4>
                                <p>Provenant des meilleures institutions et universités reconnues dans le monde</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="edumall-box-item text-center" data-aos="fade-up" data-aos-duration="1000">
                            <div class="edumall-box-item__icon">
                                <img src="{{ asset('assets/images/icon/image-box-03.png') }}" alt="Icône" width="100" height="100">
                            </div>
                            <div class="edumall-box-item__content">
                                <h4 class="edumall-box-item__title">Préparez-vous pour votre prochaine carrière</h4>
                                <p>Avec une forte demande de maîtrise des nouvelles compétences en IT, analyse et plus</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="edumall-box-item text-center" data-aos="fade-up" data-aos-duration="1000">
                            <div class="edumall-box-item__icon">
                                <img src="{{ asset('assets/images/icon/image-box-04.png') }}" alt="Icône" width="90" height="100">
                            </div>
                            <div class="edumall-box-item__content">
                                <h4 class="edumall-box-item__title">Maîtrisez différents domaines</h4>
                                <p>Avec des milliers de cours EduMall dispensés par des experts de haut niveau</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- Guides End -->

        <!-- Popular Courses Start -->
        <div class="section-padding-02" style="background: white;">
            <div class="container">

                <div class="row">
                    <div class="col-sm-8">
                        <!-- Section Title Start -->
                        <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                            <h2 class="section-title__title">Cours <mark>Populaires</mark></h2>
                        </div>
                        <!-- Section Title End -->
                    </div>
                    <div class="col-sm-4">
                        <!-- Category Start -->
                        <div class="section-btn-02 text-sm-end" data-aos="fade-up" data-aos-duration="1000">
                            <a class="btn btn-light btn-hover-primary" href="{{ route('courses.browse') }}">Voir tous les cours</a>
                        </div>
                        <!-- Category End -->
                    </div>
                </div>

                <div class="row g-6">
                    @foreach($courses as $cours)
                        <div class="col-lg-3 col-md-6">
                            <!-- Course Card Start -->
                            <div class="edumall-course edumall-course--style-01" data-aos="fade-up" data-aos-duration="1000" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: all 0.3s;">
                                <div class="edumall-course__thumbnail" style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; font-size: 48px; color: white; position: relative;">
                                    📚
                                    @if($cours->nombre_vues > 100)
                                        <span style="position: absolute; top: 10px; right: 10px; background: #27ae60; color: white; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">⭐ Populaire</span>
                                    @endif
                                </div>
                                <div class="edumall-course__content" style="padding: 20px;">
                                    <h4 class="edumall-course__title" style="font-size: 16px; font-weight: 700; margin: 0 0 10px 0; min-height: 40px;">
                                        <a href="{{ route('courses.show', $cours->id) }}" style="color: #333; text-decoration: none;">{{ $cours->titre }}</a>
                                    </h4>
                                    <p class="edumall-course__instructor" style="font-size: 13px; color: #999; margin: 0 0 15px 0;">{{ $cours->enseignant->user->nom ?? 'Instructeur' }}</p>

                                    @if($cours->categorie)
                                        <p class="edumall-course__category" style="display: inline-block; background: #ecf0f1; padding: 4px 8px; border-radius: 4px; font-size: 11px; color: #666; margin: 0 0 10px 0;">{{ $cours->categorie->nom }}</p>
                                    @endif

                                    <!-- Level and Duration -->
                                    <div style="display: flex; gap: 8px; margin: 10px 0; font-size: 12px;">
                                        <span style="background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 4px;">
                                            @switch($cours->niveau->value)
                                                @case('debutant') 🌱 Débutant @break
                                                @case('intermediaire') 📈 Intermédiaire @break
                                                @case('avance') ⭐ Avancé @break
                                            @endswitch
                                        </span>
                                        <span style="background: #d1ecf1; color: #0c5460; padding: 4px 8px; border-radius: 4px;">
                                            ⏱️ {{ $cours->duree_estimee ?? 'N/A' }}h
                                        </span>
                                    </div>

                                    <p class="edumall-course__description" style="font-size: 13px; color: #666; height: 40px; overflow: hidden; margin: 10px 0;">
                                        {{ Str::limit($cours->description, 65) }}
                                    </p>

                                    <!-- Stats -->
                                    <div style="display: flex; justify-content: space-between; font-size: 12px; color: #999; margin: 10px 0; padding: 10px 0; border-top: 1px solid #eee;">
                                        <span>👥 {{ $cours->etudiants->count() }} inscrits</span>
                                        <span>👁️ {{ $cours->nombre_vues ?? 0 }} vues</span>
                                    </div>

                                    <div class="edumall-course__footer">
                                        @if(auth()->check() && auth()->user()->role->value === 'etudiant')
                                            <form method="POST" action="{{ route('courses.enroll', $cours->id) }}" style="width: 100%; margin: 0;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" style="width: 100%; background: #667eea; color: white; border: none; padding: 10px; border-radius: 6px; cursor: pointer; font-weight: 600;">S'inscrire</button>
                                            </form>
                                        @else
                                            <a href="{{ route('login') }}" class="btn btn-sm btn-primary" style="width: 100%; background: #667eea; color: white; padding: 10px; border-radius: 6px; cursor: pointer; font-weight: 600; display: block; text-align: center; text-decoration: none;">S'inscrire</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <!-- Course Card End -->
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
        <!-- Popular Courses End -->

        <div class="footer-section footer-bg-1">
            <div class="footer-widget-area section-padding-01">
                <div class="container">
                    <div class="row gy-6">
                        <div class="col-lg-8">
                            <div class="row gy-6">
                                <div class="col-sm-4">
                                    <div class="footer-widget">
                                        <h4 class="footer-widget__title">À propos</h4>
                                        <ul class="footer-widget__link">
                                            <li><a href="#">À propos de nous</a></li>
                                            <li><a href="#">Cours</a></li>
                                            <li><a href="#">Instructeur</a></li>
                                            <li><a href="#">Événements</a></li>
                                            <li><a href="#">Devenir enseignant</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="footer-widget">
                                        <h4 class="footer-widget__title">Liens</h4>
                                        <ul class="footer-widget__link">
                                            <li><a href="#">Actualités & Blogs</a></li>
                                            <li><a href="#">Bibliothèque</a></li>
                                            <li><a href="#">Galerie</a></li>
                                            <li><a href="#">Partenaires</a></li>
                                            <li><a href="#">Carrière</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="footer-widget">
                                        <h4 class="footer-widget__title">Support</h4>
                                        <ul class="footer-widget__link">
                                            <li><a href="#">Documentation</a></li>
                                            <li><a href="#">FAQ</a></li>
                                            <li><a href="#">Forum</a></li>
                                            <li><a href="#">Plan du site</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="footer-widget text-center">
                                <a href="{{ url('/') }}" class="footer-widget__logo">
                                    <div class="edu-logo edu-logo-sm">
                                        <div class="edu-logo-shield"></div>
                                        <span class="edu-logo-text">EduRéussite</span>
                                    </div>
                                </a>
                                <div class="footer-widget__social">
                                    <a href="https://twitter.com/" target="_blank"><i class="fab fa-twitter"></i></a>
                                    <a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="https://www.youtube.com/" target="_blank"><i class="fab fa-youtube"></i></a>
                                </div>
                                <p class="footer-widget__copyright">
                                    &copy; 2023 <span>EduRéussite</span> Fait avec <i class="fa fa-heart"></i> par <a href="#">BootXperts</a>
                                </p>
                                <ul class="footer-widget__link flex-row gap-8 justify-content-center">
                                    <li><a href="#">Conditions d'utilisation</a></li>
                                    <li><a href="#">Politique de confidentialité</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    


    <!-- JS Vendor, Plugins & Activation Script Files -->

    <!-- Vendors JS -->
    <script src="{{ asset('assets/js/vendor/modernizr-3.11.7.min.js"></script>
    <script src="{{ asset('assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets/js/vendor/jquery-migrate-3.3.2.min.js"></script>
    <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js"></script>

    <!-- Plugins JS -->
    <script src="{{ asset('assets/js/plugins/aos.js"></script>
    <script src="{{ asset('assets/js/plugins/parallax.js"></script>
    <script src="{{ asset('assets/js/plugins/swiper-bundle.min.js"></script>
    <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="{{ asset('assets/js/plugins/jquery.powertip.min.js"></script>
    <script src="{{ asset('assets/js/plugins/nice-select.min.js"></script>
    <script src="{{ asset('assets/js/plugins/glightbox.min.js"></script>
    <script src="{{ asset('assets/js/plugins/jquery.sticky-kit.min.js"></script>
    <script src="{{ asset('assets/js/plugins/imagesloaded.pkgd.min.js"></script>
    <script src="{{ asset('assets/js/plugins/masonry.pkgd.min.js"></script>
    <script src="{{ asset('assets/js/plugins/flatpickr.js"></script>
    <script src="{{ asset('assets/js/plugins/range-slider.js"></script>
    <script src="{{ asset('assets/js/plugins/select2.min.js"></script>


    <!-- Activation JS -->
    <script src="{{ asset('assets/js/main.js"></script>


</body>
</html>
