<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum GenderEnum: string
{
    use EnumToArray;
    case MALE = 'male';
    case FEMALE = 'female';
    case OTHER = 'other';
}
