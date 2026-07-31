<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum RegistrationWindowTypeEnum: string
{
    use EnumToArray;

    case MAIN = 'MAIN';
    case ADD_MORE = 'ADD_MORE';
    case SUMMER_TERM = 'SUMMER_TERM';
}
