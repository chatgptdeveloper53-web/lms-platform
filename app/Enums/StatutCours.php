<?php

namespace App\Enums;

enum StatutCours: string
{
    case Brouillon = 'brouillon';
    case EnAttenteValidation = 'en_attente_validation';
    case Publie = 'publie';
    case Archive = 'archive';
}
