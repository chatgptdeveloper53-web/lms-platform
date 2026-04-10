<?php

namespace App\Enums;

enum Role: string
{
    case Etudiant = 'etudiant';
    case Enseignant = 'enseignant';
    case Administrateur = 'administrateur';
}
