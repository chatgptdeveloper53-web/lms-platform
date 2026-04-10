<x-guest-layout>
@section('title', 'Inscription')

<!-- Global errors -->
@if ($errors->any())
    <div class="auth-error">
        <i class="fas fa-exclamation-circle me-2"></i>
        {{ $errors->first() }}
    </div>
@endif

<div class="auth-form-header">
    <h1>Créer un compte 🎓</h1>
    <p>Déjà inscrit ?
        <a href="{{ route('login') }}">Se connecter</a>
    </p>
</div>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <!-- Role selector -->
    <div class="auth-field">
        <label>Je suis</label>
        <div class="role-selector">
            <div class="role-option">
                <input type="radio" id="role_etudiant" name="role" value="etudiant"
                    {{ old('role', 'etudiant') === 'etudiant' ? 'checked' : '' }}>
                <label for="role_etudiant">
                    <i class="fas fa-user-graduate"></i>
                    Étudiant
                </label>
            </div>
            <div class="role-option">
                <input type="radio" id="role_enseignant" name="role" value="enseignant"
                    {{ old('role') === 'enseignant' ? 'checked' : '' }}>
                <label for="role_enseignant">
                    <i class="fas fa-chalkboard-teacher"></i>
                    Enseignant
                </label>
            </div>
        </div>
        @error('role')
            <span class="invalid-feedback" style="display:block">{{ $message }}</span>
        @enderror
    </div>

    <!-- Nom complet -->
    <div class="auth-field">
        <label for="nom">Nom complet</label>
        <div class="input-icon-wrap">
            <i class="fas fa-user field-icon"></i>
            <input
                id="nom"
                type="text"
                name="nom"
                class="form-control @error('nom') is-invalid @enderror"
                value="{{ old('nom') }}"
                placeholder="Prénom et Nom"
                required
                autofocus
                autocomplete="name"
            >
        </div>
        @error('nom')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <!-- Email -->
    <div class="auth-field">
        <label for="email">Adresse e-mail</label>
        <div class="input-icon-wrap">
            <i class="fas fa-envelope field-icon"></i>
            <input
                id="email"
                type="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                placeholder="votre@email.com"
                required
                autocomplete="username"
            >
        </div>
        @error('email')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <!-- Password row -->
    <div class="auth-field-row">
        <div class="auth-field">
            <label for="password">Mot de passe</label>
            <div class="input-icon-wrap">
                <i class="fas fa-lock field-icon"></i>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="••••••••"
                    required
                    autocomplete="new-password"
                >
            </div>
            @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password_confirmation">Confirmation</label>
            <div class="input-icon-wrap">
                <i class="fas fa-lock field-icon"></i>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    class="form-control @error('password_confirmation') is-invalid @enderror"
                    placeholder="••••••••"
                    required
                    autocomplete="new-password"
                >
            </div>
            @error('password_confirmation')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!-- Terms -->
    <div class="auth-terms">
        <input type="checkbox" id="terms" name="terms" required>
        <label for="terms">
            J'accepte les
            <a href="#">Conditions d'utilisation</a>
            et la
            <a href="#">Politique de confidentialité</a>
        </label>
    </div>

    <!-- Submit -->
    <button type="submit" class="auth-submit">
        <i class="fas fa-user-plus me-2"></i> Créer mon compte
    </button>
</form>

</x-guest-layout>
