<?php

namespace App\Enum;

enum StatutLocation: string
{
    case EN_ATTENTE = 'EN_ATTENTE';
    case CONFIRMEE = 'CONFIRMEE';
    case RENDUE = 'RENDUE';
}