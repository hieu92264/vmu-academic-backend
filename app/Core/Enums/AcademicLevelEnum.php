<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum AcademicLevelEnum: string
{
    use EnumToArray;

    case YEAR_1 = 'YEAR_1';  // Năm nhất
    case YEAR_2 = 'YEAR_2';  // Năm hai
    case YEAR_3 = 'YEAR_3';  // Năm ba
    case YEAR_4 = 'YEAR_4';  // Năm tư
    case YEAR_5 = 'YEAR_5';  // Năm năm, nếu chương trình dài hơn
}
