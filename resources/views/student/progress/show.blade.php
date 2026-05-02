@extends('layouts.guest')

@section('title', 'Progression - ' . $cours->titre)

@section('content')
<main class="main-wrapper">
    <!-- Page Banner Start -->
    <div class="page-banner" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 60px 0; color: white; text-align: center;">
        <div class="page-banner__wrapper">
            <div class="container">
                <div class="page-breadcrumb">
                    <ul class="breadcrumb" style="list-style: none; padding: 0; margin: 0 0 20px 0; display: flex; gap: 10px; justify-content: center;">
                        <li class="breadcrumb-item" style="font-size: 14px;"><a href="{{ route('student.progress.index') }}" style="color: rgba(255,255,255,0.8); text-decoration: none;">Mes Progrès</a></li>
                        <li class="breadcrumb-item active" style="font-size: 14px; color: white;">{{ Str::limit($cours->titre, 50) }}</li>
                    </ul>
                </div>
                <div class="page-banner__caption text-center">
                    <h2 class="page-banner__main-title" style="font-size: 36px; font-weight: 700; margin: 0; color: white;">{{ $cours->titre }}</h2>
                    <p class="page-banner__description" style="color: rgba(255,255,255,0.9); margin-top: 10px;">Votre progression dans ce cours</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Banner End -->

    <!-- Progress Details Start -->
    <div style="padding: 60px 0; background: white;">
        <div class="container">
            <div class="row gy-6">
                <!-- Progress Overview -->
                <div class="col-lg-8">
                    <!-- Main Progress Card -->
                    <div style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
                        <h4 style="font-size: 20px; font-weight: 700; margin-bottom: 25px; color: #333;">Votre Progression</h4>

                        <!-- Large Progress Circle -->
                        <div style="display: flex; justify-content: center; margin-bottom: 40px;">
                            <div style="position: relative; width: 200px; height: 200px;">
                                <svg style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; transform: rotate(-90deg);">
                                    <!-- Background circle -->
                                    <circle cx="100" cy="100" r="90" fill="none" stroke="#ecf0f1" stroke-width="8" />
                                    <!-- Progress circle -->
                                    <circle
                                        cx="100"
                                        cy="100"
                                        r="90"
                                        fill="none"
                                        stroke="#667eea"
                                        stroke-width="8"
                                        stroke-dasharray="{{ 2 * 3.14159 * 90 }}"
                                        stroke-dashoffset="{{ 2 * 3.14159 * 90 * (1 - min(100, $progress) / 100) }}"
                                        style="transition: stroke-dashoffset 0.5s ease;"
                                    />
                                </svg>
                                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
                                    <div style="font-size: 48px; font-weight: 700; color: #333;">{{ intval($progress) }}%</div>
                                    <div style="font-size: 14px; color: #999; margin-top: 5px;">Complété</div>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Status -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; padding: 20px 0; border-top: 1px solid #ecf0f1; border-bottom: 1px solid #ecf0f1; margin-bottom: 20px;">
                            <div>
                                <div style="font-size: 12px; color: #999; margin-bottom: 5px;">Status</div>
                                <div style="font-size: 14px; font-weight: 600; color: #333;">
                                    @if($progress >= 100)
                                        ✓ Cours Complété
                                    @elseif($progress >= 50)
                                        ⏳ Cours en Cours
                                    @else
                                        🔄 Commencé
                                    @endif
                                </div>
                            </div>
                            <div>
                                <div style="font-size: 12px; color: #999; margin-bottom: 5px;">Date d'Inscription</div>
                                <div style="font-size: 14px; font-weight: 600; color: #333;">
                                    {{ $dateInscription ? $dateInscription->format('d M Y') : 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Course Sections -->
                    @if($sections->count() > 0)
                        <div style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                            <h4 style="font-size: 20px; font-weight: 700; margin-bottom: 25px; color: #333;">📚 Contenu du Cours</h4>

                            @foreach($sections as $section)
                                <div style="margin-bottom: 25px; padding-bottom: 25px; border-bottom: 1px solid #ecf0f1;">
                                    <h5 style="font-size: 15px; font-weight: 700; margin: 0 0 15px 0; color: #333;">{{ $section->titre ?? 'Section' }}</h5>

                                    @if($section->contenus->count() > 0)
                                        <div style="display: flex; flex-direction: column; gap: 10px;">
                                            @foreach($section->contenus as $contenu)
                                                <div style="display: flex; align-items: center; gap: 15px; padding: 12px; background: #f8f9fa; border-radius: 8px;">
                                                    <div style="font-size: 20px;">
                                                        @switch($contenu->type->value)
                                                            @case('video')
                                                                ▶️
                                                            @break
                                                            @case('pdf')
                                                                📄
                                                            @break
                                                            @case('texte')
                                                                📝
                                                            @break
                                                            @default
                                                                📋
                                                        @endswitch
                                                    </div>
                                                    <div style="flex: 1;">
                                                        <div style="font-size: 14px; font-weight: 600; color: #333;">{{ Str::limit($contenu->titre, 50) }}</div>
                                                        <div style="font-size: 12px; color: #999; margin-top: 3px;">{{ $contenu->nombre_vues }} vues</div>
                                                    </div>
                                                    <a href="{{ route('courses.content.show', [$cours->id, $contenu->id]) }}" style="padding: 6px 12px; background: #667eea; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: 600; white-space: nowrap;">
                                                        Consulter
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Course Info Card -->
                    <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); position: sticky; top: 20px;">
                        <h5 style="font-size: 16px; font-weight: 700; margin: 0 0 20px 0; color: #333;">Informations du Cours</h5>

                        <div style="margin-bottom: 20px;">
                            <div style="font-size: 12px; color: #999; margin-bottom: 5px;">Instructeur</div>
                            <div style="font-size: 14px; font-weight: 600; color: #333;">
                                {{ $cours->enseignant && $cours->enseignant->user ? $cours->enseignant->user->nom : 'Instructeur' }}
                            </div>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <div style="font-size: 12px; color: #999; margin-bottom: 5px;">Catégorie</div>
                            <div style="font-size: 14px; font-weight: 600; color: #333;">
                                {{ $cours->categorie ? $cours->categorie->nom : 'Non catégorisé' }}
                            </div>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <div style="font-size: 12px; color: #999; margin-bottom: 5px;">Niveau</div>
                            <div style="font-size: 14px; font-weight: 600; color: #333;">
                                @switch($cours->niveau->value)
                                    @case('debutant')
                                        🌱 Débutant
                                    @break
                                    @case('intermediaire')
                                        📈 Intermédiaire
                                    @break
                                    @case('avance')
                                        ⭐ Avancé
                                    @break
                                @endswitch
                            </div>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <div style="font-size: 12px; color: #999; margin-bottom: 5px;">Durée Estimée</div>
                            <div style="font-size: 14px; font-weight: 600; color: #333;">
                                {{ $cours->duree_estimee ?? 'N/A' }} heures
                            </div>
                        </div>

                        <div style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #ecf0f1;">
                            <div style="font-size: 12px; color: #999; margin-bottom: 5px;">Étudiants Inscrits</div>
                            <div style="font-size: 14px; font-weight: 600; color: #333;">
                                {{ $cours->etudiants->count() }} étudiants
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <a href="{{ route('courses.content.index', $cours->id) }}" style="padding: 12px; background: #667eea; color: white; text-decoration: none; border-radius: 6px; text-align: center; font-weight: 600; font-size: 14px;">
                                ▶️ Continuer le Cours
                            </a>
                            <a href="{{ route('courses.show', $cours->id) }}" style="padding: 12px; background: #ecf0f1; color: #666; text-decoration: none; border-radius: 6px; text-align: center; font-weight: 600; font-size: 14px;">
                                👁️ Voir le Cours
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Progress Details End -->

</main>

<style>
    .breadcrumb-item:not(:last-child)::after {
        content: '/';
        margin-left: 10px;
        color: rgba(255,255,255,0.6);
    }

    @media (max-width: 991px) {
        .sticky {
            position: static !important;
            top: auto !important;
        }
    }
</style>
@endsection
