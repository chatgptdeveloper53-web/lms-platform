@extends('admin.layouts.app')

@section('title', isset($categorie) ? 'Éditer catégorie' : 'Nouvelle catégorie')

@section('content')
@include('admin.components.page-header', [
  'title' => isset($categorie) ? 'Éditer: ' . $categorie->nom : 'Nouvelle catégorie'
])

<div class="row mx-3 mt-3">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <form action="{{ isset($categorie) ? route('admin.categories.update', $categorie) : route('admin.categories.store') }}" method="POST">
          @csrf
          @if(isset($categorie)) @method('PUT') @endif

          <div class="mb-3">
            <label for="nom" class="form-label fw-semibold">Nom *</label>
            <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom', $categorie->nom ?? '') }}" required>
            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label for="description" class="form-label fw-semibold">Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $categorie->description ?? '') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label for="categorie_parente_id" class="form-label fw-semibold">Catégorie parente</label>
            <select class="form-select @error('categorie_parente_id') is-invalid @enderror" id="categorie_parente_id" name="categorie_parente_id">
              <option value="">— Aucune (catégorie principale)</option>
              @foreach($parents as $p)
                <option value="{{ $p->id }}" @selected(old('categorie_parente_id', $categorie->categorie_parente_id ?? null) == $p->id)>
                  {{ $p->nom }}
                </option>
              @endforeach
            </select>
            @error('categorie_parente_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              @if(isset($categorie)) Mettre à jour @else Créer @endif
            </button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Annuler</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
