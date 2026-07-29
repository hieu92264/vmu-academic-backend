<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum MajorDegreeEnum: string
{
    use EnumToArray;
    case UNDERGRADUATE = 'UNDERGRADUATE'; // dai hoc
    case GRADUATE = 'GRADUATE'; // thac si
    case DOCTORATE = 'DOCTORATE'; // tien si
}
