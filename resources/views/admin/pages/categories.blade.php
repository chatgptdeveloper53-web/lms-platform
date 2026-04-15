@extends('admin.layouts.app')

@section('title', 'Catégories')

@section('content')
@include('admin.components.page-header', [
  'title' => 'Catégories',
  'action' => '<a href="' . route('admin.categories.create') . '" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Nouvelle</a>'
])

@if($message = Session::get('success'))
  <div class="alert alert-success alert-dismissible fade show mx-3 mt-3"><strong>✓</strong> {{ $message }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

@if($message = Session::get('error'))
  <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3"><strong>✕</strong> {{ $message }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row mx-3 mt-3">
  <div class="col-lg-12">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>Nom</th>
              <th style="width:30%">Description</th>
              <th>Sous-cat</th>
              <th>Cours</th>
              <th style="width:100px">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($categories as $cat)
              <tr>
                <td><strong>{{ $cat->nom }}</strong></td>
                <td><small class="text-muted">{{ Str::limit($cat->description, 50) }}</small></td>
                <td><span class="badge bg-info">{{ $cat->sousCategories->count() }}</span></td>
                <td><span class="badge bg-secondary">{{ $cat->cours->count() }}</span></td>
                <td>
                  <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary" title="Éditer"><i class="bi bi-pencil"></i></a>
                  <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr ?')" title="Supprimer"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted py-4">Aucune catégorie disponible</td></tr>
            @endforelse
          </tbody>
        </table>
        <div class="mt-3">{{ $categories->links() }}</div>
      </div>
    </div>
  </div>
</div>
@endsection
