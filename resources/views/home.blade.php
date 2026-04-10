<!DOCTYPE html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ config('app.name', 'EduRéussite') }} - Home</title>
    <meta name="robots" content="index, follow" />
    <meta name="description" content="EduRéussite LMS homepage for courses and learning platform." />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/vendor/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/edumall-icon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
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

        .header-logo__logo .edu-logo {
            color: #031f42;
            position: relative;
        }

        .header-logo__logo .edu-logo-text {
            font-size: 20px;
        }

        .edu-logo-sm .edu-logo-shield {
            width: 36px;
            height: 36px;
        }

        .edu-logo-sm .edu-logo-text {
            font-size: 14px;
        }

        .edu-logo-lg .edu-logo-shield {
            width: 80px;
            height: 80px;
        }

        .edu-logo-lg .edu-logo-text {
            font-size: 28px;
            color: #ffffff;
            font-weight: 800;
        }

        .footer-widget__logo .edu-logo {
            flex-direction: column;
            gap: 8px;
        }

        .footer-widget__logo .edu-logo-text {
            font-size: 12px;
            color: #031f42;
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
                            <p>Keep learning with free resources during <strong>COVID-19.</strong> <a href="#">Learn more</a></p>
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
                                    <input type="text" class="header-serach__input" placeholder="Search...">
                                    <button class="header-serach__btn"><i class="fas fa-search"></i></button>
                                </form>
                            </div>
                            <div class="header-navigation d-none d-xl-block">
                                <nav class="menu-primary">
                                    <ul class="menu-primary__container">
                                        <li><a class="active" href="#"><span>Demo</span></a></li>
                                        <li><a href="#"><span>Become an Instructor</span></a></li>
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
                                    <a href="{{ route('login') }}" class="header-user__login">Log In</a>
                                </div>
                                <div class="header-user__button">
                                    <a href="{{ route('register') }}" class="header-user__signup btn btn-primary btn-hover-primary">Sign Up</a>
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
                        <li><a class="active" href="#"><span>Demo</span></a></li>
                        <li><a href="#"><span>Become an Instructor</span></a></li>
                    </ul>
                </nav>
            </div>
        </div>

        <div class="slider-section">
            <div class="slider-wrapper scene">
                <div class="container">
                    <div class="row align-items-center gy-10">
                        <div class="col-md-6">
                            <div class="slider-widget" data-aos="fade-up" data-aos-duration="1000">
                                <div class="slider-caption">
                                    <h3 class="slider-caption__sub-title">Start to success</h3>
                                    <h2 class="slider-caption__main-title">Access To <mark>5500+</mark> Courses from <mark>480</mark> Instructors & Institutions</h2>
                                    <p>Take your learning organisation to the next level.</p>
                                </div>
                                <div class="slider-search">
                                    <form action="#">
                                        <input class="slider-search__field" placeholder="What do you want to learn?">
                                        <button type="submit" class="slider-search__submit">
                                            <i class="search-btn-icon fas fa-search"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="slider-image">
                                <div class="slider-image__image text-center text-lg-end" data-aos="fade-up" data-aos-duration="1000">
                                    <img src="{{ asset('assets/images/home-01-hero-image.png') }}" alt="Hero Image" width="599" height="480">
                                </div>
                                <div class="slider-image-widget" data-aos="zoom-in-left" data-aos-duration="1000" data-aos-delay="1000">
                                    <div class="slider-image-widget__icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 53">
                                            <g fill-rule="nonzero">
                                                <path d="M46.2977393,23.4211436 C45.3957447,23.4211436 44.6636968,22.6890957 44.6636968,21.787101 C44.6636968,15.5297872 42.2281915,9.64946809 37.8051861,5.22446809 C37.1668883,4.58617021 37.1668883,3.55132984 37.8051861,2.91303197 C38.443484,2.27473409 39.4783245,2.27473409 40.1170213,2.91303197 C45.156383,7.95438832 47.9317819,14.6585106 47.9317819,21.787101 C47.9317819,22.6890957 47.199734,23.4211436 46.2977393,23.4211436 L46.2977393,23.4211436 Z M2,23.4211436 C0.732047898,23.4211436 0,22.6890957 0,21.787101 C0,14.6585106 2.77579792,7.95438832 7.81715428,2.91502662 C8.45545215,2.27672875 9.49069154,2.27672875 10.1289894,2.91502662 C10.7672873,3.55332449 10.7672873,4.58856388 10.1289894,5.22686175 C5.70398931,9.64946809 3.26808511,15.5297872 3.26808511,21.787101 C3.26808511,22.6890957 2.53603721,23.4211436 1.63404255,23.4211436 Z M23.9660905,52.2893617 C19.4605053,52.2893617 15.7958777,48.6247341 15.7958777,44.1191489 C15.7958777,43.2171543 16.5279256,42.4851064 17.4299202,42.4851064 C18.3319149,42.4851064 19.0639628,43.2171543 19.0639628,44.1191489 C19.0639628,46.8231382 21.262101,49.0212766 23.9660905,49.0212766 C26.6696809,49.0212766 28.8682181,46.8231382 28.8682181,44.1191489 C28.8682181,43.2171543 29.600266,42.4851064 30.5022607,42.4851064 C31.4042553,42.4851064 32.1363032,43.2171543 32.1363032,44.1191489 C32.1363032,48.6247341 28.4716755,52.2893617 23.9660905,52.2893617 L23.9660905,52.2893617 Z M41.9405585,45.7531915 L5.99162237,45.7531915 C3.88882979,45.7531915 2.1785904,44.0429521 2.1785904,41.9405585 C2.1785904,40.8247341 2.66449471,39.7683511 3.51223404,39.0426862 C6.82579792,36.2429521 8.71476061,32.1734043 8.71476061,27.8617021 L8.71476061,21.787101 C8.71476061,13.3775266 15.556117,6.53617021 23.9660905,6.53617021 C32.3756649,6.53617021 39.2170213,13.3775266 39.2170213,21.787101 L39.2170213,27.8617021 C39.2170213,32.1734043 41.1059841,36.2429521 44.3980053,39.0275266 C45.2672873,39.7683511 45.7531915,40.8247341 45.7531915,41.9405585 C45.7531915,44.0429521 44.0429521,45.7531915 41.9405585,45.7531915 Z M23.9660905,9.80425532 C17.3577128,9.80425532 11.9828457,15.1791223 11.9828457,21.787101 L11.9828457,27.8617021 C11.9828457,33.1360372 9.6714096,38.1167553 5.6429521,41.5220744 C5.56675527,41.5875001 5.44667551,41.7227393 5.44667551,41.9405585 C5.44667551,42.2365691 5.69521277,42.4851064 5.99162237,42.4851064 L41.9405585,42.4851064 C42.2365691,42.4851064 42.4851064,42.2365691 42.4851064,41.9405585 C42.4851064,41.7227393 42.3654255,41.5875001 42.2932181,41.5264627 C38.2603723,38.1167553 35.9489362,33.1360372 35.9489362,27.8617021 L35.9489362,21.787101 C35.9489362,15.1791223 30.5740692,9.80425532 23.9660905,9.80425532 Z"></path>
                                            </g>
                                        </svg>
                                    </div>
                                    <div class="slider-image-widget__caption">
                                        <h4 class="slider-image-widget__title">Tomorrow is our <strong>"When I Grow Up" Spirit Day!</strong></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <img class="slider-section__shape-01" data-depth="0.8" src="{{ asset('assets/images/shape/edumall-shape-grid-dots.png') }}" alt="Shape" width="417" height="371">
                <div class="slider-section__shape-02" data-depth="-1"></div>
                <div class="slider-section__shape-03" data-depth="1.6"></div>
                <img class="slider-section__shape-04" data-depth="-0.6" src="{{ asset('assets/images/shape/edumall-shape-01.png') }}" alt="Shape" width="179" height="178">
            </div>
        </div>

        <div class="footer-section footer-bg-1">
            <div class="footer-widget-area section-padding-01">
                <div class="container">
                    <div class="row gy-6">
                        <div class="col-lg-8">
                            <div class="row gy-6">
                                <div class="col-sm-4">
                                    <div class="footer-widget">
                                        <h4 class="footer-widget__title">About</h4>
                                        <ul class="footer-widget__link">
                                            <li><a href="#">About Us</a></li>
                                            <li><a href="#">Courses</a></li>
                                            <li><a href="#">Instructor</a></li>
                                            <li><a href="#">Events</a></li>
                                            <li><a href="#">Become A Teacher</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="footer-widget">
                                        <h4 class="footer-widget__title">Links</h4>
                                        <ul class="footer-widget__link">
                                            <li><a href="#">News & Blogs</a></li>
                                            <li><a href="#">Library</a></li>
                                            <li><a href="#">Gallery</a></li>
                                            <li><a href="#">Partners</a></li>
                                            <li><a href="#">Career</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="footer-widget">
                                        <h4 class="footer-widget__title">Support</h4>
                                        <ul class="footer-widget__link">
                                            <li><a href="#">Documentation</a></li>
                                            <li><a href="#">FAQs</a></li>
                                            <li><a href="#">Forum</a></li>
                                            <li><a href="#">Sitemap</a></li>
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
                                <p class="footer-widget__copyright">&copy; 2023 <span>EduRéussite</span> Made with <i class="fa fa-heart"></i> by <a href="#">BootXperts</a></p>
                                <ul class="footer-widget__link flex-row gap-8 justify-content-center">
                                    <li><a href="#">Terms of Use</a></li>
                                    <li><a href="#">Privacy Policy</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="{{ asset('assets/js/vendor/modernizr-3.11.7.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/jquery-migrate-3.3.2.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/aos.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/smooth-scroll.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
