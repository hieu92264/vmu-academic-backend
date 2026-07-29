<?php

namespace App\Core\Enums;

use App\Core\Enums\Concerns\EnumToArray;

enum MajorProgramTypeEnum: string
{
    use EnumToArray;
    case STANDARD = 'STANDARD'; // Chuong trinh tieu chuan
    case ADVANCED = 'ADVANCED'; // Chuong trinh nang cao
    case INTERNATIONAL = 'INTERNATIONAL'; // Chuong trinh quoc te
}
