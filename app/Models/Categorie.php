<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    protected $fillable = ['nom', 'description', 'categorie_parente_id'];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Categorie::class, 'categorie_parente_id');
    }

    public function sousCategories(): HasMany
    {
        return $this->hasMany(Categorie::class, 'categorie_parente_id');
    }

    public function cours(): HasMany
    {
        return $this->hasMany(Cours::class);
    }
}
