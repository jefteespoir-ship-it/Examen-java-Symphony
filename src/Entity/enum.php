<?php

namespace App\Enum;

enum StatutLocation: string
{
    case EN_ATTENTE = 'en_attente';
    case CONFIRMEE = 'confirmee';
    case RENDUE = 'rendue';
}
