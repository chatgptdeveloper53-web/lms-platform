@extends('layouts.guest')

@section('title', 'Parcourir les Cours')

@section('content')
<div style="background: #f8f9fa; padding: 40px 0; min-height: 100vh;">
    <div class="container">
        <!-- Header -->
        <div style="margin-bottom: 40px;">
            <h1 style="font-size: 32px; font-weight: 700; margin-bottom: 10px;">📚 Découvrez nos Cours</h1>
            <p style="color: #666; font-size: 16px;">{{ $surveyResponse ? 'Cours recommandés selon votre profil d\'apprentissage' : 'Parcourez tous nos cours disponibles' }}</p>
        </div>

        <!-- Filters Section -->
        <div style="background: white; padding: 25px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <form method="GET" action="{{ route('courses.browse') }}" style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; align-items: end;">

                <!-- Search -->
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Rechercher</label>
                    <input type="text" name="search" placeholder="Titre ou description..." value="{{ request('search') }}"
                           style="width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px;">
                </div>

                <!-- Category Filter -->
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Catégorie</label>
                    <select name="categorie_id" style="width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px;">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->id }}" {{ request('categorie_id') == $categorie->id ? 'selected' : '' }}>
                                {{ $categorie->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Your Learning Style (if survey completed) -->
                @if($surveyResponse)
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Votre profil</label>
                        <div style="background: #ecf0f1; padding: 10px 12px; border-radius: 6px; font-size: 14px; color: #333;">
                            @switch($surveyResponse->learning_style)
                                @case('visual') 👁️ Apprenant Visuel @break
                                @case('auditory') 👂 Apprenant Auditif @break
                                @case('reading') 📖 Apprenant Textuel @break
                                @case('kinesthetic') 🎯 Apprenant Kinesthésique @break
                            @endswitch
                        </div>
                    </div>
                @endif

                <!-- Search Button -->
                <button type="submit" style="background: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: 500;">
                    Filtrer
                </button>
            </form>
        </div>

        <!-- Courses Grid -->
        @if($courses->count() > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px; margin-bottom: 40px;">
                @foreach($courses as $cours)
                    <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;"
                         onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.15)';"
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.1)';">

                        <!-- Course Image -->
                        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 160px; display: flex; align-items: center; justify-content: center; position: relative;">
                            <div style="font-size: 48px;">📖</div>
                            @if($surveyResponse)
                                <div style="position: absolute; top: 10px; right: 10px; background: #27ae60; color: white; padding: 4px 8px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    ⭐ Recommandé
                                </div>
                            @endif
                        </div>

                        <div style="padding: 20px;">
                            <!-- Title -->
                            <h3 style="font-size: 16px; font-weight: 700; margin: 0 0 8px 0; min-height: 40px;">{{ $cours->titre }}</h3>

                            <!-- Instructor -->
                            <p style="font-size: 13px; color: #666; margin: 0 0 12px 0;">
                                <strong>👨‍🏫 {{ $cours->enseignant->user->nom ?? 'Instructeur' }}</strong>
                            </p>

                            <!-- Category -->
                            @if($cours->categories->first())
                                <span style="display: inline-block; background: #ecf0f1; padding: 4px 8px; border-radius: 4px; font-size: 11px; color: #666; margin-bottom: 12px;">
                                    {{ $cours->categories->first()->nom }}
                                </span>
                            @endif

                            <!-- Level -->
                            <div style="display: flex; gap: 8px; margin-bottom: 12px;">
                                <span style="background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 4px; font-size: 11px;">
                                    @switch($cours->niveau->value)
                                        @case('debutant') 🌱 Débutant @break
                                        @case('intermediaire') 📈 Intermédiaire @break
                                        @case('avance') ⭐ Avancé @break
                                        @default {{ $cours->niveau->value }}
                                    @endswitch
                                </span>
                                <span style="background: #d1ecf1; color: #0c5460; padding: 4px 8px; border-radius: 4px; font-size: 11px;">
                                    ⏱️ {{ $cours->duree_estimee ?? 'Var.' }} heures
                                </span>
                            </div>

                            <!-- Description -->
                            <p style="font-size: 13px; color: #666; margin: 0 0 15px 0; height: 40px; overflow: hidden;">
                                {{ Str::limit($cours->description, 65) }}
                            </p>

                            <!-- Stats -->
                            <div style="display: flex; justify-content: space-between; font-size: 12px; color: #999; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #ecf0f1;">
                                <span>👥 {{ $cours->etudiants->count() }} inscrits</span>
                                <span>👁️ {{ $cours->nombre_vues ?? 0 }} vues</span>
                            </div>

                            <!-- Enroll Button -->
                            <form method="POST" action="{{ route('courses.enroll', $cours->id) }}" style="margin: 0;">
                                @csrf
                                <button type="submit" style="display: block; width: 100%; background: #3498db; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 600; transition: background 0.3s;"
                                        onmouseover="this.style.background='#2980b9';"
                                        onmouseout="this.style.background='#3498db';">
                                    ➕ S'inscrire
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($courses->hasPages())
                <div style="display: flex; justify-content: center; margin: 40px 0;">
                    {{ $courses->links() }}
                </div>
            @endif
        @else
            <div style="background: white; padding: 60px 20px; border-radius: 12px; text-align: center;">
                <p style="font-size: 18px; color: #666; margin-bottom: 20px;">
                    @if(request('search') || request('categorie_id'))
                        😟 Aucun cours ne correspond à vos critères de recherche.
                    @else
                        🎉 Félicitations! Vous êtes inscrit à tous nos cours disponibles.
                    @endif
                </p>
                <a href="{{ route('student.dashboard') }}" style="background: #3498db; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: 600;">
                    ← Retour au tableau de bord
                </a>
            </div>
        @endif
    </div>
</div>

<style>
    a { color: inherit; }
    .pagination { display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; }
    .pagination a, .pagination span { padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; text-decoration: none; }
    .pagination a { color: #3498db; cursor: pointer; }
    .pagination a:hover { background: #ecf0f1; }
    .pagination .active { background: #3498db; color: white; }
    .pagination .disabled { color: #ccc; }
</style>
@endsection
