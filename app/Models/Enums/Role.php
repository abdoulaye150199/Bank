<?php

namespace App\Models\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Client = 'client';
}