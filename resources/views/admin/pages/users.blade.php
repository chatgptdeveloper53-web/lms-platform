@extends('admin.layouts.app')

@section('title', 'Utilisateurs')

@section('content')
@include('admin.components.page-header', [
  'title' => 'Utilisateurs',
  'action' => '<a href="' . route('admin.users.create') . '" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Nouvel utilisateur</a>'
])

@if($message = Session::get('success'))
  <div class="alert alert-success alert-dismissible fade show mx-3 mt-3"><strong>✓</strong> {{ $message }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row mx-3 mt-3">
  <div class="col-12">
    <div class="card border-0 shadow-sm">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th style="width:20%">Nom</th>
              <th style="width:25%">Email</th>
              <th>Rôle</th>
              <th>Statut</th>
              <th>Inscription</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($users as $user)
            <tr>
              <td><strong>{{ $user->nom }}</strong></td>
              <td>{{ $user->email }}</td>
              <td>
                <span class="badge {{ $user->role->value === 'administrateur' ? 'bg-danger' : ($user->role->value === 'enseignant' ? 'bg-warning' : 'bg-info') }}">
                  {{ ucfirst($user->role->value) }}
                </span>
              </td>
              <td>
                @if($user->active)
                  <span class="badge bg-success">Actif</span>
                @else
                  <span class="badge bg-secondary">Banni</span>
                @endif
              </td>
              <td><small class="text-muted">{{ $user->created_at->format('M d, Y') }}</small></td>
              <td>
                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary" title="Éditer"><i class="bi bi-pencil"></i></a>
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline;">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Sûr ?')" title="Supprimer"><i class="bi bi-trash"></i></button>
                </form>
                @if($user->id !== auth()->id())
                  <form action="{{ $user->active ? route('admin.users.ban', $user) : route('admin.users.unban', $user) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $user->active ? 'btn-outline-danger' : 'btn-outline-success' }}" title="{{ $user->active ? 'Bannir' : 'Réactiver' }}">
                      {{ $user->active ? 'Bannir' : 'Réactiver' }}
                    </button>
                  </form>
                @endif
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">Aucun utilisateur</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
