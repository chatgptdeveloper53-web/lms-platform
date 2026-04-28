@extends('layouts.guest')

@section('title', 'Mon Tableau de Bord')

@section('content')
<div style="background: #f8f9fa; padding: 40px 0; min-height: 100vh;">
    <div class="container">
        <!-- Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
            <div>
                <h1 style="font-size: 32px; font-weight: 700; margin: 0;">Bienvenue, {{ auth()->user()->nom }}! 👋</h1>
                <p style="color: #666; margin: 8px 0 0 0;">Continuez votre apprentissage</p>
            </div>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="background: #e74c3c; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 500;">Se déconnecter</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
        </div>

        <!-- Statistics Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="font-size: 28px; font-weight: 700; color: #3498db;">{{ $stats['total_cours'] }}</div>
                <div style="font-size: 14px; color: #666; margin-top: 8px;">Cours inscrits</div>
            </div>
            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="font-size: 28px; font-weight: 700; color: #f39c12;">{{ $stats['cours_en_cours'] }}</div>
                <div style="font-size: 14px; color: #666; margin-top: 8px;">En cours</div>
            </div>
            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="font-size: 28px; font-weight: 700; color: #27ae60;">{{ $stats['cours_termines'] }}</div>
                <div style="font-size: 14px; color: #666; margin-top: 8px;">Terminés</div>
            </div>
            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="font-size: 28px; font-weight: 700; color: #9b59b6;">{{ $stats['progression_moyenne'] }}%</div>
                <div style="font-size: 14px; color: #666; margin-top: 8px;">Progression moyenne</div>
            </div>
        </div>

        <!-- Mes Cours -->
        <div style="margin-bottom: 50px;">
            <h2 style="font-size: 24px; font-weight: 700; margin-bottom: 20px;">📚 Mes Cours</h2>

            @if($mesCours->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px;">
                    @foreach($mesCours as $cours)
                        <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.1); transition: transform 0.3s; cursor: pointer;"
                             onmouseover="this.style.transform='translateY(-5px)'"
                             onmouseout="this.style.transform='translateY(0)'">
                            <!-- Course Image Placeholder -->
                            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 150px; display: flex; align-items: center; justify-content: center;">
                                <div style="font-size: 48px;">📖</div>
                            </div>

                            <div style="padding: 20px;">
                                <h3 style="font-size: 16px; font-weight: 700; margin: 0 0 10px 0;">{{ $cours->titre }}</h3>
                                <p style="font-size: 12px; color: #666; margin: 0 0 15px 0;">
                                    <strong>{{ $cours->enseignant->user->nom ?? 'Instructeur' }}</strong>
                                </p>

                                <!-- Progress Bar -->
                                <div style="background: #ecf0f1; height: 8px; border-radius: 4px; overflow: hidden; margin-bottom: 10px;">
                                    <div style="background: linear-gradient(90deg, #3498db, #2ecc71); height: 100%; width: {{ $cours->pivot->progression ?? 0 }}%; border-radius: 4px;"></div>
                                </div>
                                <p style="font-size: 12px; color: #666; margin: 0; text-align: right;">
                                    {{ round($cours->pivot->progression ?? 0) }}% complété
                                </p>

                                <a href="#" style="display: block; margin-top: 15px; background: #3498db; color: white; padding: 10px; text-align: center; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 500;">
                                    Continuer
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($mesCours->hasPages())
                    <div style="margin-top: 30px; text-align: center;">
                        {{ $mesCours->links() }}
                    </div>
                @endif
            @else
                <div style="background: white; padding: 40px; border-radius: 12px; text-align: center;">
                    <p style="font-size: 16px; color: #666;">Vous n'êtes inscrit à aucun cours. Découvrez nos cours recommandés ci-dessous!</p>
                </div>
            @endif
        </div>

        <!-- Cours Recommandés -->
        @if($coursRecommandes->count() > 0)
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2 style="font-size: 24px; font-weight: 700; margin: 0;">✨ Cours Recommandés</h2>
                    <a href="{{ route('courses.browse') }}" style="background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 14px;">
                        Voir tous les cours →
                    </a>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px;">
                    @foreach($coursRecommandes as $cours)
                        <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.1); border-top: 4px solid #f39c12; transition: transform 0.3s; cursor: pointer;"
                             onmouseover="this.style.transform='translateY(-5px)'"
                             onmouseout="this.style.transform='translateY(0)'">
                            <!-- Course Image -->
                            <div style="background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); height: 150px; display: flex; align-items: center; justify-content: center;">
                                <div style="font-size: 48px;">⭐</div>
                            </div>

                            <div style="padding: 20px;">
                                <h3 style="font-size: 16px; font-weight: 700; margin: 0 0 10px 0;">{{ $cours->titre }}</h3>
                                <p style="font-size: 12px; color: #666; margin: 0 0 10px 0;">
                                    {{ $cours->enseignant->user->nom ?? 'Instructeur' }}
                                </p>

                                @if($cours->categories->first())
                                    <span style="display: inline-block; background: #ecf0f1; padding: 4px 8px; border-radius: 4px; font-size: 11px; color: #666; margin-bottom: 15px;">
                                        {{ $cours->categories->first()->nom }}
                                    </span>
                                @endif

                                <p style="font-size: 13px; color: #666; margin: 10px 0;">
                                    {{ Str::limit($cours->description, 80) }}
                                </p>

                                <form method="POST" action="{{ route('courses.enroll', $cours->id) }}" style="margin-top: 15px;">
                                    @csrf
                                    <button type="submit" style="display: block; width: 100%; background: #27ae60; color: white; padding: 10px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500; transition: background 0.3s;"
                                            onmouseover="this.style.background='#229954';"
                                            onmouseout="this.style.background='#27ae60';">
                                        S'inscrire
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>


<style>
    a { color: inherit; }
    .pagination { display: flex; justify-content: center; gap: 10px; margin: 20px 0; }
    .pagination a, .pagination span { padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; }
    .pagination a:hover { background: #ecf0f1; }
    .pagination .active { background: #3498db; color: white; }
</style>
@endsection
