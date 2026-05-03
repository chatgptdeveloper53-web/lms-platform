@extends('layouts.instructor')

@section('title', 'Créer un cours')

@section('header-action')
    <a class="btn btn-outline-primary" href="{{ route('instructor.dashboard') }}">
        <i class="fas fa-arrow-left"></i>
        <span class="text">Retour au tableau de bord</span>
    </a>
@endsection

@section('dashboard-content')
<h4 class="dashboard-title">Créer un nouveau cours</h4>

@if($errors->any())
    <div style="background:#fdecea;border:1px solid #f5c6cb;border-radius:8px;padding:14px 18px;margin-bottom:24px;color:#721c24;font-size:13px;">
        <ul style="margin:0;padding-left:18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="instructor-form-card">
    <form action="{{ route('instructor.courses.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="titre">Titre du cours <span style="color:#e74c3c;">*</span></label>
            <input type="text" id="titre" name="titre"
                   class="form-control @error('titre') is-invalid @enderror"
                   placeholder="Ex: Introduction à Laravel"
                   value="{{ old('titre') }}">
            @error('titre')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="description">Description <span style="color:#e74c3c;">*</span></label>
            <textarea id="description" name="description" rows="5"
                      class="form-control @error('description') is-invalid @enderror"
                      placeholder="Décrivez votre cours en détail">{{ old('description') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="objectifs">Objectifs <span style="color:#999;font-weight:400;">(optionnel)</span></label>
            <textarea id="objectifs" name="objectifs" rows="4"
                      class="form-control @error('objectifs') is-invalid @enderror"
                      placeholder="Listez les objectifs d'apprentissage (un par ligne)">{{ old('objectifs') }}</textarea>
            @error('objectifs')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div style="display:flex;gap:20px;">
            <div class="form-group" style="flex:1;">
                <label for="niveau">Niveau <span style="color:#e74c3c;">*</span></label>
                <select id="niveau" name="niveau"
                        class="form-control @error('niveau') is-invalid @enderror">
                    <option value="">Sélectionner un niveau</option>
                    <option value="debutant"      {{ old('niveau') === 'debutant'      ? 'selected' : '' }}>Débutant</option>
                    <option value="intermediaire" {{ old('niveau') === 'intermediaire' ? 'selected' : '' }}>Intermédiaire</option>
                    <option value="avance"        {{ old('niveau') === 'avance'        ? 'selected' : '' }}>Avancé</option>
                </select>
                @error('niveau')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group" style="flex:1;">
                <label for="duree_estimee">Durée estimée (heures) <span style="color:#e74c3c;">*</span></label>
                <input type="number" id="duree_estimee" name="duree_estimee" min="1"
                       class="form-control @error('duree_estimee') is-invalid @enderror"
                       placeholder="Ex: 10"
                       value="{{ old('duree_estimee') }}">
                @error('duree_estimee')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div style="display:flex;gap:20px;">
            <div class="form-group" style="flex:1;">
                <label for="categorie_id">Catégorie <span style="color:#e74c3c;">*</span></label>
                <select id="categorie_id" name="categorie_id"
                        class="form-control @error('categorie_id') is-invalid @enderror">
                    <option value="">Sélectionner une catégorie</option>
                    @foreach($categories as $categorie)
                        <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
                            {{ $categorie->nom }}
                        </option>
                    @endforeach
                </select>
                @error('categorie_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group" style="flex:1;">
                <label for="statut">Statut <span style="color:#e74c3c;">*</span></label>
                <select id="statut" name="statut"
                        class="form-control @error('statut') is-invalid @enderror">
                    <option value="">Sélectionner un statut</option>
                    <option value="brouillon"             {{ old('statut') === 'brouillon'             ? 'selected' : '' }}>Brouillon</option>
                    <option value="en_attente_validation" {{ old('statut') === 'en_attente_validation' ? 'selected' : '' }}>En attente de validation</option>
                    <option value="publie"                {{ old('statut') === 'publie'                ? 'selected' : '' }}>Publié</option>
                    <option value="archive"               {{ old('statut') === 'archive'               ? 'selected' : '' }}>Archivé</option>
                </select>
                @error('statut')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div style="display:flex;gap:12px;margin-top:30px;padding-top:24px;border-top:1px solid #f0f0f0;">
            <button type="submit" class="btn btn-primary" style="flex:1;">
                <i class="fas fa-plus-circle"></i> Créer le cours
            </button>
            <a href="{{ route('instructor.dashboard') }}" class="btn" style="flex:1;background:#ecf0f1;color:#555;justify-content:center;">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
