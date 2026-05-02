@extends('layouts.guest')

@section('title', $cours->titre)

@section('content')
<main class="main-wrapper">
    <!-- Page Banner Start -->
    <div class="page-banner bg-color-05">
        <div class="page-banner__wrapper">
            <div class="container">
                <div class="page-breadcrumb">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('courses.browse') }}">Cours</a></li>
                        <li class="breadcrumb-item active">{{ $cours->titre }}</li>
                    </ul>
                </div>
                <div class="page-banner__caption text-center">
                    <h2 class="page-banner__main-title">{{ $cours->titre }}</h2>
                    <p class="page-banner__description">Par {{ $cours->enseignant->user->nom ?? 'Instructeur' }}</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Banner End -->

    <!-- Course Detail Start -->
    <div style="padding: 60px 0; background: white;">
        <div class="container">
            <div class="row gy-6">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <!-- Course Image -->
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 400px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 120px; margin-bottom: 30px; color: white;">
                        📚
                    </div>

                    <!-- Course Description -->
                    <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
                        <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 15px;">À propos du cours</h3>
                        <p style="font-size: 15px; color: #666; line-height: 1.8; margin-bottom: 20px;">{{ $cours->description }}</p>

                        <h3 style="font-size: 20px; font-weight: 700; margin: 30px 0 15px 0;">Ce que vous apprendrez</h3>
                        <ul style="padding-left: 20px; margin-bottom: 20px;">
                            <li style="margin-bottom: 10px; color: #666;">Maîtriser les concepts fondamentaux</li>
                            <li style="margin-bottom: 10px; color: #666;">Appliquer vos connaissances dans des projets réels</li>
                            <li style="margin-bottom: 10px; color: #666;">Obtenir une certification reconnaissée</li>
                            <li style="margin-bottom: 10px; color: #666;">Accéder à un support communautaire</li>
                        </ul>
                    </div>

                    <!-- Course Sections -->
                    @if($cours->sections->count() > 0)
                        <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                            <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 20px;">Contenu du cours</h3>

                            @foreach($cours->sections as $section)
                                <div style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #ecf0f1;">
                                    <h4 style="font-size: 16px; font-weight: 700; margin-bottom: 10px; color: #333;">
                                        <i class="edumi edumi-layers"></i> {{ $section->nom ?? 'Section' }}
                                    </h4>

                                    @if($section->contenus->count() > 0)
                                        <ul style="padding-left: 20px; list-style: none;">
                                            @foreach($section->contenus as $contenu)
                                                <li style="margin-bottom: 8px; padding-left: 20px;">
                                                    @switch($contenu->type)
                                                        @case('vidéo')
                                                            <i class="edumi edumi-play-button"></i>
                                                        @break
                                                        @case('texte')
                                                            <i class="edumi edumi-document"></i>
                                                        @break
                                                        @case('pdf')
                                                            <i class="edumi edumi-download"></i>
                                                        @break
                                                        @default
                                                            <i class="edumi edumi-file"></i>
                                                    @endswitch
                                                    {{ $contenu->titre ?? 'Contenu' }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Course Card -->
                    <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); position: sticky; top: 20px;">
                        <!-- Price/Enrollment -->
                        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                            <div style="font-size: 32px; font-weight: 700;">GRATUIT</div>
                            <div style="font-size: 14px; margin-top: 5px; opacity: 0.9;">Accès illimité</div>
                        </div>

                        <!-- Enrollment Button -->
                        @if($isEnrolled)
                            <div style="background: #27ae60; color: white; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 20px; font-weight: 600;">
                                ✓ Vous êtes inscrit à ce cours
                            </div>
                            <a href="{{ route('courses.content.index', $cours->id) }}" class="btn btn-primary" style="width: 100%; display: block; text-align: center; padding: 12px; background: #3498db; color: white; text-decoration: none; border-radius: 6px; border: none; font-weight: 600;">▶️ Continuer le cours</a>
                        @else
                            <form method="POST" action="{{ route('courses.enroll', $cours->id) }}" style="width: 100%; margin-bottom: 20px;">
                                @csrf
                                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; background: #667eea; color: white; text-decoration: none; border-radius: 6px; border: none; cursor: pointer; font-weight: 600; font-size: 16px;">S'inscrire au cours</button>
                            </form>
                        @endif

                        <!-- Course Info -->
                        <div style="border-top: 1px solid #ecf0f1; padding-top: 20px;">
                            <div style="margin-bottom: 15px;">
                                <div style="color: #999; font-size: 13px; margin-bottom: 5px;">Instructeur</div>
                                <div style="color: #333; font-weight: 600;">{{ $cours->enseignant->user->nom ?? 'Instructeur' }}</div>
                            </div>

                            <div style="margin-bottom: 15px;">
                                <div style="color: #999; font-size: 13px; margin-bottom: 5px;">Catégorie</div>
                                <div style="color: #333; font-weight: 600;">{{ $cours->categorie->nom ?? 'Non catégorisé' }}</div>
                            </div>

                            <div style="margin-bottom: 15px;">
                                <div style="color: #999; font-size: 13px; margin-bottom: 5px;">Niveau</div>
                                <div style="color: #333; font-weight: 600;">
                                    @switch($cours->niveau->value)
                                        @case('debutant') 🌱 Débutant @break
                                        @case('intermediaire') 📈 Intermédiaire @break
                                        @case('avance') ⭐ Avancé @break
                                    @endswitch
                                </div>
                            </div>

                            <div style="margin-bottom: 15px;">
                                <div style="color: #999; font-size: 13px; margin-bottom: 5px;">Durée estimée</div>
                                <div style="color: #333; font-weight: 600;">{{ $cours->duree_estimee ?? 'N/A' }} heures</div>
                            </div>

                            <div style="margin-bottom: 15px;">
                                <div style="color: #999; font-size: 13px; margin-bottom: 5px;">Étudiants inscrits</div>
                                <div style="color: #333; font-weight: 600;">{{ $cours->etudiants->count() }} étudiants</div>
                            </div>

                            <div>
                                <div style="color: #999; font-size: 13px; margin-bottom: 5px;">Vues</div>
                                <div style="color: #333; font-weight: 600;">{{ $cours->nombre_vues ?? 0 }} vues</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Course Detail End -->

</main>

<style>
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
        justify-content: center;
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

    .breadcrumb-item:not(:last-child)::after {
        content: '/';
        margin-left: 10px;
        color: rgba(255,255,255,0.6);
    }

    .btn {
        display: inline-block;
        padding: 12px 24px;
        background: #667eea;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn:hover {
        background: #5566d9;
    }

    .btn-primary {
        background: #667eea;
    }

    .btn-primary:hover {
        background: #5566d9;
    }

    @media (max-width: 991px) {
        .col-lg-4 {
            margin-top: 30px;
        }
    }
</style>
@endsection
