@extends('layouts.guest')

@section('title', 'Mes Progrès')

@section('content')
<main class="main-wrapper">
    <!-- Page Banner Start -->
    <div class="page-banner" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 60px 0; color: white; text-align: center;">
        <div class="page-banner__wrapper">
            <div class="container">
                <div class="page-breadcrumb">
                    <ul class="breadcrumb" style="list-style: none; padding: 0; margin: 0 0 20px 0; display: flex; gap: 10px; justify-content: center;">
                        <li class="breadcrumb-item" style="font-size: 14px;"><a href="{{ route('student.dashboard') }}" style="color: rgba(255,255,255,0.8); text-decoration: none;">Tableau de bord</a></li>
                        <li class="breadcrumb-item active" style="font-size: 14px; color: white;">Mes Progrès</li>
                    </ul>
                </div>
                <div class="page-banner__caption text-center">
                    <h2 class="page-banner__main-title" style="font-size: 36px; font-weight: 700; margin: 0; color: white;">Suivi de Votre Progression</h2>
                    <p class="page-banner__description" style="color: rgba(255,255,255,0.9); margin-top: 10px;">Consultez vos progrès dans tous vos cours</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Banner End -->

    <!-- Progress Overview Start -->
    <div style="padding: 60px 0; background: white;">
        <div class="container">
            <!-- Stats Cards -->
            <div class="row gy-4" style="margin-bottom: 50px;">
                <div class="col-md-3">
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);">
                        <div style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">{{ intval($overallProgress) }}%</div>
                        <div style="font-size: 14px; opacity: 0.9;">Progression Globale</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 4px 12px rgba(52, 152, 219, 0.2);">
                        <div style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">{{ $totalEnrolled }}</div>
                        <div style="font-size: 14px; opacity: 0.9;">Cours Inscrits</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="background: linear-gradient(135deg, #27ae60 0%, #229954 100%); color: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 4px 12px rgba(39, 174, 96, 0.2);">
                        <div style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">{{ $completedCourses }}</div>
                        <div style="font-size: 14px; opacity: 0.9;">Cours Complétés</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="background: linear-gradient(135deg, #f39c12 0%, #d68910 100%); color: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 4px 12px rgba(243, 156, 18, 0.2);">
                        <div style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">{{ $totalEnrolled - $completedCourses }}</div>
                        <div style="font-size: 14px; opacity: 0.9;">En Cours</div>
                    </div>
                </div>
            </div>

            <!-- Courses Progress List -->
            <h4 style="font-size: 24px; font-weight: 700; margin-bottom: 30px; color: #333;">📚 Détail Par Cours</h4>

            @if($courses->count() > 0)
                <div class="row gy-4">
                    @foreach($courses as $item)
                        @php
                            $course = $item['course'];
                            $progress = $item['progress'];
                            $status = $progress >= 100 ? '✓ Complété' : ($progress >= 50 ? '⏳ En cours' : '🔄 Commencé');
                            $statusColor = $progress >= 100 ? '#27ae60' : ($progress >= 50 ? '#f39c12' : '#3498db');
                        @endphp
                        <div class="col-lg-6">
                            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: all 0.3s;" onmouseover="this.style.boxShadow='0 8px 20px rgba(0,0,0,0.15)'" onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,0.08)'">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                                    <div>
                                        <h5 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #333;">{{ Str::limit($course->titre, 40) }}</h5>
                                        <p style="margin: 0; font-size: 13px; color: #999;">
                                            @if($course->enseignant && $course->enseignant->user)
                                                Par {{ $course->enseignant->user->nom }}
                                            @else
                                                Par un instructeur
                                            @endif
                                        </p>
                                    </div>
                                    <div style="background: {{ $statusColor }}; color: white; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; white-space: nowrap;">
                                        {{ $status }}
                                    </div>
                                </div>

                                <!-- Progress Bar -->
                                <div style="margin-bottom: 15px;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                        <span style="font-size: 12px; color: #666; font-weight: 600;">Progression</span>
                                        <span style="font-size: 12px; color: #666; font-weight: 600;">{{ intval($progress) }}%</span>
                                    </div>
                                    <div style="width: 100%; height: 8px; background: #ecf0f1; border-radius: 4px; overflow: hidden;">
                                        <div
                                            style="height: 100%; background: {{ $statusColor }}; border-radius: 4px; transition: width 0.3s; width: {{ min(100, $progress) }}%;"
                                        ></div>
                                    </div>
                                </div>

                                <!-- Course Info -->
                                <div style="display: flex; gap: 20px; font-size: 12px; color: #999; margin-bottom: 15px; padding: 15px 0; border-top: 1px solid #ecf0f1; border-bottom: 1px solid #ecf0f1;">
                                    <span>📅 Inscrit: {{ $item['date_inscription'] ? $item['date_inscription']->format('d/m/Y') : 'N/A' }}</span>
                                    <span>⏱️ {{ $course->duree_estimee ?? 'N/A' }}h</span>
                                    <span>👥 {{ $course->etudiants->count() }} étudiants</span>
                                </div>

                                <!-- Action Button -->
                                <a href="{{ route('student.progress.show', $course->id) }}" style="display: block; padding: 10px; background: #667eea; color: white; text-decoration: none; border-radius: 6px; text-align: center; font-weight: 600; font-size: 13px; transition: all 0.3s;" onmouseover="this.style.background='#5566d9'" onmouseout="this.style.background='#667eea'">
                                    Voir Détails
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="background: white; padding: 60px 40px; border-radius: 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <p style="font-size: 18px; color: #999; margin-bottom: 20px;">Vous n'êtes inscrit à aucun cours pour le moment.</p>
                    <a href="{{ route('courses.browse') }}" style="display: inline-block; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 6px; font-weight: 600;">Découvrir les Cours</a>
                </div>
            @endif
        </div>
    </div>
    <!-- Progress Overview End -->

</main>

<style>
    .breadcrumb-item:not(:last-child)::after {
        content: '/';
        margin-left: 10px;
        color: rgba(255,255,255,0.6);
    }

    .row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }

    @media (max-width: 991px) {
        .row {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
