<x-guest-layout>
@section('title', 'Connexion')

<!-- Session Status -->
@if (session('status'))
    <div class="auth-alert">
        <i class="fas fa-check-circle"></i>
        {{ session('status') }}
    </div>
@endif

<!-- Global errors -->
@if ($errors->any())
    <div class="auth-error">
        <i class="fas fa-exclamation-circle me-2"></i>
        {{ $errors->first() }}
    </div>
@endif

<div class="auth-form-header">
    <h1>Bon retour ! 👋</h1>
    <p>Pas encore de compte ?
        <a href="{{ route('register') }}">Inscrivez-vous gratuitement</a>
    </p>
</div>

<form method="POST" action="{{ route('login') }}">
    @csrf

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
                autofocus
                autocomplete="username"
            >
        </div>
        @error('email')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <!-- Password -->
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
                autocomplete="current-password"
            >
        </div>
        @error('password')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <!-- Remember me & Forgot password -->
    <div class="auth-extras">
        <div class="form-check">
            <input type="checkbox" id="remember_me" name="remember">
            <label for="remember_me">Se souvenir de moi</label>
        </div>
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
        @endif
    </div>

    <!-- Submit -->
    <button type="submit" class="auth-submit">
        <i class="fas fa-sign-in-alt me-2"></i> Se connecter
    </button>
</form>

</x-guest-layout>
