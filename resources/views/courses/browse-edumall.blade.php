@extends('layouts.guest')

@section('title', 'Parcourir les Cours')

@section('content')
<main class="main-wrapper">

    <!-- Page Banner Section Start -->
    <div class="page-banner bg-color-05">
        <div class="page-banner__wrapper">
            <div class="container">
                <!-- Page Breadcrumb Start -->
                <div class="page-breadcrumb">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Courses</li>
                    </ul>
                </div>
                <!-- Page Breadcrumb End -->

                <!-- Page Banner Caption Start -->
                <div class="page-banner__caption text-center">
                    <h2 class="page-banner__main-title">Découvrez nos Cours</h2>
                    <p class="page-banner__description">{{ $surveyResponse ? 'Cours recommandés selon votre profil' : 'Tous les cours disponibles' }}</p>
                </div>
                <!-- Page Banner Caption End -->

            </div>
        </div>
    </div>
    <!-- Page Banner Section End -->

    <!-- Course Grid With Sidebar Start -->
    <div class="course-grid-with-sidebar" style="padding: 60px 0;">
        <div class="container">
            <div class="row gy-10">

                <!-- Sidebar Start -->
                <div class="col-lg-3">
                    <div class="edumall-sidebar">

                        <!-- Search Widget Start -->
                        <div class="edumall-widget">
                            <h5 class="edumall-widget__title">Rechercher</h5>
                            <form method="GET" action="{{ route('courses.browse') }}" class="edumall-widget__search">
                                <input type="text" name="search" class="edumall-widget__search-input" placeholder="Titre du cours..." value="{{ request('search') }}">
                                <button class="edumall-widget__search-btn"><i class="fas fa-search"></i></button>
                            </form>
                        </div>
                        <!-- Search Widget End -->

                        <!-- Category Filter Widget Start -->
                        <div class="edumall-widget">
                            <h5 class="edumall-widget__title">Catégorie</h5>
                            <ul class="edumall-widget__category-list">
                                <li>
                                    <a href="{{ route('courses.browse') }}" class="edumall-widget__category-link {{ !request('categorie_id') ? 'active' : '' }}">
                                        Toutes les catégories
                                    </a>
                                </li>
                                @foreach($categories as $categorie)
                                    <li>
                                        <a href="{{ route('courses.browse', ['categorie_id' => $categorie->id]) }}" class="edumall-widget__category-link {{ request('categorie_id') == $categorie->id ? 'active' : '' }}">
                                            {{ $categorie->nom }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <!-- Category Filter Widget End -->

                        <!-- Profile Info Widget Start -->
                        @if($surveyResponse)
                            <div class="edumall-widget">
                                <h5 class="edumall-widget__title">Votre Profil</h5>
                                <div class="edumall-widget__profile-info" style="background: #f5f7ff; padding: 15px; border-radius: 8px;">
                                    <p style="margin-bottom: 8px;"><strong>Style d'apprentissage:</strong></p>
                                    <p style="color: #666;">
                                        @switch($surveyResponse->learning_style)
                                            @case('visual') 👁️ Apprenant Visuel @break
                                            @case('auditory') 👂 Apprenant Auditif @break
                                            @case('reading') 📖 Apprenant Textuel @break
                                            @case('kinesthetic') 🎯 Apprenant Kinesthésique @break
                                        @endswitch
                                    </p>

                                    <p style="margin-top: 12px; margin-bottom: 8px;"><strong>Objectif:</strong></p>
                                    <p style="color: #666;">
                                        @switch($surveyResponse->goal)
                                            @case('career') 💼 Développement de Carrière @break
                                            @case('hobby') 🎨 Hobby/Loisirs @break
                                            @case('degree') 🎓 Certification/Diplôme @break
                                            @case('improvement') ⬆️ Amélioration Personnelle @break
                                        @endswitch
                                    </p>

                                    <p style="margin-top: 12px; margin-bottom: 8px;"><strong>Niveau:</strong></p>
                                    <p style="color: #666;">
                                        @switch($surveyResponse->experience)
                                            @case('beginner') 🌱 Débutant @break
                                            @case('intermediate') 📈 Intermédiaire @break
                                            @case('advanced') ⭐ Avancé @break
                                        @endswitch
                                    </p>
                                </div>
                            </div>
                        @endif
                        <!-- Profile Info Widget End -->

                    </div>
                </div>
                <!-- Sidebar End -->

                <!-- Course Content Start -->
                <div class="col-lg-9">

                    @if($courses->count() > 0)
                        <div class="row gy-6">
                            @foreach($courses as $cours)
                                <div class="col-md-6 col-lg-6">
                                    <div class="edumall-course edumall-course--style-01">
                                        <div class="edumall-course__thumbnail">
                                            <a href="#" class="edumall-course__thumbnail-link">
                                                <img src="{{ asset('assets/images/courses/courses-1.jpg') }}" alt="Course" width="311" height="235">
                                            </a>
                                            @if($surveyResponse)
                                                <span class="edumall-course__badge" style="background: #27ae60;">⭐ Recommandé</span>
                                            @endif
                                        </div>
                                        <div class="edumall-course__content">
                                            <h4 class="edumall-course__title"><a href="{{ route('courses.show', $cours->id) }}">{{ $cours->titre }}</a></h4>
                                            <p class="edumall-course__instructor"><a href="#">{{ $cours->enseignant->user->nom ?? 'Instructeur' }}</a></p>

                                            @if($cours->categorie)
                                                <p class="edumall-course__category">{{ $cours->categorie->nom }}</p>
                                            @endif

                                            <!-- Level and Duration -->
                                            <div style="display: flex; gap: 10px; margin: 10px 0; font-size: 12px;">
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

                                            <p class="edumall-course__description" style="font-size: 13px; color: #666; height: 40px; overflow: hidden;">
                                                {{ Str::limit($cours->description, 65) }}
                                            </p>

                                            <!-- Stats -->
                                            <div style="display: flex; justify-content: space-between; font-size: 12px; color: #999; margin: 10px 0; padding: 10px 0; border-top: 1px solid #eee;">
                                                <span>👥 {{ $cours->etudiants->count() }} inscrits</span>
                                                <span>👁️ {{ $cours->nombre_vues ?? 0 }} vues</span>
                                            </div>

                                            <div class="edumall-course__footer">
                                                <form method="POST" action="{{ route('courses.enroll', $cours->id) }}" style="width: 100%;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-primary" style="width: 100%;">➕ S'inscrire</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($courses->hasPages())
                            <div style="margin-top: 40px;">
                                {{ $courses->links() }}
                            </div>
                        @endif
                    @else
                        <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px;">
                            @if(request('search') || request('categorie_id'))
                                <p style="font-size: 18px; color: #666;">😟 Aucun cours ne correspond à vos critères.</p>
                            @else
                                <p style="font-size: 18px; color: #666;">🎉 Félicitations! Vous êtes inscrit à tous nos cours.</p>
                            @endif
                        </div>
                    @endif

                </div>
                <!-- Course Content End -->

            </div>
        </div>
    </div>
    <!-- Course Grid With Sidebar End -->

</main>

<style>
    .edumall-widget {
        background: white;
        padding: 25px;
        border-radius: 8px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .edumall-widget__title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
        color: #333;
    }

    .edumall-widget__search {
        position: relative;
    }

    .edumall-widget__search-input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
    }

    .edumall-widget__search-btn {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #3498db;
        cursor: pointer;
    }

    .edumall-widget__category-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .edumall-widget__category-list li {
        margin-bottom: 10px;
    }

    .edumall-widget__category-link {
        color: #666;
        text-decoration: none;
        display: block;
        padding: 8px 12px;
        border-radius: 4px;
        transition: all 0.3s;
    }

    .edumall-widget__category-link:hover,
    .edumall-widget__category-link.active {
        background: #f0f4ff;
        color: #3498db;
        font-weight: 600;
    }

    .edumall-course {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .edumall-course:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .edumall-course__thumbnail {
        position: relative;
        overflow: hidden;
        height: 200px;
    }

    .edumall-course__thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .edumall-course__badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #3498db;
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .edumall-course__content {
        padding: 20px;
    }

    .edumall-course__title {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 8px 0;
        line-height: 1.4;
    }

    .edumall-course__title a {
        color: #333;
        text-decoration: none;
    }

    .edumall-course__title a:hover {
        color: #3498db;
    }

    .edumall-course__instructor {
        font-size: 13px;
        color: #999;
        margin: 0 0 8px 0;
    }

    .edumall-course__instructor a {
        color: #666;
        text-decoration: none;
    }

    .edumall-course__category {
        display: inline-block;
        background: #ecf0f1;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        color: #666;
        margin: 0 0 10px 0;
    }

    .edumall-course__description {
        font-size: 13px;
        color: #666;
        margin: 10px 0;
    }

    .edumall-course__footer {
        margin-top: 15px;
    }

    .page-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 60px 0;
        color: white;
        text-align: center;
    }

    .page-banner__main-title {
        font-size: 36px;
        font-weight: 700;
        margin: 0;
        color: white;
    }

    .page-banner__description {
        color: rgba(255,255,255,0.9);
        margin-top: 10px;
    }

    .breadcrumb {
        list-style: none;
        padding: 0;
        margin: 0 0 20px 0;
        display: flex;
        gap: 10px;
    }

    .breadcrumb-item {
        font-size: 14px;
    }

    .breadcrumb-item a {
        color: rgba(255,255,255,0.8);
        text-decoration: none;
    }

    .breadcrumb-item.active {
        color: white;
    }
</style>
@endsection
