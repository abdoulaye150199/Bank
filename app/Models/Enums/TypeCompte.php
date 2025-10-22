<?php

namespace App\Models\Enums;

enum TypeCompte: string
{
    case Epargne = 'epargne';
    case Cheque = 'cheque';
}