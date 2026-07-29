<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum EnrollmentStatus: string
{
    use EnumToArray;

    case ENROLLED = 'ENROLLED'; // DANG KY THANH CONG
    case CANCELED = 'CANCELED'; // HUY DANG KY
    case DROPPED = 'DROPPED'; // bi huy, hoac rut khoi lop
}
