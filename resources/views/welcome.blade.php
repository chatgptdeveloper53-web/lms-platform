@extends('layouts.master')

@section('title', 'EduRéussite – Apprenez en ligne')

@section('content')

@guest
<!-- =========================================================
     SLIDER SECTION WITH LOGIN FORM (guests only)
========================================================= -->
<div class="slider-section slider-section-04">
    <div class="slider-wrapper" style="background-image: url({{ asset('assets/images/home-education-center-hero-bg.jpg') }});">
        <div class="container">

            <div class="row gy-10 align-items-center">
                <div class="col-lg-6">
                    <!-- Slider Caption Start -->
                    <div class="slider-caption-04">
                        <h4 class="slider-caption-04__sub-title">POUR UN MEILLEUR AVENIR</h4>
                        <h2 class="slider-caption-04__main-title">Construisez une <span>Expérience</span> d'Apprentissage Incroyable</h2>
                        <a href="{{ route('courses.browse') }}" class="slider-caption-04__btn btn btn-white btn-hover-primary">Découvrir les cours</a>
                    </div>
                    <!-- Slider Caption End -->
                </div>

                <div class="col-lg-6">
                    <!-- Login Form Start -->
                    <div class="slider-register__box text-center">
                        <h4 class="slider-register__title">Connectez-vous pour accéder à <span>1200+</span> cours en ligne</h4>

                        {{-- Session status --}}
                        @if (session('status'))
                            <div class="auth-alert mb-3">
                                <i class="fas fa-check-circle"></i>
                                {{ session('status') }}
                            </div>
                        @endif

                        {{-- Validation errors --}}
                        @if ($errors->any())
                            <div class="auth-error mb-3">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="slider-register__form">

                                <div class="slider-register__input">
                                    <i class="fas fa-envelope"></i>
                                    <input
                                        id="email"
                                        type="email"
                                        name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}"
                                        placeholder="Adresse e-mail"
                                        required
                                        autofocus
                                        autocomplete="username"
                                    >
                                </div>

                                <div class="slider-register__input">
                                    <i class="fas fa-key"></i>
                                    <input
                                        id="password"
                                        type="password"
                                        name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Mot de passe"
                                        required
                                        autocomplete="current-password"
                                    >
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3 px-1" style="font-size:13px;">
                                    <label style="display:flex;align-items:center;gap:6px;cursor:pointer;margin:0;">
                                        <input type="checkbox" name="remember" id="remember_me">
                                        <span style="color:#fff;">Se souvenir de moi</span>
                                    </label>
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}" style="color:#fff;text-decoration:underline;">
                                            Mot de passe oublié ?
                                        </a>
                                    @endif
                                </div>

                                <div class="slider-register__btn">
                                    <button type="submit" class="btn btn-primary btn-hover-secondary w-100">
                                        <i class="fas fa-sign-in-alt me-2"></i> Se connecter
                                    </button>
                                </div>

                                <p class="mt-3 mb-0" style="color:#fff;font-size:13px;">
                                    Pas encore de compte ?
                                    <a href="{{ route('register') }}" style="color:#fff;font-weight:700;text-decoration:underline;">
                                        S'inscrire gratuitement
                                    </a>
                                </p>

                            </div>
                        </form>
                    </div>
                    <!-- Login Form End -->
                </div>
            </div>

        </div>
    </div>
</div>

@else
<!-- =========================================================
     AUTHENTICATED HERO (logged-in users)
========================================================= -->
<div class="slider-section slider-section-04">
    <div class="slider-wrapper" style="background-image: url({{ asset('assets/images/home-education-center-hero-bg.jpg') }});">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="slider-caption-04">
                        <h4 class="slider-caption-04__sub-title">BIENVENUE DE RETOUR</h4>
                        <h2 class="slider-caption-04__main-title">Bonjour, <span>{{ auth()->user()->prenom ?? auth()->user()->nom }}</span> !</h2>
                        <p style="color:#fff;font-size:16px;margin-bottom:30px;">Continuez votre parcours d'apprentissage là où vous vous étiez arrêté.</p>
                        <a href="{{ route('dashboard') }}" class="slider-caption-04__btn btn btn-white btn-hover-primary">
                            Mon tableau de bord
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endguest

@endsection
