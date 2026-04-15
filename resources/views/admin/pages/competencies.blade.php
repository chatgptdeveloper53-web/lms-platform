@extends('admin.layouts.app')

@section('title', 'Compétences')

@section('content')
@include('admin.components.page-header', [
  'title' => 'Compétences',
  'action' => '<a href="' . route('admin.competencies.create') . '" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Nouvelle</a>'
])

@if($message = Session::get('success'))
  <div class="alert alert-success alert-dismissible fade show mx-3 mt-3"><strong>✓</strong> {{ $message }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row mx-3 mt-3">
  <div class="col-lg-12">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>Nom</th>
              <th style="width:40%">Description</th>
              <th>Cours</th>
              <th style="width:100px">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($competences as $comp)
              <tr>
                <td><strong>{{ $comp->nom }}</strong></td>
                <td><small class="text-muted">{{ Str::limit($comp->description, 60) }}</small></td>
                <td><span class="badge bg-secondary">{{ $comp->cours->count() }}</span></td>
                <td>
                  <a href="{{ route('admin.competencies.edit', $comp) }}" class="btn btn-sm btn-outline-primary" title="Éditer"><i class="bi bi-pencil"></i></a>
                  <form action="{{ route('admin.competencies.destroy', $comp) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Sûr ?')" title="Supprimer"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted py-4">Aucune compétence</td></tr>
            @endforelse
          </tbody>
        </table>
        <div class="mt-3">{{ $competences->links() }}</div>
      </div>
    </div>
  </div>
</div>
@endsection
