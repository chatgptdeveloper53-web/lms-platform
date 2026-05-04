@extends('layouts.instructor')

@section('title', 'Mes Cours')

@section('header-action')
    <a class="btn btn-primary" href="{{ route('instructor.courses.create') }}">
        <i class="fas fa-plus-circle"></i>
        <span class="text">Nouveau cours</span>
    </a>
@endsection

@section('dashboard-content')
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
    <h4 class="dashboard-title" style="margin:0;">Mes Cours</h4>
    <span style="color:#888;font-size:14px;">{{ $counts['tous'] }} cours au total</span>
</div>

@if(session('success'))
    <div style="background:#d4edda;color:#155724;border:1px solid #c3e6cb;border-radius:8px;padding:12px 16px;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:8px;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

{{-- Status filter tabs --}}
<div class="filter-tabs">
    <a href="{{ route('instructor.courses.index') }}"
       class="filter-tab {{ !request('statut') ? 'active' : '' }}">
        Tous <span class="tab-count">{{ $counts['tous'] }}</span>
    </a>
    <a href="{{ route('instructor.courses.index', ['statut' => 'publie']) }}"
       class="filter-tab {{ request('statut') === 'publie' ? 'active' : '' }}">
        Publiés <span class="tab-count">{{ $counts['publie'] }}</span>
    </a>
    <a href="{{ route('instructor.courses.index', ['statut' => 'brouillon']) }}"
       class="filter-tab {{ request('statut') === 'brouillon' ? 'active' : '' }}">
        Brouillons <span class="tab-count">{{ $counts['brouillon'] }}</span>
    </a>
    <a href="{{ route('instructor.courses.index', ['statut' => 'en_attente_validation']) }}"
       class="filter-tab {{ request('statut') === 'en_attente_validation' ? 'active' : '' }}">
        En attente <span class="tab-count">{{ $counts['en_attente_validation'] }}</span>
    </a>
    <a href="{{ route('instructor.courses.index', ['statut' => 'archive']) }}"
       class="filter-tab {{ request('statut') === 'archive' ? 'active' : '' }}">
        Archivés <span class="tab-count">{{ $counts['archive'] }}</span>
    </a>
</div>

{{-- Courses list --}}
@forelse($mesCours as $cours)
<div class="course-row">
    <div class="course-row__thumb">
        <i class="fas fa-book-open"></i>
    </div>

    <div class="course-row__info">
        <h5 class="course-row__title">{{ $cours->titre }}</h5>
        <div class="course-row__meta">
            <span><i class="fas fa-tag"></i> {{ $cours->categorie->nom ?? '—' }}</span>
            <span><i class="fas fa-signal"></i>
                @if($cours->niveau->value === 'debutant') Débutant
                @elseif($cours->niveau->value === 'intermediaire') Intermédiaire
                @else Avancé
                @endif
            </span>
            <span><i class="fas fa-clock"></i> {{ $cours->duree_estimee }}h</span>
            <span><i class="fas fa-users"></i> {{ $cours->etudiants_count }} étudiant(s)</span>
            <span><i class="fas fa-eye"></i> {{ $cours->nombre_vues ?? 0 }} vues</span>
        </div>
    </div>

    <div class="course-row__status">
        @php $s = $cours->statut->value; @endphp
        <span class="status-badge status-{{ $s }}">
            @if($s === 'publie')                <i class="fas fa-check-circle"></i> Publié
            @elseif($s === 'brouillon')          <i class="fas fa-pencil-alt"></i> Brouillon
            @elseif($s === 'en_attente_validation') <i class="fas fa-hourglass-half"></i> En attente
            @else                               <i class="fas fa-archive"></i> Archivé
            @endif
        </span>
    </div>

    <div class="course-row__actions">
        <a href="{{ route('instructor.courses.content.index', $cours->id) }}"
           class="action-btn action-btn--content" title="Gérer le contenu">
            <i class="fas fa-layer-group"></i> Contenu
        </a>
        <a href="{{ route('instructor.courses.edit', $cours->id) }}"
           class="action-btn action-btn--edit" title="Modifier">
            <i class="fas fa-pen"></i> Éditer
        </a>
        <a href="{{ route('courses.show', $cours->id) }}"
           class="action-btn action-btn--view" title="Aperçu">
            <i class="fas fa-eye"></i>
        </a>
        <form method="POST" action="{{ route('instructor.courses.destroy', $cours->id) }}"
              onsubmit="return confirm('Supprimer « {{ addslashes($cours->titre) }} » ?');" style="margin:0;">
            @csrf @method('DELETE')
            <button type="submit" class="action-btn action-btn--delete" title="Supprimer">
                <i class="fas fa-trash"></i>
            </button>
        </form>
    </div>
</div>
@empty
<div style="text-align:center;padding:70px 40px;background:#fff;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,0.07);">
    <i class="fas fa-book-open" style="font-size:48px;color:#ddd;display:block;margin-bottom:16px;"></i>
    <p style="font-size:16px;color:#888;margin-bottom:20px;">Aucun cours trouvé.</p>
    <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Créer mon premier cours
    </a>
</div>
@endforelse

<style>
    /* Filter tabs */
    .filter-tabs {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }
    .filter-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        color: #666;
        background: #fff;
        border: 1.5px solid #e0e0e0;
        text-decoration: none;
        transition: all 0.2s;
    }
    .filter-tab:hover  { border-color: #667eea; color: #667eea; }
    .filter-tab.active { background: #667eea; color: #fff; border-color: #667eea; }
    .tab-count {
        background: rgba(0,0,0,0.12);
        border-radius: 10px;
        padding: 1px 6px;
        font-size: 11px;
    }
    .filter-tab.active .tab-count { background: rgba(255,255,255,0.25); }

    /* Course row */
    .course-row {
        display: flex;
        align-items: center;
        gap: 16px;
        background: #fff;
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 12px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        transition: box-shadow 0.2s;
        flex-wrap: wrap;
    }
    .course-row:hover { box-shadow: 0 4px 14px rgba(0,0,0,0.1); }

    .course-row__thumb {
        width: 52px; height: 52px;
        border-radius: 10px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 22px;
        flex-shrink: 0;
    }

    .course-row__info { flex: 1; min-width: 180px; }
    .course-row__title {
        font-size: 15px; font-weight: 700; color: #333;
        margin: 0 0 6px 0;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        max-width: 420px;
    }
    .course-row__meta {
        display: flex; flex-wrap: wrap; gap: 12px;
        font-size: 12px; color: #999;
    }
    .course-row__meta span { display: flex; align-items: center; gap: 4px; }

    .course-row__status { flex-shrink: 0; }

    /* Status badges */
    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 12px; border-radius: 20px;
        font-size: 12px; font-weight: 700;
    }
    .status-publie               { background: #e6f9f0; color: #1a7a4a; }
    .status-brouillon            { background: #fff8e1; color: #b26a00; }
    .status-en_attente_validation{ background: #e8f0fe; color: #3c5abf; }
    .status-archive              { background: #f5f5f5; color: #777; }

    /* Action buttons */
    .course-row__actions {
        display: flex; align-items: center; gap: 6px; flex-shrink: 0;
    }
    .action-btn {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 7px 12px; border-radius: 6px;
        font-size: 12px; font-weight: 600;
        text-decoration: none; cursor: pointer;
        border: none; transition: all 0.2s;
    }
    .action-btn--content { background: #e6f9f0; color: #1a7a4a; }
    .action-btn--edit    { background: #e8f0fe; color: #3c5abf; }
    .action-btn--view    { background: #f5f5f5; color: #555; }
    .action-btn--delete  { background: #fdecea; color: #c0392b; }
    .action-btn--content:hover { background: #27ae60; color: #fff; }
    .action-btn--edit:hover    { background: #667eea; color: #fff; }
    .action-btn--view:hover    { background: #ddd; color: #333; }
    .action-btn--delete:hover  { background: #e74c3c; color: #fff; }

    @media (max-width: 768px) {
        .course-row__title { max-width: 100%; white-space: normal; }
        .course-row__actions { flex-wrap: wrap; }
    }
</style>
@endsection
