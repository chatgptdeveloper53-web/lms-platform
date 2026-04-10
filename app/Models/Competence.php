<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Competence extends Model
{
    protected $fillable = ['nom', 'description'];

    public function cours(): BelongsToMany
    {
        return $this->belongsToMany(Cours::class, 'cours_competence');
    }

    public function profils(): BelongsToMany
    {
        return $this->belongsToMany(ProfilApprentissage::class, 'profil_competence');
    }
}
