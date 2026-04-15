@extends('admin.layouts.app')

@section('title', isset($user) ? 'Éditer: ' . $user->nom : 'Nouvel utilisateur')

@section('content')
@include('admin.components.page-header', [
  'title' => isset($user) ? 'Éditer: ' . $user->nom : 'Nouvel utilisateur'
])

<div class="row mx-3 mt-3">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <form action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST">
          @csrf
          @if(isset($user)) @method('PUT') @endif

          <div class="mb-3">
            <label for="nom" class="form-label fw-semibold">Nom complet *</label>
            <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom', $user->nom ?? '') }}" required>
            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email *</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Mot de passe @if(!isset($user)) * @else (laisser vide pour garder l'actuel) @endif</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" @if(!isset($user)) required @endif>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label for="password_confirmation" class="form-label fw-semibold">Confirmer le mot de passe</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
          </div>

          <div class="mb-3">
            <label for="role" class="form-label fw-semibold">Rôle *</label>
            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
              <option value="">— Sélectionner</option>
              <option value="administrateur" @selected(old('role', $user->role->value ?? null) === 'administrateur')>Administrateur</option>
              <option value="enseignant" @selected(old('role', $user->role->value ?? null) === 'enseignant')>Enseignant</option>
              <option value="etudiant" @selected(old('role', $user->role->value ?? null) === 'etudiant')>Étudiant</option>
            </select>
            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              @if(isset($user)) Mettre à jour @else Créer @endif
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Annuler</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
