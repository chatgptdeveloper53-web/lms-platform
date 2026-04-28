<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\Role;
use App\Models\Enseignant;
use App\Models\Etudiant;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nom',
        'email',
        'password',
        'role',
        'active',
        'date_inscription',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'date_inscription' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user): void {
            if ($user->date_inscription === null) {
                $user->date_inscription = now()->toDateString();
            }
            if ($user->role === null) {
                $user->role = Role::Etudiant;
            }
        });

        static::created(function (User $user): void {
            // Automatically create related records based on role
            if ($user->role === Role::Etudiant && !$user->etudiant) {
                $user->etudiant()->create(['progression_globale' => 0]);
            } elseif ($user->role === Role::Enseignant && !$user->enseignant) {
                $user->enseignant()->create([
                    'specialite' => 'Non spécifiée',
                    'bio' => 'Biographie à compléter'
                ]);
            }
        });
    }

    public function enseignant(): HasOne
    {
        return $this->hasOne(Enseignant::class);
    }

    public function etudiant(): HasOne
    {
        return $this->hasOne(Etudiant::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::Administrateur;
    }

    public function isEnseignant(): bool
    {
        return $this->role === Role::Enseignant;
    }

    public function isEtudiant(): bool
    {
        return $this->role === Role::Etudiant;
    }
}
