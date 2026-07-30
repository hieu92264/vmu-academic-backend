<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum TermTypeEnum: string
{
    use EnumToArray;

    case MAIN = 'main'; // Hoc ky chinh
    case SUMMER = 'summer'; // Hoc ky he/phu
}
