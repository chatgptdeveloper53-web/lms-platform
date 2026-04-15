@extends('admin.layouts.app')

@section('title', isset($competence) ? 'Éditer: ' . $competence->nom : 'Nouvelle compétence')

@section('content')
@include('admin.components.page-header', [
  'title' => isset($competence) ? 'Éditer: ' . $competence->nom : 'Nouvelle compétence'
])

<div class="row mx-3 mt-3">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <form action="{{ isset($competence) ? route('admin.competencies.update', $competence) : route('admin.competencies.store') }}" method="POST">
          @csrf
          @if(isset($competence)) @method('PUT') @endif

          <div class="mb-3">
            <label for="nom" class="form-label fw-semibold">Nom *</label>
            <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom', $competence->nom ?? '') }}" required>
            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label for="description" class="form-label fw-semibold">Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $competence->description ?? '') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              @if(isset($competence)) Mettre à jour @else Créer @endif
            </button>
            <a href="{{ route('admin.competencies.index') }}" class="btn btn-secondary">Annuler</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
