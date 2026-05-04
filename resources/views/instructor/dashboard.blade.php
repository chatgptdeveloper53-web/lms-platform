@extends('layouts.instructor')

@section('title', 'Tableau de Bord Instructeur')

@section('dashboard-content')
<h4 class="dashboard-title">Tableau de Bord Instructeur</h4>

<!-- Stats Cards -->
<div class="dashboard-info">
    <div class="row gy-2 gy-sm-6">
        <div class="col-md-3 col-sm-6">
            <div class="dashboard-info__card">
                <a class="dashboard-info__card-box" href="#">
                    <div class="dashboard-info__card-icon icon-color-01">
                        <i class="edumi edumi-open-book"></i>
                    </div>
                    <div class="dashboard-info__card-content">
                        <div class="dashboard-info__card-value">{{ $stats['total_cours'] }}</div>
                        <div class="dashboard-info__card-heading">Mes Cours</div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="dashboard-info__card">
                <a class="dashboard-info__card-box" href="#">
                    <div class="dashboard-info__card-icon icon-color-02">
                        <i class="edumi edumi-users"></i>
                    </div>
                    <div class="dashboard-info__card-content">
                        <div class="dashboard-info__card-value">{{ $stats['total_etudiants'] }}</div>
                        <div class="dashboard-info__card-heading">Étudiants</div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="dashboard-info__card">
                <a class="dashboard-info__card-box" href="#">
                    <div class="dashboard-info__card-icon icon-color-03">
                        <i class="edumi edumi-eye"></i>
                    </div>
                    <div class="dashboard-info__card-content">
                        <div class="dashboard-info__card-value">{{ $stats['total_vues'] }}</div>
                        <div class="dashboard-info__card-heading">Vues Totales</div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="dashboard-info__card">
                <a class="dashboard-info__card-box" href="#">
                    <div class="dashboard-info__card-icon icon-color-04">
                        <i class="edumi edumi-correct"></i>
                    </div>
                    <div class="dashboard-info__card-content">
                        <div class="dashboard-info__card-value">{{ $stats['cours_publies'] }}</div>
                        <div class="dashboard-info__card-heading">Cours Publiés</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- My Courses -->
@if($mesCours->count() > 0)
    <div style="margin-top: 40px;">
        <h4 class="dashboard-title">Mes Cours</h4>
        <div class="row gy-6">
            @foreach($mesCours as $cours)
                <div class="col-lg-6 col-md-12">
                    <div style="background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                        <div style="height:160px;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);display:flex;align-items:center;justify-content:center;font-size:44px;">
                            📖
                        </div>
                        <div style="padding:20px;">
                            <h4 style="font-size:15px;font-weight:700;margin:0 0 10px 0;">
                                <a href="{{ route('courses.show', $cours->id) }}" style="color:#333;text-decoration:none;">{{ $cours->titre }}</a>
                            </h4>

                            <div style="margin-bottom:10px;">
                                @if($cours->statut->value === 'publie')
                                    <span style="display:inline-block;background:#27ae60;color:#fff;padding:3px 8px;border-radius:4px;font-size:11px;font-weight:600;">Publié</span>
                                @else
                                    <span style="display:inline-block;background:#f39c12;color:#fff;padding:3px 8px;border-radius:4px;font-size:11px;font-weight:600;">Brouillon</span>
                                @endif
                            </div>

                            <div style="display:flex;justify-content:space-between;font-size:12px;color:#999;margin:10px 0;padding:10px 0;border-top:1px solid #eee;">
                                <span>👥 {{ $cours->etudiants->count() }} étudiants</span>
                                <span>👁️ {{ $cours->nombre_vues ?? 0 }} vues</span>
                            </div>

                            <div style="display:flex;gap:8px;margin-top:12px;flex-wrap:wrap;">
                                <a href="{{ route('courses.show', $cours->id) }}" class="btn btn-primary btn-sm" style="flex:1;font-size:12px;padding:7px 10px;">Voir</a>
                                <a href="{{ route('instructor.courses.content.index', $cours->id) }}" class="btn btn-sm" style="flex:1;font-size:12px;padding:7px 10px;background:#27ae60;color:#fff;">Contenu</a>
                                <a href="{{ route('instructor.courses.edit', $cours->id) }}" class="btn btn-sm" style="flex:1;font-size:12px;padding:7px 10px;background:#95a5a6;color:#fff;">Éditer</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@else
    <div style="margin-top:40px;text-align:center;padding:60px 40px;background:#fff;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
        <p style="font-size:16px;color:#666;margin-bottom:20px;">Vous n'avez pas encore créé de cours.</p>
        <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary" style="padding:12px 30px;">
            Créer mon premier cours
        </a>
    </div>
@endif
@endsection
