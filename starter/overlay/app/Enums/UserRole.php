<?php

namespace App\Enums;

enum UserRole: string
{
    case Curator = 'curator';
    case Administrator = 'admin';
}
