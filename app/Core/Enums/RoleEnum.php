<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum RoleEnum: string
{
    use EnumToArray;
    case ADMIN = 'admin';
    case STAFF = 'staff';
    case TEACHER = 'teacher';
    case STUDENT = 'student';
}
