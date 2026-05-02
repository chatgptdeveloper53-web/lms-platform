@extends('layouts.guest')

@section('title', 'Contenu - ' . $cours->titre)

@section('content')
<div style="display: flex; min-height: 100vh; background: #f8f9fa;">
    <!-- Sidebar Start -->
    <div style="width: 300px; background: white; border-right: 1px solid #ecf0f1; overflow-y: auto; position: fixed; top: 0; left: 0; height: 100vh;">
        <div style="padding: 20px; border-bottom: 1px solid #ecf0f1;">
            <a href="{{ route('courses.show', $cours->id) }}" style="display: block; margin-bottom: 15px; color: #667eea; text-decoration: none; font-size: 14px;">
                ← Retour au cours
            </a>
            <h4 style="margin: 0; font-size: 16px; font-weight: 700; color: #333;">{{ Str::limit($cours->titre, 40) }}</h4>
        </div>

        <div style="padding: 15px 0;">
            @forelse($sections as $section)
                <div style="margin-bottom: 20px;">
                    <!-- Section Header -->
                    <div style="padding: 12px 20px; background: #f5f7ff; font-weight: 600; color: #667eea; font-size: 13px;">
                        📚 {{ Str::limit($section->titre ?? 'Section', 35) }}
                    </div>

                    <!-- Section Contents -->
                    @if($section->contenus->count() > 0)
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            @foreach($section->contenus as $sContenu)
                                <li>
                                    <a
                                        href="{{ route('courses.content.show', [$cours->id, $sContenu->id]) }}"
                                        style="
                                            display: block;
                                            padding: 12px 20px;
                                            color: #666;
                                            text-decoration: none;
                                            border-left: 3px solid transparent;
                                            transition: all 0.2s;
                                            font-size: 13px;
                                            background: {{ $contenu && $contenu->id === $sContenu->id ? '#f0f4ff' : 'transparent' }};
                                            border-left-color: {{ $contenu && $contenu->id === $sContenu->id ? '#667eea' : 'transparent' }};
                                            color: {{ $contenu && $contenu->id === $sContenu->id ? '#667eea' : '#666' }};
                                            font-weight: {{ $contenu && $contenu->id === $sContenu->id ? '600' : 'normal' }};
                                        "
                                        onmouseover="this.style.background='#f0f4ff'"
                                        onmouseout="this.style.background='{{ $contenu && $contenu->id === $sContenu->id ? '#f0f4ff' : 'transparent' }}'"
                                    >
                                        @switch($sContenu->type->value)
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
                                        {{ Str::limit($sContenu->titre, 30) }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @empty
                <div style="padding: 20px; text-align: center; color: #999; font-size: 13px;">
                    Pas encore de contenu dans ce cours.
                </div>
            @endforelse
        </div>
    </div>
    <!-- Sidebar End -->

    <!-- Main Content Start -->
    <div style="margin-left: 300px; flex: 1; padding: 40px;">
        <div style="max-width: 900px; margin: 0 auto;">
            @if($contenu)
                <!-- Content Header -->
                <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                        @switch($contenu->type->value)
                            @case('video')
                                <div style="font-size: 32px;">▶️</div>
                            @break
                            @case('pdf')
                                <div style="font-size: 32px;">📄</div>
                            @break
                            @case('texte')
                                <div style="font-size: 32px;">📝</div>
                            @break
                            @default
                                <div style="font-size: 32px;">📋</div>
                        @endswitch
                        <div>
                            <h1 style="margin: 0; font-size: 28px; font-weight: 700; color: #333;">{{ $contenu->titre }}</h1>
                            <p style="margin: 5px 0 0 0; color: #999; font-size: 14px;">
                                @switch($contenu->type->value)
                                    @case('video')
                                        Vidéo
                                    @break
                                    @case('pdf')
                                        Document PDF
                                    @break
                                    @case('texte')
                                        Contenu textuel
                                    @break
                                    @default
                                        Contenu
                                @endswitch
                                • {{ $contenu->nombre_vues }} vues
                            </p>
                        </div>
                    </div>

                    <!-- Description -->
                    @if($contenu->description)
                        <div style="padding: 15px; background: #f8f9fa; border-radius: 8px; color: #666; line-height: 1.6;">
                            {{ $contenu->description }}
                        </div>
                    @endif
                </div>

                <!-- Content Display -->
                <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
                    @switch($contenu->type->value)
                        @case('video')
                            @if($contenu->video)
                                <div style="background: #000; border-radius: 8px; overflow: hidden; margin-bottom: 20px;">
                                    <div style="position: relative; width: 100%; padding-bottom: 56.25%; background: #000;">
                                        <iframe
                                            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"
                                            src="{{ $contenu->video->url }}"
                                            title="{{ $contenu->titre }}"
                                            frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen>
                                        </iframe>
                                    </div>
                                </div>
                                <div style="padding: 15px; background: #f8f9fa; border-radius: 8px;">
                                    <p style="margin: 0; color: #666; font-size: 13px;">
                                        ⏱️ Durée: {{ $contenu->video->duree ? $contenu->video->duree . ' minutes' : 'Non définie' }}
                                    </p>
                                </div>
                            @else
                                <div style="padding: 40px; text-align: center; background: #f8f9fa; border-radius: 8px; color: #999;">
                                    Vidéo non disponible
                                </div>
                            @endif
                        @break
                        @case('pdf')
                            @if($contenu->pdf)
                                <div style="margin-bottom: 20px;">
                                    <a
                                        href="{{ $contenu->pdf->url }}"
                                        target="_blank"
                                        style="display: inline-block; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 6px; font-weight: 600;"
                                    >
                                        📥 Télécharger le PDF
                                    </a>
                                </div>
                                <div style="padding: 40px; text-align: center; background: #f8f9fa; border-radius: 8px; color: #999;">
                                    <p>Pour visualiser le PDF, cliquez sur le bouton de téléchargement ci-dessus.</p>
                                </div>
                            @else
                                <div style="padding: 40px; text-align: center; background: #f8f9fa; border-radius: 8px; color: #999;">
                                    PDF non disponible
                                </div>
                            @endif
                        @break
                        @case('texte')
                            @if($contenu->texte)
                                <div style="color: #333; line-height: 1.8; font-size: 15px;">
                                    {!! nl2br(e($contenu->texte->contenu)) !!}
                                </div>
                            @else
                                <div style="padding: 40px; text-align: center; background: #f8f9fa; border-radius: 8px; color: #999;">
                                    Contenu non disponible
                                </div>
                            @endif
                        @break
                        @default
                            <div style="padding: 40px; text-align: center; background: #f8f9fa; border-radius: 8px; color: #999;">
                                Type de contenu non supporté
                            </div>
                    @endswitch
                </div>

                <!-- Navigation Buttons -->
                <div style="display: flex; gap: 15px; justify-content: space-between;">
                    @if($previousContenu)
                        <a
                            href="{{ route('courses.content.show', [$cours->id, $previousContenu->id]) }}"
                            style="flex: 1; padding: 12px 24px; background: #ecf0f1; color: #666; text-decoration: none; border-radius: 6px; text-align: center; font-weight: 600; transition: all 0.3s;"
                            onmouseover="this.style.background='#d5dbdb'"
                            onmouseout="this.style.background='#ecf0f1'"
                        >
                            ← Leçon précédente
                        </a>
                    @else
                        <div style="flex: 1;"></div>
                    @endif

                    @if($nextContenu)
                        <a
                            href="{{ route('courses.content.show', [$cours->id, $nextContenu->id]) }}"
                            style="flex: 1; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 6px; text-align: center; font-weight: 600; transition: all 0.3s;"
                            onmouseover="this.style.background='#5566d9'"
                            onmouseout="this.style.background='#667eea'"
                        >
                            Leçon suivante →
                        </a>
                    @else
                        <div style="flex: 1; padding: 12px 24px; background: #27ae60; color: white; text-align: center; border-radius: 6px; font-weight: 600;">
                            ✓ Fin du cours
                        </div>
                    @endif
                </div>
            @else
                <div style="background: white; padding: 60px 40px; border-radius: 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <p style="font-size: 18px; color: #999;">Aucun contenu disponible pour ce cours.</p>
                    <a href="{{ route('courses.show', $cours->id) }}" style="display: inline-block; margin-top: 20px; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 6px;">
                        Retour au cours
                    </a>
                </div>
            @endif
        </div>
    </div>
    <!-- Main Content End -->
</div>

<style>
    @media (max-width: 991px) {
        .sidebar {
            display: none;
        }

        main {
            margin-left: 0 !important;
        }
    }

    /* Scrollbar styling */
    div::-webkit-scrollbar {
        width: 8px;
    }

    div::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    div::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    div::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>
@endsection
