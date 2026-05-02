@extends('layouts.guest')

@section('title', 'Modifier ' . $cours->titre)

@section('content')
<main class="main-wrapper">
    <!-- Page Banner Start -->
    <div class="page-banner bg-color-05">
        <div class="page-banner__wrapper">
            <div class="container">
                <div class="page-breadcrumb">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('instructor.dashboard') }}">Tableau de bord</a></li>
                        <li class="breadcrumb-item active">Modifier un cours</li>
                    </ul>
                </div>
                <div class="page-banner__caption text-center">
                    <h2 class="page-banner__main-title">Modifier le cours</h2>
                    <p class="page-banner__description">{{ $cours->titre }}</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Banner End -->

    <!-- Course Form Start -->
    <div style="padding: 60px 0; background: white;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <form action="{{ route('instructor.courses.update', $cours->id) }}" method="POST" style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="titre" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                                Titre du cours <span style="color: #e74c3c;">*</span>
                            </label>
                            <input
                                type="text"
                                id="titre"
                                name="titre"
                                class="form-control @error('titre') is-invalid @enderror"
                                placeholder="Ex: Introduction à Laravel"
                                value="{{ old('titre', $cours->titre) }}"
                                style="padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px;"
                            >
                            @error('titre')
                                <div style="color: #e74c3c; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                                Description <span style="color: #e74c3c;">*</span>
                            </label>
                            <textarea
                                id="description"
                                name="description"
                                rows="5"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Décrivez votre cours en détail"
                                style="padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; font-family: inherit;"
                            >{{ old('description', $cours->description) }}</textarea>
                            @error('description')
                                <div style="color: #e74c3c; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Objectives -->
                        <div class="mb-4">
                            <label for="objectifs" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                                Objectifs (optionnel)
                            </label>
                            <textarea
                                id="objectifs"
                                name="objectifs"
                                rows="4"
                                class="form-control @error('objectifs') is-invalid @enderror"
                                placeholder="Listez les objectifs d'apprentissage (un par ligne)"
                                style="padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; font-family: inherit;"
                            >{{ old('objectifs', $cours->objectifs) }}</textarea>
                            @error('objectifs')
                                <div style="color: #e74c3c; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Level -->
                        <div class="mb-4">
                            <label for="niveau" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                                Niveau <span style="color: #e74c3c;">*</span>
                            </label>
                            <select
                                id="niveau"
                                name="niveau"
                                class="form-control @error('niveau') is-invalid @enderror"
                                style="padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px;"
                            >
                                <option value="">Sélectionner un niveau</option>
                                <option value="debutant" {{ old('niveau', $cours->niveau->value) === 'debutant' ? 'selected' : '' }}>🌱 Débutant</option>
                                <option value="intermediaire" {{ old('niveau', $cours->niveau->value) === 'intermediaire' ? 'selected' : '' }}>📈 Intermédiaire</option>
                                <option value="avance" {{ old('niveau', $cours->niveau->value) === 'avance' ? 'selected' : '' }}>⭐ Avancé</option>
                            </select>
                            @error('niveau')
                                <div style="color: #e74c3c; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Estimated Duration -->
                        <div class="mb-4">
                            <label for="duree_estimee" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                                Durée estimée (en heures) <span style="color: #e74c3c;">*</span>
                            </label>
                            <input
                                type="number"
                                id="duree_estimee"
                                name="duree_estimee"
                                min="1"
                                class="form-control @error('duree_estimee') is-invalid @enderror"
                                placeholder="Ex: 10"
                                value="{{ old('duree_estimee', $cours->duree_estimee) }}"
                                style="padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px;"
                            >
                            @error('duree_estimee')
                                <div style="color: #e74c3c; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="mb-4">
                            <label for="categorie_id" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                                Catégorie <span style="color: #e74c3c;">*</span>
                            </label>
                            <select
                                id="categorie_id"
                                name="categorie_id"
                                class="form-control @error('categorie_id') is-invalid @enderror"
                                style="padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px;"
                            >
                                <option value="">Sélectionner une catégorie</option>
                                @foreach($categories as $categorie)
                                    <option value="{{ $categorie->id }}" {{ old('categorie_id', $cours->categorie_id) == $categorie->id ? 'selected' : '' }}>
                                        {{ $categorie->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('categorie_id')
                                <div style="color: #e74c3c; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label for="statut" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                                Statut <span style="color: #e74c3c;">*</span>
                            </label>
                            <select
                                id="statut"
                                name="statut"
                                class="form-control @error('statut') is-invalid @enderror"
                                style="padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px;"
                            >
                                <option value="">Sélectionner un statut</option>
                                <option value="brouillon" {{ old('statut', $cours->statut->value) === 'brouillon' ? 'selected' : '' }}>📝 Brouillon</option>
                                <option value="en_attente_validation" {{ old('statut', $cours->statut->value) === 'en_attente_validation' ? 'selected' : '' }}>⏳ En attente de validation</option>
                                <option value="publie" {{ old('statut', $cours->statut->value) === 'publie' ? 'selected' : '' }}>✓ Publié</option>
                                <option value="archive" {{ old('statut', $cours->statut->value) === 'archive' ? 'selected' : '' }}>📦 Archivé</option>
                            </select>
                            @error('statut')
                                <div style="color: #e74c3c; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div style="display: flex; gap: 15px; margin-top: 30px;">
                            <button
                                type="submit"
                                style="flex: 1; padding: 12px 24px; background: #667eea; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 16px; transition: all 0.3s;"
                                onmouseover="this.style.background='#5566d9'"
                                onmouseout="this.style.background='#667eea'"
                            >
                                Mettre à jour le cours
                            </button>
                            <a
                                href="{{ route('instructor.dashboard') }}"
                                style="flex: 1; padding: 12px 24px; background: #ecf0f1; color: #666; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 16px; text-align: center; text-decoration: none; transition: all 0.3s;"
                                onmouseover="this.style.background='#d5dbdb'"
                                onmouseout="this.style.background='#ecf0f1'"
                            >
                                Annuler
                            </a>
                        </div>

                        <!-- Delete Button -->
                        <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #ecf0f1;">
                            <form method="POST" action="{{ route('instructor.courses.destroy', $cours->id) }}" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce cours? Cette action est irréversible.');">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    style="padding: 10px 20px; background: #e74c3c; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.3s;"
                                    onmouseover="this.style.background='#c0392b'"
                                    onmouseout="this.style.background='#e74c3c'"
                                >
                                    🗑️ Supprimer ce cours
                                </button>
                            </form>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Course Form End -->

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

    .form-control {
        width: 100%;
        box-sizing: border-box;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea !important;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-control.is-invalid {
        border-color: #e74c3c;
    }

    .form-control.is-invalid:focus {
        border-color: #e74c3c !important;
        box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
    }
</style>
@endsection
