<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sondage Initial - EduRéussite</title>
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold mb-2">Bienvenue sur EduRéussite! 👋</h2>
                        <p class="text-muted">Aidez-nous à personnaliser votre expérience d'apprentissage</p>
                    </div>

                    <form action="{{ route('survey.submit') }}" method="POST">
                        @csrf

                        <!-- Learning Style -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Quel est votre style d'apprentissage préféré? *</label>
                            <div class="row">
                                @foreach([
                                    'visual' => '👁️ Visuel',
                                    'auditory' => '👂 Auditif',
                                    'reading' => '📖 Lecture/Écriture',
                                    'kinesthetic' => '🎯 Kinesthésique'
                                ] as $value => $label)
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="learning_style" id="style_{{ $value }}" value="{{ $value }}" required>
                                            <label class="form-check-label" for="style_{{ $value }}">
                                                {{ $label }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('learning_style') <small class="text-danger d-block mt-2">{{ $message }}</small> @enderror
                        </div>

                        <!-- Learning Goal -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Quel est votre objectif principal? *</label>
                            <div class="row">
                                @foreach([
                                    'career' => '💼 Développement de carrière',
                                    'hobby' => '🎨 Hobby/Intérêt personnel',
                                    'degree' => '🎓 Certification/Diplôme',
                                    'improvement' => '⬆️ Amélioration personnelle'
                                ] as $value => $label)
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="goal" id="goal_{{ $value }}" value="{{ $value }}" required>
                                            <label class="form-check-label" for="goal_{{ $value }}">
                                                {{ $label }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('goal') <small class="text-danger d-block mt-2">{{ $message }}</small> @enderror
                        </div>

                        <!-- Experience Level -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Quel est votre niveau d'expérience? *</label>
                            <div class="row">
                                @foreach([
                                    'beginner' => '🌱 Débutant',
                                    'intermediate' => '📈 Intermédiaire',
                                    'advanced' => '⭐ Avancé'
                                ] as $value => $label)
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="experience" id="exp_{{ $value }}" value="{{ $value }}" required>
                                            <label class="form-check-label" for="exp_{{ $value }}">
                                                {{ $label }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('experience') <small class="text-danger d-block mt-2">{{ $message }}</small> @enderror
                        </div>

                        <!-- Feedback -->
                        <div class="mb-4">
                            <label for="feedback" class="form-label fw-semibold">Avez-vous des commentaires ou des questions?</label>
                            <textarea class="form-control @error('feedback') is-invalid @enderror" id="feedback" name="feedback" rows="3" placeholder="Optionnel..."></textarea>
                            @error('feedback') <small class="text-danger d-block mt-2">{{ $message }}</small> @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Continuer vers mon tableau de bord
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
    <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
