@extends('layouts.instructor')

@section('title', 'Contenu — ' . $cours->titre)

@section('header-action')
    <a class="btn btn-outline-primary" href="{{ route('instructor.courses.edit', $cours->id) }}">
        <i class="fas fa-arrow-left"></i>
        <span class="text">Retour au cours</span>
    </a>
@endsection

@section('dashboard-content')
<div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:28px;">
    <div>
        <h4 class="dashboard-title" style="margin-bottom:4px;">Gestion du contenu</h4>
        <p style="color:#888;font-size:14px;margin:0;">{{ $cours->titre }}</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSectionModal">
        <i class="fas fa-folder-plus"></i> Nouvelle section
    </button>
</div>

@if(session('success'))
    <div class="alert-success-bar">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert-error-bar">
        <ul style="margin:0;padding-left:18px;">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
@endif

{{-- ── SECTIONS LIST ── --}}
@forelse($sections as $section)
<div class="section-card" id="section-{{ $section->id }}">

    {{-- Section header --}}
    <div class="section-header">
        <div style="display:flex;align-items:center;gap:10px;flex:1;min-width:0;">
            <i class="fas fa-grip-vertical" style="color:#ccc;cursor:grab;"></i>
            <span class="section-title">
                <i class="fas fa-folder" style="color:#667eea;margin-right:6px;"></i>
                {{ $section->titre }}
            </span>
            <span class="section-badge">{{ $section->contenus->count() }} contenu(s)</span>
        </div>
        <div style="display:flex;gap:8px;flex-shrink:0;">
            <button class="icon-btn icon-btn--edit"
                    data-bs-toggle="modal"
                    data-bs-target="#editSectionModal-{{ $section->id }}"
                    title="Renommer">
                <i class="fas fa-pen"></i>
            </button>
            <button class="icon-btn icon-btn--add"
                    data-bs-toggle="modal"
                    data-bs-target="#addContenuModal-{{ $section->id }}"
                    title="Ajouter un contenu">
                <i class="fas fa-plus"></i>
            </button>
            <form method="POST" action="{{ route('instructor.courses.sections.destroy', [$cours->id, $section->id]) }}"
                  onsubmit="return confirm('Supprimer cette section et tout son contenu ?');" style="margin:0;">
                @csrf @method('DELETE')
                <button type="submit" class="icon-btn icon-btn--delete" title="Supprimer">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- Contents list --}}
    <div class="section-body">
        @forelse($section->contenus as $contenu)
        <div class="contenu-row">
            <div style="display:flex;align-items:center;gap:10px;flex:1;min-width:0;">
                <span class="type-badge type-{{ $contenu->type }}">
                    @if($contenu->type === 'video') <i class="fas fa-play-circle"></i> Vidéo
                    @elseif($contenu->type === 'pdf')  <i class="fas fa-file-pdf"></i> PDF
                    @else                              <i class="fas fa-align-left"></i> Texte
                    @endif
                </span>
                <span class="contenu-title">{{ $contenu->titre }}</span>
                @if($contenu->duree)
                    <span style="color:#aaa;font-size:12px;white-space:nowrap;">
                        <i class="fas fa-clock"></i>
                        {{ gmdate('H:i:s', $contenu->duree) }}
                    </span>
                @endif
            </div>
            <form method="POST"
                  action="{{ route('instructor.courses.contenus.destroy', [$cours->id, $contenu->id]) }}"
                  onsubmit="return confirm('Supprimer ce contenu ?');" style="margin:0;">
                @csrf @method('DELETE')
                <button type="submit" class="icon-btn icon-btn--delete" title="Supprimer">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </div>
        @empty
        <div class="empty-section">
            <i class="fas fa-inbox" style="font-size:22px;color:#ccc;display:block;margin-bottom:8px;"></i>
            Aucun contenu — cliquez sur <strong>+</strong> pour en ajouter.
        </div>
        @endforelse
    </div>
</div>

{{-- ── EDIT SECTION MODAL ── --}}
<div class="modal fade" id="editSectionModal-{{ $section->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content instructor-modal">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-folder-open" style="color:#667eea;margin-right:8px;"></i>Renommer la section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('instructor.courses.sections.update', [$cours->id, $section->id]) }}">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Titre de la section</label>
                        <input type="text" name="titre" class="form-control"
                               value="{{ $section->titre }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" style="background:#ecf0f1;color:#555;" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ── ADD CONTENT MODAL ── --}}
<div class="modal fade" id="addContenuModal-{{ $section->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content instructor-modal">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle" style="color:#667eea;margin-right:8px;"></i>
                    Ajouter un contenu — <em>{{ $section->titre }}</em>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST"
                  action="{{ route('instructor.courses.contenus.store', [$cours->id, $section->id]) }}"
                  class="contenu-form">
                @csrf
                <div class="modal-body">

                    {{-- Title --}}
                    <div class="form-group">
                        <label>Titre <span class="req">*</span></label>
                        <input type="text" name="titre" class="form-control"
                               placeholder="Ex: Introduction à HTML" required>
                    </div>

                    {{-- Description --}}
                    <div class="form-group">
                        <label>Description <span style="color:#aaa;font-weight:400;">(optionnel)</span></label>
                        <textarea name="description" class="form-control" rows="2"
                                  placeholder="Courte description de ce contenu"></textarea>
                    </div>

                    {{-- Type selector --}}
                    <div class="form-group">
                        <label>Type de contenu <span class="req">*</span></label>
                        <div class="type-selector">
                            <label class="type-option">
                                <input type="radio" name="type" value="video" required>
                                <span><i class="fas fa-play-circle"></i> Vidéo</span>
                            </label>
                            <label class="type-option">
                                <input type="radio" name="type" value="pdf">
                                <span><i class="fas fa-file-pdf"></i> PDF</span>
                            </label>
                            <label class="type-option">
                                <input type="radio" name="type" value="texte">
                                <span><i class="fas fa-align-left"></i> Texte</span>
                            </label>
                        </div>
                    </div>

                    {{-- Duration (video/pdf) --}}
                    <div class="form-group type-field type-video type-pdf" style="display:none;">
                        <label>Durée <span style="color:#aaa;font-weight:400;">(en secondes, optionnel)</span></label>
                        <input type="number" name="duree" class="form-control" min="1" placeholder="Ex: 360">
                    </div>

                    {{-- VIDEO fields --}}
                    <div class="type-field type-video" style="display:none;">
                        <div class="form-group">
                            <label>URL de la vidéo <span class="req">*</span></label>
                            <input type="url" name="url" class="form-control"
                                   placeholder="https://youtube.com/... ou URL directe">
                        </div>
                    </div>

                    {{-- PDF fields --}}
                    <div class="type-field type-pdf" style="display:none;">
                        <div class="form-group">
                            <label>Chemin / URL du fichier PDF <span class="req">*</span></label>
                            <input type="text" name="url_fichier" class="form-control"
                                   placeholder="Ex: /storage/pdfs/cours.pdf">
                        </div>
                        <div class="form-group">
                            <label>Nombre de pages <span style="color:#aaa;font-weight:400;">(optionnel)</span></label>
                            <input type="number" name="nombre_pages" class="form-control" min="1" placeholder="Ex: 24">
                        </div>
                    </div>

                    {{-- TEXT fields --}}
                    <div class="type-field type-texte" style="display:none;">
                        <div class="form-group">
                            <label>Contenu <span class="req">*</span></label>
                            <textarea name="contenu_html" class="form-control" rows="8"
                                      placeholder="Écrivez votre contenu ici (HTML accepté)..."></textarea>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" style="background:#ecf0f1;color:#555;" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

@empty
<div class="empty-course">
    <i class="fas fa-layer-group" style="font-size:48px;color:#ddd;display:block;margin-bottom:16px;"></i>
    <p style="font-size:16px;color:#888;margin-bottom:20px;">Ce cours n'a pas encore de sections.</p>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSectionModal">
        <i class="fas fa-folder-plus"></i> Créer la première section
    </button>
</div>
@endforelse

{{-- ── ADD SECTION MODAL ── --}}
<div class="modal fade" id="addSectionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content instructor-modal">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-folder-plus" style="color:#667eea;margin-right:8px;"></i>Nouvelle section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('instructor.courses.sections.store', $cours->id) }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Titre de la section <span class="req">*</span></label>
                        <input type="text" name="titre" class="form-control"
                               placeholder="Ex: Introduction" required>
                    </div>
                    <div class="form-group">
                        <label>Description <span style="color:#aaa;font-weight:400;">(optionnel)</span></label>
                        <textarea name="description" class="form-control" rows="2"
                                  placeholder="Courte description de cette section"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" style="background:#ecf0f1;color:#555;" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-folder-plus"></i> Créer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Alerts */
    .alert-success-bar {
        background: #d4edda; color: #155724; border: 1px solid #c3e6cb;
        border-radius: 8px; padding: 12px 16px; font-size: 13px;
        margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
    }
    .alert-error-bar {
        background: #fdecea; color: #721c24; border: 1px solid #f5c6cb;
        border-radius: 8px; padding: 12px 16px; font-size: 13px;
        margin-bottom: 20px;
    }

    /* Section card */
    .section-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        margin-bottom: 18px;
        overflow: hidden;
    }

    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        background: #fff;
        border-bottom: 1px solid #f0f0f0;
        gap: 12px;
    }

    .section-title {
        font-weight: 700;
        font-size: 15px;
        color: #333;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .section-badge {
        background: #f0f3ff;
        color: #667eea;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 20px;
        white-space: nowrap;
    }

    /* Icon buttons */
    .icon-btn {
        width: 32px; height: 32px;
        border: none; border-radius: 6px;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 13px;
        transition: all 0.2s;
    }
    .icon-btn--edit  { background: #e8f0fe; color: #667eea; }
    .icon-btn--add   { background: #e6f7ee; color: #27ae60; }
    .icon-btn--delete{ background: #fdecea; color: #e74c3c; }
    .icon-btn--edit:hover   { background: #667eea; color: #fff; }
    .icon-btn--add:hover    { background: #27ae60; color: #fff; }
    .icon-btn--delete:hover { background: #e74c3c; color: #fff; }

    /* Content rows */
    .section-body { padding: 8px 0; }

    .contenu-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 20px;
        border-bottom: 1px solid #f8f8f8;
        gap: 10px;
        transition: background 0.15s;
    }
    .contenu-row:last-child { border-bottom: none; }
    .contenu-row:hover { background: #fafbff; }

    .contenu-title {
        font-size: 14px;
        color: #333;
        flex: 1;
        min-width: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Type badges */
    .type-badge {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 11px; font-weight: 700;
        padding: 3px 9px; border-radius: 20px;
        white-space: nowrap; flex-shrink: 0;
    }
    .type-video { background: #fff3e0; color: #e65100; }
    .type-pdf   { background: #fce4ec; color: #c62828; }
    .type-texte { background: #e8f5e9; color: #2e7d32; }

    /* Empty states */
    .empty-section {
        padding: 30px 20px;
        text-align: center;
        color: #aaa;
        font-size: 13px;
    }

    .empty-course {
        text-align: center;
        padding: 80px 40px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    }

    /* Modal styles */
    .instructor-modal { border-radius: 12px; overflow: hidden; }
    .instructor-modal .modal-header {
        background: #fff;
        border-bottom: 1px solid #f0f0f0;
        padding: 18px 24px;
    }
    .instructor-modal .modal-title { font-size: 16px; font-weight: 700; color: #333; }
    .instructor-modal .modal-body  { padding: 24px; background: #fafafa; }
    .instructor-modal .modal-footer {
        border-top: 1px solid #f0f0f0;
        padding: 16px 24px;
        background: #fff;
    }

    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px; color: #333; }
    .req { color: #e74c3c; }

    .form-group .form-control {
        width: 100%; padding: 10px 13px;
        border: 1.5px solid #e0e0e0; border-radius: 7px;
        font-size: 14px; color: #333; background: #fff;
        transition: border-color 0.2s, box-shadow 0.2s;
        box-sizing: border-box;
    }
    .form-group .form-control:focus {
        outline: none; border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102,126,234,0.12);
    }

    /* Type selector pills */
    .type-selector {
        display: flex; gap: 10px; flex-wrap: wrap;
    }
    .type-option { flex: 1; min-width: 100px; }
    .type-option input[type="radio"] { display: none; }
    .type-option span {
        display: flex; align-items: center; justify-content: center; gap: 7px;
        padding: 10px 14px; border: 2px solid #e0e0e0;
        border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 600;
        color: #666; transition: all 0.2s;
    }
    .type-option input:checked + span { border-color: #667eea; color: #667eea; background: #f0f3ff; }
    .type-option span:hover { border-color: #667eea; }
</style>

<script>
// Show/hide type-specific fields in every add-content form
document.querySelectorAll('.contenu-form').forEach(function(form) {
    form.querySelectorAll('input[name="type"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            var type = this.value;
            form.querySelectorAll('.type-field').forEach(function(el) { el.style.display = 'none'; });
            form.querySelectorAll('.type-' + type).forEach(function(el) { el.style.display = ''; });
        });
    });
});
</script>
@endsection
