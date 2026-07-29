<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum ClassSectionTypeEnum: string
{
    use EnumToArray;

    case LECTURE = 'LECTURE'; // LÝ THUYẾT
    case PRACTICE = 'PRACTICE'; // THỰC HÀNH
    case LAB  = 'LAB'; // THÍ NGHIỆM
    case INTERNSHIP = 'INTERNSHIP'; // THỰC TẬP
    case ONLINE = 'ONLINE';
}
